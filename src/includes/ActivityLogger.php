<?php
/**
 * KaizenIMS Activity Logger
 * IATF 16949 Compliant Audit Trail System
 * Logs all CRUD operations and system events
 */

class ActivityLogger {
    private static $db = null;
    private static $user = null;
    private static $enabled = true;

    /**
     * Initialize the logger
     */
    public static function initialize($db, $user = null) {
        self::$db = $db;
        self::$user = $user;
    }

    /**
     * Log an activity
     * @param string $action - Action performed (create, update, delete, view, login, etc.)
     * @param string $entity_type - Type of entity (issue, complaint, audit_finding, etc.)
     * @param int|null $entity_id - ID of the entity (null for system events)
     * @param string $description - Human readable description
     * @param array $changes - Optional array of field changes
     * @param array $metadata - Optional metadata
     */
    public static function log($action, $entity_type, $entity_id = null, $description = '', $changes = [], $metadata = []) {
        if (!self::$enabled || !self::$db) {
            return false;
        }

        try {
            // Get user info
            $userId = null;
            $userDisplayName = 'System';

            if (self::$user) {
                $userId = self::$user['id'] ?? null;
                $userDisplayName = self::$user['name'] ?? self::$user['username'] ?? 'Unknown User';
            }

            // Get client information
            $ipAddress = self::getClientIP();
            $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
            $requestUri = $_SERVER['REQUEST_URI'] ?? '';

            // Prepare changes data
            $changesJson = null;
            if (!empty($changes)) {
                $changesJson = json_encode($changes, JSON_UNESCAPED_UNICODE);
            }

            // Prepare metadata
            $metadataJson = null;
            if (!empty($metadata)) {
                $metadataJson = json_encode($metadata, JSON_UNESCAPED_UNICODE);
            }

            // Insert activity log
            $stmt = self::$db->prepare("
                INSERT INTO ims_activity_log (
                    user_id, user_display_name, action, entity_type, entity_id,
                    description, changes, metadata, ip_address, user_agent, request_uri
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");

            return $stmt->execute([
                $userId,
                $userDisplayName,
                $action,
                $entity_type,
                $entity_id,
                $description,
                $changesJson,
                $metadataJson,
                $ipAddress,
                substr($userAgent, 0, 500), // Limit user agent length
                substr($requestUri, 0, 500)  // Limit URI length
            ]);

        } catch (Exception $e) {
            // Log error but don't break the application
            error_log("ActivityLogger error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Log entity creation
     */
    public static function logCreated($entity_type, $entity_id, $description = '', $data = []) {
        return self::log('create', $entity_type, $entity_id, $description ?: "Created {$entity_type} #{$entity_id}", [], ['created_data' => $data]);
    }

    /**
     * Log entity update
     */
    public static function logUpdated($entity_type, $entity_id, $description = '', $changes = []) {
        return self::log('update', $entity_type, $entity_id, $description ?: "Updated {$entity_type} #{$entity_id}", $changes);
    }

    /**
     * Log entity deletion
     */
    public static function logDeleted($entity_type, $entity_id, $description = '', $data = []) {
        return self::log('delete', $entity_type, $entity_id, $description ?: "Deleted {$entity_type} #{$entity_id}", [], ['deleted_data' => $data]);
    }

    /**
     * Log entity view/access
     */
    public static function logViewed($entity_type, $entity_id, $description = '') {
        return self::log('view', $entity_type, $entity_id, $description ?: "Viewed {$entity_type} #{$entity_id}");
    }

    /**
     * Log status change
     */
    public static function logStatusChange($entity_type, $entity_id, $old_status, $new_status, $description = '') {
        $changes = ['status' => ['from' => $old_status, 'to' => $new_status]];
        return self::log('status_change', $entity_type, $entity_id,
                        $description ?: "Changed {$entity_type} #{$entity_id} status from {$old_status} to {$new_status}",
                        $changes);
    }

    /**
     * Log assignment change
     */
    public static function logAssignment($entity_type, $entity_id, $old_assignee, $new_assignee, $description = '') {
        $changes = ['assigned_to' => ['from' => $old_assignee, 'to' => $new_assignee]];
        return self::log('assignment', $entity_type, $entity_id,
                        $description ?: "Reassigned {$entity_type} #{$entity_id}",
                        $changes);
    }

    /**
     * Log approval action
     */
    public static function logApproval($entity_type, $entity_id, $approval_type, $decision, $description = '') {
        $metadata = ['approval_type' => $approval_type, 'decision' => $decision];
        return self::log('approval', $entity_type, $entity_id,
                        $description ?: "Approval {$decision} for {$entity_type} #{$entity_id}",
                        [], $metadata);
    }

    /**
     * Log export action
     */
    public static function logExport($entity_type, $filter_criteria = [], $record_count = 0) {
        $metadata = [
            'filter_criteria' => $filter_criteria,
            'record_count' => $record_count,
            'export_format' => 'excel' // default
        ];
        return self::log('export', $entity_type, null, "Exported {$record_count} {$entity_type} records", [], $metadata);
    }

    /**
     * Log security events
     */
    public static function logSecurityEvent($event_type, $description, $metadata = []) {
        return self::log($event_type, 'security', null, $description, [], $metadata);
    }

    /**
     * Log login
     */
    public static function logLogin($userId, $userName, $success = true) {
        $action = $success ? 'login_success' : 'login_failed';
        $description = $success ? "User logged in successfully" : "Login attempt failed";
        $metadata = ['username' => $userName, 'success' => $success];
        return self::log($action, 'auth', $userId, $description, [], $metadata);
    }

    /**
     * Log logout
     */
    public static function logLogout($userId, $userName) {
        $metadata = ['username' => $userName];
        return self::log('logout', 'auth', $userId, "User logged out", [], $metadata);
    }

    /**
     * Log system configuration changes
     */
    public static function logConfigChange($config_key, $old_value, $new_value, $description = '') {
        $changes = [$config_key => ['from' => $old_value, 'to' => $new_value]];
        return self::log('config_change', 'system', null,
                        $description ?: "Changed configuration: {$config_key}",
                        $changes);
    }

    /**
     * Get activity log for an entity
     */
    public static function getEntityLog($entity_type, $entity_id, $limit = 50) {
        if (!self::$db) {
            return [];
        }

        try {
            $stmt = self::$db->prepare("
                SELECT * FROM ims_activity_log
                WHERE entity_type = ? AND entity_id = ?
                ORDER BY created_at DESC
                LIMIT ?
            ");
            $stmt->execute([$entity_type, $entity_id, $limit]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("ActivityLogger getEntityLog error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get recent activity for a user
     */
    public static function getUserActivity($userId, $limit = 50) {
        if (!self::$db) {
            return [];
        }

        try {
            $stmt = self::$db->prepare("
                SELECT * FROM ims_activity_log
                WHERE user_id = ?
                ORDER BY created_at DESC
                LIMIT ?
            ");
            $stmt->execute([$userId, $limit]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("ActivityLogger getUserActivity error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get system activity summary
     */
    public static function getActivitySummary($days = 7) {
        if (!self::$db) {
            return [];
        }

        try {
            $stmt = self::$db->prepare("
                SELECT
                    action,
                    entity_type,
                    COUNT(*) as count,
                    COUNT(DISTINCT user_id) as unique_users,
                    MAX(created_at) as last_occurrence
                FROM ims_activity_log
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
                GROUP BY action, entity_type
                ORDER BY count DESC
            ");
            $stmt->execute([$days]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("ActivityLogger getActivitySummary error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Search activity log
     */
    public static function searchActivity($filters = [], $limit = 100) {
        if (!self::$db) {
            return [];
        }

        try {
            $where = ["1=1"];
            $params = [];

            if (!empty($filters['user_id'])) {
                $where[] = "user_id = ?";
                $params[] = $filters['user_id'];
            }

            if (!empty($filters['action'])) {
                $where[] = "action = ?";
                $params[] = $filters['action'];
            }

            if (!empty($filters['entity_type'])) {
                $where[] = "entity_type = ?";
                $params[] = $filters['entity_type'];
            }

            if (!empty($filters['entity_id'])) {
                $where[] = "entity_id = ?";
                $params[] = $filters['entity_id'];
            }

            if (!empty($filters['date_from'])) {
                $where[] = "created_at >= ?";
                $params[] = $filters['date_from'];
            }

            if (!empty($filters['date_to'])) {
                $where[] = "created_at <= ?";
                $params[] = $filters['date_to'];
            }

            if (!empty($filters['search'])) {
                $where[] = "(description LIKE ? OR user_display_name LIKE ?)";
                $search = "%{$filters['search']}%";
                $params[] = $search;
                $params[] = $search;
            }

            $params[] = $limit;

            $sql = "SELECT * FROM ims_activity_log WHERE " . implode(' AND ', $where) . " ORDER BY created_at DESC LIMIT ?";
            $stmt = self::$db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("ActivityLogger searchActivity error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Enable/disable logging
     */
    public static function setEnabled($enabled) {
        self::$enabled = $enabled;
    }

    /**
     * Check if logging is enabled
     */
    public static function isEnabled() {
        return self::$enabled;
    }

    /**
     * Get client IP address
     */
    private static function getClientIP() {
        $ipKeys = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 'REMOTE_ADDR'];

        foreach ($ipKeys as $key) {
            if (array_key_exists($key, $_SERVER) === true) {
                foreach (explode(',', $_SERVER[$key]) as $ip) {
                    $ip = trim($ip);

                    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
                        return $ip;
                    }
                }
            }
        }

        return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    }

    /**
     * Cleanup old activity logs (for maintenance)
     */
    public static function cleanup($retention_days = 1825) { // 5 years default
        if (!self::$db) {
            return false;
        }

        try {
            $stmt = self::$db->prepare("
                DELETE FROM ims_activity_log
                WHERE created_at < DATE_SUB(NOW(), INTERVAL ? DAY)
            ");
            return $stmt->execute([$retention_days]);
        } catch (Exception $e) {
            error_log("ActivityLogger cleanup error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get activity statistics for dashboard
     */
    public static function getDashboardStats() {
        if (!self::$db) {
            return [];
        }

        try {
            $stats = [];

            // Today's activity count
            $stmt = self::$db->prepare("
                SELECT COUNT(*) FROM ims_activity_log
                WHERE DATE(created_at) = CURDATE()
            ");
            $stmt->execute();
            $stats['today_count'] = $stmt->fetchColumn();

            // This week's activity count
            $stmt = self::$db->prepare("
                SELECT COUNT(*) FROM ims_activity_log
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
            ");
            $stmt->execute();
            $stats['week_count'] = $stmt->fetchColumn();

            // Most active users today
            $stmt = self::$db->prepare("
                SELECT user_display_name, COUNT(*) as activity_count
                FROM ims_activity_log
                WHERE DATE(created_at) = CURDATE() AND user_id IS NOT NULL
                GROUP BY user_id, user_display_name
                ORDER BY activity_count DESC
                LIMIT 5
            ");
            $stmt->execute();
            $stats['active_users'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $stats;
        } catch (Exception $e) {
            error_log("ActivityLogger getDashboardStats error: " . $e->getMessage());
            return [];
        }
    }
}
?>