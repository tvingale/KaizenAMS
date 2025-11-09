# Manage Permission Overrides - Mockup Explanation

**File:** `admin_employees_edit_permissions.html`
**User Role:** Admin
**Permission Required:** `permissions.manage` (via `canManagePermissions()`)

---

## 1. Design Rationale

**Permission Overrides for Exceptions:** Allows granting/revoking individual permissions beyond role defaults

**Mandatory Justification:** Every override requires documented reason for audit compliance

**Temporary Permissions:** Optional expiration date for temporary access grants

**Module-Based Organization:** Permissions grouped by module for easier navigation

---

## 2. Database Field Mappings

### Current Roles Summary

| UI Element | Data Source | Logic |
|------------|-------------|-------|
| Assigned Roles | `user_roles` + `roles` | Display role badges |
| Inherited Permission Count | Count from `role_permissions` | Total permissions from all roles |

**SQL for Permission Count:**
```sql
SELECT COUNT(DISTINCT rp.permission_id) as permission_count
FROM user_roles ur
JOIN role_permissions rp ON ur.role_id = rp.role_id
WHERE ur.user_id = ?
```

### Permission Overrides by Module

| UI Element | Table.Field | Notes |
|------------|-------------|-------|
| Permission Name | `permissions.permission_name` | Display |
| Permission Description | `permissions.description` | Display |
| Module | `permissions.module` | For grouping |
| Override Type | `user_permissions.permission_type` | 'grant' or 'revoke' |
| Status | Calculated | 'Inherited', 'Granted', 'Revoked' |
| Reason | `user_permissions.reason` | TEXT, mandatory |
| Granted By | `employees` via `user_permissions.granted_by` | Display name |
| Granted At | `user_permissions.granted_at` | TIMESTAMP |
| Expires At | `user_permissions.expires_at` | TIMESTAMP, nullable |

**SQL for Permission Overrides:**
```sql
SELECT
    p.permission_id,
    p.permission_key,
    p.permission_name,
    p.description,
    p.module,
    up.permission_type,
    up.reason,
    up.expires_at,
    CONCAT(e.first_name, ' ', e.last_name) as granted_by_name,
    up.granted_at,
    CASE
        WHEN up.permission_type = 'grant' THEN 'Granted'
        WHEN up.permission_type = 'revoke' THEN 'Revoked'
        ELSE 'Inherited'
    END as status
FROM permissions p
LEFT JOIN user_permissions up ON p.permission_id = up.permission_id AND up.user_id = ?
LEFT JOIN employees e ON up.granted_by = e.employee_id
WHERE p.module IN ('appraisals', 'admin', 'goals', 'feedback', 'reports')
ORDER BY p.module, p.permission_name
```

### Permission Override History

| UI Element | Table.Field |
|------------|-------------|
| Permission | `permissions.permission_key` |
| Action | `user_permissions.permission_type` |
| Reason | `user_permissions.reason` |
| Granted By | `employees` name |
| Date | `user_permissions.granted_at` |
| Expires | `user_permissions.expires_at` |

---

## 3. Business Logic & Validation

**Access Control:**
- Only Admin can manage permission overrides
- Permission: `permissions.manage`

**Business Rules:**
- **Grant Override:** Adds permission not in user's roles
- **Revoke Override:** Removes permission from user's roles
- Reason mandatory for all overrides (min 20 characters)
- Expiration date optional (for temporary access)
- Expired overrides automatically ignored by AccessControl
- Cache cleared after override changes

**Validation:**
```php
// Cannot grant already inherited permission (warn, allow anyway for explicit grant)
// Cannot revoke non-existent permission

if (empty($reason) || strlen($reason) < 20) {
    $errors[] = 'Reason must be at least 20 characters';
}

if ($expiresAt && strtotime($expiresAt) <= time()) {
    $errors[] = 'Expiration date must be in the future';
}
```

---

## 4. Workflow Context

**When to Use:**
1. **Grant:** Give HR backup access to cycle management temporarily
2. **Revoke:** Suspend employee's self-assessment permission during PIP
3. **Expiring Grant:** Give export access for annual report, auto-expire after

**Use Cases:**
- Temporary role expansion (vacation coverage)
- Exceptional access for special projects
- Permission suspension (disciplinary/performance issues)
- Fine-grained access control beyond role definitions

---

## 5. Component Structure

- **Controller:** `src/admin/employees/edit_permissions.php`
- **Logic:** `src/includes/logic/PermissionOverrideLogic.php`
  - Methods: `getPermissionsByModule()`, `getOverrides()`, `grantOverride()`, `revokeOverride()`, `removeOverride()`, `getOverrideHistory()`
- **View:** `src/includes/views/employees_edit_permissions.php`
- **CSS:** `src/includes/styles/employees_edit_permissions.css`

---

## 6. Key Features

- Module-based collapsible sections
- Grant/Revoke modal with reason field
- Optional expiration date for temporary access
- Permission override history with full audit trail
- Visual indicators: Inherited (blue) / Granted (green) / Revoked (red)
- Warning: Use overrides sparingly
- Link back to role management
