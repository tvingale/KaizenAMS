# AMS Permission Model Architecture

**Version:** 1.0
**Last Updated:** November 8, 2025
**Status:** Design Document - For Approval

---

## Executive Summary

The AMS uses a **Hybrid RBAC (Role-Based Access Control) + Permission Model** that combines:
- **Automatic role derivation** (Employee, Manager) based on organizational data
- **Assigned roles** (Admin, HR, Reviewer) managed by administrators
- **Permission-based access control** where roles grant default permissions
- **Fine-grained permission overrides** for exceptional cases

This provides the **flexibility of permission-based** access control with the **simplicity of role-based** management.

---

## Permission-Based vs Role-Based: The Decision

### ❌ Pure Role-Based Model (RBAC)

**How it works:**
- Users assigned roles (Employee, Manager, Admin)
- Code checks: `if ($user->hasRole('manager'))`
- All access based on role membership

**Pros:**
- Simple to understand
- Easy to assign ("Make John a manager")
- Less database overhead

**Cons:**
- ❌ Inflexible - Can't grant one-off permissions
- ❌ Role explosion - Need "Senior Manager", "Junior Admin", etc.
- ❌ Hard to handle exceptions - "Give Sarah cycle management but she's not admin"
- ❌ Doesn't fit AMS - Roles are derived from org structure, not assigned

**Verdict:** ❌ **Not suitable for AMS**

---

### ❌ Pure Permission-Based Model

**How it works:**
- Users assigned individual permissions
- Code checks: `if ($user->hasPermission('goals.set'))`
- No concept of roles

**Pros:**
- Maximum flexibility
- Precise control

**Cons:**
- ❌ Extremely complex to manage - Must assign 50+ permissions per user
- ❌ Inconsistent - Two managers might have different permissions by mistake
- ❌ No grouping - Hard to say "This person is a manager"
- ❌ Difficult onboarding - New manager needs 20+ permissions assigned manually

**Verdict:** ❌ **Too complex for AMS**

---

### ✅ Hybrid Model (RBAC + Permissions) - RECOMMENDED

**How it works:**
1. Users have **roles** (automatic or assigned)
2. Each role grants a **default set of permissions**
3. Individual permissions can be **granted or revoked** as exceptions
4. Code checks **permissions**, not roles: `$accessControl->canSetGoals()`
5. Pattern C methods abstract permission checks

**Pros:**
- ✅ Simple management - "Make John a manager" grants all manager permissions
- ✅ Flexible - Can grant/revoke individual permissions for exceptions
- ✅ Consistent - All managers have same base permissions
- ✅ Fits AMS structure - Employee/Manager roles derived automatically
- ✅ Auditable - Clear trail of who has what and why
- ✅ Scalable - Easy to add new permissions without creating new roles

**Cons:**
- More complex database structure
- Requires caching for performance

**Verdict:** ✅ **Perfect fit for AMS**

---

## AMS Role Types

### 1. Automatic Roles (Derived from Data)

These roles are **automatically determined** by the system based on organizational data.

#### **Employee Role**
- **Condition:** User exists in `employees` table
- **Assigned:** Automatically when added as employee
- **Removed:** When employee is marked inactive/deleted
- **Cannot be manually assigned/removed**

#### **Manager Role**
- **Condition:** `SELECT COUNT(*) FROM employees WHERE manager_id = ? AND is_deleted = 0` > 0
- **Assigned:** Automatically when first direct report is assigned
- **Removed:** Automatically when last direct report is reassigned/removed
- **Cannot be manually assigned/removed**
- **Dynamic:** Changes as org structure changes

**Example:**
```
John Smith (employee_id: 101)
├── Sarah Johnson (employee_id: 205, manager_id: 101)
└── Mike Davis (employee_id: 312, manager_id: 101)

Result: John automatically has Manager role (has 2 reports)
```

---

### 2. Assigned Roles (Manually Managed)

These roles are **explicitly assigned** by administrators.

#### **Admin Role**
- **Purpose:** Full system administration
- **Assigned by:** Super Admin or existing Admin
- **Typical users:** IT team, System administrators
- **Permissions:** All admin functions (cycles, competencies, departments, etc.)

#### **HR Role**
- **Purpose:** HR-specific functions
- **Assigned by:** Admin or HR Manager
- **Typical users:** HR team members
- **Permissions:** Employee management, reports, cycle management
- **Note:** Often combined with Admin role for HR managers

#### **Reviewer Role**
- **Purpose:** Appraisal review and approval
- **Assigned by:** Admin or HR
- **Typical users:** Senior managers, department heads, CHRO
- **Permissions:** Review appraisals, approve/reject, view reports
- **Special:** Can be assigned to specific employees as designated reviewers

**Assignment Interface:**
```
Admin → Employees → Edit Employee → Roles Tab
☑ Admin
☑ HR
☑ Reviewer
```

---

## Database Structure

### Core Tables

```sql
-- 1. Predefined System Roles
CREATE TABLE roles (
    role_id INT AUTO_INCREMENT PRIMARY KEY,
    role_key VARCHAR(50) UNIQUE NOT NULL, -- 'employee', 'manager', 'admin', 'hr', 'reviewer'
    role_name VARCHAR(100) NOT NULL,
    role_type ENUM('automatic', 'assigned') NOT NULL,
    description TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed data
INSERT INTO roles (role_key, role_name, role_type, description) VALUES
('employee', 'Employee', 'automatic', 'All employees - automatically assigned'),
('manager', 'Manager', 'automatic', 'Employees with direct reports - automatically assigned'),
('admin', 'Administrator', 'assigned', 'System administrators with full access'),
('hr', 'HR', 'assigned', 'HR team members'),
('reviewer', 'Reviewer', 'assigned', 'Designated appraisal reviewers');
```

```sql
-- 2. All Available Permissions
CREATE TABLE permissions (
    permission_id INT AUTO_INCREMENT PRIMARY KEY,
    permission_key VARCHAR(100) UNIQUE NOT NULL, -- 'goals.set', 'appraisal.view_own'
    permission_name VARCHAR(255) NOT NULL,
    module VARCHAR(50), -- 'appraisals', 'admin', 'reports'
    description TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Example permissions
INSERT INTO permissions (permission_key, permission_name, module, description) VALUES
-- Employee permissions
('appraisal.view_own', 'View Own Appraisal', 'appraisals', 'View own appraisal details'),
('appraisal.self_assess', 'Submit Self-Assessment', 'appraisals', 'Complete self-assessment'),
('goals.view_own', 'View Own Goals', 'appraisals', 'View own goals'),
('documents.upload', 'Upload Documents', 'appraisals', 'Upload supporting documents'),
('appraisal.acknowledge', 'Acknowledge Appraisal', 'appraisals', 'Acknowledge completed appraisal'),

-- Manager permissions
('team.view', 'View Team', 'appraisals', 'View team members and their appraisals'),
('goals.set', 'Set Goals', 'appraisals', 'Set goals for team members'),
('competencies.select', 'Select Competencies', 'appraisals', 'Select competencies for employees'),
('appraisal.rate', 'Rate Employee', 'appraisals', 'Rate employee performance'),
('feedback.request_360', 'Request 360 Feedback', 'appraisals', 'Request peer feedback'),
('appraisal.share', 'Share Appraisal', 'appraisals', 'Share completed appraisal with employee'),

-- Admin permissions
('admin.access', 'Access Admin Panel', 'admin', 'Access administration section'),
('cycles.manage', 'Manage Cycles', 'admin', 'Create/edit appraisal cycles'),
('cycles.close', 'Close Cycles', 'admin', 'Close appraisal cycles'),
('employees.manage', 'Manage Employees', 'admin', 'Add/edit employees'),
('departments.manage', 'Manage Departments', 'admin', 'Manage department structure'),
('competencies.manage', 'Manage Competencies', 'admin', 'Manage competency library'),
('data.import', 'Import Data', 'admin', 'Bulk import data'),
('data.export', 'Export Data', 'admin', 'Export system data'),

-- Reviewer permissions
('appraisal.review', 'Review Appraisals', 'reviews', 'Review and approve appraisals'),
('appraisal.approve', 'Approve Appraisals', 'reviews', 'Approve appraisals'),
('appraisal.reject', 'Reject Appraisals', 'reviews', 'Reject appraisals (request revision)'),

-- Report permissions
('reports.view_own', 'View Own Performance', 'reports', 'View own performance history'),
('reports.view_team', 'View Team Reports', 'reports', 'View team performance reports'),
('reports.view_department', 'View Department Reports', 'reports', 'View department analytics'),
('reports.view_organization', 'View Organization Reports', 'reports', 'View org-wide analytics');
```

```sql
-- 3. Default Permissions for Each Role
CREATE TABLE role_permissions (
    role_id INT,
    permission_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (role_id, permission_id),
    FOREIGN KEY (role_id) REFERENCES roles(role_id) ON DELETE CASCADE,
    FOREIGN KEY (permission_id) REFERENCES permissions(permission_id) ON DELETE CASCADE
);

-- Example: Employee role permissions
INSERT INTO role_permissions (role_id, permission_id)
SELECT r.role_id, p.permission_id
FROM roles r, permissions p
WHERE r.role_key = 'employee'
AND p.permission_key IN (
    'appraisal.view_own',
    'appraisal.self_assess',
    'goals.view_own',
    'documents.upload',
    'appraisal.acknowledge',
    'feedback.provide_360',
    'reports.view_own'
);

-- Example: Manager role permissions (includes all employee permissions + manager-specific)
INSERT INTO role_permissions (role_id, permission_id)
SELECT r.role_id, p.permission_id
FROM roles r, permissions p
WHERE r.role_key = 'manager'
AND p.permission_key IN (
    -- Employee permissions
    'appraisal.view_own',
    'appraisal.self_assess',
    'goals.view_own',
    'documents.upload',
    'appraisal.acknowledge',
    'feedback.provide_360',
    'reports.view_own',
    -- Manager-specific permissions
    'team.view',
    'goals.set',
    'competencies.select',
    'appraisal.rate',
    'feedback.request_360',
    'appraisal.share',
    'reports.view_team',
    'reports.view_department'
);

-- Example: Admin role permissions
INSERT INTO role_permissions (role_id, permission_id)
SELECT r.role_id, p.permission_id
FROM roles r, permissions p
WHERE r.role_key = 'admin'
AND p.permission_key IN (
    'admin.access',
    'cycles.manage',
    'cycles.close',
    'employees.manage',
    'departments.manage',
    'competencies.manage',
    'data.import',
    'data.export',
    'reports.view_organization'
);

-- Example: Reviewer role permissions
INSERT INTO role_permissions (role_id, permission_id)
SELECT r.role_id, p.permission_id
FROM roles r, permissions p
WHERE r.role_key = 'reviewer'
AND p.permission_key IN (
    'appraisal.review',
    'appraisal.approve',
    'appraisal.reject',
    'reports.view_department',
    'reports.view_organization'
);
```

```sql
-- 4. User Role Assignments (for assigned roles only)
CREATE TABLE user_roles (
    user_id INT,
    role_id INT,
    assigned_by INT, -- employee_id of assigner
    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    notes TEXT,
    PRIMARY KEY (user_id, role_id),
    FOREIGN KEY (user_id) REFERENCES employees(employee_id) ON DELETE CASCADE,
    FOREIGN KEY (role_id) REFERENCES roles(role_id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_by) REFERENCES employees(employee_id)
);

-- Example: Assign Admin role to employee 101
INSERT INTO user_roles (user_id, role_id, assigned_by, notes)
SELECT 101, r.role_id, 1, 'IT Administrator'
FROM roles r
WHERE r.role_key = 'admin';
```

```sql
-- 5. User-Specific Permission Overrides (rare exceptions)
CREATE TABLE user_permissions (
    user_permission_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    permission_id INT,
    permission_type ENUM('grant', 'revoke') NOT NULL,
    granted_by INT,
    granted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reason TEXT,
    expires_at TIMESTAMP NULL, -- Optional expiration
    UNIQUE KEY (user_id, permission_id),
    FOREIGN KEY (user_id) REFERENCES employees(employee_id) ON DELETE CASCADE,
    FOREIGN KEY (permission_id) REFERENCES permissions(permission_id) ON DELETE CASCADE,
    FOREIGN KEY (granted_by) REFERENCES employees(employee_id)
);

-- Example: Grant cycle management to employee 205 (exception - not admin but can manage cycles)
INSERT INTO user_permissions (user_id, permission_id, permission_type, granted_by, reason)
SELECT 205, p.permission_id, 'grant', 1, 'Temporary HR support during leave'
FROM permissions p
WHERE p.permission_key = 'cycles.manage';

-- Example: Revoke self-assessment permission for employee 312 (disciplinary action)
INSERT INTO user_permissions (user_id, permission_id, permission_type, granted_by, reason)
SELECT 312, p.permission_id, 'revoke', 1, 'Performance improvement plan - appraisal suspended'
FROM permissions p
WHERE p.permission_key = 'appraisal.self_assess';
```

---

## How the System Works

### Step 1: User Login

```php
// User logs in via KaizenSSO
$sso = new KaizenSSO();
$user = $sso->validateSession();

// Get employee_id from username
$employeeId = getEmployeeIdFromUsername($user['username']);
```

---

### Step 2: Load AccessControl

```php
// Initialize access control for this user
$accessControl = new AccessControl($employeeId);

// AccessControl constructor automatically:
// 1. Determines roles (automatic + assigned)
// 2. Loads permissions from roles
// 3. Applies permission overrides
// 4. Caches the result
```

---

### Step 3: AccessControl Initialization

```php
class AccessControl {
    private $employeeId;
    private $roles = [];
    private $permissions = [];

    public function __construct($employeeId) {
        $this->employeeId = $employeeId;

        // Step 1: Determine roles
        $this->loadRoles();

        // Step 2: Load permissions from roles
        $this->loadPermissionsFromRoles();

        // Step 3: Apply user-specific overrides
        $this->applyPermissionOverrides();
    }

    private function loadRoles() {
        global $conn;

        // 1. Employee role (automatic)
        $stmt = $conn->prepare("
            SELECT employee_id
            FROM employees
            WHERE employee_id = ? AND is_deleted = 0
        ");
        $stmt->bind_param("i", $this->employeeId);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $this->roles[] = 'employee';
        }

        // 2. Manager role (automatic - has direct reports)
        $stmt = $conn->prepare("
            SELECT COUNT(*) as report_count
            FROM employees
            WHERE manager_id = ? AND is_deleted = 0
        ");
        $stmt->bind_param("i", $this->employeeId);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        if ($result['report_count'] > 0) {
            $this->roles[] = 'manager';
        }

        // 3. Assigned roles (admin, hr, reviewer)
        $stmt = $conn->prepare("
            SELECT r.role_key
            FROM user_roles ur
            JOIN roles r ON ur.role_id = r.role_id
            WHERE ur.user_id = ? AND r.is_active = 1
        ");
        $stmt->bind_param("i", $this->employeeId);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $this->roles[] = $row['role_key'];
        }

        $this->roles = array_unique($this->roles);
    }

    private function loadPermissionsFromRoles() {
        global $conn;

        if (empty($this->roles)) {
            return;
        }

        $placeholders = str_repeat('?,', count($this->roles) - 1) . '?';

        $stmt = $conn->prepare("
            SELECT DISTINCT p.permission_key
            FROM permissions p
            JOIN role_permissions rp ON p.permission_id = rp.permission_id
            JOIN roles r ON rp.role_id = r.role_id
            WHERE r.role_key IN ($placeholders)
            AND p.is_active = 1
        ");

        $types = str_repeat('s', count($this->roles));
        $stmt->bind_param($types, ...$this->roles);
        $stmt->execute();

        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $this->permissions[] = $row['permission_key'];
        }
    }

    private function applyPermissionOverrides() {
        global $conn;

        // Get user-specific grants and revokes
        $stmt = $conn->prepare("
            SELECT p.permission_key, up.permission_type
            FROM user_permissions up
            JOIN permissions p ON up.permission_id = p.permission_id
            WHERE up.user_id = ?
            AND (up.expires_at IS NULL OR up.expires_at > NOW())
        ");
        $stmt->bind_param("i", $this->employeeId);
        $stmt->execute();

        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            if ($row['permission_type'] === 'grant') {
                // Add permission
                $this->permissions[] = $row['permission_key'];
            } else {
                // Remove permission
                $this->permissions = array_diff($this->permissions, [$row['permission_key']]);
            }
        }

        $this->permissions = array_unique($this->permissions);
    }

    // Core permission check method
    public function hasPermission($permissionKey) {
        return in_array($permissionKey, $this->permissions);
    }

    // Utility methods
    public function hasRole($roleKey) {
        return in_array($roleKey, $this->roles);
    }

    public function getRoles() {
        return $this->roles;
    }

    public function getPermissions() {
        return $this->permissions;
    }
}
```

---

### Step 4: Pattern C Permission Methods

```php
/**
 * Pattern C: Semantic permission check methods
 *
 * These methods provide readable, self-documenting permission checks
 * All methods check PERMISSIONS, not roles
 */

// Employee permissions
public function canViewMyAppraisal() {
    return $this->hasPermission('appraisal.view_own');
}

public function canSubmitSelfAssessment() {
    return $this->hasPermission('appraisal.self_assess');
}

public function canViewMyGoals() {
    return $this->hasPermission('goals.view_own');
}

public function canUploadDocuments() {
    return $this->hasPermission('documents.upload');
}

public function canAcknowledgeAppraisal() {
    return $this->hasPermission('appraisal.acknowledge');
}

// Manager permissions
public function canManageTeam() {
    return $this->hasPermission('team.view');
}

public function canSetGoals() {
    return $this->hasPermission('goals.set');
}

public function canSelectCompetencies() {
    return $this->hasPermission('competencies.select');
}

public function canRateEmployee() {
    return $this->hasPermission('appraisal.rate');
}

public function canRequest360Feedback() {
    return $this->hasPermission('feedback.request_360');
}

public function canShareAppraisal() {
    return $this->hasPermission('appraisal.share');
}

// Admin permissions
public function canAccessAdmin() {
    return $this->hasPermission('admin.access');
}

public function canManageCycles() {
    return $this->hasPermission('cycles.manage');
}

public function canCloseCycles() {
    return $this->hasPermission('cycles.close');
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

public function canImportData() {
    return $this->hasPermission('data.import');
}

public function canExportData() {
    return $this->hasPermission('data.export');
}

// Reviewer permissions
public function canReviewAppraisals() {
    return $this->hasPermission('appraisal.review');
}

public function canApproveAppraisal() {
    return $this->hasPermission('appraisal.approve');
}

public function canRejectAppraisal() {
    return $this->hasPermission('appraisal.reject');
}

// Report permissions
public function canViewMyPerformance() {
    return $this->hasPermission('reports.view_own');
}

public function canViewTeamReports() {
    return $this->hasPermission('reports.view_team');
}

public function canViewDepartmentReports() {
    return $this->hasPermission('reports.view_department');
}

public function canViewOrgReports() {
    return $this->hasPermission('reports.view_organization');
}

// Compound checks (multiple permissions)
public function canViewReports() {
    return $this->hasPermission('reports.view_own')
        || $this->hasPermission('reports.view_team')
        || $this->hasPermission('reports.view_department')
        || $this->hasPermission('reports.view_organization');
}
```

---

### Step 5: Usage in Controllers

```php
<?php
// appraisals/set_goals.php

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/KaizenSSO.php';
require_once __DIR__ . '/../includes/AccessControl.php';

// 1. Authentication
$sso = new KaizenSSO();
$user = $sso->validateSession();

// 2. Authorization (Pattern C)
$accessControl = AccessControl::requireAccess();

// 3. Permission check BEFORE any operation
if (!$accessControl->canSetGoals()) {
    header('Location: ../dashboard.php?error=access_denied');
    exit;
}

// 4. Proceed with page logic...
// User has 'goals.set' permission (likely from Manager role)
```

---

## Role Assignment Workflows

### Scenario 1: New Employee Joins

```
1. HR adds employee to employees table
   → Employee role: AUTOMATICALLY granted

2. If employee has direct reports:
   → Manager role: AUTOMATICALLY granted

3. If employee is HR team member:
   → Admin assigns "HR" role via Admin → Employees → Edit → Roles
   → HR permissions: GRANTED

4. If employee is designated reviewer:
   → Admin assigns "Reviewer" role
   → Reviewer permissions: GRANTED
```

---

### Scenario 2: Promotion to Manager

```
1. HR assigns first direct report to employee
   UPDATE employees SET manager_id = 205 WHERE employee_id = 312

2. Next time employee 205 logs in:
   → AccessControl detects: COUNT(reports) > 0
   → Manager role: AUTOMATICALLY granted
   → Manager permissions: AUTOMATICALLY available

3. Sidebar automatically shows "Team Appraisals" menu
```

---

### Scenario 3: Manager Becomes Admin

```
1. Admin logs into Admin Panel → Employees → Edit Employee (205)

2. Clicks "Roles" tab, sees:
   ☑ Employee (automatic - cannot uncheck)
   ☑ Manager (automatic - cannot uncheck)
   ☐ Admin (assigned - can check/uncheck)
   ☐ HR (assigned - can check/uncheck)
   ☐ Reviewer (assigned - can check/uncheck)

3. Admin checks "Admin" and clicks Save

4. System creates record:
   INSERT INTO user_roles (user_id, role_id, assigned_by)
   VALUES (205, 3, 1);

5. Next login:
   → Employee 205 has roles: employee, manager, admin
   → Permissions: All employee + manager + admin permissions
   → Sidebar shows: My Appraisal + Team Appraisals + Administration
```

---

### Scenario 4: Temporary Permission Grant

```
Use case: Employee 312 needs to manage cycles while HR is on leave

1. Admin → Employees → Edit Employee (312) → Permissions tab

2. Click "Grant Individual Permission"
   Permission: Cycle Management (cycles.manage)
   Reason: HR backup during Sarah's leave
   Expires: 2025-12-31

3. System creates override:
   INSERT INTO user_permissions
   (user_id, permission_id, permission_type, granted_by, reason, expires_at)
   VALUES (312, 15, 'grant', 1, 'HR backup', '2025-12-31');

4. Employee 312 can now manage cycles (until Dec 31, 2025)
   → After expiration, permission automatically revoked
```

---

### Scenario 5: Permission Revocation

```
Use case: Disciplinary action - suspend appraisal access

1. Admin → Employees → Edit Employee (401) → Permissions tab

2. Click "Revoke Permission"
   Permission: Submit Self-Assessment (appraisal.self_assess)
   Reason: Performance improvement plan - appraisal suspended

3. System creates revocation:
   INSERT INTO user_permissions
   (user_id, permission_id, permission_type, granted_by, reason)
   VALUES (401, 5, 'revoke', 1, 'PIP - appraisal suspended');

4. Employee 401 can no longer submit self-assessment
   → Even though Employee role normally grants this permission
   → Override takes precedence
```

---

## Permission Hierarchy & Inheritance

### Manager inherits Employee permissions

```
Manager role permissions = Employee permissions + Manager-specific permissions

This is configured in role_permissions table:
- Manager role includes all employee permission keys
- Plus manager-specific permissions (goals.set, appraisal.rate, etc.)
```

### Admin does NOT inherit Employee/Manager permissions

```
Admin role is separate - doesn't automatically include employee/manager permissions

If Admin is also an employee (which they usually are):
- They get Employee role (automatic)
- They get Admin role (assigned)
- They get permissions from BOTH roles

If Admin needs manager permissions:
- Either has Manager role (if has reports)
- Or individual permissions granted
```

---

## Complete Permission List

### Employee Permissions (7)
```
appraisal.view_own          - View own appraisal
appraisal.self_assess       - Submit self-assessment
goals.view_own              - View own goals
documents.upload            - Upload documents
appraisal.acknowledge       - Acknowledge appraisal
feedback.provide_360        - Provide 360 feedback
reports.view_own            - View own performance history
```

### Manager Permissions (13) = Employee (7) + Manager-specific (6)
```
[All Employee permissions above] +

team.view                   - View team members
goals.set                   - Set employee goals
competencies.select         - Select competencies for employees
appraisal.rate              - Rate employee performance
feedback.request_360        - Request 360 feedback
appraisal.share             - Share appraisal with employee
reports.view_team           - View team reports
reports.view_department     - View department reports
```

### Admin Permissions (10)
```
admin.access                - Access admin panel
cycles.manage               - Create/edit cycles
cycles.close                - Close cycles
employees.manage            - Manage employees
departments.manage          - Manage departments
competencies.manage         - Manage competency library
data.import                 - Import data
data.export                 - Export data
reports.view_organization   - View org reports
```

### HR Permissions (9) = Admin subset
```
admin.access                - Access admin panel
cycles.manage               - Create/edit cycles
employees.manage            - Manage employees
departments.manage          - Manage departments
data.import                 - Import data
data.export                 - Export data
reports.view_organization   - View org reports
```

### Reviewer Permissions (4)
```
appraisal.review            - Review appraisals
appraisal.approve           - Approve appraisals
appraisal.reject            - Request revision
reports.view_department     - View department reports
reports.view_organization   - View org reports
```

---

## Performance Optimization

### 1. Session Caching

```php
// Cache permissions in session to avoid DB queries on every page
$_SESSION['ams_permissions'] = $accessControl->getPermissions();
$_SESSION['ams_roles'] = $accessControl->getRoles();
$_SESSION['ams_permissions_loaded_at'] = time();

// Reload only if cache is older than 5 minutes
if (!isset($_SESSION['ams_permissions_loaded_at']) ||
    (time() - $_SESSION['ams_permissions_loaded_at']) > 300) {
    // Reload from database
    $accessControl = new AccessControl($employeeId);
    $_SESSION['ams_permissions'] = $accessControl->getPermissions();
    $_SESSION['ams_roles'] = $accessControl->getRoles();
    $_SESSION['ams_permissions_loaded_at'] = time();
}
```

### 2. Database Indexing

```sql
-- Critical indexes for performance
CREATE INDEX idx_user_roles_user ON user_roles(user_id);
CREATE INDEX idx_user_permissions_user ON user_permissions(user_id);
CREATE INDEX idx_employees_manager ON employees(manager_id);
CREATE INDEX idx_role_permissions_role ON role_permissions(role_id);
```

### 3. Materialized View (Optional for large orgs)

```sql
-- Pre-computed user permissions view
CREATE VIEW user_effective_permissions AS
SELECT DISTINCT
    e.employee_id as user_id,
    p.permission_key
FROM employees e
-- Employee role permissions
LEFT JOIN role_permissions rp1 ON rp1.role_id = (SELECT role_id FROM roles WHERE role_key = 'employee')
LEFT JOIN permissions p ON p.permission_id = rp1.permission_id
-- Manager role permissions (if has reports)
LEFT JOIN (
    SELECT DISTINCT manager_id FROM employees WHERE is_deleted = 0
) mgr ON mgr.manager_id = e.employee_id
LEFT JOIN role_permissions rp2 ON rp2.role_id = (SELECT role_id FROM roles WHERE role_key = 'manager') AND mgr.manager_id IS NOT NULL
-- Assigned role permissions
LEFT JOIN user_roles ur ON ur.user_id = e.employee_id
LEFT JOIN role_permissions rp3 ON rp3.role_id = ur.role_id
-- User-specific grants
LEFT JOIN user_permissions up ON up.user_id = e.employee_id AND up.permission_type = 'grant'
WHERE e.is_deleted = 0
-- Exclude revoked permissions
AND p.permission_key NOT IN (
    SELECT p2.permission_key
    FROM user_permissions up2
    JOIN permissions p2 ON up2.permission_id = p2.permission_id
    WHERE up2.user_id = e.employee_id AND up2.permission_type = 'revoke'
);
```

---

## Admin UI for Role/Permission Management

### Admin → Employees → Edit Employee

**Tabs:**
1. Basic Info
2. **Roles** ← New tab
3. **Permissions** ← New tab
4. Employment Details
5. Reporting Structure

### Roles Tab UI

```
┌─────────────────────────────────────────────┐
│ Roles for: John Smith (EMP-2024-101)       │
├─────────────────────────────────────────────┤
│                                              │
│ Automatic Roles (System-Determined):        │
│   ☑ Employee (All users)                    │
│   ☑ Manager (Has 5 direct reports)          │
│                                              │
│ Assigned Roles (Manually Managed):          │
│   ☐ Administrator                            │
│   ☐ HR                                       │
│   ☑ Reviewer                                 │
│                                              │
│ [Save Changes]                               │
└─────────────────────────────────────────────┘

Role Assignment History:
┌──────────────┬──────────┬─────────────┬──────────────┐
│ Role         │ Assigned │ Assigned By │ Date         │
├──────────────┼──────────┼─────────────┼──────────────┤
│ Reviewer     │ Yes      │ Admin User  │ 2025-01-05   │
└──────────────┴──────────┴─────────────┴──────────────┘
```

### Permissions Tab UI

```
┌─────────────────────────────────────────────┐
│ Permissions for: John Smith (EMP-2024-101)  │
├─────────────────────────────────────────────┤
│                                              │
│ Effective Permissions (35 total):           │
│   [View All Permissions ▼]                  │
│                                              │
│ Permission Overrides:                        │
│   [+ Grant Individual Permission]            │
│                                              │
│ ┌──────────────────────────────────────────┐│
│ │ No permission overrides                  ││
│ └──────────────────────────────────────────┘│
│                                              │
└─────────────────────────────────────────────┘

Permission Override History:
┌───────────────┬──────┬────────┬────────────┬─────────┐
│ Permission    │ Type │ Reason │ Granted By │ Expires │
├───────────────┼──────┼────────┼────────────┼─────────┤
│ (No records)  │      │        │            │         │
└───────────────┴──────┴────────┴────────────┴─────────┘
```

---

## Migration from Current State

### Phase 1: Database Setup
1. Create new tables: roles, permissions, role_permissions, user_roles, user_permissions
2. Seed default roles and permissions
3. Run migration to assign existing roles

### Phase 2: AccessControl Update
1. Update AccessControl class with new permission model
2. Implement Pattern C methods
3. Add caching layer

### Phase 3: Code Migration
1. Replace all direct role checks with permission methods
2. Update all controllers to use Pattern C
3. Test thoroughly

### Phase 4: Admin UI
1. Build role assignment interface
2. Build permission override interface
3. Add audit logging

---

## Security Considerations

1. **Never check roles in business logic** - Always check permissions
2. **Log all permission changes** - Full audit trail required
3. **Validate permission grants** - Only admins can assign roles/permissions
4. **Cache invalidation** - Clear cache when permissions change
5. **Session security** - Permissions stored in secure session
6. **SQL injection** - Use prepared statements for all permission queries
7. **Permission bypass** - Never allow direct permission key manipulation

---

## Conclusion

The **Hybrid RBAC + Permission Model** provides:

✅ **Simplicity** - Easy to assign roles ("Make John a manager")
✅ **Flexibility** - Can grant/revoke individual permissions
✅ **Automatic** - Employee/Manager roles derived from org structure
✅ **Scalable** - Easy to add new permissions without new roles
✅ **Secure** - Permission-based checks, not role-based
✅ **Auditable** - Full trail of who has what and why
✅ **Maintainable** - Pattern C methods provide clean API

**Recommended for AMS implementation.**

---

**End of Document**
