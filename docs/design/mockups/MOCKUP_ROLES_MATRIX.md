# Mockup Roles Matrix - AMS

**Purpose:** This document shows which user role each mockup was designed for and who can access it.

---

## Complete Mockup Roles Table

| # | Mockup File | Primary Role | Can Also Access | Permission Required | Workflow Step |
|---|-------------|--------------|-----------------|---------------------|---------------|
| **1** | `admin_cycles_create.html` | **HR** | Admin (with permission override) | `cycles.manage` via `canManageCycles()` | Pre-workflow: Cycle Setup |
| **2** | `appraisals_goals_set.html` | **Manager** | HR (for any employee) | `goals.set` via `canSetGoals()` | Step 2: Goal Setting |
| **3** | `admin_employees_edit_roles.html` | **Admin** | - | `roles.manage` via `canManageRoles()` | Admin: Role Management |
| **4** | `admin_employees_edit_permissions.html` | **Admin** | - | `permissions.manage` via `canManagePermissions()` | Admin: Permission Overrides |
| **5** | `appraisals_competencies_select.html` | **Manager** | HR (for any employee) | `competencies.select` via `canSelectCompetencies()` | Step 3: Competency Selection |
| **6** | `appraisals_self_assess.html` | **Employee** | - | `appraisals.submit_self` via `canSubmitSelfAssessment()` | Step 4: Self-Assessment |
| **7** | `appraisals_rate.html` | **Manager** | HR (for any employee) | `appraisals.rate` via `canRateEmployee()` | Step 5: Manager Rating |
| **8** | `appraisals_360_request.html` | **Manager** | HR (for any employee) | `feedback.request_360` via `canRequest360Feedback()` | Step 6: Request Peer Feedback (Optional) |
| **9** | `appraisals_360_provide.html` | **Employee (as Peer)** | Any employee selected as reviewer | `feedback.provide_360` via `canProvide360Feedback()` | Step 7: Provide Peer Feedback |
| **10** | `appraisals_review.html` | **Reviewer** | HR (often has Reviewer role) | `appraisals.review` via `canReviewAppraisal()` | Step 8: Reviewer Approval/Rejection |
| **11** | `appraisals_acknowledge.html` | **Employee** | - | `appraisals.acknowledge` via `canAcknowledgeAppraisal()` | Step 10: Employee Acknowledgment |
| **12** | `appraisals_view.html` | **All Roles** | Employee (own), Manager (team), Reviewer (reviewed), HR (all), Admin (all) | `appraisals.view` via `canViewAppraisals()` + role-based access | Any time: View Complete Appraisal |

---

## Breakdown by Role

### **Employee Role (Automatic - All Employees)**

**Can Access:**
- ✅ `appraisals_self_assess.html` - Complete their own self-assessment
- ✅ `appraisals_360_provide.html` - Provide feedback for peers (when requested)
- ✅ `appraisals_acknowledge.html` - Acknowledge their final appraisal
- ✅ `appraisals_view.html` - View their own appraisals only

**Mockup User Examples:**
- Rajesh Kumar (Senior Software Engineer) - used in self-assess and acknowledge mockups
- Priya Sharma (as peer reviewer) - used in 360_provide mockup

---

### **Manager Role (Automatic - Employees with Direct Reports)**

**Can Access:**
- ✅ `appraisals_goals_set.html` - Set goals for their direct reports
- ✅ `appraisals_competencies_select.html` - Select competencies for their team
- ✅ `appraisals_rate.html` - Rate their direct reports
- ✅ `appraisals_360_request.html` - Request peer feedback for their team
- ✅ `appraisals_view.html` - View all appraisals for their direct reports
- ✅ Plus all Employee role pages (for their own appraisal)

**Mockup User Examples:**
- Amit Patel (Engineering Manager, 5 reports) - used in goals_set, competencies_select, rate mockups
- Priya Sharma (HR Manager, 3 reports) - shown in sidebar navigation

---

### **Reviewer Role (Assigned - Manual Assignment)**

**Can Access:**
- ✅ `appraisals_review.html` - Review and approve/reject appraisals
- ✅ `appraisals_view.html` - View appraisals they've reviewed or are assigned to review
- ✅ Plus all Employee role pages (for their own appraisal)

**Mockup User Examples:**
- Vikram Singh (Reviewer) - used in appraisals_review mockup
- Often combined with Manager role in real scenarios

---

### **HR Role (Assigned - Manual Assignment)**

**Focus:** People & Performance Management

**Can Access:**
- ✅ `admin_cycles_create.html` - Create and manage appraisal cycles
- ✅ `appraisals_goals_set.html` - Set goals for ANY employee (override)
- ✅ `appraisals_competencies_select.html` - Select competencies for ANY employee
- ✅ `appraisals_rate.html` - Rate ANY employee (in special cases)
- ✅ `appraisals_360_request.html` - Request feedback for ANY employee
- ✅ `appraisals_review.html` - Often also has Reviewer role
- ✅ `appraisals_view.html` - View ALL appraisals in the organization
- ✅ Plus all Employee role pages (for their own appraisal)
- ✅ Plus Team Management pages if they manage a team

**Mockup User Examples:**
- Priya Sharma (HR Manager) - shown in sidebar with HR role
- Sneha Reddy (Head of HR) - shown with multiple roles including HR

---

### **Admin Role (Assigned - Manual Assignment)**

**Focus:** System & Access Management

**Can Access:**
- ✅ `admin_employees_edit_roles.html` - Assign/remove roles for users
- ✅ `admin_employees_edit_permissions.html` - Grant/revoke individual permissions
- ✅ `admin_cycles_create.html` - Can manage cycles (with permission override)
- ✅ `appraisals_view.html` - View ALL appraisals (with permission override)
- ✅ Plus all Employee role pages (for their own appraisal)

**Mockup User Examples:**
- Rahul Mehta (IT Administrator) - shown in sidebar with Admin role
- Sneha Reddy (Head of HR with Admin) - shown with multiple roles

---

## Access Matrix by Mockup

### **Phase 0: Permission & Cycle Setup**

| Mockup | Employee | Manager | Reviewer | HR | Admin |
|--------|----------|---------|----------|----|----|
| `admin_employees_edit_roles.html` | ❌ | ❌ | ❌ | ❌ | ✅ **PRIMARY** |
| `admin_employees_edit_permissions.html` | ❌ | ❌ | ❌ | ❌ | ✅ **PRIMARY** |
| `admin_cycles_create.html` | ❌ | ❌ | ❌ | ✅ **PRIMARY** | ✅ Override |

---

### **Phase 1: Core Appraisal Workflow**

| Mockup | Employee | Manager | Reviewer | HR | Admin |
|--------|----------|---------|----------|----|----|
| `appraisals_goals_set.html` | ❌ | ✅ **PRIMARY** (own team) | ❌ | ✅ Override (any employee) | ❌ |
| `appraisals_competencies_select.html` | ❌ | ✅ **PRIMARY** (own team) | ❌ | ✅ Override (any employee) | ❌ |
| `appraisals_self_assess.html` | ✅ **PRIMARY** (own only) | ❌ | ❌ | ❌ | ❌ |
| `appraisals_rate.html` | ❌ | ✅ **PRIMARY** (own team) | ❌ | ✅ Override (any employee) | ❌ |
| `appraisals_360_request.html` | ❌ | ✅ **PRIMARY** (own team) | ❌ | ✅ Override (any employee) | ❌ |
| `appraisals_360_provide.html` | ✅ **PRIMARY** (when selected) | ✅ (when selected) | ✅ (when selected) | ✅ (when selected) | ✅ (when selected) |
| `appraisals_review.html` | ❌ | ❌ | ✅ **PRIMARY** | ✅ (often has Reviewer role) | ❌ |
| `appraisals_acknowledge.html` | ✅ **PRIMARY** (own only) | ❌ | ❌ | ❌ | ❌ |
| `appraisals_view.html` | ✅ (own only) | ✅ (team only) | ✅ (reviewed only) | ✅ **ALL** | ✅ **ALL** |

---

## User Personas in Mockups

### **1. Rajesh Kumar - Senior Software Engineer**
- **Role:** Employee
- **Appears in:**
  - `appraisals_self_assess.html` - Submitting self-assessment
  - `appraisals_acknowledge.html` - Acknowledging final appraisal
  - `appraisals_360_request.html` - Employee being appraised
  - `appraisals_360_provide.html` - Employee being appraised (colleague view)
  - `appraisals_review.html` - Employee being reviewed
- **Reporting to:** Amit Patel

---

### **2. Amit Patel - Engineering Manager**
- **Role:** Employee + Manager (5 direct reports)
- **Appears in:**
  - `appraisals_goals_set.html` - Setting goals for Rajesh Kumar
  - `appraisals_competencies_select.html` - Selecting competencies for team
  - `appraisals_rate.html` - Rating Rajesh Kumar
  - `appraisals_360_request.html` - Requesting peer feedback
  - Sidebar Navigation Reference (Scenario 2)
- **Team:** 5 direct reports in Engineering

---

### **3. Priya Sharma - HR Manager**
- **Role:** Employee + Manager (3 reports) + HR
- **Appears in:**
  - Sidebar Navigation Reference (Scenario 4 - HR Manager)
  - `appraisals_360_provide.html` - Example search result for peer reviewer
  - `admin_cycles_create.html` - Example HR user creating cycle
- **Team:** 3 HR team members reporting to her

---

### **4. Vikram Singh - Senior Manager (Reviewer)**
- **Role:** Employee + Manager + Reviewer
- **Appears in:**
  - `appraisals_review.html` - Reviewing Amit Patel's appraisal
  - Sidebar Navigation Reference (Scenario 3 - Reviewer)
  - `appraisals_360_request.html` - Example in employee search
- **Special:** Assigned as Reviewer for management-level appraisals

---

### **5. Rahul Mehta - IT Administrator**
- **Role:** Employee + Admin
- **Appears in:**
  - `admin_employees_edit_roles.html` - Managing roles (implied)
  - `admin_employees_edit_permissions.html` - Managing permissions (implied)
  - Sidebar Navigation Reference (Scenario 5 - System Admin)
- **Focus:** System administration, not people management

---

### **6. Sneha Reddy - Head of HR**
- **Role:** Employee + Manager (5 reports) + HR + Admin + Reviewer
- **Appears in:**
  - Sidebar Navigation Reference (Scenario 6 - All Roles)
  - `appraisals_360_provide.html` - Example search result for peer reviewer
- **Special:** Demonstrates how senior HR can have all roles combined

---

## Key Design Decisions

### **1. Why Manager Role is Automatic**
- Derived from organizational hierarchy (employees.manager_id)
- No manual assignment needed
- Automatically grants/revokes based on team changes
- Shown in mockups: Any employee with direct reports is automatically a Manager

### **2. Why HR Can Override Manager Functions**
- HR needs to handle exceptions (manager on leave, new manager, etc.)
- Compliance requirements (HR must be able to complete stuck appraisals)
- Shown in permission matrix: HR has access to goals_set, rate, etc. for ANY employee

### **3. Why Admin is Separate from HR**
- Security: Separates people management from system access control
- Audit: Different responsibilities require different audit trails
- Flexibility: Small orgs can combine (one person), large orgs can separate
- Shown in: Scenarios 4, 5, and 6 of sidebar navigation

### **4. Why Reviewer is Often HR**
- Common in real organizations for HR to review appraisals
- Ensures consistency and fairness across organization
- HR has holistic view of all employees
- Shown in: Scenario 6 (Sneha has both HR and Reviewer roles)

### **5. Why View Page is Multi-Role**
- Different roles need to see appraisals for different purposes:
  - Employee: Own appraisal for career planning
  - Manager: Team appraisals for discussions
  - Reviewer: Assigned appraisals for approval
  - HR: All appraisals for analytics/compliance
  - Admin: All appraisals for system issues
- Single page with role-based data access is more maintainable

---

## Implementation Guidance

### **Checking Access in Controller (PHP)**

```php
// Example for appraisals_goals_set.php
$accessControl = AccessControl::requireAccess();

// Check permission
if (!$accessControl->canSetGoals()) {
    header('Location: ../dashboard.php?error=access_denied');
    exit;
}

// Verify manager relationship or HR override
if (!$accessControl->hasRole('hr')) {
    // Must be direct manager
    if ($appraisal['manager_id'] != $employeeId) {
        header('Location: ../dashboard.php?error=not_your_employee');
        exit;
    }
} else {
    // HR can set goals for anyone - log the override
    ActivityLogger::log('hr_override_goals_set', [
        'hr_employee_id' => $employeeId,
        'target_employee_id' => $appraisal['employee_id']
    ]);
}
```

### **Role Display in UI**

```php
// Show appropriate header based on role context
if ($accessControl->hasRole('hr') && $appraisal['manager_id'] != $employeeId) {
    echo '<div class="alert alert-warning">';
    echo '<i class="fas fa-user-shield"></i> You are viewing this as <strong>HR</strong> (not the direct manager).';
    echo '</div>';
}
```

---

## Summary Statistics

**Total Mockups:** 12

**By Primary Role:**
- **Employee:** 3 mockups (self_assess, 360_provide, acknowledge)
- **Manager:** 5 mockups (goals_set, competencies_select, rate, 360_request, and team portions)
- **Reviewer:** 1 mockup (review)
- **HR:** 1 mockup (cycles_create)
- **Admin:** 2 mockups (edit_roles, edit_permissions)
- **Multi-role:** 1 mockup (view - accessible by all)

**By Workflow Phase:**
- **Phase 0 (Setup):** 3 mockups (cycles, roles, permissions)
- **Phase 1 (Core Workflow):** 9 mockups (goals → acknowledge + view)

**By Access Pattern:**
- **Single Role Access:** 7 mockups (strictly one role)
- **Manager + HR Access:** 4 mockups (manager for team, HR for all)
- **Multi-Role Access:** 1 mockup (view page)

---

**Last Updated:** November 9, 2025
**Status:** All 12 Phase 1 mockups documented
