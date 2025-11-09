# AMS Sidebar Navigation Design

**Version:** 2.0
**Last Updated:** November 9, 2025
**Status:** Design Document (Updated to separate HR and Admin roles)

---

## Overview

The AMS sidebar uses **role-based adaptive navigation** where menu items appear based on the user's assigned roles and permissions. Users can have multiple roles simultaneously (e.g., HR + Manager + Employee or Admin + Employee).

**Important:** HR and Admin are now **separate roles** with different focuses:
- **HR Role:** People & Performance Management (cycles, employees, departments, competencies, reports)
- **Admin Role:** System Management (superuser) - includes HR functions + system administration + reports
  - Admins see "HR Functions", "System Administration", and "Reports" menus
  - **Admin does NOT include appraisal workflow activities** (My Appraisal, Team Appraisals)
  - If an admin person needs appraisals, they also need Employee role (automatic) or Manager role (if they have reports)
  - Admin has full access to all non-appraisal features for system management purposes

---

## Design Principles

1. **Role-Based Visibility** - Menu items appear only if user has the required permission
2. **Hierarchical Grouping** - Related items grouped under collapsible sections
3. **Active State Indication** - Current page highlighted with Kaizen Red
4. **Consistent Order** - Menu groups always appear in the same order (when visible)
5. **Icon Clarity** - Each menu item has a Font Awesome icon for visual recognition
6. **Mobile Responsive** - Sidebar collapses on mobile devices

---

## Sidebar Structure

### Standard Layout

```html
<div class="left-sidebar" id="leftSidebar">
    <!-- Always visible -->
    <a href="../dashboard.php" class="sidebar-nav-item">
        <i class="fas fa-gauge"></i> Dashboard
    </a>

    <!-- Role-based menu groups (shown in this order if visible) -->
    <!-- 1. My Appraisal (Employee role) -->
    <!-- 2. Team Appraisals (Manager role) -->
    <!-- 3. HR Functions (HR role) -->
    <!-- 4. System Administration (Admin role) -->
    <!-- 5. Reviews (Reviewer role) -->
    <!-- 6. Reports (role-dependent) -->
    <!-- 7. Settings (all users) -->
</div>
```

---

## Menu Groups by Role

### 1. Employee Role - "My Appraisal" Menu

**Visibility:** `$accessControl->canViewMyAppraisal()`

```html
<div class="sidebar-menu-group">
    <div class="sidebar-menu-header" onclick="toggleMenu('my-appraisal')">
        <span>My Appraisal</span>
        <i class="fas fa-chevron-right sidebar-menu-toggle"></i>
    </div>
    <div class="sidebar-menu-items" id="menu-my-appraisal">
        <a href="../appraisals/my_appraisal.php" class="sidebar-nav-item">
            <i class="fas fa-file-lines"></i> Overview
        </a>
        <a href="../appraisals/my_goals.php" class="sidebar-nav-item">
            <i class="fas fa-bullseye"></i> My Goals
        </a>
        <a href="../appraisals/self_assess.php" class="sidebar-nav-item">
            <i class="fas fa-pen-to-square"></i> Self-Assessment
        </a>
        <a href="../appraisals/documents.php" class="sidebar-nav-item">
            <i class="fas fa-file-arrow-up"></i> Documents
        </a>
        <a href="../appraisals/360_feedback.php" class="sidebar-nav-item">
            <i class="fas fa-comments"></i> 360 Feedback
        </a>
        <a href="../appraisals/acknowledge.php" class="sidebar-nav-item">
            <i class="fas fa-signature"></i> Acknowledgment
        </a>
    </div>
</div>
```

---

### 2. Manager Role - "Team Appraisals" Menu

**Visibility:** `$accessControl->canManageTeam()`

```html
<div class="sidebar-menu-group">
    <div class="sidebar-menu-header" onclick="toggleMenu('team')">
        <span>Team Appraisals</span>
        <i class="fas fa-chevron-right sidebar-menu-toggle"></i>
    </div>
    <div class="sidebar-menu-items" id="menu-team">
        <a href="../appraisals/my_team.php" class="sidebar-nav-item">
            <i class="fas fa-users"></i> My Team
        </a>
        <a href="../appraisals/set_goals.php" class="sidebar-nav-item">
            <i class="fas fa-bullseye"></i> Set Goals
        </a>
        <a href="../appraisals/select_competencies.php" class="sidebar-nav-item">
            <i class="fas fa-list-check"></i> Competencies
        </a>
        <a href="../appraisals/rate_employees.php" class="sidebar-nav-item">
            <i class="fas fa-star"></i> Rate Employees
        </a>
        <a href="../appraisals/request_360.php" class="sidebar-nav-item">
            <i class="fas fa-user-group"></i> 360 Feedback
        </a>
        <a href="../appraisals/share_appraisals.php" class="sidebar-nav-item">
            <i class="fas fa-share-nodes"></i> Share Appraisals
        </a>
    </div>
</div>
```

---

### 3. HR Role - "HR Functions" Menu

**Visibility:** `$accessControl->hasRole('hr') || $accessControl->hasRole('admin')`

**Focus:** People & Performance Management

**Note:** Admin users also see this menu (they have all permissions)

```html
<div class="sidebar-menu-group">
    <div class="sidebar-menu-header" onclick="toggleMenu('hr')">
        <span>HR Functions</span>
        <i class="fas fa-chevron-right sidebar-menu-toggle"></i>
    </div>
    <div class="sidebar-menu-items" id="menu-hr">
        <!-- Cycles -->
        <a href="../admin/cycles/list.php" class="sidebar-nav-item">
            <i class="fas fa-calendar-alt"></i> Appraisal Cycles
        </a>

        <!-- Employees -->
        <a href="../admin/employees/list.php" class="sidebar-nav-item">
            <i class="fas fa-user-tie"></i> Employees
        </a>

        <!-- Departments -->
        <a href="../admin/departments/list.php" class="sidebar-nav-item">
            <i class="fas fa-building"></i> Departments
        </a>

        <!-- Competencies -->
        <a href="../admin/competencies/list.php" class="sidebar-nav-item">
            <i class="fas fa-certificate"></i> Competencies
        </a>

        <!-- Import/Export -->
        <a href="../admin/import_export.php" class="sidebar-nav-item">
            <i class="fas fa-file-import"></i> Import/Export
        </a>
    </div>
</div>
```

---

### 4. Admin Role - "System Administration" Menu

**Visibility:** `$accessControl->hasRole('admin')`

**Focus:** System & Access Management (Admin-only features)

```html
<div class="sidebar-menu-group">
    <div class="sidebar-menu-header" onclick="toggleMenu('admin')">
        <span>System Administration</span>
        <i class="fas fa-chevron-right sidebar-menu-toggle"></i>
    </div>
    <div class="sidebar-menu-items" id="menu-admin">
        <!-- Roles -->
        <a href="../admin/employees/edit_roles.php" class="sidebar-nav-item">
            <i class="fas fa-user-shield"></i> Manage Roles
        </a>

        <!-- Permissions -->
        <a href="../admin/employees/edit_permissions.php" class="sidebar-nav-item">
            <i class="fas fa-key"></i> Manage Permissions
        </a>

        <!-- System Settings -->
        <a href="../admin/settings.php" class="sidebar-nav-item">
            <i class="fas fa-cog"></i> System Settings
        </a>

        <!-- Audit Logs -->
        <a href="../admin/audit_logs.php" class="sidebar-nav-item">
            <i class="fas fa-clipboard-list"></i> Audit Logs
        </a>
    </div>
</div>
```

**Note:** Only Admin role sees this menu. Admin also sees "HR Functions" menu above, giving them complete system access.

---

### 5. Reviewer Role - "Reviews" Menu

**Visibility:** `$accessControl->canReviewAppraisals()`

```html
<div class="sidebar-menu-group">
    <div class="sidebar-menu-header" onclick="toggleMenu('reviews')">
        <span>Reviews</span>
        <i class="fas fa-chevron-right sidebar-menu-toggle"></i>
    </div>
    <div class="sidebar-menu-items" id="menu-reviews">
        <a href="../reviews/pending.php" class="sidebar-nav-item">
            <i class="fas fa-clock"></i> Pending Reviews
        </a>
        <a href="../reviews/approved.php" class="sidebar-nav-item">
            <i class="fas fa-check-circle"></i> Approved
        </a>
        <a href="../reviews/rejected.php" class="sidebar-nav-item">
            <i class="fas fa-times-circle"></i> Rejected
        </a>
        <a href="../reviews/history.php" class="sidebar-nav-item">
            <i class="fas fa-history"></i> History
        </a>
    </div>
</div>
```

---

### 6. Reports Menu (Role-Dependent Content)

**Visibility:** `$accessControl->canViewReports()`

```html
<div class="sidebar-menu-group">
    <div class="sidebar-menu-header" onclick="toggleMenu('reports')">
        <span>Reports</span>
        <i class="fas fa-chevron-right sidebar-menu-toggle"></i>
    </div>
    <div class="sidebar-menu-items" id="menu-reports">
        <!-- Employee: My Performance -->
        <?php if ($accessControl->canViewMyPerformance()): ?>
        <a href="../reports/my_performance.php" class="sidebar-nav-item">
            <i class="fas fa-chart-line"></i> My Performance
        </a>
        <?php endif; ?>

        <!-- Manager: Team Reports -->
        <?php if ($accessControl->canViewTeamReports()): ?>
        <a href="../reports/team.php" class="sidebar-nav-item">
            <i class="fas fa-chart-bar"></i> Team Report
        </a>
        <a href="../reports/department.php" class="sidebar-nav-item">
            <i class="fas fa-chart-pie"></i> Department Report
        </a>
        <?php endif; ?>

        <!-- Admin/HR: Organization Reports -->
        <?php if ($accessControl->canViewOrgReports()): ?>
        <a href="../reports/organization.php" class="sidebar-nav-item">
            <i class="fas fa-building-columns"></i> Organization Report
        </a>
        <a href="../reports/rating_distribution.php" class="sidebar-nav-item">
            <i class="fas fa-chart-area"></i> Rating Distribution
        </a>
        <a href="../reports/pending_tracker.php" class="sidebar-nav-item">
            <i class="fas fa-tasks"></i> Pending Tracker
        </a>
        <?php endif; ?>

        <!-- Export (if permission) -->
        <?php if ($accessControl->canExportData()): ?>
        <a href="../reports/export.php" class="sidebar-nav-item">
            <i class="fas fa-download"></i> Export Data
        </a>
        <?php endif; ?>
    </div>
</div>
```

---

### 7. Settings Menu (All Users)

**Visibility:** Always visible

```html
<div class="sidebar-menu-group">
    <div class="sidebar-menu-header" onclick="toggleMenu('settings')">
        <span>Settings</span>
        <i class="fas fa-chevron-right sidebar-menu-toggle"></i>
    </div>
    <div class="sidebar-menu-items" id="menu-settings">
        <a href="../profile/view.php" class="sidebar-nav-item">
            <i class="fas fa-user"></i> My Profile
        </a>
        <a href="../notifications/list.php" class="sidebar-nav-item">
            <i class="fas fa-bell"></i> Notifications
        </a>
        <a href="../appraisals/history.php" class="sidebar-nav-item">
            <i class="fas fa-clock-rotate-left"></i> Appraisal History
        </a>
    </div>
</div>
```

---

## Complete Sidebar Examples

### Scenario 1: Employee Only

**Roles:** Employee
**Visible Menus:** My Appraisal, Reports (My Performance), Settings

```html
<div class="left-sidebar" id="leftSidebar">
    <a href="../dashboard.php" class="sidebar-nav-item">
        <i class="fas fa-gauge"></i> Dashboard
    </a>

    <!-- My Appraisal -->
    <div class="sidebar-menu-group">
        <div class="sidebar-menu-header" onclick="toggleMenu('my-appraisal')">
            <span>My Appraisal</span>
            <i class="fas fa-chevron-right sidebar-menu-toggle"></i>
        </div>
        <div class="sidebar-menu-items" id="menu-my-appraisal">
            <a href="../appraisals/my_appraisal.php" class="sidebar-nav-item">
                <i class="fas fa-file-lines"></i> Overview
            </a>
            <a href="../appraisals/my_goals.php" class="sidebar-nav-item">
                <i class="fas fa-bullseye"></i> My Goals
            </a>
            <a href="../appraisals/self_assess.php" class="sidebar-nav-item">
                <i class="fas fa-pen-to-square"></i> Self-Assessment
            </a>
            <a href="../appraisals/documents.php" class="sidebar-nav-item">
                <i class="fas fa-file-arrow-up"></i> Documents
            </a>
            <a href="../appraisals/360_feedback.php" class="sidebar-nav-item">
                <i class="fas fa-comments"></i> 360 Feedback
            </a>
        </div>
    </div>

    <!-- Reports -->
    <div class="sidebar-menu-group">
        <div class="sidebar-menu-header" onclick="toggleMenu('reports')">
            <span>Reports</span>
            <i class="fas fa-chevron-right sidebar-menu-toggle"></i>
        </div>
        <div class="sidebar-menu-items" id="menu-reports">
            <a href="../reports/my_performance.php" class="sidebar-nav-item">
                <i class="fas fa-chart-line"></i> My Performance
            </a>
        </div>
    </div>

    <!-- Settings -->
    <div class="sidebar-menu-group">
        <div class="sidebar-menu-header" onclick="toggleMenu('settings')">
            <span>Settings</span>
            <i class="fas fa-chevron-right sidebar-menu-toggle"></i>
        </div>
        <div class="sidebar-menu-items" id="menu-settings">
            <a href="../profile/view.php" class="sidebar-nav-item">
                <i class="fas fa-user"></i> My Profile
            </a>
            <a href="../notifications/list.php" class="sidebar-nav-item">
                <i class="fas fa-bell"></i> Notifications
            </a>
            <a href="../appraisals/history.php" class="sidebar-nav-item">
                <i class="fas fa-clock-rotate-left"></i> Appraisal History
            </a>
        </div>
    </div>
</div>
```

---

### Scenario 2: Manager + Employee

**Roles:** Manager, Employee
**Visible Menus:** My Appraisal, Team Appraisals, Reports (My Performance + Team), Settings

```html
<div class="left-sidebar" id="leftSidebar">
    <a href="../dashboard.php" class="sidebar-nav-item">
        <i class="fas fa-gauge"></i> Dashboard
    </a>

    <!-- My Appraisal (Employee role) -->
    <div class="sidebar-menu-group">
        <div class="sidebar-menu-header" onclick="toggleMenu('my-appraisal')">
            <span>My Appraisal</span>
            <i class="fas fa-chevron-right sidebar-menu-toggle"></i>
        </div>
        <div class="sidebar-menu-items" id="menu-my-appraisal">
            <a href="../appraisals/my_appraisal.php" class="sidebar-nav-item">
                <i class="fas fa-file-lines"></i> Overview
            </a>
            <a href="../appraisals/my_goals.php" class="sidebar-nav-item">
                <i class="fas fa-bullseye"></i> My Goals
            </a>
            <a href="../appraisals/self_assess.php" class="sidebar-nav-item">
                <i class="fas fa-pen-to-square"></i> Self-Assessment
            </a>
            <a href="../appraisals/documents.php" class="sidebar-nav-item">
                <i class="fas fa-file-arrow-up"></i> Documents
            </a>
        </div>
    </div>

    <!-- Team Appraisals (Manager role) -->
    <div class="sidebar-menu-group">
        <div class="sidebar-menu-header" onclick="toggleMenu('team')">
            <span>Team Appraisals</span>
            <i class="fas fa-chevron-right sidebar-menu-toggle"></i>
        </div>
        <div class="sidebar-menu-items" id="menu-team">
            <a href="../appraisals/my_team.php" class="sidebar-nav-item">
                <i class="fas fa-users"></i> My Team
            </a>
            <a href="../appraisals/set_goals.php" class="sidebar-nav-item">
                <i class="fas fa-bullseye"></i> Set Goals
            </a>
            <a href="../appraisals/select_competencies.php" class="sidebar-nav-item">
                <i class="fas fa-list-check"></i> Competencies
            </a>
            <a href="../appraisals/rate_employees.php" class="sidebar-nav-item">
                <i class="fas fa-star"></i> Rate Employees
            </a>
            <a href="../appraisals/request_360.php" class="sidebar-nav-item">
                <i class="fas fa-user-group"></i> 360 Feedback
            </a>
        </div>
    </div>

    <!-- Reports (Combined) -->
    <div class="sidebar-menu-group">
        <div class="sidebar-menu-header" onclick="toggleMenu('reports')">
            <span>Reports</span>
            <i class="fas fa-chevron-right sidebar-menu-toggle"></i>
        </div>
        <div class="sidebar-menu-items" id="menu-reports">
            <a href="../reports/my_performance.php" class="sidebar-nav-item">
                <i class="fas fa-chart-line"></i> My Performance
            </a>
            <a href="../reports/team.php" class="sidebar-nav-item">
                <i class="fas fa-chart-bar"></i> Team Report
            </a>
            <a href="../reports/department.php" class="sidebar-nav-item">
                <i class="fas fa-chart-pie"></i> Department Report
            </a>
        </div>
    </div>

    <!-- Settings -->
    <div class="sidebar-menu-group">
        <div class="sidebar-menu-header" onclick="toggleMenu('settings')">
            <span>Settings</span>
            <i class="fas fa-chevron-right sidebar-menu-toggle"></i>
        </div>
        <div class="sidebar-menu-items" id="menu-settings">
            <a href="../profile/view.php" class="sidebar-nav-item">
                <i class="fas fa-user"></i> My Profile
            </a>
            <a href="../notifications/list.php" class="sidebar-nav-item">
                <i class="fas fa-bell"></i> Notifications
            </a>
            <a href="../appraisals/history.php" class="sidebar-nav-item">
                <i class="fas fa-clock-rotate-left"></i> Appraisal History
            </a>
        </div>
    </div>
</div>
```

---

### Scenario 3: Admin Only (Superuser)

**Roles:** Admin
**Visible Menus:** HR Functions, System Administration, Reports (Organization), Settings
**Note:** Admin sees BOTH HR Functions AND System Administration menus

```html
<div class="left-sidebar" id="leftSidebar">
    <a href="../dashboard.php" class="sidebar-nav-item">
        <i class="fas fa-gauge"></i> Dashboard
    </a>

    <!-- HR Functions (Admin has all HR permissions) -->
    <div class="sidebar-menu-group">
        <div class="sidebar-menu-header" onclick="toggleMenu('hr')">
            <span>HR Functions</span>
            <i class="fas fa-chevron-right sidebar-menu-toggle"></i>
        </div>
        <div class="sidebar-menu-items" id="menu-hr">
            <a href="../admin/cycles/list.php" class="sidebar-nav-item">
                <i class="fas fa-calendar-alt"></i> Appraisal Cycles
            </a>
            <a href="../admin/employees/list.php" class="sidebar-nav-item">
                <i class="fas fa-user-tie"></i> Employees
            </a>
            <a href="../admin/departments/list.php" class="sidebar-nav-item">
                <i class="fas fa-building"></i> Departments
            </a>
            <a href="../admin/competencies/list.php" class="sidebar-nav-item">
                <i class="fas fa-certificate"></i> Competencies
            </a>
            <a href="../admin/import_export.php" class="sidebar-nav-item">
                <i class="fas fa-file-import"></i> Import/Export
            </a>
        </div>
    </div>

    <!-- System Administration (Admin-only features) -->
    <div class="sidebar-menu-group">
        <div class="sidebar-menu-header" onclick="toggleMenu('admin')">
            <span>System Administration</span>
            <i class="fas fa-chevron-right sidebar-menu-toggle"></i>
        </div>
        <div class="sidebar-menu-items" id="menu-admin">
            <a href="../admin/employees/edit_roles.php" class="sidebar-nav-item">
                <i class="fas fa-user-shield"></i> Manage Roles
            </a>
            <a href="../admin/employees/edit_permissions.php" class="sidebar-nav-item">
                <i class="fas fa-key"></i> Manage Permissions
            </a>
            <a href="../admin/settings.php" class="sidebar-nav-item">
                <i class="fas fa-cog"></i> System Settings
            </a>
            <a href="../admin/audit_logs.php" class="sidebar-nav-item">
                <i class="fas fa-clipboard-list"></i> Audit Logs
            </a>
        </div>
    </div>

    <!-- Reports -->
    <div class="sidebar-menu-group">
        <div class="sidebar-menu-header" onclick="toggleMenu('reports')">
            <span>Reports</span>
            <i class="fas fa-chevron-right sidebar-menu-toggle"></i>
        </div>
        <div class="sidebar-menu-items" id="menu-reports">
            <a href="../reports/organization.php" class="sidebar-nav-item">
                <i class="fas fa-building-columns"></i> Organization Report
            </a>
            <a href="../reports/rating_distribution.php" class="sidebar-nav-item">
                <i class="fas fa-chart-area"></i> Rating Distribution
            </a>
            <a href="../reports/pending_tracker.php" class="sidebar-nav-item">
                <i class="fas fa-tasks"></i> Pending Tracker
            </a>
            <a href="../reports/export.php" class="sidebar-nav-item">
                <i class="fas fa-download"></i> Export Data
            </a>
        </div>
    </div>

    <!-- Settings -->
    <div class="sidebar-menu-group">
        <div class="sidebar-menu-header" onclick="toggleMenu('settings')">
            <span>Settings</span>
            <i class="fas fa-chevron-right sidebar-menu-toggle"></i>
        </div>
        <div class="sidebar-menu-items" id="menu-settings">
            <a href="../profile/view.php" class="sidebar-nav-item">
                <i class="fas fa-user"></i> My Profile
            </a>
            <a href="../notifications/list.php" class="sidebar-nav-item">
                <i class="fas fa-bell"></i> Notifications
            </a>
        </div>
    </div>
</div>
```

---

### Scenario 4: Admin + Manager + Employee + Reviewer (Super User)

**Roles:** All roles
**Visible Menus:** All menus

```html
<div class="left-sidebar" id="leftSidebar">
    <a href="../dashboard.php" class="sidebar-nav-item">
        <i class="fas fa-gauge"></i> Dashboard
    </a>

    <!-- My Appraisal -->
    <div class="sidebar-menu-group">...</div>

    <!-- Team Appraisals -->
    <div class="sidebar-menu-group">...</div>

    <!-- Administration -->
    <div class="sidebar-menu-group">...</div>

    <!-- Reviews -->
    <div class="sidebar-menu-group">...</div>

    <!-- Reports (Combined all levels) -->
    <div class="sidebar-menu-group">
        <div class="sidebar-menu-header" onclick="toggleMenu('reports')">
            <span>Reports</span>
            <i class="fas fa-chevron-right sidebar-menu-toggle"></i>
        </div>
        <div class="sidebar-menu-items" id="menu-reports">
            <!-- Employee -->
            <a href="../reports/my_performance.php" class="sidebar-nav-item">
                <i class="fas fa-chart-line"></i> My Performance
            </a>
            <!-- Manager -->
            <a href="../reports/team.php" class="sidebar-nav-item">
                <i class="fas fa-chart-bar"></i> Team Report
            </a>
            <a href="../reports/department.php" class="sidebar-nav-item">
                <i class="fas fa-chart-pie"></i> Department Report
            </a>
            <!-- Admin -->
            <a href="../reports/organization.php" class="sidebar-nav-item">
                <i class="fas fa-building-columns"></i> Organization Report
            </a>
            <a href="../reports/rating_distribution.php" class="sidebar-nav-item">
                <i class="fas fa-chart-area"></i> Rating Distribution
            </a>
            <a href="../reports/pending_tracker.php" class="sidebar-nav-item">
                <i class="fas fa-tasks"></i> Pending Tracker
            </a>
            <a href="../reports/export.php" class="sidebar-nav-item">
                <i class="fas fa-download"></i> Export Data
            </a>
        </div>
    </div>

    <!-- Settings -->
    <div class="sidebar-menu-group">...</div>
</div>
```

---

## Implementation Pattern

### PHP Template for Sidebar (includes/sidebar.php)

```php
<?php
/**
 * Sidebar Navigation Component
 *
 * Required Variables:
 * - $accessControl: AccessControl instance
 * - $currentPage: Current page identifier for active state
 */

if (!defined('AMS_ACCESS')) {
    die('Direct access not permitted');
}
?>

<div class="left-sidebar" id="leftSidebar">
    <!-- Dashboard (Always Visible) -->
    <a href="<?php echo BASE_URL; ?>/dashboard.php"
       class="sidebar-nav-item <?php echo ($currentPage === 'dashboard') ? 'active' : ''; ?>">
        <i class="fas fa-gauge"></i> Dashboard
    </a>

    <?php if ($accessControl->canViewMyAppraisal()): ?>
    <!-- My Appraisal (Employee Role) -->
    <div class="sidebar-menu-group">
        <div class="sidebar-menu-header" onclick="toggleMenu('my-appraisal')">
            <span>My Appraisal</span>
            <i class="fas fa-chevron-right sidebar-menu-toggle <?php echo (in_array($currentPage, ['my_appraisal', 'my_goals', 'self_assess', 'documents'])) ? 'expanded' : ''; ?>"></i>
        </div>
        <div class="sidebar-menu-items <?php echo (in_array($currentPage, ['my_appraisal', 'my_goals', 'self_assess', 'documents'])) ? 'expanded' : ''; ?>"
             id="menu-my-appraisal">
            <a href="<?php echo BASE_URL; ?>/appraisals/my_appraisal.php"
               class="sidebar-nav-item <?php echo ($currentPage === 'my_appraisal') ? 'active' : ''; ?>">
                <i class="fas fa-file-lines"></i> Overview
            </a>
            <a href="<?php echo BASE_URL; ?>/appraisals/my_goals.php"
               class="sidebar-nav-item <?php echo ($currentPage === 'my_goals') ? 'active' : ''; ?>">
                <i class="fas fa-bullseye"></i> My Goals
            </a>
            <a href="<?php echo BASE_URL; ?>/appraisals/self_assess.php"
               class="sidebar-nav-item <?php echo ($currentPage === 'self_assess') ? 'active' : ''; ?>">
                <i class="fas fa-pen-to-square"></i> Self-Assessment
            </a>
            <a href="<?php echo BASE_URL; ?>/appraisals/documents.php"
               class="sidebar-nav-item <?php echo ($currentPage === 'documents') ? 'active' : ''; ?>">
                <i class="fas fa-file-arrow-up"></i> Documents
            </a>
            <a href="<?php echo BASE_URL; ?>/appraisals/360_feedback.php"
               class="sidebar-nav-item <?php echo ($currentPage === '360_feedback') ? 'active' : ''; ?>">
                <i class="fas fa-comments"></i> 360 Feedback
            </a>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($accessControl->canManageTeam()): ?>
    <!-- Team Appraisals (Manager Role) -->
    <div class="sidebar-menu-group">
        <div class="sidebar-menu-header" onclick="toggleMenu('team')">
            <span>Team Appraisals</span>
            <i class="fas fa-chevron-right sidebar-menu-toggle <?php echo (in_array($currentPage, ['my_team', 'set_goals', 'select_competencies', 'rate_employees'])) ? 'expanded' : ''; ?>"></i>
        </div>
        <div class="sidebar-menu-items <?php echo (in_array($currentPage, ['my_team', 'set_goals', 'select_competencies', 'rate_employees'])) ? 'expanded' : ''; ?>"
             id="menu-team">
            <a href="<?php echo BASE_URL; ?>/appraisals/my_team.php"
               class="sidebar-nav-item <?php echo ($currentPage === 'my_team') ? 'active' : ''; ?>">
                <i class="fas fa-users"></i> My Team
            </a>
            <a href="<?php echo BASE_URL; ?>/appraisals/set_goals.php"
               class="sidebar-nav-item <?php echo ($currentPage === 'set_goals') ? 'active' : ''; ?>">
                <i class="fas fa-bullseye"></i> Set Goals
            </a>
            <a href="<?php echo BASE_URL; ?>/appraisals/select_competencies.php"
               class="sidebar-nav-item <?php echo ($currentPage === 'select_competencies') ? 'active' : ''; ?>">
                <i class="fas fa-list-check"></i> Competencies
            </a>
            <a href="<?php echo BASE_URL; ?>/appraisals/rate_employees.php"
               class="sidebar-nav-item <?php echo ($currentPage === 'rate_employees') ? 'active' : ''; ?>">
                <i class="fas fa-star"></i> Rate Employees
            </a>
            <a href="<?php echo BASE_URL; ?>/appraisals/request_360.php"
               class="sidebar-nav-item <?php echo ($currentPage === 'request_360') ? 'active' : ''; ?>">
                <i class="fas fa-user-group"></i> 360 Feedback
            </a>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($accessControl->canAccessAdmin()): ?>
    <!-- Administration (Admin/HR Role) -->
    <div class="sidebar-menu-group">
        <div class="sidebar-menu-header" onclick="toggleMenu('admin')">
            <span>Administration</span>
            <i class="fas fa-chevron-right sidebar-menu-toggle <?php echo (strpos($currentPage, 'admin_') === 0) ? 'expanded' : ''; ?>"></i>
        </div>
        <div class="sidebar-menu-items <?php echo (strpos($currentPage, 'admin_') === 0) ? 'expanded' : ''; ?>"
             id="menu-admin">
            <a href="<?php echo BASE_URL; ?>/admin/cycles/list.php"
               class="sidebar-nav-item <?php echo ($currentPage === 'admin_cycles') ? 'active' : ''; ?>">
                <i class="fas fa-calendar-alt"></i> Appraisal Cycles
            </a>
            <a href="<?php echo BASE_URL; ?>/admin/employees/list.php"
               class="sidebar-nav-item <?php echo ($currentPage === 'admin_employees') ? 'active' : ''; ?>">
                <i class="fas fa-user-tie"></i> Employees
            </a>
            <a href="<?php echo BASE_URL; ?>/admin/departments/list.php"
               class="sidebar-nav-item <?php echo ($currentPage === 'admin_departments') ? 'active' : ''; ?>">
                <i class="fas fa-building"></i> Departments
            </a>
            <a href="<?php echo BASE_URL; ?>/admin/competencies/list.php"
               class="sidebar-nav-item <?php echo ($currentPage === 'admin_competencies') ? 'active' : ''; ?>">
                <i class="fas fa-certificate"></i> Competencies
            </a>
            <?php if ($accessControl->canImportData() || $accessControl->canExportData()): ?>
            <a href="<?php echo BASE_URL; ?>/admin/import_export.php"
               class="sidebar-nav-item <?php echo ($currentPage === 'admin_import_export') ? 'active' : ''; ?>">
                <i class="fas fa-file-import"></i> Import/Export
            </a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($accessControl->canReviewAppraisals()): ?>
    <!-- Reviews (Reviewer Role) -->
    <div class="sidebar-menu-group">
        <div class="sidebar-menu-header" onclick="toggleMenu('reviews')">
            <span>Reviews</span>
            <i class="fas fa-chevron-right sidebar-menu-toggle <?php echo (strpos($currentPage, 'review_') === 0) ? 'expanded' : ''; ?>"></i>
        </div>
        <div class="sidebar-menu-items <?php echo (strpos($currentPage, 'review_') === 0) ? 'expanded' : ''; ?>"
             id="menu-reviews">
            <a href="<?php echo BASE_URL; ?>/reviews/pending.php"
               class="sidebar-nav-item <?php echo ($currentPage === 'review_pending') ? 'active' : ''; ?>">
                <i class="fas fa-clock"></i> Pending Reviews
            </a>
            <a href="<?php echo BASE_URL; ?>/reviews/history.php"
               class="sidebar-nav-item <?php echo ($currentPage === 'review_history') ? 'active' : ''; ?>">
                <i class="fas fa-history"></i> History
            </a>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($accessControl->canViewReports()): ?>
    <!-- Reports (Role-Dependent) -->
    <div class="sidebar-menu-group">
        <div class="sidebar-menu-header" onclick="toggleMenu('reports')">
            <span>Reports</span>
            <i class="fas fa-chevron-right sidebar-menu-toggle <?php echo (strpos($currentPage, 'report_') === 0) ? 'expanded' : ''; ?>"></i>
        </div>
        <div class="sidebar-menu-items <?php echo (strpos($currentPage, 'report_') === 0) ? 'expanded' : ''; ?>"
             id="menu-reports">
            <?php if ($accessControl->canViewMyPerformance()): ?>
            <a href="<?php echo BASE_URL; ?>/reports/my_performance.php"
               class="sidebar-nav-item <?php echo ($currentPage === 'report_my_performance') ? 'active' : ''; ?>">
                <i class="fas fa-chart-line"></i> My Performance
            </a>
            <?php endif; ?>

            <?php if ($accessControl->canViewTeamReports()): ?>
            <a href="<?php echo BASE_URL; ?>/reports/team.php"
               class="sidebar-nav-item <?php echo ($currentPage === 'report_team') ? 'active' : ''; ?>">
                <i class="fas fa-chart-bar"></i> Team Report
            </a>
            <a href="<?php echo BASE_URL; ?>/reports/department.php"
               class="sidebar-nav-item <?php echo ($currentPage === 'report_department') ? 'active' : ''; ?>">
                <i class="fas fa-chart-pie"></i> Department Report
            </a>
            <?php endif; ?>

            <?php if ($accessControl->canViewOrgReports()): ?>
            <a href="<?php echo BASE_URL; ?>/reports/organization.php"
               class="sidebar-nav-item <?php echo ($currentPage === 'report_organization') ? 'active' : ''; ?>">
                <i class="fas fa-building-columns"></i> Organization Report
            </a>
            <a href="<?php echo BASE_URL; ?>/reports/rating_distribution.php"
               class="sidebar-nav-item <?php echo ($currentPage === 'report_rating_distribution') ? 'active' : ''; ?>">
                <i class="fas fa-chart-area"></i> Rating Distribution
            </a>
            <a href="<?php echo BASE_URL; ?>/reports/pending_tracker.php"
               class="sidebar-nav-item <?php echo ($currentPage === 'report_pending_tracker') ? 'active' : ''; ?>">
                <i class="fas fa-tasks"></i> Pending Tracker
            </a>
            <?php endif; ?>

            <?php if ($accessControl->canExportData()): ?>
            <a href="<?php echo BASE_URL; ?>/reports/export.php"
               class="sidebar-nav-item <?php echo ($currentPage === 'report_export') ? 'active' : ''; ?>">
                <i class="fas fa-download"></i> Export Data
            </a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Settings (Always Visible) -->
    <div class="sidebar-menu-group">
        <div class="sidebar-menu-header" onclick="toggleMenu('settings')">
            <span>Settings</span>
            <i class="fas fa-chevron-right sidebar-menu-toggle <?php echo (in_array($currentPage, ['profile', 'notifications', 'history'])) ? 'expanded' : ''; ?>"></i>
        </div>
        <div class="sidebar-menu-items <?php echo (in_array($currentPage, ['profile', 'notifications', 'history'])) ? 'expanded' : ''; ?>"
             id="menu-settings">
            <a href="<?php echo BASE_URL; ?>/profile/view.php"
               class="sidebar-nav-item <?php echo ($currentPage === 'profile') ? 'active' : ''; ?>">
                <i class="fas fa-user"></i> My Profile
            </a>
            <a href="<?php echo BASE_URL; ?>/notifications/list.php"
               class="sidebar-nav-item <?php echo ($currentPage === 'notifications') ? 'active' : ''; ?>">
                <i class="fas fa-bell"></i> Notifications
            </a>
            <a href="<?php echo BASE_URL; ?>/appraisals/history.php"
               class="sidebar-nav-item <?php echo ($currentPage === 'history') ? 'active' : ''; ?>">
                <i class="fas fa-clock-rotate-left"></i> Appraisal History
            </a>
        </div>
    </div>
</div>
```

---

## Usage in Page Controllers

```php
<?php
// Example: appraisals/set_goals.php

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/KaizenSSO.php';
require_once __DIR__ . '/../includes/AccessControl.php';

// Authentication
$sso = new KaizenSSO();
$user = $sso->validateSession();

// Authorization
$accessControl = AccessControl::requireAccess();
if (!$accessControl->canSetGoals()) {
    header('Location: ../dashboard.php?error=access_denied');
    exit;
}

// Set current page identifier for sidebar active state
$currentPage = 'set_goals';

// Page logic here...

// Render header + sidebar
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';

// Render page content
require_once __DIR__ . '/../includes/views/goals_set.php';

// Render footer
require_once __DIR__ . '/../includes/footer.php';
```

---

## Menu Group Display Order

When multiple roles are present, menu groups ALWAYS appear in this order:

1. **Dashboard** (single link, always first)
2. **My Appraisal** (Employee role)
3. **Team Appraisals** (Manager role)
4. **HR Functions** (HR role - Admin also sees this)
5. **System Administration** (Admin role only)
6. **Reviews** (Reviewer role)
7. **Reports** (role-dependent content)
8. **Settings** (always last)

**Note:** Admin users will see BOTH "HR Functions" (#4) and "System Administration" (#5) menus, giving them complete system access.

This ensures consistent navigation regardless of role combination.

---

## Permission Methods Required

The following `AccessControl` methods must be implemented:

### Employee Role
- `canViewMyAppraisal()` - View own appraisal
- `canSubmitSelfAssessment()` - Submit self-assessment
- `canViewMyGoals()` - View own goals
- `canUploadDocuments()` - Upload supporting documents
- `canAcknowledgeAppraisal()` - Acknowledge appraisal
- `canViewMyPerformance()` - View own performance reports

### Manager Role
- `canManageTeam()` - Manage team appraisals
- `canSetGoals()` - Set employee goals
- `canSelectCompetencies()` - Select competencies for employees
- `canRateEmployee()` - Rate employees
- `canRequest360Feedback()` - Request 360 feedback
- `canShareAppraisal()` - Share appraisal with employee
- `canViewTeamReports()` - View team reports

### HR Role
- `canManageCycles()` - Manage appraisal cycles
- `canManageEmployees()` - Manage employees
- `canManageDepartments()` - Manage departments
- `canManageCompetencies()` - Manage competencies
- `canImportData()` - Import data
- `canExportData()` - Export data
- `canViewOrgReports()` - View organization reports

### Admin Role (System Management - NOT Appraisal Activities)
- **All HR permissions** (cycles, employees, departments, competencies, import/export)
- **All Admin-only permissions:**
  - `canManageRoles()` - Assign/remove user roles
  - `canManagePermissions()` - Grant/revoke individual permissions
  - `canManageSystemSettings()` - Manage system configuration
  - `canViewAuditLogs()` - View complete audit trail
- **All Reports** (organization-level reports)
- **Does NOT include:**
  - Employee appraisal activities (My Appraisal menu)
  - Manager appraisal activities (Team Appraisals menu)
  - *Note: Admin users who need appraisals also need Employee/Manager roles*

### Reviewer Role
- `canReviewAppraisals()` - Review and approve appraisals
- `canApproveAppraisal()` - Approve appraisal
- `canRejectAppraisal()` - Reject appraisal (request revision)

### Common
- `canViewReports()` - Access reports section (any level)

---

## Design Notes

1. **Auto-Expand Current Section** - The menu group containing the active page is automatically expanded
2. **Icon Consistency** - Font Awesome icons are used consistently across all menu items
3. **Active State Highlighting** - Current page highlighted with Kaizen Red and left border
4. **Menu Memory** - Menu collapse/expand state can be persisted using localStorage (optional enhancement)
5. **Badge Support** - Menu items can include notification badges (e.g., "3" for pending reviews)
6. **Mobile Collapse** - Entire sidebar collapses on mobile, accessible via hamburger menu

---

## Future Enhancements

1. **Notification Badges** - Show counts on menu items (e.g., "5 Pending Reviews")
2. **Quick Actions** - Add quick action buttons within menu groups
3. **Search** - Add search within sidebar for large menus
4. **Favorites** - Allow users to favorite frequently accessed pages
5. **Keyboard Navigation** - Add keyboard shortcuts for menu navigation

---

**End of Document**
