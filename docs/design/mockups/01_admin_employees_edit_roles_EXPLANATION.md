# Manage Employee Roles - Mockup Explanation

**File:** `admin_employees_edit_roles.html`
**User Role:** Admin
**Permission Required:** `roles.manage` (via `canManageRoles()`)

---

## 1. Design Rationale

**Automatic vs Assigned Separation:** Clear visual distinction between system-assigned and manually-assigned roles

**Read-Only Automatic Roles:** Prevents manual modification of Employee/Manager roles (derived from data)

**Role Assignment History:** Full audit trail of all role changes

---

## 2. Database Field Mappings

### Automatic Roles (Display Only)

| UI Element | Data Source | Logic |
|------------|-------------|-------|
| Employee Role | Always present | If record exists in `employees` table |
| Manager Role | Calculated | If `COUNT(direct reports) > 0` |

**SQL for Manager Check:**
```sql
SELECT COUNT(*) as direct_reports
FROM employees
WHERE manager_id = ? AND status = 'active' AND is_deleted = 0
```

### Assigned Roles (Editable)

| UI Element | Table.Field | Notes |
|------------|-------------|-------|
| Admin Checkbox | `user_roles.role_id` | role_key='admin' |
| HR Checkbox | `user_roles.role_id` | role_key='hr' |
| Reviewer Checkbox | `user_roles.role_id` | role_key='reviewer' |

**Insert SQL:**
```sql
INSERT INTO user_roles (user_id, role_id, assigned_by, assigned_at, notes)
VALUES (?, ?, ?, NOW(), ?)
```

**Delete SQL:**
```sql
DELETE FROM user_roles
WHERE user_id = ? AND role_id = ?
```

### Role Assignment History

| UI Element | Table.Field |
|------------|-------------|
| Role Name | `roles.role_name` |
| Action | 'Assigned' or 'Removed' |
| Assigned By | `employees.first_name`, `employees.last_name` |
| Date | `user_roles.assigned_at` |
| Notes | `user_roles.notes` |

**SQL for History:**
```sql
SELECT
    r.role_name,
    'Assigned' as action,
    CONCAT(e.first_name, ' ', e.last_name) as assigned_by_name,
    ur.assigned_at,
    ur.notes
FROM user_roles ur
JOIN roles r ON ur.role_id = r.role_id
JOIN employees e ON ur.assigned_by = e.employee_id
WHERE ur.user_id = ?
ORDER BY ur.assigned_at DESC
LIMIT 50
```

---

## 3. Business Logic & Validation

**Access Control:**
- Only Admin can assign/remove roles
- Permission: `roles.manage`

**Business Rules:**
- Cannot manually assign Employee role (automatic)
- Cannot manually assign Manager role (automatic)
- Can assign multiple assigned roles to same user
- Role changes take effect immediately
- Permission cache cleared after role change

---

## 4. Workflow Context

**Entry Points:**
1. From Employee List → Edit → Roles Tab
2. From Employee Profile → Manage Roles

**Use Cases:**
- Grant Admin access to IT staff
- Assign HR role to HR team members
- Designate Reviewers for appraisal approval
- Remove roles when responsibilities change

---

## 5. Component Structure

- **Controller:** `src/admin/employees/edit_roles.php`
- **Logic:** `src/includes/logic/RoleManagementLogic.php`
  - Methods: `getEmployeeRoles()`, `assignRole()`, `removeRole()`, `getRoleHistory()`
- **View:** `src/includes/views/employees_edit_roles.php`
- **CSS:** `src/includes/styles/employees_edit_roles.css`

---

## 6. Key Features

- Visual distinction: automatic (gray) vs assigned (red)
- Real-time checkbox updates
- Role assignment history table
- Immediate effect on save
- Link to permission overrides page
- Employee info banner with context
