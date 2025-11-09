<?php
/**
 * FileUploader Class - Secure File Upload Handler
 * Handles file uploads for all entities with validation and security
 */

class FileUploader {
    private $pdo;
    private $entityType;
    private $entityId;
    private $uploadDir;
    private $maxFileSize = 10485760; // 10MB default
    private $allowedTypes = [];
    private $errors = [];

    public function __construct() {
        $this->pdo = getDB();
        $this->uploadDir = __DIR__ . '/../uploads/';
    }

    public function setEntity($entityType, $entityId) {
        $this->entityType = $entityType;
        $this->entityId = $entityId;
        return $this;
    }

    public function upload($file, $category = null, $description = null, $uploadedBy = 'system') {
        $this->errors = [];

        if (!$this->validateFile($file)) {
            return ['success' => false, 'errors' => $this->errors];
        }

        $fileInfo = $this->getFileInfo($file);
        $targetPath = $this->createUploadPath();
        $hashedFilename = $this->generateSecureFilename($fileInfo['extension']);
        $fullPath = $targetPath . $hashedFilename;

        if (!move_uploaded_file($file['tmp_name'], $fullPath)) {
            $this->errors[] = 'Failed to move uploaded file';
            return ['success' => false, 'errors' => $this->errors];
        }

        $attachmentId = $this->saveToDatabase([
            'entity_type' => $this->entityType,
            'entity_id' => $this->entityId,
            'file_name' => $hashedFilename,
            'original_name' => $fileInfo['original_name'],
            'file_path' => $this->getRelativePath($fullPath),
            'file_size' => $fileInfo['size'],
            'mime_type' => $fileInfo['mime_type'],
            'file_extension' => $fileInfo['extension'],
            'category' => $category,
            'description' => $description,
            'uploaded_by' => $uploadedBy
        ]);

        if (!$attachmentId) {
            unlink($fullPath);
            return ['success' => false, 'errors' => ['Database insert failed']];
        }

        return [
            'success' => true,
            'attachment_id' => $attachmentId,
            'file_name' => $hashedFilename,
            'original_name' => $fileInfo['original_name'],
            'file_size' => $fileInfo['size']
        ];
    }

    public function getAttachments($entityType, $entityId) {
        $stmt = $this->pdo->prepare("
            SELECT * FROM ims_attachments
            WHERE entity_type = ? AND entity_id = ? AND is_deleted = 0
            ORDER BY uploaded_at DESC
        ");
        $stmt->execute([$entityType, $entityId]);
        return $stmt->fetchAll();
    }

    public function delete($attachmentId, $userId) {
        $stmt = $this->pdo->prepare("
            UPDATE ims_attachments
            SET is_deleted = 1, deleted_by = ?, deleted_at = NOW()
            WHERE id = ?
        ");
        return $stmt->execute([$userId, $attachmentId]);
    }

    public function download($attachmentId) {
        $stmt = $this->pdo->prepare("SELECT * FROM ims_attachments WHERE id = ? AND is_deleted = 0");
        $stmt->execute([$attachmentId]);
        $attachment = $stmt->fetch();

        if (!$attachment) {
            return false;
        }

        $filePath = __DIR__ . '/../' . $attachment['file_path'];

        if (!file_exists($filePath)) {
            return false;
        }

        header('Content-Type: ' . $attachment['mime_type']);
        header('Content-Disposition: attachment; filename="' . $attachment['original_name'] . '"');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit;
    }

    private function validateFile($file) {
        if (!isset($file['error']) || is_array($file['error'])) {
            $this->errors[] = 'Invalid file upload';
            return false;
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $this->errors[] = $this->getUploadError($file['error']);
            return false;
        }

        if ($file['size'] > $this->maxFileSize) {
            $this->errors[] = 'File size exceeds limit (' . ($this->maxFileSize / 1048576) . 'MB)';
            return false;
        }

        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowedTypes = $this->getAllowedTypes();

        if (!in_array($fileExt, $allowedTypes)) {
            $this->errors[] = 'File type not allowed. Allowed: ' . implode(', ', $allowedTypes);
            return false;
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!$this->isValidMimeType($mimeType, $fileExt)) {
            $this->errors[] = 'File type mismatch - security validation failed';
            return false;
        }

        return true;
    }

    private function getAllowedTypes() {
        if (!empty($this->allowedTypes)) {
            return $this->allowedTypes;
        }

        $stmt = $this->pdo->prepare("
            SELECT DISTINCT extension FROM ims_attachment_types
            WHERE (entity_type = ? OR entity_type = '*') AND is_active = 1
        ");
        $stmt->execute([$this->entityType]);

        $types = [];
        while ($row = $stmt->fetch()) {
            $types[] = $row['extension'];
        }

        return !empty($types) ? $types : ['pdf', 'jpg', 'jpeg', 'png', 'xlsx', 'docx'];
    }

    private function isValidMimeType($mimeType, $extension) {
        $validMimes = [
            'pdf' => ['application/pdf'],
            'jpg' => ['image/jpeg'],
            'jpeg' => ['image/jpeg'],
            'png' => ['image/png'],
            'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
            'xls' => ['application/vnd.ms-excel'],
            'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
            'doc' => ['application/msword'],
            'txt' => ['text/plain'],
            'csv' => ['text/csv', 'text/plain'],
            'dwg' => ['application/x-autocad', 'application/octet-stream'],
            'dxf' => ['application/dxf', 'application/octet-stream'],
            'stp' => ['application/step', 'application/octet-stream']
        ];

        return isset($validMimes[$extension]) && in_array($mimeType, $validMimes[$extension]);
    }

    private function getFileInfo($file) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        return [
            'original_name' => basename($file['name']),
            'size' => $file['size'],
            'mime_type' => $mimeType,
            'extension' => strtolower(pathinfo($file['name'], PATHINFO_EXTENSION))
        ];
    }

    private function createUploadPath() {
        $path = $this->uploadDir . $this->entityType . '/' . $this->entityId . '/';

        if (!is_dir($path)) {
            mkdir($path, 0755, true);
        }

        return $path;
    }

    private function generateSecureFilename($extension) {
        return time() . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
    }

    private function getRelativePath($fullPath) {
        return str_replace(__DIR__ . '/../', '', $fullPath);
    }

    private function saveToDatabase($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO ims_attachments (
                entity_type, entity_id, file_name, original_name, file_path,
                file_size, mime_type, file_extension, category, description,
                uploaded_by, uploaded_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");

        $stmt->execute([
            $data['entity_type'],
            $data['entity_id'],
            $data['file_name'],
            $data['original_name'],
            $data['file_path'],
            $data['file_size'],
            $data['mime_type'],
            $data['file_extension'],
            $data['category'],
            $data['description'],
            $data['uploaded_by']
        ]);

        return $this->pdo->lastInsertId();
    }

    private function getUploadError($errorCode) {
        $errors = [
            UPLOAD_ERR_INI_SIZE => 'File exceeds server limit',
            UPLOAD_ERR_FORM_SIZE => 'File exceeds form limit',
            UPLOAD_ERR_PARTIAL => 'File partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file',
            UPLOAD_ERR_EXTENSION => 'PHP extension stopped upload'
        ];

        return $errors[$errorCode] ?? 'Unknown upload error';
    }

    public function setMaxFileSize($bytes) {
        $this->maxFileSize = $bytes;
        return $this;
    }

    public function setAllowedTypes($types) {
        $this->allowedTypes = $types;
        return $this;
    }

    public function getErrors() {
        return $this->errors;
    }
}