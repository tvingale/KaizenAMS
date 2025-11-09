# Appraisal Management System (AMS)
## Entity-Relationship Diagram

**Version:** 3.0
**Date:** November 9, 2025
**Database:** kaizenap_ams_db
**Purpose:** Complete database schema for AMS application with Hybrid RBAC Permission Model (Updated based on Phase 1 mockup insights)

---

## Table of Contents

1. [Overview](#overview)
2. [Entity Groups](#entity-groups)
3. [Table Definitions](#table-definitions)
4. [Relationships](#relationships)
5. [Visual Diagram Description](#visual-diagram-description)

---

## Overview

### Database Statistics

- **Total Tables:** 18 (core tables - notifications and audit_logs moved to Phase 2)
- **Normalized to:** 3NF (Third Normal Form)
- **Primary Keys:** Auto-increment INT (table-specific naming: employee_id, appraisal_id, etc.)
- **Foreign Keys:** All relationships enforced
- **Soft Delete:** Implemented on all master and transactional tables
- **Audit Fields:** created_at, updated_at, created_by, updated_by on all tables
- **Permission Model:** Hybrid RBAC (Role-Based + Permission-Based)

### Version 3.0 Changes (November 9, 2025)

**Based on insights from 12 Phase 1 mockups:**

1. **feedback_360 table restructured:**
   - Added `goal_ratings` JSON field (stores all goal ratings)
   - Added `competency_ratings` JSON field (stores all competency ratings)
   - Added `status` field ('requested', 'in_progress', 'completed')
   - Added `requested_by` and `requested_at` fields
   - Removed simple text fields (strengths, areas_for_improvement) in favor of JSON structure
   - Kept `overall_comments` for free-form feedback

2. **appraisal_revisions table refined:**
   - Action ENUM changed to ('approved', 'revision_requested') - removed 'submitted'
   - Renamed `reviewer_comments` to `comments` for consistency
   - Clarified this tracks reviewer actions only

3. **appraisals table enhancements:**
   - Added `manager_overall_comments` TEXT field
   - Added `approved_by` INT field (who approved - may differ from reviewer_id if multiple reviewers)

4. **Primary key naming standardized:**
   - All tables now use descriptive PK names (employee_id, not just id)
   - Improves code readability and prevents ambiguity in JOINs

5. **documents table renamed to appraisal_documents** for clarity

6. **Removed Phase 2 tables from core schema:**
   - notifications (moved to Phase 2)
   - audit_logs (moved to Phase 2)

7. **Column references corrected:**
   - All foreign key references updated to use proper column names

### Standard Columns (Present in All Tables)

```sql
{table_name}_id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY (e.g., employee_id, appraisal_id)
created_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP
updated_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
created_by          INT UNSIGNED (employee_id reference)
updated_by          INT UNSIGNED NULL (employee_id reference)
is_deleted          TINYINT(1) DEFAULT 0
deleted_at          TIMESTAMP NULL
deleted_by          INT UNSIGNED NULL (employee_id reference)
```

**Notes:**
- Primary keys use descriptive names (employee_id, not id) for clarity in JOINs
- created_by, updated_by, deleted_by all reference employee_id (not external user_id)
- Junction tables (role_permissions, user_roles, user_permissions) use composite PKs

---

## Entity Groups

### Group 1: Hybrid RBAC Permission System (5 tables)
1. **roles** - System roles (Employee, Manager, Admin, HR, Reviewer)
2. **permissions** - Granular permission definitions (~50 permissions)
3. **role_permissions** - Default permissions for each role
4. **user_roles** - Assigned roles (Admin/HR/Reviewer only)
5. **user_permissions** - Permission overrides (grant/revoke for exceptions)

**Note:** Employee and Manager roles are automatically derived from organizational data, not stored in user_roles. HR and Admin are now separate roles (v3.0 change).

### Group 2: Organizational Structure (2 tables)
6. **departments** - Department hierarchy
7. **employees** - Employee master data with reporting structure (linked to KaizenAuth)

### Group 3: Appraisal Configuration (2 tables)
8. **appraisal_cycles** - Performance review cycles
9. **competencies_master** - Organization-wide competency library

### Group 4: Appraisal Core (1 table)
10. **appraisals** - Main appraisal records with workflow tracking

### Group 5: Goals & Ratings (3 tables)
11. **goals** - Employee goals with weightage
12. **goal_ratings** - Goal ratings (self, manager)
13. **goal_audit_log** - Goal change history

### Group 6: Competencies & Ratings (2 tables)
14. **employee_competencies** - Competencies assigned to employee for appraisal
15. **competency_ratings** - Competency ratings (self, manager)

### Group 7: Feedback & Reviews (3 tables)
16. **feedback_360** - 360-degree feedback with JSON-stored ratings (v3.0 updated)
17. **appraisal_revisions** - Reviewer approval/rejection history
18. **appraisal_status_history** - Complete status change audit trail

### Group 8: Supporting Data (1 table - Phase 1)
19. **appraisal_documents** - Uploaded file metadata (renamed from documents in v3.0)

**Total Phase 1 Tables:** 18

**Phase 2 Tables (Future):**
- notifications - In-app notification system
- audit_logs - System-wide audit trail

---

## Table Definitions

### 1. roles

**Purpose:** Define system roles (automatic and assigned)

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| role_id | INT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| role_key | VARCHAR(50) | NOT NULL, UNIQUE | Role identifier (employee, manager, admin, hr, reviewer) |
| role_name | VARCHAR(100) | NOT NULL | Display name |
| role_type | ENUM('automatic', 'assigned') | NOT NULL | Automatic (derived) or Assigned (manual) |
| description | TEXT | NULL | Role description |
| is_active | TINYINT(1) | NOT NULL, DEFAULT 1 | Active status |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP ON UPDATE | Update time |

**Indexes:**
- PRIMARY KEY: `role_id`
- UNIQUE KEY: `role_key`

**Seed Data:**
```sql
INSERT INTO roles (role_key, role_name, role_type, description) VALUES
('employee', 'Employee', 'automatic', 'All employees - automatically assigned when added to employees table'),
('manager', 'Manager', 'automatic', 'Employees with direct reports - automatically assigned'),
('admin', 'Administrator', 'assigned', 'System administrators with full access - manually assigned'),
('hr', 'HR', 'assigned', 'HR team members - manually assigned'),
('reviewer', 'Reviewer', 'assigned', 'Designated appraisal reviewers - manually assigned');
```

**Notes:**
- **Automatic roles:** Derived from organizational data (employee table presence, manager_id references)
- **Assigned roles:** Manually assigned by admins via user_roles table
- Total 5 predefined roles (cannot add/delete, only activate/deactivate)

---

### 2. permissions

**Purpose:** Define granular permission definitions

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| permission_id | INT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| permission_key | VARCHAR(100) | NOT NULL, UNIQUE | Unique key (e.g., 'goals.set', 'appraisal.rate') |
| permission_name | VARCHAR(255) | NOT NULL | Display name (e.g., 'Set Goals') |
| module | VARCHAR(50) | NOT NULL | Module grouping (appraisals, admin, reports, reviews) |
| description | TEXT | NULL | Detailed description |
| is_active | TINYINT(1) | NOT NULL, DEFAULT 1 | Active status |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP ON UPDATE | Update time |

**Indexes:**
- PRIMARY KEY: `permission_id`
- UNIQUE KEY: `permission_key`
- INDEX: `module`

**Sample Permissions (50 total):**

**Employee Permissions:**
```sql
('appraisal.view_own', 'View Own Appraisal', 'appraisals', 'View own appraisal details'),
('appraisal.self_assess', 'Submit Self-Assessment', 'appraisals', 'Complete self-assessment'),
('goals.view_own', 'View Own Goals', 'appraisals', 'View own goals'),
('documents.upload', 'Upload Documents', 'appraisals', 'Upload supporting documents'),
('appraisal.acknowledge', 'Acknowledge Appraisal', 'appraisals', 'Acknowledge completed appraisal'),
('feedback.provide_360', 'Provide 360 Feedback', 'appraisals', 'Provide peer feedback'),
('reports.view_own', 'View Own Performance', 'reports', 'View own performance history')
```

**Manager Permissions:**
```sql
('team.view', 'View Team', 'appraisals', 'View team members'),
('goals.set', 'Set Goals', 'appraisals', 'Set employee goals'),
('competencies.select', 'Select Competencies', 'appraisals', 'Select competencies'),
('appraisal.rate', 'Rate Employee', 'appraisals', 'Rate employee performance'),
('feedback.request_360', 'Request 360 Feedback', 'appraisals', 'Request peer feedback'),
('appraisal.share', 'Share Appraisal', 'appraisals', 'Share with employee'),
('reports.view_team', 'View Team Reports', 'reports', 'View team reports'),
('reports.view_department', 'View Department Reports', 'reports', 'View department analytics')
```

**Admin Permissions:**
```sql
('admin.access', 'Access Admin Panel', 'admin', 'Access administration section'),
('cycles.manage', 'Manage Cycles', 'admin', 'Create/edit cycles'),
('cycles.close', 'Close Cycles', 'admin', 'Close appraisal cycles'),
('employees.manage', 'Manage Employees', 'admin', 'Add/edit employees'),
('departments.manage', 'Manage Departments', 'admin', 'Manage departments'),
('competencies.manage', 'Manage Competencies', 'admin', 'Manage competency library'),
('data.import', 'Import Data', 'admin', 'Bulk import'),
('data.export', 'Export Data', 'admin', 'Export data'),
('reports.view_organization', 'View Organization Reports', 'reports', 'View org reports')
```

**Reviewer Permissions:**
```sql
('appraisal.review', 'Review Appraisals', 'reviews', 'Review appraisals'),
('appraisal.approve', 'Approve Appraisals', 'reviews', 'Approve appraisals'),
('appraisal.reject', 'Reject Appraisals', 'reviews', 'Request revision')
```

---

### 3. role_permissions

**Purpose:** Define default permissions for each role

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| role_id | INT UNSIGNED | NOT NULL, FK → roles(role_id) | Role reference |
| permission_id | INT UNSIGNED | NOT NULL, FK → permissions(permission_id) | Permission reference |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Creation time |

**Indexes:**
- PRIMARY KEY: `(role_id, permission_id)`
- FOREIGN KEY: `role_id` → `roles(role_id)` ON DELETE CASCADE
- FOREIGN KEY: `permission_id` → `permissions(permission_id)` ON DELETE CASCADE

**Notes:**
- Each role has a set of default permissions
- Manager role includes all Employee permissions + Manager-specific permissions
- Admin and HR roles are separate (don't include Employee permissions by default)
- Reviewers get review-specific permissions only
- Seed data maps ~10-15 permissions per role

**Example:**
```sql
-- Employee role gets 7 permissions
INSERT INTO role_permissions (role_id, permission_id)
SELECT r.role_id, p.permission_id FROM roles r, permissions p
WHERE r.role_key = 'employee'
AND p.permission_key IN (
    'appraisal.view_own', 'appraisal.self_assess', 'goals.view_own',
    'documents.upload', 'appraisal.acknowledge', 'feedback.provide_360', 'reports.view_own'
);

-- Manager role gets 13 permissions (7 employee + 6 manager)
INSERT INTO role_permissions (role_id, permission_id)
SELECT r.role_id, p.permission_id FROM roles r, permissions p
WHERE r.role_key = 'manager'
AND p.permission_key IN (
    'appraisal.view_own', 'appraisal.self_assess', 'goals.view_own',
    'documents.upload', 'appraisal.acknowledge', 'feedback.provide_360', 'reports.view_own',
    'team.view', 'goals.set', 'competencies.select', 'appraisal.rate',
    'feedback.request_360', 'appraisal.share', 'reports.view_team', 'reports.view_department'
);
```

---

### 4. user_roles

**Purpose:** Track assigned roles (Admin, HR, Reviewer only - NOT Employee/Manager)

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| user_id | INT UNSIGNED | NOT NULL, FK → employees(employee_id) | Employee reference |
| role_id | INT UNSIGNED | NOT NULL, FK → roles(role_id) | Role reference |
| assigned_by | INT UNSIGNED | NOT NULL, FK → employees(employee_id) | Who assigned this role |
| assigned_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Assignment time |
| notes | TEXT | NULL | Reason for assignment |

**Indexes:**
- PRIMARY KEY: `(user_id, role_id)`
- INDEX: `assigned_by`
- FOREIGN KEY: `user_id` → `employees(employee_id)` ON DELETE CASCADE
- FOREIGN KEY: `role_id` → `roles(role_id)` ON DELETE CASCADE
- FOREIGN KEY: `assigned_by` → `employees(employee_id)`

**Notes:**
- **Only for assigned roles:** admin, hr, reviewer
- **NOT for automatic roles:** employee, manager (these are derived from employees table)
- Employee can have multiple assigned roles (e.g., Admin + HR + Reviewer)
- Full audit trail with assigned_by and notes
- Example: John is Admin + Reviewer but NOT stored as Employee/Manager here

---

### 5. user_permissions

**Purpose:** Permission overrides (grant/revoke for exceptional cases)

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| user_permission_id | INT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| user_id | INT UNSIGNED | NOT NULL, FK → employees(employee_id) | Employee reference |
| permission_id | INT UNSIGNED | NOT NULL, FK → permissions(permission_id) | Permission reference |
| permission_type | ENUM('grant', 'revoke') | NOT NULL | Grant or revoke |
| granted_by | INT UNSIGNED | NOT NULL, FK → employees(employee_id) | Who made the change |
| granted_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Change timestamp |
| reason | TEXT | NOT NULL | Justification (mandatory) |
| expires_at | TIMESTAMP | NULL | Optional expiration date |

**Indexes:**
- PRIMARY KEY: `user_permission_id`
- UNIQUE KEY: `(user_id, permission_id)`
- INDEX: `granted_by`
- INDEX: `expires_at`
- FOREIGN KEY: `user_id` → `employees(employee_id)` ON DELETE CASCADE
- FOREIGN KEY: `permission_id` → `permissions(permission_id)` ON DELETE CASCADE
- FOREIGN KEY: `granted_by` → `employees(employee_id)`

**Notes:**
- **Rare exceptions only:** Most permissions come from roles
- **Grant:** Add permission not in user's roles (e.g., give non-admin employee cycles.manage temporarily)
- **Revoke:** Remove permission from user's roles (e.g., suspend appraisal access during disciplinary action)
- **Mandatory reason:** All grants/revokes must be justified
- **Optional expiration:** Auto-revoke after date (for temporary grants)
- **Full audit:** Who, what, when, why all tracked
- **Overrides roles:** user_permissions takes precedence over role_permissions

**Example:**
```sql
-- Grant cycle management to employee 205 (not admin) until Dec 31
INSERT INTO user_permissions
(user_id, permission_id, permission_type, granted_by, reason, expires_at)
SELECT 205, p.permission_id, 'grant', 1, 'HR backup during Sarah leave', '2025-12-31'
FROM permissions p WHERE p.permission_key = 'cycles.manage';

-- Revoke self-assessment for employee 312 (disciplinary)
INSERT INTO user_permissions
(user_id, permission_id, permission_type, granted_by, reason)
SELECT 312, p.permission_id, 'revoke', 1, 'Performance improvement plan - appraisal suspended'
FROM permissions p WHERE p.permission_key = 'appraisal.self_assess';
```

---

### 6. departments

**Purpose:** Organizational department hierarchy

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| department_id | INT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| department_code | VARCHAR(50) | NOT NULL, UNIQUE | Department code |
| department_name | VARCHAR(255) | NOT NULL | Department name |
| parent_department_id | INT UNSIGNED | NULL, FK → departments(department_id) | Parent department |
| department_head_id | INT UNSIGNED | NULL, FK → employees(employee_id) | Department head |
| description | TEXT | NULL | Department description |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP ON UPDATE | Update time |
| created_by | INT UNSIGNED | NOT NULL | employee_id reference |
| updated_by | INT UNSIGNED | NULL | employee_id reference |
| is_deleted | TINYINT(1) | DEFAULT 0 | Soft delete flag |
| deleted_at | TIMESTAMP | NULL | Deletion time |
| deleted_by | INT UNSIGNED | NULL | employee_id reference |

**Indexes:**
- PRIMARY KEY: `department_id`
- UNIQUE KEY: `department_code`
- INDEX: `parent_department_id`
- INDEX: `is_deleted`
- FOREIGN KEY: `parent_department_id` → `departments(department_id)` ON DELETE RESTRICT
- FOREIGN KEY: `department_head_id` → `employees(employee_id)` ON DELETE SET NULL

**Notes:**
- Self-referencing for hierarchy
- Root departments have parent_department_id = NULL
- Cannot delete if child departments exist (RESTRICT)

---

### 7. employees

**Purpose:** Employee master data with reporting hierarchy (linked to KaizenAuth)

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| employee_id | INT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| kaizen_auth_username | VARCHAR(100) | NOT NULL, UNIQUE | KaizenAuth username |
| kaizen_auth_email | VARCHAR(255) | NOT NULL, UNIQUE | KaizenAuth email |
| first_name | VARCHAR(100) | NOT NULL | First name |
| last_name | VARCHAR(100) | NOT NULL | Last name |
| employee_code | VARCHAR(50) | NOT NULL, UNIQUE | Employee code (e.g., EMP-2024-001) |
| department_id | INT UNSIGNED | NOT NULL, FK → departments(department_id) | Department |
| manager_id | INT UNSIGNED | NULL, FK → employees(employee_id) | Direct manager (null for top executives) |
| designation | VARCHAR(100) | NULL | Job title |
| join_date | DATE | NOT NULL | Joining date |
| status | ENUM('active', 'inactive', 'exited') | NOT NULL, DEFAULT 'active' | Employment status |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP ON UPDATE | Update time |
| created_by | INT UNSIGNED | NOT NULL | Employee ID who created |
| updated_by | INT UNSIGNED | NULL | Employee ID who updated |
| is_deleted | TINYINT(1) | DEFAULT 0 | Soft delete flag |
| deleted_at | TIMESTAMP | NULL | Deletion time |
| deleted_by | INT UNSIGNED | NULL | Employee ID who deleted |

**Indexes:**
- PRIMARY KEY: `employee_id`
- UNIQUE KEY: `kaizen_auth_username`
- UNIQUE KEY: `kaizen_auth_email`
- UNIQUE KEY: `employee_code`
- INDEX: `department_id`
- INDEX: `manager_id`
- INDEX: `(status, is_deleted)`
- FOREIGN KEY: `department_id` → `departments(department_id)` ON DELETE RESTRICT
- FOREIGN KEY: `manager_id` → `employees(employee_id)` ON DELETE RESTRICT

**Notes:**
- **KaizenAuth Link:** kaizen_auth_username and kaizen_auth_email link to KaizenAuth for authentication
- **No separate users table:** Employee data is sufficient (all AMS users are employees)
- **Self-referencing hierarchy:** manager_id points to another employee
- **Top-level executives:** Have manager_id = NULL
- **Automatic Employee role:** Every record grants Employee role automatically
- **Automatic Manager role:** COUNT(direct reports) > 0 grants Manager role automatically
- **Created/Updated by:** References employee_id (not external user ID)

---

### 8. appraisal_cycles

**Purpose:** Define performance review cycles

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| cycle_id | INT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| cycle_name | VARCHAR(255) | NOT NULL, UNIQUE | Cycle name (e.g., "Annual 2025") |
| cycle_year | YEAR | NOT NULL | Calendar year |
| goal_setting_start_date | DATE | NOT NULL | Goal setting period start |
| goal_setting_end_date | DATE | NOT NULL | Goal setting period end |
| evaluation_start_date | DATE | NOT NULL | Evaluation period start |
| evaluation_end_date | DATE | NOT NULL | Evaluation period end |
| cycle_end_date | DATE | NOT NULL | Overall cycle end date |
| status | ENUM('draft', 'active', 'closed') | NOT NULL, DEFAULT 'draft' | Cycle status |
| force_closed | TINYINT(1) | DEFAULT 0 | Force closed by admin |
| force_close_reason | TEXT | NULL | Reason for force close |
| force_closed_by | INT UNSIGNED | NULL | employee_id reference |
| force_closed_at | TIMESTAMP | NULL | Force close timestamp |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP ON UPDATE | Update time |
| created_by | INT UNSIGNED | NOT NULL | employee_id reference |
| updated_by | INT UNSIGNED | NULL | employee_id reference |
| is_deleted | TINYINT(1) | DEFAULT 0 | Soft delete flag |
| deleted_at | TIMESTAMP | NULL | Deletion time |
| deleted_by | INT UNSIGNED | NULL | employee_id reference |

**Indexes:**
- PRIMARY KEY: `cycle_id`
- UNIQUE KEY: `cycle_name`
- INDEX: `cycle_year`, `status`
- INDEX: `is_deleted`

**Constraints:**
- CHECK: `evaluation_start_date > goal_setting_end_date` (no overlap)
- CHECK: `cycle_end_date >= evaluation_end_date`

**Notes:**
- Phase 1: Only one active cycle allowed at a time (business rule enforced in application)
- Unique cycle_name ensures no duplicate cycles
- Phase 2: May support multiple simultaneous cycles

---

### 9. competencies_master

**Purpose:** Organization-wide competency library

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| competency_id | INT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| competency_code | VARCHAR(50) | NOT NULL, UNIQUE | Competency code |
| competency_name | VARCHAR(255) | NOT NULL | Competency name |
| description | TEXT | NULL | Detailed description |
| category | ENUM('technical', 'behavioral', 'leadership', 'core') | NOT NULL | Competency category |
| status | ENUM('active', 'inactive') | NOT NULL, DEFAULT 'active' | Status |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP ON UPDATE | Update time |
| created_by | INT UNSIGNED | NOT NULL | employee_id reference |
| updated_by | INT UNSIGNED | NULL | employee_id reference |
| is_deleted | TINYINT(1) | DEFAULT 0 | Soft delete flag |
| deleted_at | TIMESTAMP | NULL | Deletion time |
| deleted_by | INT UNSIGNED | NULL | employee_id reference |

**Indexes:**
- PRIMARY KEY: `competency_id`
- UNIQUE KEY: `competency_code`
- INDEX: `category`, `status`
- INDEX: `is_deleted`

**Sample Data:**
```
Technical: Programming, Database Design, System Architecture
Behavioral: Communication, Teamwork, Conflict Resolution
Leadership: Strategic Thinking, People Management, Decision Making
Core: Customer Focus, Innovation, Quality Orientation
```

**Notes:**
- Maximum 7 competencies can be assigned per employee appraisal (business rule)
- Competencies can be filtered by category during selection

---

### 10. appraisals

**Purpose:** Main appraisal records (one per employee per cycle)

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| appraisal_id | INT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| cycle_id | INT UNSIGNED | NOT NULL, FK → appraisal_cycles(cycle_id) | Appraisal cycle |
| employee_id | INT UNSIGNED | NOT NULL, FK → employees(employee_id) | Employee being appraised |
| manager_id | INT UNSIGNED | NOT NULL, FK → employees(employee_id) | Manager/appraiser |
| reviewer_id | INT UNSIGNED | NOT NULL, FK → employees(employee_id) | Reviewer |
| status | ENUM('goal_setting', 'in_progress', 'employee_submitted', 'manager_rating', '360_feedback', 'pending_review', 'revision_requested', 'approved', 'shared', 'acknowledged', 'closed') | NOT NULL, DEFAULT 'goal_setting' | Current status |
| employee_self_assessment_submitted | TINYINT(1) | DEFAULT 0 | Employee submitted flag |
| employee_self_assessment_date | TIMESTAMP | NULL | Employee submission time |
| manager_rating_submitted | TINYINT(1) | DEFAULT 0 | Manager submitted flag |
| manager_rating_date | TIMESTAMP | NULL | Manager submission time |
| manager_overall_comments | TEXT | NULL | Manager's overall comments on appraisal |
| reviewer_approved | TINYINT(1) | DEFAULT 0 | Reviewer approved flag |
| reviewer_approved_date | TIMESTAMP | NULL | Reviewer approval time |
| approved_by | INT UNSIGNED | NULL, FK → employees(employee_id) | Employee who approved (may differ from reviewer_id) |
| shared_with_employee | TINYINT(1) | DEFAULT 0 | Manager shared with employee |
| shared_date | TIMESTAMP | NULL | Share timestamp |
| employee_acknowledged | TINYINT(1) | DEFAULT 0 | Employee acknowledged |
| employee_acknowledged_date | TIMESTAMP | NULL | Acknowledgment time |
| employee_acknowledgment_comments | TEXT | NULL | Employee comments on acknowledgment |
| goals_locked | TINYINT(1) | DEFAULT 0 | Goals locked flag (locked after employee submits) |
| goals_locked_date | TIMESTAMP | NULL | Goals lock timestamp |
| goal_score | DECIMAL(5,2) | NULL | Calculated goal score (weighted average) |
| competency_score | DECIMAL(5,2) | NULL | Calculated competency score (simple average) |
| overall_rating | DECIMAL(5,2) | NULL | Overall rating (average of goal + competency) |
| revision_count | INT | DEFAULT 0 | Number of times sent back by reviewer |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP ON UPDATE | Update time |
| created_by | INT UNSIGNED | NOT NULL | employee_id reference |
| updated_by | INT UNSIGNED | NULL | employee_id reference |
| is_deleted | TINYINT(1) | DEFAULT 0 | Soft delete flag |
| deleted_at | TIMESTAMP | NULL | Deletion time |
| deleted_by | INT UNSIGNED | NULL | employee_id reference |

**Indexes:**
- PRIMARY KEY: `appraisal_id`
- UNIQUE KEY: `(cycle_id, employee_id)` (one appraisal per employee per cycle)
- INDEX: `employee_id`
- INDEX: `manager_id`
- INDEX: `reviewer_id`
- INDEX: `status`
- INDEX: `is_deleted`
- FOREIGN KEY: `cycle_id` → `appraisal_cycles(cycle_id)` ON DELETE CASCADE
- FOREIGN KEY: `employee_id` → `employees(employee_id)` ON DELETE CASCADE
- FOREIGN KEY: `manager_id` → `employees(employee_id)` ON DELETE RESTRICT
- FOREIGN KEY: `reviewer_id` → `employees(employee_id)` ON DELETE RESTRICT
- FOREIGN KEY: `approved_by` → `employees(employee_id)` ON DELETE SET NULL

**Notes:**
- Central table linking all appraisal components
- Tracks complete workflow state through status field
- Many boolean flags for workflow checkpoints
- Goals locked after employee submits self-assessment (PERMANENT)
- Scores calculated after manager rating: Goal Score (weighted), Competency Score (average), Overall (combined)

---

### 11. goals

**Purpose:** Employee goals with weightage

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| goal_id | INT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| appraisal_id | INT UNSIGNED | NOT NULL, FK → appraisals(appraisal_id) | Appraisal reference |
| goal_title | VARCHAR(255) | NOT NULL | Goal title |
| goal_description | TEXT | NULL | Detailed description |
| weightage_percent | DECIMAL(5,2) | NOT NULL | Weightage (must total 100 across all goals) |
| target | TEXT | NULL | Target/success criteria |
| measurement_criteria | TEXT | NULL | How to measure achievement |
| display_order | INT | DEFAULT 0 | Display order (for UI sorting) |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP ON UPDATE | Update time |
| created_by | INT UNSIGNED | NOT NULL | employee_id reference |
| updated_by | INT UNSIGNED | NULL | employee_id reference |
| is_deleted | TINYINT(1) | DEFAULT 0 | Soft delete flag |
| deleted_at | TIMESTAMP | NULL | Deletion time |
| deleted_by | INT UNSIGNED | NULL | employee_id reference |

**Indexes:**
- PRIMARY KEY: `goal_id`
- INDEX: `appraisal_id`
- INDEX: `is_deleted`
- FOREIGN KEY: `appraisal_id` → `appraisals(appraisal_id)` ON DELETE CASCADE

**Constraints:**
- CHECK: `weightage_percent > 0 AND weightage_percent <= 100`
- Application-level: SUM(weightage_percent) per appraisal_id must equal exactly 100
- Application-level: Minimum 1 goal, maximum 10 goals per appraisal

**Notes:**
- 1-10 goals per appraisal (business rule enforced in application)
- Total weightage must equal exactly 100%
- Editable by manager until employee submits self-assessment
- Once employee submits self-assessment, goals become LOCKED (cannot be modified)

---

### 12. goal_ratings

**Purpose:** Ratings for goals (self and manager)

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | INT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| goal_id | INT UNSIGNED | NOT NULL, FK → goals(id) | Goal reference |
| appraisal_id | INT UNSIGNED | NOT NULL, FK → appraisals(id) | Appraisal reference (denormalized for speed) |
| rater_type | ENUM('self', 'manager') | NOT NULL | Who rated |
| rater_id | INT UNSIGNED | NOT NULL | KaizenAuth user ID of rater |
| rating | TINYINT | NOT NULL | Rating (1-5) |
| comments | TEXT | NULL | Rating comments |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP ON UPDATE | Update time |

**Indexes:**
- PRIMARY KEY: `id`
- UNIQUE KEY: `goal_id, rater_type` (one rating per goal per rater type)
- INDEX: `appraisal_id`
- INDEX: `rater_type`
- FOREIGN KEY: `goal_id` → `goals(id)` ON DELETE CASCADE
- FOREIGN KEY: `appraisal_id` → `appraisals(id)` ON DELETE CASCADE

**Constraints:**
- CHECK: `rating >= 1 AND rating <= 5`

---

### 13. goal_audit_log

**Purpose:** Track all goal modifications

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | INT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| goal_id | INT UNSIGNED | NOT NULL, FK → goals(id) | Goal reference |
| appraisal_id | INT UNSIGNED | NOT NULL, FK → appraisals(id) | Appraisal reference |
| change_type | ENUM('created', 'updated', 'deleted') | NOT NULL | Type of change |
| field_changed | VARCHAR(100) | NULL | Which field changed |
| old_value | TEXT | NULL | Old value (JSON) |
| new_value | TEXT | NULL | New value (JSON) |
| changed_by | INT UNSIGNED | NOT NULL | KaizenAuth user ID |
| changed_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Change timestamp |

**Indexes:**
- PRIMARY KEY: `id`
- INDEX: `goal_id`
- INDEX: `appraisal_id`
- INDEX: `changed_at`
- FOREIGN KEY: `goal_id` → `goals(id)` ON DELETE CASCADE
- FOREIGN KEY: `appraisal_id` → `appraisals(id)` ON DELETE CASCADE

**Notes:**
- Complete audit trail for goal changes
- Visible to employee when goals modified
- Used for notifications

---

### 14. employee_competencies

**Purpose:** Competencies assigned to employee for specific appraisal

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | INT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| appraisal_id | INT UNSIGNED | NOT NULL, FK → appraisals(id) | Appraisal reference |
| competency_id | INT UNSIGNED | NOT NULL, FK → competencies_master(id) | Competency reference |
| display_order | INT | DEFAULT 0 | Display order |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Creation time |
| created_by | INT UNSIGNED | NOT NULL | KaizenAuth user ID |

**Indexes:**
- PRIMARY KEY: `id`
- UNIQUE KEY: `appraisal_id, competency_id` (no duplicate competencies)
- INDEX: `competency_id`
- FOREIGN KEY: `appraisal_id` → `appraisals(id)` ON DELETE CASCADE
- FOREIGN KEY: `competency_id` → `competencies_master(id)` ON DELETE RESTRICT

**Constraints:**
- Application-level: Max 7 competencies per appraisal

**Notes:**
- Manager selects from competencies_master
- Max 7 competencies per employee appraisal

---

### 15. competency_ratings

**Purpose:** Ratings for competencies (self and manager)

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | INT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| employee_competency_id | INT UNSIGNED | NOT NULL, FK → employee_competencies(id) | Competency assignment |
| appraisal_id | INT UNSIGNED | NOT NULL, FK → appraisals(id) | Appraisal reference (denormalized) |
| competency_id | INT UNSIGNED | NOT NULL, FK → competencies_master(id) | Competency reference (denormalized) |
| rater_type | ENUM('self', 'manager') | NOT NULL | Who rated |
| rater_id | INT UNSIGNED | NOT NULL | KaizenAuth user ID of rater |
| rating | TINYINT | NOT NULL | Rating (1-5) |
| comments | TEXT | NOT NULL | Mandatory comments |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP ON UPDATE | Update time |

**Indexes:**
- PRIMARY KEY: `id`
- UNIQUE KEY: `employee_competency_id, rater_type`
- INDEX: `appraisal_id`
- INDEX: `rater_type`
- FOREIGN KEY: `employee_competency_id` → `employee_competencies(id)` ON DELETE CASCADE
- FOREIGN KEY: `appraisal_id` → `appraisals(id)` ON DELETE CASCADE
- FOREIGN KEY: `competency_id` → `competencies_master(id)` ON DELETE RESTRICT

**Constraints:**
- CHECK: `rating >= 1 AND rating <= 5`
- CHECK: `LENGTH(comments) > 0` (mandatory comments)

---

### 16. feedback_360

**Purpose:** 360-degree feedback records with structured ratings

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| feedback_360_id | INT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| appraisal_id | INT UNSIGNED | NOT NULL, FK → appraisals(appraisal_id) | Appraisal reference |
| reviewer_id | INT UNSIGNED | NOT NULL, FK → employees(employee_id) | Person providing feedback |
| requested_by | INT UNSIGNED | NOT NULL, FK → employees(employee_id) | Manager who requested feedback |
| requested_at | TIMESTAMP | NOT NULL | Request timestamp |
| status | ENUM('requested', 'in_progress', 'completed') | NOT NULL, DEFAULT 'requested' | Feedback status |
| goal_ratings | JSON | NULL | Goal ratings array: [{"goal_id": 1, "rating": 4, "comments": "..."}] |
| competency_ratings | JSON | NULL | Competency ratings array: [{"competency_id": 1, "rating": 5, "comments": "..."}] |
| overall_comments | TEXT | NULL | Overall free-form comments |
| submitted_at | TIMESTAMP | NULL | Submission timestamp |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Creation time |
| updated_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP ON UPDATE | Update time |

**Indexes:**
- PRIMARY KEY: `feedback_360_id`
- INDEX: `appraisal_id`
- INDEX: `reviewer_id`
- INDEX: `requested_by`
- INDEX: `status`
- FOREIGN KEY: `appraisal_id` → `appraisals(appraisal_id)` ON DELETE CASCADE
- FOREIGN KEY: `reviewer_id` → `employees(employee_id)` ON DELETE RESTRICT
- FOREIGN KEY: `requested_by` → `employees(employee_id)` ON DELETE RESTRICT

**JSON Structure:**

goal_ratings:
```json
[
  {"goal_id": 1, "rating": 4, "comments": "Excellent progress on this goal"},
  {"goal_id": 2, "rating": 5, "comments": "Outstanding achievement"}
]
```

competency_ratings:
```json
[
  {"competency_id": 1, "rating": 5, "comments": "Demonstrates exceptional expertise"},
  {"competency_id": 2, "rating": 4, "comments": "Great team player"}
]
```

**Notes:**
- Named feedback (not anonymous)
- Manager can request feedback from up to 5 peers maximum (business rule)
- Ratings stored as JSON for flexibility
- Comments are MANDATORY for competency ratings (min 10 chars)
- Comments are OPTIONAL for goal ratings
- Status workflow: requested → in_progress (when reviewer starts) → completed (when submitted)

---

### 17. appraisal_revisions

**Purpose:** Track reviewer approvals and revision requests

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| revision_id | INT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| appraisal_id | INT UNSIGNED | NOT NULL, FK → appraisals(appraisal_id) | Appraisal reference |
| reviewer_id | INT UNSIGNED | NOT NULL, FK → employees(employee_id) | Reviewer |
| action | ENUM('approved', 'revision_requested') | NOT NULL | Action taken |
| comments | TEXT | NULL | Reviewer's comments |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Action timestamp |

**Indexes:**
- PRIMARY KEY: `revision_id`
- INDEX: `appraisal_id`
- INDEX: `reviewer_id`
- INDEX: `created_at`
- FOREIGN KEY: `appraisal_id` → `appraisals(appraisal_id)` ON DELETE CASCADE
- FOREIGN KEY: `reviewer_id` → `employees(employee_id)` ON DELETE RESTRICT

**Notes:**
- Complete history of reviewer actions
- Unlimited revisions tracked (each revision_requested action increments appraisals.revision_count)
- Comments mandatory when action = 'revision_requested' (min 20 chars)
- Comments optional when action = 'approved'
- Each row represents a single reviewer action (approve or request revision)

---

### 18. appraisal_status_history

**Purpose:** Track all status changes for appraisal

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | INT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| appraisal_id | INT UNSIGNED | NOT NULL, FK → appraisals(id) | Appraisal reference |
| from_status | VARCHAR(50) | NULL | Previous status |
| to_status | VARCHAR(50) | NOT NULL | New status |
| changed_by | INT UNSIGNED | NOT NULL | KaizenAuth user ID |
| changed_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Change timestamp |
| comments | TEXT | NULL | Change comments |

**Indexes:**
- PRIMARY KEY: `id`
- INDEX: `appraisal_id`
- INDEX: `changed_at`
- FOREIGN KEY: `appraisal_id` → `appraisals(id)` ON DELETE CASCADE

**Notes:**
- Complete audit trail of workflow progression
- Used for analytics and debugging

---

### 19. appraisal_documents

**Purpose:** Store metadata for uploaded appraisal documents

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| document_id | INT UNSIGNED | PK, AUTO_INCREMENT | Primary key |
| appraisal_id | INT UNSIGNED | NOT NULL, FK → appraisals(appraisal_id) | Appraisal reference |
| uploaded_by | INT UNSIGNED | NOT NULL, FK → employees(employee_id) | Employee who uploaded |
| file_name | VARCHAR(255) | NOT NULL | Original file name |
| stored_file_name | VARCHAR(255) | NOT NULL, UNIQUE | Stored file name (unique, timestamped) |
| file_path | VARCHAR(500) | NOT NULL | Full file path |
| file_type | VARCHAR(50) | NOT NULL | MIME type |
| file_extension | VARCHAR(10) | NOT NULL | File extension (.pdf, .doc, etc.) |
| file_size | INT | NOT NULL | File size in bytes |
| uploaded_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Upload timestamp |
| is_deleted | TINYINT(1) | DEFAULT 0 | Soft delete flag |
| deleted_at | TIMESTAMP | NULL | Deletion time |
| deleted_by | INT UNSIGNED | NULL, FK → employees(employee_id) | Employee who deleted |

**Indexes:**
- PRIMARY KEY: `document_id`
- INDEX: `appraisal_id`
- INDEX: `uploaded_by`
- INDEX: `is_deleted`
- UNIQUE KEY: `stored_file_name`
- FOREIGN KEY: `appraisal_id` → `appraisals(appraisal_id)` ON DELETE CASCADE
- FOREIGN KEY: `uploaded_by` → `employees(employee_id)` ON DELETE RESTRICT
- FOREIGN KEY: `deleted_by` → `employees(employee_id)` ON DELETE SET NULL

**Constraints:**
- CHECK: `file_size <= 10485760` (10 MB max per file)
- Application-level: Max 20 files per appraisal
- Application-level: Allowed extensions: .pdf, .doc, .docx, .xls, .xlsx, .csv, .jpg, .png, .ppt, .pptx

**Notes:**
- Physical files stored outside database in /uploads/appraisal_documents/
- Stored file name format: {appraisal_id}_{timestamp}_{random}.{ext}
- Soft delete to preserve audit trail
- Employee can upload documents throughout the appraisal cycle

---

## Phase 2 Tables (Future Implementation)

The following tables will be implemented in Phase 2:

### notifications (Phase 2)

**Purpose:** In-app notification system

**Key Features:**
- Real-time notifications for workflow events
- Email integration
- Notification types: goals_modified, appraisal_submitted_for_review, feedback_360_requested, appraisal_shared, appraisal_rejected, deadline_approaching, deadline_missed
- Auto-expire after 30 days

### audit_logs (Phase 2)

**Purpose:** System-wide audit trail

**Key Features:**
- Complete activity tracking
- IP address and user agent logging
- 7-year retention for compliance
- Used for security monitoring and compliance audits

---

## Relationships

### One-to-One Relationships

1. **users → employees**
   - One user account maps to one employee record
   - FK: `employees.user_id` → `users.id`

### One-to-Many Relationships

2. **departments → departments** (parent-child)
   - One department can have multiple child departments
   - FK: `departments.parent_department_id` → `departments.id`

3. **employees → employees** (manager-report)
   - One employee (manager) manages multiple employees
   - FK: `employees.manager_id` → `employees.id`

4. **employees → departments** (department head)
   - One employee heads one department
   - FK: `departments.department_head_id` → `employees.id`

5. **departments → employees**
   - One department has multiple employees
   - FK: `employees.department_id` → `departments.id`

6. **appraisal_cycles → appraisals**
   - One cycle contains multiple appraisals
   - FK: `appraisals.cycle_id` → `appraisal_cycles.id`

7. **employees → appraisals** (as employee)
   - One employee has multiple appraisals (across cycles)
   - FK: `appraisals.employee_id` → `employees.id`

8. **employees → appraisals** (as manager)
   - One manager conducts multiple appraisals
   - FK: `appraisals.manager_id` → `employees.id`

9. **employees → appraisals** (as reviewer)
   - One reviewer reviews multiple appraisals
   - FK: `appraisals.reviewer_id` → `employees.id`

10. **appraisals → goals**
    - One appraisal has multiple goals
    - FK: `goals.appraisal_id` → `appraisals.id`

11. **goals → goal_ratings**
    - One goal has multiple ratings (self, manager)
    - FK: `goal_ratings.goal_id` → `goals.id`

12. **goals → goal_audit_log**
    - One goal has multiple audit entries
    - FK: `goal_audit_log.goal_id` → `goals.id`

13. **appraisals → employee_competencies**
    - One appraisal has multiple competencies assigned
    - FK: `employee_competencies.appraisal_id` → `appraisals.id`

14. **competencies_master → employee_competencies**
    - One competency from master can be assigned to multiple appraisals
    - FK: `employee_competencies.competency_id` → `competencies_master.id`

15. **employee_competencies → competency_ratings**
    - One competency assignment has multiple ratings (self, manager)
    - FK: `competency_ratings.employee_competency_id` → `employee_competencies.id`

16. **appraisals → feedback_360**
    - One appraisal has multiple 360 feedback entries
    - FK: `feedback_360.appraisal_id` → `appraisals.id`

17. **employees → feedback_360** (as reviewer)
    - One employee can provide multiple 360 feedbacks
    - FK: `feedback_360.reviewer_id` → `employees.id`

18. **appraisals → appraisal_revisions**
    - One appraisal has multiple revision entries
    - FK: `appraisal_revisions.appraisal_id` → `appraisals.id`

19. **appraisals → appraisal_status_history**
    - One appraisal has multiple status changes
    - FK: `appraisal_status_history.appraisal_id` → `appraisals.id`

20. **appraisals → documents**
    - One appraisal has multiple documents
    - FK: `documents.appraisal_id` → `appraisals.id`

21. **users → notifications**
    - One user has multiple notifications
    - FK: `notifications.user_id` → `users.id`

### Many-to-Many Relationships (via Junction Tables)

22. **roles ↔ permissions** (via role_permissions)
    - One role can have multiple permissions
    - One permission can belong to multiple roles
    - Junction: `role_permissions`

23. **users ↔ roles** (via user_roles)
    - One user can have multiple roles
    - One role can be assigned to multiple users
    - Junction: `user_roles`

---

## Visual Diagram Description

### Layout Recommendations

**Top Section: User Management**
```
[users] ← 1:1 → [employees] → M:1 → [departments]
   ↓                ↑                      ↑
   M:M              ↓                      ↓
   ↓            (self-ref)           (self-ref)
[user_roles]    manager_id        parent_dept_id
   ↓  ↑
   M:M
   ↓  ↑
[roles] ←M:M→ [role_permissions] ←M:M→ [permissions]
```

**Middle Section: Appraisal Cycle & Configuration**
```
[appraisal_cycles] → 1:M → [appraisals] ← M:1 ← [employees] (as employee)
                                ↑          ← M:1 ← [employees] (as manager)
                                ↑          ← M:1 ← [employees] (as reviewer)

[competencies_master] ───────────────────┐
```

**Lower-Left Section: Goals & Ratings**
```
[appraisals] → 1:M → [goals] → 1:M → [goal_ratings]
                        ↓
                        1:M
                        ↓
                   [goal_audit_log]
```

**Lower-Right Section: Competencies & Ratings**
```
[appraisals] → 1:M → [employee_competencies] → 1:M → [competency_ratings]
                              ↑
                            M:1
                              ↓
                   [competencies_master]
```

**Bottom Section: Feedback & Support**
```
[appraisals] → 1:M → [feedback_360]
             → 1:M → [appraisal_revisions]
             → 1:M → [appraisal_status_history]
             → 1:M → [documents]

[users] → 1:M → [notifications]

[audit_logs] (standalone, references all entities)
```

---

## Database Creation Order

Execute schema files in this order:

1. **01_core_tables.sql**
   - users
   - roles
   - permissions
   - role_permissions
   - user_roles

2. **02_master_tables.sql**
   - departments
   - employees
   - competencies_master

3. **03_appraisal_tables.sql**
   - appraisal_cycles
   - appraisals
   - goals
   - goal_ratings
   - goal_audit_log
   - employee_competencies
   - competency_ratings
   - feedback_360
   - appraisal_revisions
   - appraisal_status_history

4. **04_support_tables.sql**
   - documents
   - notifications
   - audit_logs

5. **05_seed_data.sql**
   - Insert default roles
   - Insert default permissions
   - Insert role-permission mappings
   - Insert sample competencies
   - Insert test departments (optional)

---

## Data Integrity Rules

### Cascading Deletes

- **users → employees**: CASCADE (employee deleted if user deleted)
- **appraisal_cycles → appraisals**: CASCADE (appraisals deleted if cycle deleted)
- **appraisals → goals**: CASCADE (goals deleted if appraisal deleted)
- **appraisals → employee_competencies**: CASCADE
- **appraisals → feedback_360**: CASCADE
- **appraisals → documents**: CASCADE
- **roles → role_permissions**: CASCADE
- **users → user_roles**: CASCADE

### Restricted Deletes

- **departments → employees**: RESTRICT (cannot delete department with employees)
- **employees → appraisals** (as manager/reviewer): RESTRICT (cannot delete manager/reviewer with active appraisals)
- **competencies_master → employee_competencies**: RESTRICT (cannot delete competency in use)

### Soft Deletes

All master and transactional tables use soft delete:
- `is_deleted = 1`
- `deleted_at = <timestamp>`
- `deleted_by = <user_id>`

Application queries: `WHERE is_deleted = 0`

---

## Indexes Strategy

### Performance Indexes

- All foreign keys indexed
- Frequent search fields (status, dates, employee_id, department_id)
- Composite indexes where needed (e.g., `user_id, is_read` on notifications)

### Unique Constraints

- Natural keys (codes, email addresses)
- Business rules (one appraisal per employee per cycle)

---

## Change Log

### Version 3.0 - 2025-11-09
**Major Update Based on Phase 1 Mockup Insights:**

**Database Structure Changes:**
- Reduced from 21 to 18 core Phase 1 tables (moved notifications and audit_logs to Phase 2)
- Standardized all primary keys to use descriptive names (employee_id, appraisal_id, etc.)
- Updated all foreign key references to use proper column names

**Table Modifications:**
1. **feedback_360** - Complete restructure:
   - Added JSON fields: goal_ratings, competency_ratings
   - Added status workflow: requested → in_progress → completed
   - Added requested_by and requested_at fields
   - Removed simple text fields in favor of structured ratings

2. **appraisals** - Enhanced workflow tracking:
   - Added manager_overall_comments field
   - Added approved_by field (who approved)
   - Clarified score calculation notes

3. **appraisal_revisions** - Simplified:
   - Changed action ENUM to ('approved', 'revision_requested')
   - Renamed reviewer_comments to comments
   - Removed revision_number (tracked in appraisals.revision_count)

4. **appraisal_documents** - Renamed from documents:
   - Changed PK to document_id
   - Added UNIQUE constraint on stored_file_name
   - Enhanced notes with file naming convention

5. **All tables** - Consistent updates:
   - All created_by/updated_by/deleted_by now reference employee_id
   - All PKs use descriptive names
   - All indexes updated to reference correct column names

**Business Rules Documented:**
- Goal locking after employee submission (PERMANENT)
- Maximum 7 competencies per appraisal
- Maximum 5 reviewers for 360 feedback
- Maximum 20 documents per appraisal
- Weightage must total exactly 100%
- Competency ratings require mandatory comments (min 10 chars)

**Permission System:**
- Clarified HR and Admin are separate roles
- Documented automatic vs assigned roles
- Updated role descriptions

### Version 2.0 - 2025-11-08
- Updated ER diagram with Hybrid RBAC permission model
- Added 5 permission tables (roles, permissions, role_permissions, user_roles, user_permissions)
- Documented automatic roles (Employee, Manager) vs assigned roles (Admin, HR, Reviewer)
- Complete permission seed data defined

### Version 1.0 - 2025-11-07
- Initial ER diagram created
- 16 core appraisal tables defined
- All relationships documented
- Index strategy defined

---

**END OF ER DIAGRAM DOCUMENT**
