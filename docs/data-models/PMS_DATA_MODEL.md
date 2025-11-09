# PMS Data Model - Complete Table Specifications

**Version:** 1.0
**Date:** November 9, 2025
**Database:** kaizenap_ams_db
**Purpose:** Complete DDL and data specifications for all 18 Phase 1 tables

---

## Table of Contents

1. [Overview](#overview)
2. [Database Creation](#database-creation)
3. [Group 1: Permission System (5 tables)](#group-1-permission-system)
4. [Group 2: Organizational Structure (2 tables)](#group-2-organizational-structure)
5. [Group 3: Appraisal Configuration (2 tables)](#group-3-appraisal-configuration)
6. [Group 4: Appraisal Core (1 table)](#group-4-appraisal-core)
7. [Group 5: Goals & Ratings (3 tables)](#group-5-goals--ratings)
8. [Group 6: Competencies & Ratings (2 tables)](#group-6-competencies--ratings)
9. [Group 7: Feedback & Reviews (3 tables)](#group-7-feedback--reviews)
10. [Group 8: Supporting Data (1 table)](#group-8-supporting-data)
11. [Indexes Summary](#indexes-summary)
12. [Sample Data](#sample-data)

---

## Overview

### Database Statistics

- **Total Tables:** 18 (Phase 1 core tables)
- **Database Engine:** InnoDB (for transaction support and foreign key constraints)
- **Character Set:** utf8mb4
- **Collation:** utf8mb4_unicode_ci
- **Time Zone:** UTC (all timestamps)

### Naming Conventions

- **Table Names:** lowercase, underscore-separated (e.g., `appraisal_cycles`)
- **Primary Keys:** {table_name}_id (e.g., `employee_id`, `appraisal_id`)
- **Foreign Keys:** Match the referenced table's PK name
- **Indexes:** idx_{table}_{column(s)} for regular indexes
- **Unique Indexes:** uk_{table}_{column(s)} for unique constraints

### Standard Audit Fields

All tables include:
```sql
created_at          TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
updated_at          TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
created_by          INT UNSIGNED NOT NULL COMMENT 'employee_id reference',
updated_by          INT UNSIGNED NULL COMMENT 'employee_id reference',
is_deleted          TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Soft delete flag',
deleted_at          TIMESTAMP NULL COMMENT 'Deletion timestamp',
deleted_by          INT UNSIGNED NULL COMMENT 'employee_id reference'
```

---

## Database Creation

```sql
-- Create database
CREATE DATABASE IF NOT EXISTS kaizenap_ams_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE kaizenap_ams_db;

-- Set default storage engine
SET default_storage_engine = InnoDB;
```

---

## Group 1: Permission System

### Table 1: roles

**Purpose:** Define the 5 system roles

```sql
CREATE TABLE roles (
    role_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role_key VARCHAR(50) NOT NULL UNIQUE COMMENT 'Unique identifier: employee, manager, admin, hr, reviewer',
    role_name VARCHAR(100) NOT NULL COMMENT 'Display name',
    role_type ENUM('automatic', 'assigned') NOT NULL COMMENT 'Automatic (derived) or Assigned (manual)',
    description TEXT NULL COMMENT 'Role description',
    is_active TINYINT(1) NOT NULL DEFAULT 1 COMMENT 'Active status',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_roles_key (role_key),
    INDEX idx_roles_type (role_type),
    INDEX idx_roles_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='System roles definition';
```

**Seed Data:**
```sql
INSERT INTO roles (role_key, role_name, role_type, description) VALUES
('employee', 'Employee', 'automatic', 'All employees - automatically assigned when added to employees table'),
('manager', 'Manager', 'automatic', 'Employees with direct reports - automatically assigned based on organizational hierarchy'),
('admin', 'Administrator', 'assigned', 'System administrators with access to system settings and configurations'),
('hr', 'HR', 'assigned', 'HR team members with access to all employee appraisals and people management functions'),
('reviewer', 'Reviewer', 'assigned', 'Designated appraisal reviewers who approve/reject completed appraisals');
```

---

### Table 2: permissions

**Purpose:** Define ~50 granular permissions

```sql
CREATE TABLE permissions (
    permission_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    permission_key VARCHAR(100) NOT NULL UNIQUE COMMENT 'Unique key: module.action (e.g., goals.set, appraisal.rate)',
    permission_name VARCHAR(255) NOT NULL COMMENT 'Display name',
    module VARCHAR(50) NOT NULL COMMENT 'Module grouping: appraisals, admin, reports, reviews',
    description TEXT NULL COMMENT 'Detailed description',
    is_active TINYINT(1) NOT NULL DEFAULT 1 COMMENT 'Active status',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_permissions_key (permission_key),
    INDEX idx_permissions_module (module),
    INDEX idx_permissions_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Granular permission definitions';
```

**Seed Data:** (See separate section for complete list of 50+ permissions)

---

### Table 3: role_permissions

**Purpose:** Map default permissions to each role

```sql
CREATE TABLE role_permissions (
    role_id INT UNSIGNED NOT NULL,
    permission_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (role_id, permission_id),

    CONSTRAINT fk_role_permissions_role
        FOREIGN KEY (role_id) REFERENCES roles(role_id)
        ON DELETE CASCADE,

    CONSTRAINT fk_role_permissions_permission
        FOREIGN KEY (permission_id) REFERENCES permissions(permission_id)
        ON DELETE CASCADE,

    INDEX idx_role_permissions_permission (permission_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Role to permission mappings';
```

---

### Table 4: user_roles

**Purpose:** Track assigned roles (Admin, HR, Reviewer only)

```sql
CREATE TABLE user_roles (
    user_id INT UNSIGNED NOT NULL COMMENT 'employee_id reference',
    role_id INT UNSIGNED NOT NULL,
    assigned_by INT UNSIGNED NOT NULL COMMENT 'employee_id who assigned this role',
    assigned_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    notes TEXT NULL COMMENT 'Reason for assignment',

    PRIMARY KEY (user_id, role_id),

    INDEX idx_user_roles_assigned_by (assigned_by),
    INDEX idx_user_roles_assigned_at (assigned_at)

    -- Foreign keys added after employees table is created
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Assigned roles (Admin, HR, Reviewer only)';
```

**Note:** Employee and Manager roles are NOT stored here - they are automatically derived from the `employees` table.

---

### Table 5: user_permissions

**Purpose:** Permission overrides (grant/revoke for exceptional cases)

```sql
CREATE TABLE user_permissions (
    user_permission_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL COMMENT 'employee_id reference',
    permission_id INT UNSIGNED NOT NULL,
    permission_type ENUM('grant', 'revoke') NOT NULL COMMENT 'Grant adds, Revoke removes permission',
    granted_by INT UNSIGNED NOT NULL COMMENT 'employee_id who made the change',
    granted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    reason TEXT NOT NULL COMMENT 'Justification for override (mandatory)',
    expires_at TIMESTAMP NULL COMMENT 'Optional expiration date for temporary grants',

    UNIQUE KEY uk_user_permissions (user_id, permission_id),

    INDEX idx_user_permissions_user (user_id),
    INDEX idx_user_permissions_permission (permission_id),
    INDEX idx_user_permissions_granted_by (granted_by),
    INDEX idx_user_permissions_expires_at (expires_at),
    INDEX idx_user_permissions_type (permission_type)

    -- Foreign keys added after employees and permissions tables are created
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Permission overrides (rare exceptions)';
```

---

## Group 2: Organizational Structure

### Table 6: departments

**Purpose:** Department hierarchy

```sql
CREATE TABLE departments (
    department_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    department_code VARCHAR(50) NOT NULL UNIQUE COMMENT 'Department code (e.g., ENG, HR, SALES)',
    department_name VARCHAR(255) NOT NULL COMMENT 'Department display name',
    parent_department_id INT UNSIGNED NULL COMMENT 'Parent department for hierarchy',
    department_head_id INT UNSIGNED NULL COMMENT 'employee_id of department head',
    description TEXT NULL COMMENT 'Department description',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_by INT UNSIGNED NOT NULL COMMENT 'employee_id reference',
    updated_by INT UNSIGNED NULL COMMENT 'employee_id reference',
    is_deleted TINYINT(1) NOT NULL DEFAULT 0,
    deleted_at TIMESTAMP NULL,
    deleted_by INT UNSIGNED NULL COMMENT 'employee_id reference',

    INDEX idx_departments_parent (parent_department_id),
    INDEX idx_departments_head (department_head_id),
    INDEX idx_departments_code (department_code),
    INDEX idx_departments_deleted (is_deleted),

    CONSTRAINT fk_departments_parent
        FOREIGN KEY (parent_department_id) REFERENCES departments(department_id)
        ON DELETE RESTRICT

    -- FK for department_head_id added after employees table created
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Department hierarchy';
```

**Note:** Root departments have `parent_department_id = NULL`

---

### Table 7: employees

**Purpose:** Employee master data with reporting structure (linked to KaizenAuth)

```sql
CREATE TABLE employees (
    employee_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kaizen_auth_username VARCHAR(100) NOT NULL UNIQUE COMMENT 'KaizenAuth username for SSO',
    kaizen_auth_email VARCHAR(255) NOT NULL UNIQUE COMMENT 'KaizenAuth email',
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    employee_code VARCHAR(50) NOT NULL UNIQUE COMMENT 'Employee code (e.g., EMP-2024-001)',
    department_id INT UNSIGNED NOT NULL,
    manager_id INT UNSIGNED NULL COMMENT 'Direct manager (null for top executives)',
    designation VARCHAR(100) NULL COMMENT 'Job title',
    join_date DATE NOT NULL COMMENT 'Joining date',
    status ENUM('active', 'inactive', 'exited') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_by INT UNSIGNED NOT NULL COMMENT 'employee_id who created this record',
    updated_by INT UNSIGNED NULL COMMENT 'employee_id who updated',
    is_deleted TINYINT(1) NOT NULL DEFAULT 0,
    deleted_at TIMESTAMP NULL,
    deleted_by INT UNSIGNED NULL COMMENT 'employee_id who deleted',

    INDEX idx_employees_department (department_id),
    INDEX idx_employees_manager (manager_id),
    INDEX idx_employees_status (status, is_deleted),
    INDEX idx_employees_auth_username (kaizen_auth_username),
    INDEX idx_employees_auth_email (kaizen_auth_email),
    INDEX idx_employees_code (employee_code),

    CONSTRAINT fk_employees_department
        FOREIGN KEY (department_id) REFERENCES departments(department_id)
        ON DELETE RESTRICT,

    CONSTRAINT fk_employees_manager
        FOREIGN KEY (manager_id) REFERENCES employees(employee_id)
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Employee master with hierarchy';
```

**Notes:**
- **Employee role:** Automatic for all records
- **Manager role:** Automatic if `COUNT(direct_reports) > 0`
- **Top-level executives:** Have `manager_id = NULL`

---

## Group 3: Appraisal Configuration

### Table 8: appraisal_cycles

**Purpose:** Performance review cycles

```sql
CREATE TABLE appraisal_cycles (
    cycle_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cycle_name VARCHAR(255) NOT NULL UNIQUE COMMENT 'Cycle name (e.g., Annual 2025)',
    cycle_year YEAR NOT NULL COMMENT 'Calendar year',
    goal_setting_start_date DATE NOT NULL,
    goal_setting_end_date DATE NOT NULL,
    evaluation_start_date DATE NOT NULL,
    evaluation_end_date DATE NOT NULL,
    cycle_end_date DATE NOT NULL COMMENT 'Overall cycle end date',
    status ENUM('draft', 'active', 'closed') NOT NULL DEFAULT 'draft',
    force_closed TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Force closed by admin',
    force_close_reason TEXT NULL COMMENT 'Reason for force close',
    force_closed_by INT UNSIGNED NULL COMMENT 'employee_id who force closed',
    force_closed_at TIMESTAMP NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_by INT UNSIGNED NOT NULL COMMENT 'employee_id reference',
    updated_by INT UNSIGNED NULL COMMENT 'employee_id reference',
    is_deleted TINYINT(1) NOT NULL DEFAULT 0,
    deleted_at TIMESTAMP NULL,
    deleted_by INT UNSIGNED NULL COMMENT 'employee_id reference',

    INDEX idx_cycles_year_status (cycle_year, status),
    INDEX idx_cycles_status (status),
    INDEX idx_cycles_deleted (is_deleted),

    CONSTRAINT chk_cycles_dates CHECK (evaluation_start_date > goal_setting_end_date),
    CONSTRAINT chk_cycles_end_date CHECK (cycle_end_date >= evaluation_end_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Performance review cycles';
```

**Business Rules:**
- Phase 1: Only one `status = 'active'` cycle allowed at a time (enforced in application)
- Dates must not overlap between phases

---

### Table 9: competencies_master

**Purpose:** Organization-wide competency library

```sql
CREATE TABLE competencies_master (
    competency_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    competency_code VARCHAR(50) NOT NULL UNIQUE COMMENT 'Competency code',
    competency_name VARCHAR(255) NOT NULL COMMENT 'Competency name',
    description TEXT NULL COMMENT 'Detailed description',
    category ENUM('technical', 'behavioral', 'leadership', 'core') NOT NULL,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_by INT UNSIGNED NOT NULL COMMENT 'employee_id reference',
    updated_by INT UNSIGNED NULL COMMENT 'employee_id reference',
    is_deleted TINYINT(1) NOT NULL DEFAULT 0,
    deleted_at TIMESTAMP NULL,
    deleted_by INT UNSIGNED NULL COMMENT 'employee_id reference',

    INDEX idx_competencies_category (category),
    INDEX idx_competencies_status (status),
    INDEX idx_competencies_deleted (is_deleted),
    INDEX idx_competencies_code (competency_code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Organization competency library';
```

**Business Rules:**
- Maximum 7 competencies can be assigned per employee appraisal

---

## Group 4: Appraisal Core

### Table 10: appraisals

**Purpose:** Main appraisal records (one per employee per cycle)

```sql
CREATE TABLE appraisals (
    appraisal_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cycle_id INT UNSIGNED NOT NULL,
    employee_id INT UNSIGNED NOT NULL COMMENT 'Employee being appraised',
    manager_id INT UNSIGNED NOT NULL COMMENT 'Manager/appraiser',
    reviewer_id INT UNSIGNED NOT NULL COMMENT 'Reviewer',
    status ENUM(
        'goal_setting',
        'in_progress',
        'employee_submitted',
        'manager_rating',
        '360_feedback',
        'pending_review',
        'revision_requested',
        'approved',
        'shared',
        'acknowledged',
        'closed'
    ) NOT NULL DEFAULT 'goal_setting' COMMENT 'Current workflow status',

    -- Employee self-assessment tracking
    employee_self_assessment_submitted TINYINT(1) NOT NULL DEFAULT 0,
    employee_self_assessment_date TIMESTAMP NULL,

    -- Manager rating tracking
    manager_rating_submitted TINYINT(1) NOT NULL DEFAULT 0,
    manager_rating_date TIMESTAMP NULL,
    manager_overall_comments TEXT NULL COMMENT 'Manager overall comments on appraisal',

    -- Reviewer tracking
    reviewer_approved TINYINT(1) NOT NULL DEFAULT 0,
    reviewer_approved_date TIMESTAMP NULL,
    approved_by INT UNSIGNED NULL COMMENT 'employee_id who approved (may differ from reviewer_id)',

    -- Sharing and acknowledgment
    shared_with_employee TINYINT(1) NOT NULL DEFAULT 0,
    shared_date TIMESTAMP NULL,
    employee_acknowledged TINYINT(1) NOT NULL DEFAULT 0,
    employee_acknowledged_date TIMESTAMP NULL,
    employee_acknowledgment_comments TEXT NULL COMMENT 'Employee comments on acknowledgment',

    -- Goal locking
    goals_locked TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Goals locked after employee submits',
    goals_locked_date TIMESTAMP NULL,

    -- Calculated scores
    goal_score DECIMAL(5,2) NULL COMMENT 'Calculated goal score (weighted average)',
    competency_score DECIMAL(5,2) NULL COMMENT 'Calculated competency score (simple average)',
    overall_rating DECIMAL(5,2) NULL COMMENT 'Overall rating (average of goal + competency)',

    -- Revision tracking
    revision_count INT NOT NULL DEFAULT 0 COMMENT 'Number of times sent back by reviewer',

    -- Audit fields
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_by INT UNSIGNED NOT NULL COMMENT 'employee_id reference',
    updated_by INT UNSIGNED NULL COMMENT 'employee_id reference',
    is_deleted TINYINT(1) NOT NULL DEFAULT 0,
    deleted_at TIMESTAMP NULL,
    deleted_by INT UNSIGNED NULL COMMENT 'employee_id reference',

    UNIQUE KEY uk_appraisals_cycle_employee (cycle_id, employee_id) COMMENT 'One appraisal per employee per cycle',

    INDEX idx_appraisals_employee (employee_id),
    INDEX idx_appraisals_manager (manager_id),
    INDEX idx_appraisals_reviewer (reviewer_id),
    INDEX idx_appraisals_status (status),
    INDEX idx_appraisals_cycle (cycle_id),
    INDEX idx_appraisals_deleted (is_deleted),

    CONSTRAINT fk_appraisals_cycle
        FOREIGN KEY (cycle_id) REFERENCES appraisal_cycles(cycle_id)
        ON DELETE CASCADE,

    CONSTRAINT fk_appraisals_employee
        FOREIGN KEY (employee_id) REFERENCES employees(employee_id)
        ON DELETE CASCADE,

    CONSTRAINT fk_appraisals_manager
        FOREIGN KEY (manager_id) REFERENCES employees(employee_id)
        ON DELETE RESTRICT,

    CONSTRAINT fk_appraisals_reviewer
        FOREIGN KEY (reviewer_id) REFERENCES employees(employee_id)
        ON DELETE RESTRICT,

    CONSTRAINT fk_appraisals_approved_by
        FOREIGN KEY (approved_by) REFERENCES employees(employee_id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Main appraisal records';
```

**Critical Business Rules:**
- Goals locked after employee submits self-assessment (PERMANENT)
- Scores calculated after manager rating

---

## Group 5: Goals & Ratings

### Table 11: goals

**Purpose:** Employee goals with weightage

```sql
CREATE TABLE goals (
    goal_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    appraisal_id INT UNSIGNED NOT NULL,
    goal_title VARCHAR(255) NOT NULL,
    goal_description TEXT NULL,
    weightage_percent DECIMAL(5,2) NOT NULL COMMENT 'Weightage (must total 100 across all goals)',
    target TEXT NULL COMMENT 'Target/success criteria',
    measurement_criteria TEXT NULL COMMENT 'How to measure achievement',
    display_order INT NOT NULL DEFAULT 0 COMMENT 'Display order for UI sorting',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_by INT UNSIGNED NOT NULL COMMENT 'employee_id reference',
    updated_by INT UNSIGNED NULL COMMENT 'employee_id reference',
    is_deleted TINYINT(1) NOT NULL DEFAULT 0,
    deleted_at TIMESTAMP NULL,
    deleted_by INT UNSIGNED NULL COMMENT 'employee_id reference',

    INDEX idx_goals_appraisal (appraisal_id),
    INDEX idx_goals_deleted (is_deleted),
    INDEX idx_goals_display_order (appraisal_id, display_order),

    CONSTRAINT fk_goals_appraisal
        FOREIGN KEY (appraisal_id) REFERENCES appraisals(appraisal_id)
        ON DELETE CASCADE,

    CONSTRAINT chk_goals_weightage CHECK (weightage_percent > 0 AND weightage_percent <= 100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Employee goals with weightage';
```

**Business Rules:**
- Minimum 1 goal, maximum 10 goals per appraisal
- Total weightage must equal exactly 100%
- Editable by manager until employee submits self-assessment

---

### Table 12: goal_ratings

**Purpose:** Ratings for goals (self and manager)

```sql
CREATE TABLE goal_ratings (
    goal_rating_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    goal_id INT UNSIGNED NOT NULL,
    appraisal_id INT UNSIGNED NOT NULL COMMENT 'Denormalized for query performance',
    rater_type ENUM('self', 'manager') NOT NULL COMMENT 'Who rated',
    rater_id INT UNSIGNED NOT NULL COMMENT 'employee_id of rater',
    rating TINYINT NOT NULL COMMENT 'Rating (1-5)',
    comments TEXT NULL COMMENT 'Rating comments (optional for goals)',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY uk_goal_ratings (goal_id, rater_type) COMMENT 'One rating per goal per rater type',

    INDEX idx_goal_ratings_appraisal (appraisal_id),
    INDEX idx_goal_ratings_rater_type (rater_type),
    INDEX idx_goal_ratings_rater (rater_id),

    CONSTRAINT fk_goal_ratings_goal
        FOREIGN KEY (goal_id) REFERENCES goals(goal_id)
        ON DELETE CASCADE,

    CONSTRAINT fk_goal_ratings_appraisal
        FOREIGN KEY (appraisal_id) REFERENCES appraisals(appraisal_id)
        ON DELETE CASCADE,

    CONSTRAINT chk_goal_ratings_rating CHECK (rating >= 1 AND rating <= 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Goal ratings (self, manager)';
```

---

### Table 13: goal_audit_log

**Purpose:** Track all goal modifications

```sql
CREATE TABLE goal_audit_log (
    audit_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    goal_id INT UNSIGNED NOT NULL,
    appraisal_id INT UNSIGNED NOT NULL,
    change_type ENUM('created', 'updated', 'deleted') NOT NULL,
    field_changed VARCHAR(100) NULL COMMENT 'Which field changed',
    old_value TEXT NULL COMMENT 'Old value (JSON)',
    new_value TEXT NULL COMMENT 'New value (JSON)',
    changed_by INT UNSIGNED NOT NULL COMMENT 'employee_id who made the change',
    changed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_goal_audit_goal (goal_id),
    INDEX idx_goal_audit_appraisal (appraisal_id),
    INDEX idx_goal_audit_changed_at (changed_at),
    INDEX idx_goal_audit_changed_by (changed_by),

    CONSTRAINT fk_goal_audit_goal
        FOREIGN KEY (goal_id) REFERENCES goals(goal_id)
        ON DELETE CASCADE,

    CONSTRAINT fk_goal_audit_appraisal
        FOREIGN KEY (appraisal_id) REFERENCES appraisals(appraisal_id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Goal change audit trail';
```

**Note:** Visible to employee when goals are modified, used for notifications

---

## Group 6: Competencies & Ratings

### Table 14: employee_competencies

**Purpose:** Competencies assigned to employee for specific appraisal

```sql
CREATE TABLE employee_competencies (
    employee_competency_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    appraisal_id INT UNSIGNED NOT NULL,
    competency_id INT UNSIGNED NOT NULL COMMENT 'Reference to competencies_master',
    display_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    created_by INT UNSIGNED NOT NULL COMMENT 'employee_id reference',

    UNIQUE KEY uk_employee_competencies (appraisal_id, competency_id) COMMENT 'No duplicate competencies',

    INDEX idx_employee_competencies_competency (competency_id),
    INDEX idx_employee_competencies_display (appraisal_id, display_order),

    CONSTRAINT fk_employee_competencies_appraisal
        FOREIGN KEY (appraisal_id) REFERENCES appraisals(appraisal_id)
        ON DELETE CASCADE,

    CONSTRAINT fk_employee_competencies_competency
        FOREIGN KEY (competency_id) REFERENCES competencies_master(competency_id)
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Competencies assigned to appraisal';
```

**Business Rule:** Maximum 7 competencies per appraisal

---

### Table 15: competency_ratings

**Purpose:** Ratings for competencies (self and manager)

```sql
CREATE TABLE competency_ratings (
    competency_rating_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    employee_competency_id INT UNSIGNED NOT NULL,
    appraisal_id INT UNSIGNED NOT NULL COMMENT 'Denormalized for query performance',
    competency_id INT UNSIGNED NOT NULL COMMENT 'Denormalized for query performance',
    rater_type ENUM('self', 'manager') NOT NULL,
    rater_id INT UNSIGNED NOT NULL COMMENT 'employee_id of rater',
    rating TINYINT NOT NULL COMMENT 'Rating (1-5)',
    comments TEXT NOT NULL COMMENT 'Mandatory comments (min 10 chars)',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY uk_competency_ratings (employee_competency_id, rater_type),

    INDEX idx_competency_ratings_appraisal (appraisal_id),
    INDEX idx_competency_ratings_rater_type (rater_type),
    INDEX idx_competency_ratings_rater (rater_id),

    CONSTRAINT fk_competency_ratings_employee_competency
        FOREIGN KEY (employee_competency_id) REFERENCES employee_competencies(employee_competency_id)
        ON DELETE CASCADE,

    CONSTRAINT fk_competency_ratings_appraisal
        FOREIGN KEY (appraisal_id) REFERENCES appraisals(appraisal_id)
        ON DELETE CASCADE,

    CONSTRAINT fk_competency_ratings_competency
        FOREIGN KEY (competency_id) REFERENCES competencies_master(competency_id)
        ON DELETE RESTRICT,

    CONSTRAINT chk_competency_ratings_rating CHECK (rating >= 1 AND rating <= 5),
    CONSTRAINT chk_competency_ratings_comments CHECK (CHAR_LENGTH(comments) >= 10)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Competency ratings (self, manager)';
```

**Business Rule:** Competency ratings require MANDATORY comments (min 10 chars)

---

## Group 7: Feedback & Reviews

### Table 16: feedback_360

**Purpose:** 360-degree feedback with structured ratings

```sql
CREATE TABLE feedback_360 (
    feedback_360_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    appraisal_id INT UNSIGNED NOT NULL,
    reviewer_id INT UNSIGNED NOT NULL COMMENT 'employee_id providing feedback',
    requested_by INT UNSIGNED NOT NULL COMMENT 'employee_id (manager) who requested',
    requested_at TIMESTAMP NOT NULL COMMENT 'Request timestamp',
    status ENUM('requested', 'in_progress', 'completed') NOT NULL DEFAULT 'requested',
    goal_ratings JSON NULL COMMENT 'Goal ratings: [{"goal_id": 1, "rating": 4, "comments": "..."}]',
    competency_ratings JSON NULL COMMENT 'Competency ratings: [{"competency_id": 1, "rating": 5, "comments": "..."}]',
    overall_comments TEXT NULL COMMENT 'Overall free-form comments',
    submitted_at TIMESTAMP NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_feedback_360_appraisal (appraisal_id),
    INDEX idx_feedback_360_reviewer (reviewer_id),
    INDEX idx_feedback_360_requested_by (requested_by),
    INDEX idx_feedback_360_status (status),

    CONSTRAINT fk_feedback_360_appraisal
        FOREIGN KEY (appraisal_id) REFERENCES appraisals(appraisal_id)
        ON DELETE CASCADE,

    CONSTRAINT fk_feedback_360_reviewer
        FOREIGN KEY (reviewer_id) REFERENCES employees(employee_id)
        ON DELETE RESTRICT,

    CONSTRAINT fk_feedback_360_requested_by
        FOREIGN KEY (requested_by) REFERENCES employees(employee_id)
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='360-degree feedback';
```

**JSON Examples:**

goal_ratings:
```json
[
  {"goal_id": 1, "rating": 4, "comments": "Excellent progress"},
  {"goal_id": 2, "rating": 5, "comments": "Outstanding"}
]
```

competency_ratings:
```json
[
  {"competency_id": 1, "rating": 5, "comments": "Exceptional expertise"},
  {"competency_id": 2, "rating": 4, "comments": "Great team player"}
]
```

**Business Rules:**
- Maximum 5 reviewers per appraisal
- Named feedback (not anonymous)
- Competency comments mandatory (min 10 chars)
- Goal comments optional

---

### Table 17: appraisal_revisions

**Purpose:** Track reviewer approvals and revision requests

```sql
CREATE TABLE appraisal_revisions (
    revision_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    appraisal_id INT UNSIGNED NOT NULL,
    reviewer_id INT UNSIGNED NOT NULL COMMENT 'employee_id of reviewer',
    action ENUM('approved', 'revision_requested') NOT NULL,
    comments TEXT NULL COMMENT 'Reviewer comments (mandatory for revision_requested)',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_appraisal_revisions_appraisal (appraisal_id),
    INDEX idx_appraisal_revisions_reviewer (reviewer_id),
    INDEX idx_appraisal_revisions_created_at (created_at),
    INDEX idx_appraisal_revisions_action (action),

    CONSTRAINT fk_appraisal_revisions_appraisal
        FOREIGN KEY (appraisal_id) REFERENCES appraisals(appraisal_id)
        ON DELETE CASCADE,

    CONSTRAINT fk_appraisal_revisions_reviewer
        FOREIGN KEY (reviewer_id) REFERENCES employees(employee_id)
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Reviewer approval/rejection history';
```

**Business Rules:**
- Comments mandatory when action = 'revision_requested' (min 20 chars)
- Comments optional when action = 'approved'
- Each revision_requested increments appraisals.revision_count

---

### Table 18: appraisal_status_history

**Purpose:** Complete status change audit trail

```sql
CREATE TABLE appraisal_status_history (
    status_history_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    appraisal_id INT UNSIGNED NOT NULL,
    from_status VARCHAR(50) NULL COMMENT 'Previous status',
    to_status VARCHAR(50) NOT NULL COMMENT 'New status',
    changed_by INT UNSIGNED NOT NULL COMMENT 'employee_id who made the change',
    changed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    comments TEXT NULL COMMENT 'Change comments',

    INDEX idx_status_history_appraisal (appraisal_id),
    INDEX idx_status_history_changed_at (changed_at),
    INDEX idx_status_history_changed_by (changed_by),

    CONSTRAINT fk_status_history_appraisal
        FOREIGN KEY (appraisal_id) REFERENCES appraisals(appraisal_id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Status change audit trail';
```

**Note:** Used for analytics, debugging, and workflow visualization

---

## Group 8: Supporting Data

### Table 19: appraisal_documents

**Purpose:** Uploaded file metadata

```sql
CREATE TABLE appraisal_documents (
    document_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    appraisal_id INT UNSIGNED NOT NULL,
    uploaded_by INT UNSIGNED NOT NULL COMMENT 'employee_id who uploaded',
    file_name VARCHAR(255) NOT NULL COMMENT 'Original file name',
    stored_file_name VARCHAR(255) NOT NULL UNIQUE COMMENT 'Stored file name (unique, timestamped)',
    file_path VARCHAR(500) NOT NULL COMMENT 'Full file path',
    file_type VARCHAR(50) NOT NULL COMMENT 'MIME type',
    file_extension VARCHAR(10) NOT NULL COMMENT 'File extension (.pdf, .doc, etc.)',
    file_size INT NOT NULL COMMENT 'File size in bytes',
    uploaded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    is_deleted TINYINT(1) NOT NULL DEFAULT 0,
    deleted_at TIMESTAMP NULL,
    deleted_by INT UNSIGNED NULL COMMENT 'employee_id who deleted',

    INDEX idx_appraisal_documents_appraisal (appraisal_id),
    INDEX idx_appraisal_documents_uploaded_by (uploaded_by),
    INDEX idx_appraisal_documents_deleted (is_deleted),

    CONSTRAINT fk_appraisal_documents_appraisal
        FOREIGN KEY (appraisal_id) REFERENCES appraisals(appraisal_id)
        ON DELETE CASCADE,

    CONSTRAINT fk_appraisal_documents_uploaded_by
        FOREIGN KEY (uploaded_by) REFERENCES employees(employee_id)
        ON DELETE RESTRICT,

    CONSTRAINT fk_appraisal_documents_deleted_by
        FOREIGN KEY (deleted_by) REFERENCES employees(employee_id)
        ON DELETE SET NULL,

    CONSTRAINT chk_appraisal_documents_file_size CHECK (file_size <= 10485760)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Appraisal document metadata';
```

**Business Rules:**
- Max 10 MB per file
- Max 20 files per appraisal
- Allowed extensions: .pdf, .doc, .docx, .xls, .xlsx, .csv, .jpg, .png, .ppt, .pptx
- Stored file name format: `{appraisal_id}_{timestamp}_{random}.{ext}`
- Physical files stored in `/uploads/appraisal_documents/`

---

## Indexes Summary

### Primary Keys (18 total)
All tables have auto-increment primary keys with descriptive names.

### Unique Constraints (14 total)
- roles.role_key
- permissions.permission_key
- departments.department_code
- employees.kaizen_auth_username
- employees.kaizen_auth_email
- employees.employee_code
- appraisal_cycles.cycle_name
- competencies_master.competency_code
- appraisals (cycle_id, employee_id)
- goals - none (multiple goals per appraisal)
- goal_ratings (goal_id, rater_type)
- employee_competencies (appraisal_id, competency_id)
- competency_ratings (employee_competency_id, rater_type)
- appraisal_documents.stored_file_name

### Foreign Key Count: 40+ foreign keys enforcing referential integrity

---

## Sample Data

### Sample Permissions (Complete List)

```sql
-- Employee Permissions (7)
INSERT INTO permissions (permission_key, permission_name, module, description) VALUES
('appraisal.view_own', 'View Own Appraisal', 'appraisals', 'View own appraisal details'),
('appraisal.self_assess', 'Submit Self-Assessment', 'appraisals', 'Complete self-assessment'),
('goals.view_own', 'View Own Goals', 'appraisals', 'View own goals'),
('documents.upload', 'Upload Documents', 'appraisals', 'Upload supporting documents'),
('appraisal.acknowledge', 'Acknowledge Appraisal', 'appraisals', 'Acknowledge completed appraisal'),
('feedback.provide_360', 'Provide 360 Feedback', 'appraisals', 'Provide peer feedback'),
('reports.view_own', 'View Own Performance', 'reports', 'View own performance history');

-- Manager Permissions (8)
INSERT INTO permissions (permission_key, permission_name, module, description) VALUES
('team.view', 'View Team', 'appraisals', 'View team members'),
('goals.set', 'Set Goals', 'appraisals', 'Set employee goals'),
('competencies.select', 'Select Competencies', 'appraisals', 'Select competencies for appraisal'),
('appraisal.rate', 'Rate Employee', 'appraisals', 'Rate employee performance'),
('feedback.request_360', 'Request 360 Feedback', 'appraisals', 'Request peer feedback'),
('appraisal.share', 'Share Appraisal', 'appraisals', 'Share appraisal with employee'),
('reports.view_team', 'View Team Reports', 'reports', 'View team performance reports'),
('reports.view_department', 'View Department Reports', 'reports', 'View department analytics');

-- Reviewer Permissions (3)
INSERT INTO permissions (permission_key, permission_name, module, description) VALUES
('appraisal.review', 'Review Appraisals', 'reviews', 'Review submitted appraisals'),
('appraisal.approve', 'Approve Appraisals', 'reviews', 'Approve appraisals'),
('appraisal.reject', 'Reject Appraisals', 'reviews', 'Request revision on appraisals');

-- HR Permissions (12)
INSERT INTO permissions (permission_key, permission_name, module, description) VALUES
('cycles.manage', 'Manage Cycles', 'admin', 'Create/edit appraisal cycles'),
('cycles.close', 'Close Cycles', 'admin', 'Close appraisal cycles'),
('employees.manage', 'Manage Employees', 'admin', 'Add/edit employees'),
('departments.manage', 'Manage Departments', 'admin', 'Manage department hierarchy'),
('competencies.manage', 'Manage Competencies', 'admin', 'Manage competency library'),
('appraisal.view_all', 'View All Appraisals', 'appraisals', 'View all organization appraisals'),
('goals.set_any', 'Set Goals (Any Employee)', 'appraisals', 'Set goals for any employee (override)'),
('appraisal.rate_any', 'Rate Any Employee', 'appraisals', 'Rate any employee (override)'),
('feedback.request_360_any', 'Request 360 Feedback (Any)', 'appraisals', 'Request 360 feedback for any employee'),
('reports.view_organization', 'View Organization Reports', 'reports', 'View organization-wide reports'),
('data.import', 'Import Data', 'admin', 'Bulk import employees/goals/competencies'),
('data.export', 'Export Data', 'admin', 'Export appraisal data');

-- Admin Permissions (8)
INSERT INTO permissions (permission_key, permission_name, module, description) VALUES
('admin.access', 'Access Admin Panel', 'admin', 'Access administration section'),
('roles.manage', 'Manage Roles', 'admin', 'Assign/remove user roles'),
('permissions.manage', 'Manage Permissions', 'admin', 'Grant/revoke individual permissions'),
('settings.manage', 'Manage Settings', 'admin', 'Manage system settings'),
('audit.view', 'View Audit Logs', 'admin', 'View system audit trail'),
('appraisal.view_all', 'View All Appraisals', 'appraisals', 'View all appraisals (with override)'),
('system.backup', 'System Backup', 'admin', 'Create system backups'),
('system.restore', 'System Restore', 'admin', 'Restore system from backup');
```

### Sample Role-Permission Mappings

```sql
-- Employee role (7 permissions)
INSERT INTO role_permissions (role_id, permission_id)
SELECT
    (SELECT role_id FROM roles WHERE role_key = 'employee'),
    permission_id
FROM permissions
WHERE permission_key IN (
    'appraisal.view_own',
    'appraisal.self_assess',
    'goals.view_own',
    'documents.upload',
    'appraisal.acknowledge',
    'feedback.provide_360',
    'reports.view_own'
);

-- Manager role (15 permissions = 7 employee + 8 manager)
INSERT INTO role_permissions (role_id, permission_id)
SELECT
    (SELECT role_id FROM roles WHERE role_key = 'manager'),
    permission_id
FROM permissions
WHERE permission_key IN (
    'appraisal.view_own', 'appraisal.self_assess', 'goals.view_own',
    'documents.upload', 'appraisal.acknowledge', 'feedback.provide_360', 'reports.view_own',
    'team.view', 'goals.set', 'competencies.select', 'appraisal.rate',
    'feedback.request_360', 'appraisal.share', 'reports.view_team', 'reports.view_department'
);

-- Reviewer role (3 permissions)
INSERT INTO role_permissions (role_id, permission_id)
SELECT
    (SELECT role_id FROM roles WHERE role_key = 'reviewer'),
    permission_id
FROM permissions
WHERE permission_key IN (
    'appraisal.review',
    'appraisal.approve',
    'appraisal.reject'
);

-- HR role (12 permissions)
INSERT INTO role_permissions (role_id, permission_id)
SELECT
    (SELECT role_id FROM roles WHERE role_key = 'hr'),
    permission_id
FROM permissions
WHERE permission_key IN (
    'cycles.manage', 'cycles.close', 'employees.manage', 'departments.manage',
    'competencies.manage', 'appraisal.view_all', 'goals.set_any', 'appraisal.rate_any',
    'feedback.request_360_any', 'reports.view_organization', 'data.import', 'data.export'
);

-- Admin role (8 permissions)
INSERT INTO role_permissions (role_id, permission_id)
SELECT
    (SELECT role_id FROM roles WHERE role_key = 'admin'),
    permission_id
FROM permissions
WHERE permission_key IN (
    'admin.access', 'roles.manage', 'permissions.manage', 'settings.manage',
    'audit.view', 'appraisal.view_all', 'system.backup', 'system.restore'
);
```

### Sample Departments

```sql
INSERT INTO departments (department_code, department_name, parent_department_id, created_by) VALUES
('ORG', 'Kaizen Organization', NULL, 1),
('ENG', 'Engineering', 1, 1),
('HR', 'Human Resources', 1, 1),
('SALES', 'Sales', 1, 1),
('FIN', 'Finance', 1, 1);
```

### Sample Competencies

```sql
-- Technical Competencies
INSERT INTO competencies_master (competency_code, competency_name, description, category, created_by) VALUES
('TECH_PROG', 'Programming', 'Proficiency in programming languages and development practices', 'technical', 1),
('TECH_DB', 'Database Design', 'Database architecture and optimization skills', 'technical', 1),
('TECH_SYS', 'System Architecture', 'System design and architectural thinking', 'technical', 1),

-- Behavioral Competencies
('BEH_COMM', 'Communication', 'Clear and effective communication skills', 'behavioral', 1),
('BEH_TEAM', 'Teamwork', 'Collaboration and team engagement', 'behavioral', 1),
('BEH_CONF', 'Conflict Resolution', 'Managing and resolving conflicts constructively', 'behavioral', 1),

-- Leadership Competencies
('LEAD_STRAT', 'Strategic Thinking', 'Ability to think strategically and plan long-term', 'leadership', 1),
('LEAD_PPL', 'People Management', 'Leading and developing team members', 'leadership', 1),
('LEAD_DEC', 'Decision Making', 'Making effective and timely decisions', 'leadership', 1),

-- Core Competencies
('CORE_CUST', 'Customer Focus', 'Understanding and meeting customer needs', 'core', 1),
('CORE_INNOV', 'Innovation', 'Creative thinking and continuous improvement', 'core', 1),
('CORE_QUAL', 'Quality Orientation', 'Commitment to quality and excellence', 'core', 1);
```

---

## Change Log

### Version 1.0 - November 9, 2025
- Initial data model created
- All 18 Phase 1 tables defined with complete DDL
- All indexes, constraints, and foreign keys specified
- Sample data and seed scripts provided
- Business rules documented

---

**END OF DATA MODEL DOCUMENT**
