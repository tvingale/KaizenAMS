<?php
/**
 * AMS Access Control System
 * Hybrid RBAC + Permission Model
 *
 * Role Types:
 * - Automatic: Employee (exists in employees table), Manager (has direct reports)
 * - Assigned: Admin, HR, Reviewer (manually assigned via user_roles table)
 *
 * Permission Checks: Code checks permissions (canSetGoals()) NOT roles
 * Permission Overrides: user_permissions table allows grant/revoke for exceptions
 */

class AccessControl {
    private $db;
    private $employeeId;
    private $kaizen_username;
    private $roles = [];
    private $permissions = [];
    private $employeeInfo = null;
    private $cacheLoaded = false;

    private const CACHE_DURATION = 300; // 5 minutes

    /**
     * Constructor - Initialize with employee ID
     */
    public function __construct($db, $employeeId) {
        $this->db = $db;
        $this->employeeId = $employeeId;

        // Try to load from cache first
        if ($this->loadFromCache()) {
            $this->cacheLoaded = true;
            return;
        }

        // Load fresh data
        $this->loadEmployeeInfo();
        $this->loadRoles();
        $this->loadPermissionsFromRoles();
        $this->applyPermissionOverrides();
        $this->saveToCache();
    }

    /**
     * Factory method - Require authentication and return AccessControl instance
     */
    public static function requireAccess() {
        if (!isset($_SESSION['kaizen_user'])) {
            header('Location: /login.php');
            exit;
        }

        global $db;
        $employeeId = self::getEmployeeIdFromUsername($_SESSION['kaizen_user']['username']);

        if (!$employeeId) {
            header('Location: /login.php?error=employee_not_found');
            exit;
        }

        return new self($db, $employeeId);
    }

    /**
     * Get employee ID from KaizenAuth username
     */
    private static function getEmployeeIdFromUsername($username) {
        global $db;

        try {
            $stmt = $db->prepare("
                SELECT employee_id
                FROM employees
                WHERE kaizen_auth_username = ?
                AND status = 'active'
                AND is_deleted = 0
            ");
            $stmt->execute([$username]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            return $result ? $result['employee_id'] : null;

        } catch (Exception $e) {
            error_log("AccessControl: Failed to get employee ID: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Load employee information
     */
    private function loadEmployeeInfo() {
        try {
            $stmt = $this->db->prepare("
                SELECT e.*, d.department_name,
                       CONCAT(e.first_name, ' ', e.last_name) as full_name,
                       (SELECT COUNT(*) FROM employees WHERE manager_id = e.employee_id AND status = 'active' AND is_deleted = 0) as direct_reports_count
                FROM employees e
                LEFT JOIN departments d ON e.department_id = d.department_id
                WHERE e.employee_id = ? AND e.status = 'active' AND e.is_deleted = 0
            ");
            $stmt->execute([$this->employeeId]);
            $this->employeeInfo = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$this->employeeInfo) {
                throw new Exception("Employee not found or inactive");
            }

        } catch (Exception $e) {
            error_log("AccessControl: Failed to load employee info: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Load user roles (automatic + assigned)
     */
    private function loadRoles() {
        // 1. Employee role (automatic - user exists in employees table)
        $this->roles[] = 'employee';

        // 2. Manager role (automatic - has direct reports)
        if ($this->employeeInfo && $this->employeeInfo['direct_reports_count'] > 0) {
            $this->roles[] = 'manager';
        }

        // 3. Assigned roles (Admin, HR, Reviewer from user_roles table)
        try {
            $stmt = $this->db->prepare("
                SELECT r.role_key
                FROM user_roles ur
                JOIN roles r ON ur.role_id = r.role_id
                WHERE ur.user_id = ?
                AND r.is_active = 1
                AND r.role_type = 'assigned'
            ");
            $stmt->execute([$this->employeeId]);

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $this->roles[] = $row['role_key'];
            }

        } catch (Exception $e) {
            error_log("AccessControl: Failed to load assigned roles: " . $e->getMessage());
        }
    }

    /**
     * Load permissions based on roles
     */
    private function loadPermissionsFromRoles() {
        try {
            // Get role IDs for user's roles
            $placeholders = str_repeat('?,', count($this->roles) - 1) . '?';

            $stmt = $this->db->prepare("
                SELECT DISTINCT p.permission_key
                FROM roles r
                JOIN role_permissions rp ON r.role_id = rp.role_id
                JOIN permissions p ON rp.permission_id = p.permission_id
                WHERE r.role_key IN ($placeholders)
                AND r.is_active = 1
                AND p.is_active = 1
            ");
            $stmt->execute($this->roles);

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $this->permissions[] = $row['permission_key'];
            }

        } catch (Exception $e) {
            error_log("AccessControl: Failed to load permissions from roles: " . $e->getMessage());
        }
    }

    /**
     * Apply permission overrides (grants and revokes from user_permissions table)
     */
    private function applyPermissionOverrides() {
        try {
            $stmt = $this->db->prepare("
                SELECT p.permission_key, up.permission_type, up.expires_at
                FROM user_permissions up
                JOIN permissions p ON up.permission_id = p.permission_id
                WHERE up.user_id = ?
                AND (up.expires_at IS NULL OR up.expires_at > NOW())
            ");
            $stmt->execute([$this->employeeId]);

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                if ($row['permission_type'] === 'grant') {
                    // Add permission if not already present
                    if (!in_array($row['permission_key'], $this->permissions)) {
                        $this->permissions[] = $row['permission_key'];
                    }
                } elseif ($row['permission_type'] === 'revoke') {
                    // Remove permission if present
                    $this->permissions = array_diff($this->permissions, [$row['permission_key']]);
                }
            }

        } catch (Exception $e) {
            error_log("AccessControl: Failed to apply permission overrides: " . $e->getMessage());
        }
    }

    /**
     * Load permissions from session cache
     */
    private function loadFromCache() {
        if (!isset($_SESSION['ams_permissions_cache'])) {
            return false;
        }

        $cache = $_SESSION['ams_permissions_cache'];

        // Check if cache is for current user and not expired
        if ($cache['employee_id'] !== $this->employeeId) {
            return false;
        }

        if ($cache['timestamp'] + self::CACHE_DURATION < time()) {
            return false;
        }

        // Load from cache
        $this->roles = $cache['roles'];
        $this->permissions = $cache['permissions'];
        $this->employeeInfo = $cache['employee_info'];

        return true;
    }

    /**
     * Save permissions to session cache
     */
    private function saveToCache() {
        $_SESSION['ams_permissions_cache'] = [
            'employee_id' => $this->employeeId,
            'roles' => $this->roles,
            'permissions' => $this->permissions,
            'employee_info' => $this->employeeInfo,
            'timestamp' => time()
        ];
    }

    /**
     * Core permission check method
     */
    public function hasPermission($permissionKey) {
        return in_array($permissionKey, $this->permissions);
    }

    /**
     * Check if user has specific role
     */
    public function hasRole($roleKey) {
        return in_array($roleKey, $this->roles);
    }

    // ========================================
    // PATTERN C PERMISSION METHODS
    // ========================================

    // --- Appraisal Cycle Management ---

    public function canManageCycles() {
        return $this->hasPermission('cycles.manage');
    }

    public function canViewCycles() {
        return $this->hasPermission('cycles.view');
    }

    public function canCloseCycles() {
        return $this->hasPermission('cycles.close');
    }

    // --- Goal Management ---

    public function canSetGoals() {
        return $this->hasPermission('goals.set');
    }

    public function canEditGoals() {
        return $this->hasPermission('goals.edit');
    }

    public function canViewGoals() {
        return $this->hasPermission('goals.view_own');
    }

    public function canImportGoals() {
        return $this->hasPermission('goals.import');
    }

    // --- Self-Assessment ---

    public function canSubmitSelfAssessment() {
        return $this->hasPermission('appraisal.self_assess');
    }

    public function canViewOwnAppraisal() {
        return $this->hasPermission('appraisal.view_own');
    }

    // --- Manager Rating ---

    public function canRateEmployee() {
        return $this->hasPermission('appraisal.rate');
    }

    public function canSubmitAppraisal() {
        return $this->hasPermission('appraisal.submit');
    }

    public function canShareAppraisal() {
        return $this->hasPermission('appraisal.share');
    }

    // --- 360 Feedback ---

    public function canRequest360Feedback() {
        return $this->hasPermission('feedback.request_360');
    }

    public function canProvide360Feedback() {
        return $this->hasPermission('feedback.provide_360');
    }

    public function canView360Feedback() {
        return $this->hasPermission('feedback.view_360');
    }

    // --- Reviewer Functions ---

    public function canReviewAppraisal() {
        return $this->hasPermission('appraisal.review');
    }

    public function canApproveAppraisal() {
        return $this->hasPermission('appraisal.approve');
    }

    public function canRejectAppraisal() {
        return $this->hasPermission('appraisal.reject');
    }

    // --- Employee Acknowledgment ---

    public function canAcknowledgeAppraisal() {
        return $this->hasPermission('appraisal.acknowledge');
    }

    // --- Team Management ---

    public function canManageTeam() {
        return $this->hasPermission('team.view');
    }

    public function canViewTeamAppraisals() {
        return $this->hasPermission('team.view_appraisals');
    }

    // --- Document Management ---

    public function canUploadDocuments() {
        return $this->hasPermission('documents.upload');
    }

    public function canViewDocuments() {
        return $this->hasPermission('documents.view');
    }

    public function canDeleteDocuments() {
        return $this->hasPermission('documents.delete');
    }

    // --- Reports & Analytics ---

    public function canViewOwnReport() {
        return $this->hasPermission('reports.view_own');
    }

    public function canViewTeamReports() {
        return $this->hasPermission('reports.view_team');
    }

    public function canViewDepartmentReports() {
        return $this->hasPermission('reports.view_department');
    }

    public function canViewOrgReports() {
        return $this->hasPermission('reports.view_org');
    }

    // --- Administration ---

    public function canAccessAdmin() {
        return $this->hasPermission('admin.access');
    }

    public function canManageEmployees() {
        return $this->hasPermission('employees.manage');
    }

    public function canManageDepartments() {
        return $this->hasPermission('departments.manage');
    }

    public function canManageCompetencies() {
        return $this->hasPermission('competencies.manage');
    }

    public function canManageRoles() {
        return $this->hasPermission('roles.manage');
    }

    public function canManagePermissions() {
        return $this->hasPermission('permissions.manage');
    }

    // --- Import/Export ---

    public function canExportData() {
        return $this->hasPermission('data.export');
    }

    public function canImportData() {
        return $this->hasPermission('data.import');
    }

    public function canImportEmployees() {
        return $this->hasPermission('employees.import');
    }

    public function canImportCompetencies() {
        return $this->hasPermission('competencies.import');
    }

    // --- Audit Trail ---

    public function canViewAuditTrail() {
        return $this->hasPermission('audit.view');
    }

    // --- Notifications ---

    public function canManageNotifications() {
        return $this->hasPermission('notifications.manage');
    }

    // ========================================
    // UTILITY METHODS
    // ========================================

    /**
     * Check if user is manager of specific employee
     */
    public function isManagerOf($employeeId) {
        try {
            $stmt = $this->db->prepare("
                SELECT COUNT(*) as is_manager
                FROM employees
                WHERE employee_id = ? AND manager_id = ?
            ");
            $stmt->execute([$employeeId, $this->employeeId]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            return $result['is_manager'] > 0;

        } catch (Exception $e) {
            error_log("AccessControl: Failed to check manager relationship: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Check if user is in same department as employee
     */
    public function isSameDepartment($employeeId) {
        try {
            $stmt = $this->db->prepare("
                SELECT COUNT(*) as same_dept
                FROM employees e1
                JOIN employees e2 ON e1.department_id = e2.department_id
                WHERE e1.employee_id = ? AND e2.employee_id = ?
            ");
            $stmt->execute([$this->employeeId, $employeeId]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            return $result['same_dept'] > 0;

        } catch (Exception $e) {
            error_log("AccessControl: Failed to check department relationship: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get employee information
     */
    public function getEmployeeInfo() {
        return $this->employeeInfo;
    }

    /**
     * Get employee ID
     */
    public function getEmployeeId() {
        return $this->employeeId;
    }

    /**
     * Get user's roles
     */
    public function getRoles() {
        return $this->roles;
    }

    /**
     * Get user's permissions
     */
    public function getPermissions() {
        return $this->permissions;
    }

    /**
     * Debug method - Get permission summary
     */
    public function getPermissionSummary() {
        return [
            'employee_id' => $this->employeeId,
            'employee_name' => $this->employeeInfo['full_name'] ?? 'Unknown',
            'roles' => $this->roles,
            'permission_count' => count($this->permissions),
            'permissions' => $this->permissions,
            'is_cached' => $this->cacheLoaded
        ];
    }

    /**
     * Clear permission cache
     */
    public static function clearCache() {
        if (isset($_SESSION['ams_permissions_cache'])) {
            unset($_SESSION['ams_permissions_cache']);
        }
    }

    /**
     * Grant permission override to user
     * (Admin only)
     */
    public function grantPermissionOverride($userId, $permissionKey, $reason, $expiresAt = null) {
        if (!$this->canManagePermissions()) {
            throw new Exception('Insufficient permissions to grant permission overrides');
        }

        try {
            // Get permission ID
            $stmt = $this->db->prepare("
                SELECT permission_id FROM permissions WHERE permission_key = ?
            ");
            $stmt->execute([$permissionKey]);
            $permission = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$permission) {
                throw new Exception("Permission not found: $permissionKey");
            }

            // Insert or update permission override
            $stmt = $this->db->prepare("
                INSERT INTO user_permissions
                (user_id, permission_id, permission_type, granted_by, granted_at, reason, expires_at)
                VALUES (?, ?, 'grant', ?, NOW(), ?, ?)
                ON DUPLICATE KEY UPDATE
                    permission_type = 'grant',
                    granted_by = VALUES(granted_by),
                    granted_at = NOW(),
                    reason = VALUES(reason),
                    expires_at = VALUES(expires_at)
            ");

            return $stmt->execute([
                $userId,
                $permission['permission_id'],
                $this->employeeId,
                $reason,
                $expiresAt
            ]);

        } catch (Exception $e) {
            error_log("AccessControl: Failed to grant permission override: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Revoke permission override from user
     * (Admin only)
     */
    public function revokePermissionOverride($userId, $permissionKey, $reason) {
        if (!$this->canManagePermissions()) {
            throw new Exception('Insufficient permissions to revoke permission overrides');
        }

        try {
            // Get permission ID
            $stmt = $this->db->prepare("
                SELECT permission_id FROM permissions WHERE permission_key = ?
            ");
            $stmt->execute([$permissionKey]);
            $permission = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$permission) {
                throw new Exception("Permission not found: $permissionKey");
            }

            // Insert or update permission override
            $stmt = $this->db->prepare("
                INSERT INTO user_permissions
                (user_id, permission_id, permission_type, granted_by, granted_at, reason)
                VALUES (?, ?, 'revoke', ?, NOW(), ?)
                ON DUPLICATE KEY UPDATE
                    permission_type = 'revoke',
                    granted_by = VALUES(granted_by),
                    granted_at = NOW(),
                    reason = VALUES(reason)
            ");

            return $stmt->execute([
                $userId,
                $permission['permission_id'],
                $this->employeeId,
                $reason
            ]);

        } catch (Exception $e) {
            error_log("AccessControl: Failed to revoke permission override: " . $e->getMessage());
            throw $e;
        }
    }
}
