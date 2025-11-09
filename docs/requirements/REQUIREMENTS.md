# Performance Management System (PMS)
## User Requirements Document (URD)

**Version:** 1.0
**Date:** November 8, 2025
**Organization:** Medium-sized (51-200 employees)
**Document Status:** Final - Approved

---

## Table of Contents

1. [Executive Summary](#1-executive-summary)
2. [System Overview](#2-system-overview)
3. [User Roles and Access Control](#3-user-roles-and-access-control)
4. [Functional Requirements](#4-functional-requirements)
5. [Appraisal Workflow](#5-appraisal-workflow)
6. [Database Requirements](#6-database-requirements)
7. [Technical Requirements](#7-technical-requirements)
8. [Security Requirements](#8-security-requirements)
9. [Import/Export Requirements](#9-importexport-requirements)
10. [Reporting and Analytics](#10-reporting-and-analytics)
11. [Phase 2 Features (Future)](#11-phase-2-features-future)

---

## 1. Executive Summary

### 1.1 Purpose
The Performance Management System (PMS) is a web-based application designed to streamline employee performance appraisals, goal setting, competency evaluation, and 360-degree feedback for organizations with 51-200 employees and flexible multi-level hierarchies (3-5 levels).

### 1.2 Key Objectives
- Automate performance appraisal cycles with configurable timelines
- Enable weighted goal setting and tracking
- Facilitate multi-source feedback (self, manager, 360-degree, reviewer)
- Provide comprehensive analytics and reporting
- Ensure data security and audit compliance
- Support organizational growth through import/export capabilities

### 1.3 Technology Stack
- **Backend:** PHP
- **Frontend:** HTML, CSS
- **Database:** MySQL
- **Authentication:** KaizenAuth SSO
- **UI/UX:** Kaizen Design Guidelines
- **Libraries:** PHPSpreadsheet (Excel), TCPDF/mPDF (PDF generation)

---

## 2. System Overview

### 2.1 Organizational Structure
- **Hierarchy Levels:** Flexible 3-5 levels (Employee → Team Lead → Manager → Director → CEO)
- **Structure:** Each employee reports to ONE direct manager
- **Department-based:** Employees grouped by departments
- **Reporting Chain:** Managers can also be employees who report to higher-level managers

### 2.2 Appraisal Cycle
- **Frequency:** Configurable by HR (annual, semi-annual, quarterly, custom)
- **Single Active Cycle:** Phase 1 supports one active cycle at a time
- **Timeline Configuration:** HR defines goal-setting period and evaluation period

### 2.3 Rating System
- **Scale:** 1-5 numeric rating
  - 1 = Poor
  - 2 = Below Expectations
  - 3 = Meets Expectations
  - 4 = Exceeds Expectations
  - 5 = Outstanding
- **Format:** Numeric rating + Mandatory comments for each category
- **Scoring:** Separate Goal Score (weighted) and Competency Score (average)

---

## 3. User Roles and Access Control

### 3.1 Role Definitions

#### 3.1.1 Admin
- **Access:** Full system administration
- **Capabilities:**
  - Manage system settings and configurations
  - Create/manage user accounts
  - Override any action (with audit trail)
  - Force-close appraisal cycles (with confirmation)
  - Access all data across organization

#### 3.1.2 HR
- **Access:** Organization-wide data access
- **Capabilities:**
  - Create and configure appraisal cycles
  - Manage employees, departments, organizational structure
  - Import/export data (all types)
  - View all appraisals across organization
  - Add HR comments to any appraisal
  - Unlock goals in exceptional cases
  - Generate organization-wide reports
  - Manage competency master list
  - Handle employee transfers during cycles

#### 3.1.3 Manager
- **Access:** Own appraisal + direct reports + view-only for department
- **Capabilities:**
  - Set goals and competencies for direct reports
  - Assign reviewers for direct reports
  - Edit goals until employee submits self-assessment
  - Rate direct reports (goals and competencies)
  - Request and manage 360-degree feedback
  - Submit appraisals to reviewer
  - Share approved appraisals with employees
  - View department performance (read-only for indirect reports)
  - Export team data
  - Import bulk goals for their team
  - Provide 360-degree feedback for peers
  - View complete appraisal history of current team members

#### 3.1.4 Employee
- **Access:** Own appraisals only
- **Capabilities:**
  - View own goals and competencies
  - Upload evidence/documents throughout cycle
  - Complete self-assessment (rate own performance)
  - View manager ratings and 360-degree feedback (real-time)
  - Acknowledge appraisal (with optional comments)
  - Provide 360-degree feedback when requested
  - View own complete appraisal history
  - Export own appraisal reports

### 3.2 Access Control Matrix

| Feature | Admin | HR | Manager | Employee |
|---------|-------|-----|---------|----------|
| Create appraisal cycles | ✓ | ✓ | ✗ | ✗ |
| Manage employees | ✓ | ✓ | ✗ | ✗ |
| Set goals for others | ✓ | ✓ | ✓ (direct reports) | ✗ |
| Edit goals (before employee submits) | ✓ | ✓ | ✓ (own team) | ✗ |
| Complete self-assessment | ✓ | ✓ | ✓ | ✓ |
| Rate employees | ✓ | ✓ | ✓ (direct reports) | ✗ |
| Approve as reviewer | ✓ | ✓ | ✓ (if assigned) | ✗ |
| View all appraisals | ✓ | ✓ | ✗ | ✗ |
| View department appraisals | ✓ | ✓ | ✓ (read-only) | ✗ |
| View own appraisal | ✓ | ✓ | ✓ | ✓ |
| Force-close cycle | ✓ | ✗ | ✗ | ✗ |
| Import/export all data | ✓ | ✓ | ✗ | ✗ |
| Export team data | ✓ | ✓ | ✓ | ✗ |
| Export own appraisal | ✓ | ✓ | ✓ | ✓ |
| View appraisal history | ✓ | ✓ | ✓ (current team) | ✓ (own) |
| Manage competency master | ✓ | ✓ | ✗ | ✗ |

### 3.3 Visibility Rules

#### 3.3.1 Appraisal Visibility (Who Can See Whose Appraisal)
- **Employee:** Only their own appraisals
- **Manager:**
  - Full edit access to direct reports
  - Read-only access to entire department (for calibration)
- **Director/Senior Management:**
  - Full edit access to direct reports
  - Read-only access to entire division
  - Can view complete appraisal history
- **HR/Admin:** Complete access to all appraisals organization-wide

#### 3.3.2 Historical Data Access
- **Employee:** View all own past appraisals
- **Current Manager:** View employee's complete appraisal history
- **HR:** Access all historical data
- **Senior Management:** Access complete history across organization
- **Archived Employees:** All appraisal data preserved even after exit

---

## 4. Functional Requirements

### 4.1 Authentication and Authorization

#### 4.1.1 KaizenAuth SSO Integration
- **REQ-AUTH-001:** System must integrate with KaizenAuth SSO for authentication
- **REQ-AUTH-002:** System must receive user credentials from KaizenAuth (user ID, email, name, role)
- **REQ-AUTH-003:** No local password storage required (SSO handles authentication)
- **REQ-AUTH-004:** Integration documentation and reference code to be provided

#### 4.1.2 Session Management
- **REQ-AUTH-005:** Maintain secure sessions using PHP sessions
- **REQ-AUTH-006:** Session timeout after 30 minutes of inactivity
- **REQ-AUTH-007:** "Remember me" option extends session to 7 days
- **REQ-AUTH-008:** Concurrent session detection (warn if logged in elsewhere)
- **REQ-AUTH-009:** Secure logout clears all session data

#### 4.1.3 Password Policies (for future non-SSO users)
- **REQ-AUTH-010:** Minimum 8 characters
- **REQ-AUTH-011:** Must include uppercase, lowercase, number, special character
- **REQ-AUTH-012:** Password expiry every 90 days (configurable)
- **REQ-AUTH-013:** Cannot reuse last 5 passwords
- **REQ-AUTH-014:** Account lockout after 5 failed attempts (15-minute lockout)

### 4.2 Employee and Department Management

#### 4.2.1 Employee Data
- **REQ-EMP-001:** HR can manually add employees via web form
- **REQ-EMP-002:** Employee fields: ID, Name, Email, Department, Manager ID, Hierarchy Level, Join Date, Status (Active/Inactive)
- **REQ-EMP-003:** System validates manager exists before assigning
- **REQ-EMP-004:** Each employee has exactly ONE direct manager
- **REQ-EMP-005:** Support flexible hierarchy (3-5 levels)
- **REQ-EMP-006:** Display organizational chart/hierarchy tree

#### 4.2.2 Department Management
- **REQ-DEPT-001:** HR can create/edit/delete departments
- **REQ-DEPT-002:** Department fields: ID, Name, Department Head, Parent Department (for hierarchy)
- **REQ-DEPT-003:** Employees assigned to one primary department
- **REQ-DEPT-004:** Department-based data filtering and reporting

#### 4.2.3 Employee Transfers
- **REQ-TRANSFER-001:** During active cycle, HR manually handles transfers
- **REQ-TRANSFER-002:** System allows changing employee's manager/department
- **REQ-TRANSFER-003:** HR decides which manager completes appraisal
- **REQ-TRANSFER-004:** Transfer logged in audit trail

### 4.3 Appraisal Cycle Management

#### 4.3.1 Cycle Configuration
- **REQ-CYCLE-001:** HR creates appraisal cycles with: Name, Goal Setting Start/End Date, Evaluation Start/End Date, Cycle End Date
- **REQ-CYCLE-002:** System validates: evaluation_start > goal_setting_end (no overlap)
- **REQ-CYCLE-003:** Only one active cycle allowed (Phase 1)
- **REQ-CYCLE-004:** HR can view all cycles (active, past, future)
- **REQ-CYCLE-005:** Past cycles remain accessible for historical reporting

#### 4.3.2 Cycle Timeline Structure
```
Goal Setting Period: Jan 1 - Jan 31
  → Managers set goals, weightage, competencies, assign reviewers
  → Deadline enforced: cannot create goals after end date

Work/Evidence Period: Feb 1 - Oct 31
  → Goals editable by manager until employee submits self-assessment
  → Employees upload evidence/documents

Evaluation Period: Nov 1 - Dec 15
  → Employee self-assessment
  → Manager rating + 360-degree feedback
  → Manager submits to reviewer

Review & Closure: Dec 16 - Dec 31
  → Reviewer approves/rejects
  → Manager shares with employee
  → Employee acknowledges
  → Final closure
```

#### 4.3.3 Cycle Closure
- **REQ-CYCLE-006:** System prevents cycle closure if any appraisals incomplete
- **REQ-CYCLE-007:** Admin can force-close with confirmation dialog (deliberate action)
- **REQ-CYCLE-008:** Force-close marks incomplete appraisals as "Not Rated"
- **REQ-CYCLE-009:** Force-close logged in audit trail with reason

### 4.4 Goal Setting and Management

#### 4.4.1 Goal Configuration
- **REQ-GOAL-001:** Manager creates goals for each employee during goal-setting period
- **REQ-GOAL-002:** Goal fields: Title, Description, Weightage %, Target, Measurement Criteria
- **REQ-GOAL-003:** Total weightage must equal 100% per employee
- **REQ-GOAL-004:** Minimum 1 goal, maximum 10 goals per employee
- **REQ-GOAL-005:** Each goal assigned 1-5 rating scale

#### 4.4.2 Goal Editing Rules
- **REQ-GOAL-006:** Manager can edit goals during goal-setting period (primary period)
- **REQ-GOAL-007:** Manager can edit goals during work period and evaluation period
- **REQ-GOAL-008:** Goals permanently locked once employee submits self-assessment
- **REQ-GOAL-009:** Only HR can unlock goals in exceptional cases (with justification)

#### 4.4.3 Goal Change Tracking
- **REQ-GOAL-010:** Every goal modification logged in audit trail
- **REQ-GOAL-011:** Change history shows: what changed, when, by whom
- **REQ-GOAL-012:** Employee receives in-app notification when goals modified
- **REQ-GOAL-013:** Employee can view goal change history

#### 4.4.4 Missed Deadline Handling
- **REQ-GOAL-014:** If manager hasn't set goals by deadline:
  - System blocks manager from proceeding with appraisal
  - Alert sent to manager's manager (reviewer)
  - HR dashboard shows pending goal settings
  - Manager must contact HR for extension

### 4.5 Competency Management

#### 4.5.1 Competency Master List
- **REQ-COMP-001:** HR maintains organization-wide competency master list
- **REQ-COMP-002:** Competency fields: ID, Name, Description, Category (Technical, Behavioral, Leadership, etc.)
- **REQ-COMP-003:** HR can add/edit/delete competencies from master list
- **REQ-COMP-004:** Inactive competencies archived (not deleted) for historical data

#### 4.5.2 Employee Competencies
- **REQ-COMP-005:** Manager selects up to 7 competencies per employee from master list
- **REQ-COMP-006:** Selected competencies become part of employee's appraisal
- **REQ-COMP-007:** Each competency rated on 1-5 scale with mandatory comments
- **REQ-COMP-008:** Competencies can be changed until employee submits self-assessment

### 4.6 Appraisal Workflow

#### 4.6.1 Workflow Stages
**STAGE 1: Goal Setting (Goal Setting Period)**
- **REQ-WF-001:** Manager creates/initiates appraisal for employee
- **REQ-WF-002:** Manager sets goals with weightage (total = 100%)
- **REQ-WF-003:** Manager selects up to 7 competencies from master list
- **REQ-WF-004:** Manager assigns Reviewer (can be same as manager)
- **REQ-WF-005:** Status: "Goal Setting"

**STAGE 2: Work Period (Between Goal Setting and Evaluation)**
- **REQ-WF-006:** Employee can upload evidence/documents anytime
- **REQ-WF-007:** Supported file types: PDF, DOC, DOCX, XLS, XLSX, CSV, JPG, PNG, PPT, PPTX
- **REQ-WF-008:** Manager can still edit goals if needed
- **REQ-WF-009:** Status: "In Progress"

**STAGE 3: Employee Self-Assessment (Evaluation Period)**
- **REQ-WF-010:** Employee rates themselves on each goal (1-5 scale + comments)
- **REQ-WF-011:** Employee rates themselves on each competency (1-5 scale + mandatory comments)
- **REQ-WF-012:** Employee reviews goal change history
- **REQ-WF-013:** System shows confirmation before submitting: "Goals will be locked after submission"
- **REQ-WF-014:** Upon submission, goals permanently locked
- **REQ-WF-015:** Status: "Employee Submitted"

**STAGE 4: Manager Rating (Evaluation Period)**
- **REQ-WF-016:** Manager views employee's self-assessment
- **REQ-WF-017:** Manager rates each goal (1-5 scale + mandatory comments)
- **REQ-WF-018:** Manager rates each competency (1-5 scale + mandatory comments)
- **REQ-WF-019:** Manager can initiate 360-degree feedback (parallel activity)
- **REQ-WF-020:** Status: "Manager Rating"

**STAGE 5: 360-Degree Feedback (Parallel with Manager Rating)**
- **REQ-WF-021:** Manager selects peer reviewers and subordinates
- **REQ-WF-022:** Selected reviewers receive notification
- **REQ-WF-023:** 360 reviewers provide ratings and comments (named feedback)
- **REQ-WF-024:** Feedback visible to employee in real-time
- **REQ-WF-025:** Manager can view all 360 feedback
- **REQ-WF-026:** Status: "360 Feedback In Progress"

**STAGE 6: Score Calculation**
- **REQ-WF-027:** System auto-calculates Goal Score (weighted average based on manager ratings)
- **REQ-WF-028:** System auto-calculates Competency Score (simple average of competency ratings)
- **REQ-WF-029:** Both scores displayed separately (not combined)
- **REQ-WF-030:** Formula: Goal Score = Σ(Goal Rating × Weightage %)
- **REQ-WF-031:** Formula: Competency Score = Σ(Competency Ratings) / Number of Competencies

**STAGE 7: Submit to Reviewer**
- **REQ-WF-032:** Manager reviews all inputs (self, manager, 360)
- **REQ-WF-033:** Manager submits appraisal to assigned Reviewer
- **REQ-WF-034:** Status: "Pending Review"

**STAGE 8: Reviewer Approval**
- **REQ-WF-035:** Reviewer receives appraisal for review
- **REQ-WF-036:** Reviewer can:
  - Approve → Moves to next stage
  - Reject with comments → Returns to manager
- **REQ-WF-037:** If rejected, manager revises and re-submits
- **REQ-WF-038:** Unlimited revisions allowed (all tracked)
- **REQ-WF-039:** Revision count tracked and displayed
- **REQ-WF-040:** Each rejection logged with reviewer comments and timestamp
- **REQ-WF-041:** Reviewer CANNOT edit ratings directly (comments only)
- **REQ-WF-042:** Status: "Under Review" or "Revision Requested"

**STAGE 9: Self-Review (Manager = Reviewer)**
- **REQ-WF-043:** If manager = reviewer, review step still shown
- **REQ-WF-044:** Manager must explicitly click "Approve as Reviewer" (formality)
- **REQ-WF-045:** Logged as self-approval in audit trail

**STAGE 10: Manager Shares with Employee**
- **REQ-WF-046:** After reviewer approval, manager explicitly "shares" appraisal with employee
- **REQ-WF-047:** Employee receives in-app notification
- **REQ-WF-048:** Status: "Pending Employee Acknowledgment"

**STAGE 11: Employee Acknowledgment**
- **REQ-WF-049:** Employee views complete appraisal (all ratings, comments, 360 feedback)
- **REQ-WF-050:** Employee can add optional comments/disagreement
- **REQ-WF-051:** Employee clicks "Acknowledge" to confirm receipt
- **REQ-WF-052:** Disagreement comments saved for record (no workflow action)
- **REQ-WF-053:** Status: "Acknowledged"

**STAGE 12: Final Closure**
- **REQ-WF-054:** Once acknowledged, appraisal automatically marked as "Closed"
- **REQ-WF-055:** Closed appraisals are locked (no further edits)
- **REQ-WF-056:** Appraisal becomes part of permanent employee record
- **REQ-WF-057:** Status: "Closed"

#### 4.6.2 Real-Time Visibility
- **REQ-VIS-001:** Employee can see progress in real-time:
  - Own self-assessment anytime after submission
  - Manager ratings as they are entered
  - 360-degree feedback as it comes in
  - Scores as they are calculated
- **REQ-VIS-002:** Manager can see employee's self-assessment after employee submits
- **REQ-VIS-003:** Reviewer sees complete appraisal when submitted for review

### 4.7 Document Management

#### 4.7.1 Document Upload
- **REQ-DOC-001:** Employees and managers can upload documents during cycle
- **REQ-DOC-002:** Supported formats: PDF, DOC, DOCX, XLS, XLSX, CSV, JPG, PNG, PPT, PPTX
- **REQ-DOC-003:** Maximum file size: 10 MB per file
- **REQ-DOC-004:** Maximum 20 files per appraisal
- **REQ-DOC-005:** Files stored securely with unique identifiers
- **REQ-DOC-006:** File naming: timestamp_employeeID_originalname.ext

#### 4.7.2 Document Access
- **REQ-DOC-007:** Employee can view/download all documents in their appraisal
- **REQ-DOC-008:** Manager can view/download documents for their team
- **REQ-DOC-009:** Reviewer can view documents during review
- **REQ-DOC-010:** HR can access all documents
- **REQ-DOC-011:** Documents remain accessible after appraisal closure

#### 4.7.3 Document Security
- **REQ-DOC-012:** Direct URL access blocked (authentication required)
- **REQ-DOC-013:** File type validation (prevent executable uploads)
- **REQ-DOC-014:** Virus scanning for uploaded files (optional/recommended)

### 4.8 Notifications

#### 4.8.1 In-App Notifications
- **REQ-NOTIF-001:** In-app notification system (no email in Phase 1)
- **REQ-NOTIF-002:** Notification bell icon with unread count
- **REQ-NOTIF-003:** Notifications for:
  - Goals modified by manager
  - Appraisal submitted for your review
  - 360-degree feedback requested
  - Manager has shared your appraisal
  - Appraisal returned for revision
  - Approaching deadlines
  - Missed deadlines

#### 4.8.2 Notification Management
- **REQ-NOTIF-004:** Mark notifications as read/unread
- **REQ-NOTIF-005:** Notifications archived after 30 days
- **REQ-NOTIF-006:** Click notification navigates to relevant page

---

## 5. Appraisal Workflow

### 5.1 Complete Workflow Diagram

```
┌─────────────────────────────────────────────────────────────────┐
│                    APPRAISAL LIFECYCLE                          │
├─────────────────────────────────────────────────────────────────┤
│                                                                 │
│  [1] HR Creates Cycle                                          │
│      └─> Goal Setting Period: Jan 1 - Jan 31                  │
│      └─> Evaluation Period: Nov 1 - Dec 15                    │
│      └─> Cycle End: Dec 31                                    │
│                           ↓                                     │
│  [2] Manager: Create Appraisal (Goal Setting Period)          │
│      └─> Set Goals (with weightage, total = 100%)            │
│      └─> Select Competencies (max 7)                         │
│      └─> Assign Reviewer                                     │
│      STATUS: "Goal Setting"                                    │
│                           ↓                                     │
│  [3] Work Period (Feb 1 - Oct 31)                             │
│      └─> Employee uploads evidence                           │
│      └─> Manager can still edit goals                        │
│      STATUS: "In Progress"                                     │
│                           ↓                                     │
│  [4] Employee Self-Assessment (Evaluation Period)             │
│      └─> Rate own goals (1-5 + comments)                     │
│      └─> Rate own competencies (1-5 + comments)              │
│      └─> Submit → LOCKS GOALS PERMANENTLY                    │
│      STATUS: "Employee Submitted"                              │
│                           ↓                                     │
│  [5] Manager Rating (Evaluation Period)                       │
│      └─> View employee self-assessment                       │
│      └─> Rate goals (1-5 + mandatory comments)               │
│      └─> Rate competencies (1-5 + mandatory comments)        │
│      STATUS: "Manager Rating"                                  │
│                           ↓                                     │
│  [6] 360-Degree Feedback (Parallel)                           │
│      └─> Manager selects peer/subordinate reviewers          │
│      └─> Reviewers provide ratings + comments (named)        │
│      STATUS: "360 Feedback In Progress"                        │
│                           ↓                                     │
│  [7] Score Calculation (Automatic)                            │
│      └─> Goal Score = Weighted Average                       │
│      └─> Competency Score = Simple Average                   │
│                           ↓                                     │
│  [8] Manager Submits to Reviewer                              │
│      STATUS: "Pending Review"                                  │
│                           ↓                                     │
│  [9] Reviewer Approval                                         │
│      ├─> APPROVE ──────────────┐                             │
│      │                          ↓                              │
│      └─> REJECT (with comments) → Back to Manager [5]        │
│           (Unlimited revisions, all tracked)                   │
│      STATUS: "Under Review" or "Revision Requested"            │
│                           ↓                                     │
│ [10] Manager Shares with Employee                             │
│      └─> Explicit "Share" action by manager                  │
│      STATUS: "Pending Employee Acknowledgment"                 │
│                           ↓                                     │
│ [11] Employee Acknowledgment                                   │
│      └─> View complete appraisal                             │
│      └─> Add optional comments/disagreement                  │
│      └─> Click "Acknowledge"                                 │
│      STATUS: "Acknowledged"                                    │
│                           ↓                                     │
│ [12] Final Closure                                             │
│      └─> Appraisal locked and finalized                      │
│      └─> Added to permanent record                           │
│      STATUS: "Closed"                                          │
│                                                                 │
└─────────────────────────────────────────────────────────────────┘
```

### 5.2 Status Flow

| Status | Who Sees It | Next Action |
|--------|------------|-------------|
| Goal Setting | Manager, Employee, HR | Manager sets goals and submits |
| In Progress | Manager, Employee, HR | Employee uploads evidence, manager can edit goals |
| Employee Submitted | Manager, Employee, HR | Manager completes rating |
| Manager Rating | Manager, Employee, HR | Manager rates and requests 360 feedback |
| 360 Feedback In Progress | Manager, 360 Reviewers, HR | 360 reviewers provide feedback |
| Pending Review | Manager, Reviewer, Employee, HR | Reviewer approves or rejects |
| Revision Requested | Manager, Reviewer, HR | Manager revises and re-submits |
| Under Review | Reviewer, Manager, HR | Reviewer approves |
| Pending Employee Acknowledgment | Manager, Employee, HR | Employee acknowledges |
| Acknowledged | Employee, Manager, HR | Auto-closes |
| Closed | All (read-only) | No further action (permanent record) |

---

## 6. Database Requirements

### 6.1 Database Schema Overview

The system requires approximately 18 tables organized into logical groups:

#### 6.1.1 User Management Tables
1. **users** - User accounts and authentication
2. **employees** - Employee master data with hierarchy
3. **departments** - Department structure
4. **roles** - User roles and permissions

#### 6.1.2 Appraisal Core Tables
5. **appraisal_cycles** - Cycle definitions
6. **appraisals** - Main appraisal records
7. **appraisal_status_history** - Status change tracking

#### 6.1.3 Goals and Competencies Tables
8. **goals** - Employee goals with weightage
9. **goal_ratings** - Ratings for goals (self, manager)
10. **goal_audit_log** - Goal change history
11. **competencies_master** - Organization competency library
12. **employee_competencies** - Competencies assigned to employee
13. **competency_ratings** - Ratings for competencies (self, manager)

#### 6.1.4 Feedback Tables
14. **feedback_360** - 360-degree feedback records
15. **appraisal_revisions** - Reviewer rejection history

#### 6.1.5 Supporting Tables
16. **documents** - Uploaded files metadata
17. **notifications** - In-app notification queue
18. **audit_logs** - System-wide audit trail

### 6.2 Key Relationships
- **employees.manager_id** → **employees.employee_id** (self-referencing hierarchy)
- **appraisals.employee_id** → **employees.employee_id**
- **appraisals.manager_id** → **employees.employee_id**
- **appraisals.reviewer_id** → **employees.employee_id**
- **goals.appraisal_id** → **appraisals.appraisal_id**
- **employee_competencies.competency_id** → **competencies_master.competency_id**

### 6.3 Data Integrity Rules
- Foreign key constraints for all relationships
- Cascade delete for appraisal-related data
- Soft delete for employees (mark as inactive)
- Archive data for exited employees

---

## 7. Technical Requirements

### 7.1 Technology Stack

#### 7.1.1 Backend
- **Language:** PHP 7.4+ (preferably PHP 8.x)
- **Framework:** Core PHP (no framework) or lightweight framework
- **Architecture:** MVC pattern recommended
- **Code Structure:**
  ```
  /config        - Database and app configuration
  /includes      - Reusable PHP functions and classes
  /modules       - Feature modules (auth, appraisals, goals, etc.)
  /api           - API endpoints for AJAX calls
  /uploads       - Document storage
  /database      - SQL schema and migration files
  ```

#### 7.1.2 Frontend
- **HTML5** - Semantic markup
- **CSS3** - Responsive design following Kaizen UI/UX guidelines
- **JavaScript** - Vanilla JS or jQuery for interactivity
- **AJAX** - Asynchronous data loading
- **Responsive Design** - Mobile-friendly (Bootstrap or custom grid)

#### 7.1.3 Database
- **MySQL 5.7+** or **MariaDB 10.3+**
- **InnoDB engine** for transaction support
- **UTF-8 character set** (utf8mb4 for emoji support)

#### 7.1.4 External Libraries
- **PHPSpreadsheet** - Excel/CSV import/export
- **TCPDF** or **mPDF** - PDF generation
- **PHPMailer** - Email notifications (Phase 2)
- **KaizenAuth SDK** - SSO integration

### 7.2 Server Requirements
- **Web Server:** Apache 2.4+ or Nginx
- **PHP Version:** 7.4+ (8.x recommended)
- **MySQL Version:** 5.7+ or MariaDB 10.3+
- **PHP Extensions:**
  - mysqli or PDO
  - GD (image processing)
  - zip (Excel export)
  - xml (Excel/PDF)
  - mbstring (UTF-8 support)
  - fileinfo (file type validation)
  - session (session management)

### 7.3 Deployment
- **Environment:** Cloud hosting (AWS, Azure, DigitalOcean, etc.)
- **SSL Certificate:** Required for HTTPS
- **Backup Strategy:** Daily database backups, weekly file backups
- **Version Control:** Git recommended (not required for Phase 1)

### 7.4 Browser Compatibility
- **Chrome:** Latest 2 versions
- **Firefox:** Latest 2 versions
- **Safari:** Latest 2 versions
- **Edge:** Latest 2 versions
- **IE11:** Not supported (Phase 1)

### 7.5 Performance Requirements
- **Page Load:** < 3 seconds on standard broadband
- **Database Queries:** Optimized with indexes
- **Concurrent Users:** Support 50+ simultaneous users
- **File Upload:** Max 10 MB per file, up to 20 files per appraisal

---

## 8. Security Requirements

### 8.1 Authentication Security
- **REQ-SEC-001:** All pages except login require authentication
- **REQ-SEC-002:** KaizenAuth SSO integration (no local password storage)
- **REQ-SEC-003:** Session hijacking prevention (regenerate session ID after login)
- **REQ-SEC-004:** CSRF tokens for all form submissions
- **REQ-SEC-005:** Logout invalidates session completely

### 8.2 Authorization Security
- **REQ-SEC-006:** Role-based access control (RBAC) enforced on every page
- **REQ-SEC-007:** Direct URL access blocked if user lacks permission
- **REQ-SEC-008:** Department-based data isolation (users see only their data)
- **REQ-SEC-009:** Audit trail for all privileged actions (admin, HR overrides)

### 8.3 Input Validation and Sanitization
- **REQ-SEC-010:** SQL injection prevention using prepared statements
- **REQ-SEC-011:** XSS prevention: sanitize all user input before display
- **REQ-SEC-012:** File upload validation: check file type, size, extension
- **REQ-SEC-013:** No executable file uploads (.exe, .sh, .bat, etc.)
- **REQ-SEC-014:** Numeric input validation (ratings must be 1-5)
- **REQ-SEC-015:** Weightage validation (must total 100%)

### 8.4 Data Security
- **REQ-SEC-016:** Passwords hashed using bcrypt (for future non-SSO users)
- **REQ-SEC-017:** Sensitive data encrypted at rest (optional/recommended)
- **REQ-SEC-018:** HTTPS enforced for all connections (SSL/TLS)
- **REQ-SEC-019:** Database credentials stored in secure config file (outside web root)
- **REQ-SEC-020:** File storage outside web root with access control

### 8.5 Audit and Compliance
- **REQ-SEC-021:** Comprehensive audit logging:
  - User login/logout
  - Appraisal creation/modification
  - Goal changes
  - Reviewer approvals/rejections
  - Force-close actions
  - Data exports
- **REQ-SEC-022:** Audit logs include: timestamp, user ID, action, old value, new value, IP address
- **REQ-SEC-023:** Audit logs retained for 7 years (compliance requirement)
- **REQ-SEC-024:** Audit logs accessible only to HR and Admin

---

## 9. Import/Export Requirements

### 9.1 Export Functionality

#### 9.1.1 Employee Master Data Export
- **REQ-EXP-001:** HR can export all employees to Excel/CSV
- **REQ-EXP-002:** Fields: Employee ID, Name, Email, Department, Manager, Hierarchy Level, Join Date, Status
- **REQ-EXP-003:** Filters available: Department, Status, Hierarchy Level
- **REQ-EXP-004:** Export includes column headers

#### 9.1.2 Appraisal Data Export (By Cycle)
- **REQ-EXP-005:** HR can export all appraisals for a specific cycle
- **REQ-EXP-006:** Format: Excel with multiple sheets:
  - Sheet 1: Summary (Employee, Manager, Reviewer, Goal Score, Competency Score, Status)
  - Sheet 2: Goals Detail (Employee, Goal, Weightage, Self Rating, Manager Rating)
  - Sheet 3: Competencies Detail (Employee, Competency, Self Rating, Manager Rating)
  - Sheet 4: 360 Feedback (Employee, Reviewer, Comments)
- **REQ-EXP-007:** CSV export available (single file, all data combined)

#### 9.1.3 Individual Appraisal Report
- **REQ-EXP-008:** Employee/Manager/HR can export individual appraisal as PDF
- **REQ-EXP-009:** PDF includes:
  - Employee details
  - Appraisal cycle info
  - Goals with ratings and comments
  - Competencies with ratings and comments
  - 360-degree feedback
  - Final scores
  - Acknowledgment details
- **REQ-EXP-010:** Formatted for printing (company letterhead optional)

#### 9.1.4 Analytics Reports Export
- **REQ-EXP-011:** Department performance dashboard → Excel/PDF
- **REQ-EXP-012:** Rating distribution → Excel with charts/CSV
- **REQ-EXP-013:** Pending appraisals report → Excel/CSV
- **REQ-EXP-014:** Performance trends → Excel

#### 9.1.5 Export Access Control
- **REQ-EXP-015:** Employees export only own appraisal
- **REQ-EXP-016:** Managers export team data
- **REQ-EXP-017:** HR/Admin export all data
- **REQ-EXP-018:** All exports logged in audit trail

### 9.2 Import Functionality

#### 9.2.1 General Import Workflow
All imports follow this standardized workflow:

**Step 1: Download Template**
- **REQ-IMP-001:** System provides pre-formatted Excel/CSV templates for each import type
- **REQ-IMP-002:** Templates include column headers and sample data
- **REQ-IMP-003:** Templates include data validation rules (dropdown lists, etc.)

**Step 2: Upload File**
- **REQ-IMP-004:** User uploads filled template via web interface
- **REQ-IMP-005:** File format validation (accept only .xlsx, .csv)
- **REQ-IMP-006:** File size limit: 5 MB for imports

**Step 3: Validation**
- **REQ-IMP-007:** System validates all data:
  - Required fields present
  - Data types correct (numbers, dates, etc.)
  - Foreign key references exist (employee IDs, manager IDs, etc.)
  - Business rules enforced (weightage = 100%, max competencies, etc.)
- **REQ-IMP-008:** Validation results displayed in preview table:
  - ✅ Green rows: Valid, will import
  - ❌ Red rows: Errors, won't import (error message shown)
  - ⚠️ Yellow rows: Warnings, will import but review needed

**Step 4: Preview**
- **REQ-IMP-009:** Show preview of all rows with validation status
- **REQ-IMP-010:** User can download error report for failed rows
- **REQ-IMP-011:** Display summary: X valid, Y errors, Z warnings

**Step 5: Confirm and Import**
- **REQ-IMP-012:** User confirms import
- **REQ-IMP-013:** System imports only valid rows
- **REQ-IMP-014:** Show import summary: X imported successfully, Y failed
- **REQ-IMP-015:** Download detailed error report for failed rows

**Step 6: Audit**
- **REQ-IMP-016:** All imports logged in audit trail (who, when, what, how many)

#### 9.2.2 Employee Master Data Import
- **REQ-IMP-017:** Template columns: Employee ID, Name, Email, Department, Manager ID, Hierarchy Level, Join Date, Status
- **REQ-IMP-018:** Validation:
  - Employee ID unique (no duplicates)
  - Email valid format
  - Department exists in system
  - Manager ID exists (employee must exist)
  - Hierarchy Level between 0-5
  - Join Date valid date format
  - Status = Active or Inactive
- **REQ-IMP-019:** Creates new employees or updates existing (based on Employee ID)

#### 9.2.3 Organizational Structure Import
- **REQ-IMP-020:** Template columns: Department ID, Department Name, Parent Department ID, Department Head Employee ID
- **REQ-IMP-021:** Validation:
  - Department ID unique
  - Parent Department exists (if specified)
  - Department Head exists as employee
- **REQ-IMP-022:** Creates department hierarchy

#### 9.2.4 Competency Master List Import
- **REQ-IMP-023:** Template columns: Competency ID, Name, Description, Category
- **REQ-IMP-024:** Validation:
  - Competency ID unique
  - Name not empty
  - Category from predefined list (Technical, Behavioral, Leadership, etc.)
- **REQ-IMP-025:** Creates new competencies or updates existing

#### 9.2.5 Bulk Appraisal Creation
- **REQ-IMP-026:** Multi-sheet Excel template:
  - Sheet 1 (Appraisal Info): Employee ID, Manager ID, Reviewer ID, Cycle ID
  - Sheet 2 (Goals): Employee ID, Goal Name, Description, Weightage %
  - Sheet 3 (Competencies): Employee ID, Competency ID (from master)
- **REQ-IMP-027:** Validation:
  - Employee, Manager, Reviewer all exist
  - Cycle ID valid and active
  - Goals weightage totals 100% per employee
  - Maximum 7 competencies per employee
  - Competency IDs exist in master list
- **REQ-IMP-028:** Creates complete appraisals with goals and competencies ready for evaluation

#### 9.2.6 Bulk Goal Upload (Manager)
- **REQ-IMP-029:** Template columns: Employee ID, Goal Name, Description, Weightage %
- **REQ-IMP-030:** Manager can only upload goals for their direct reports
- **REQ-IMP-031:** Validation:
  - Employee is direct report of logged-in manager
  - Weightage totals 100% per employee
  - Goals not locked (employee hasn't submitted self-assessment)
- **REQ-IMP-032:** Smart merge behavior:
  - If goal with same name exists → Update
  - If new goal → Create
  - Does not delete existing goals not in upload

### 9.3 Data Formats
- **REQ-FORMAT-001:** Excel exports use .xlsx format (OOXML)
- **REQ-FORMAT-002:** CSV exports use UTF-8 encoding, comma delimiter
- **REQ-FORMAT-003:** PDF exports use A4 page size, portrait orientation
- **REQ-FORMAT-004:** JSON/XML exports available for system integrations (optional)

---

## 10. Reporting and Analytics

### 10.1 Individual Performance History
- **REQ-RPT-001:** View all past appraisals for an employee
- **REQ-RPT-002:** Display: Cycle Name, Goal Score, Competency Score, Manager, Status
- **REQ-RPT-003:** Click to view detailed appraisal
- **REQ-RPT-004:** Trend chart showing scores over time
- **REQ-RPT-005:** Export to Excel/PDF

### 10.2 Department Performance Dashboard
- **REQ-RPT-006:** Manager/HR view department-level statistics
- **REQ-RPT-007:** Metrics:
  - Average Goal Score
  - Average Competency Score
  - Rating distribution (how many 1s, 2s, 3s, 4s, 5s)
  - Completion status (% appraisals completed)
- **REQ-RPT-008:** Filter by: Department, Cycle, Hierarchy Level
- **REQ-RPT-009:** Visual charts (bar charts, pie charts)
- **REQ-RPT-010:** Drill-down to individual appraisals

### 10.3 Pending Appraisals Tracking
- **REQ-RPT-011:** Dashboard showing incomplete appraisals
- **REQ-RPT-012:** Columns: Employee, Manager, Reviewer, Status, Days Pending
- **REQ-RPT-013:** Filters: Department, Status (Employee Pending, Manager Pending, Reviewer Pending)
- **REQ-RPT-014:** Highlight overdue items (past evaluation end date)
- **REQ-RPT-015:** Export to Excel

### 10.4 Rating Distribution Analysis
- **REQ-RPT-016:** Organization-wide or department-level rating distribution
- **REQ-RPT-017:** Show bell curve / histogram
- **REQ-RPT-018:** Separate charts for Goal Score and Competency Score
- **REQ-RPT-019:** Identify outliers (very high or very low ratings)
- **REQ-RPT-020:** Compare distributions across departments
- **REQ-RPT-021:** Export charts and data to Excel/PDF

### 10.5 HR Dashboard (Overview)
- **REQ-RPT-022:** HR sees organization-wide overview:
  - Total employees
  - Active appraisal cycles
  - Completion percentage
  - Pending manager actions
  - Pending reviewer actions
  - Pending employee acknowledgments
- **REQ-RPT-023:** Quick links to problem areas (overdue, not started, etc.)

---

## 11. Phase 2 Features (Future Enhancements)

The following features are identified for future development but NOT included in Phase 1:

### 11.1 Probation/New Hire Appraisals
- Separate probation review process (3-month, 6-month checkpoints)
- Different evaluation criteria for probationers

### 11.2 Development Planning
- Employee can add development goals and training needs
- Manager can recommend training programs
- Track skill development over time

### 11.3 Mid-Cycle Reviews
- Formal mid-year review checkpoint
- Progress updates on goals
- Opportunity to adjust goals mid-cycle

### 11.4 Multiple Simultaneous Cycles
- Different departments can run different appraisal cycles
- Employees can be in multiple cycles (annual + project-based)

### 11.5 Email Notifications
- SMTP integration for email alerts
- Automated reminders for deadlines
- Email escalations for overdue tasks

### 11.6 Calibration Meetings
- Managers can compare ratings before finalizing
- Rating normalization tools
- Forced distribution support (if required)

### 11.7 Performance Improvement Plans (PIP)
- Formal PIP workflow for low performers
- Track PIP progress separately
- Integration with appraisal system

### 11.8 Succession Planning
- Identify high-potential employees
- Track readiness for promotion
- Talent pool management

### 11.9 Mobile Application
- Native mobile app (iOS/Android) or PWA
- On-the-go appraisal access
- Push notifications

### 11.10 Advanced Analytics
- Predictive analytics (attrition risk, promotion readiness)
- Machine learning for rating recommendations
- Sentiment analysis on comments

### 11.11 Integration with HRIS
- Sync employee data from existing HR system
- Two-way data synchronization
- API for third-party integrations

### 11.12 Custom Workflows
- Configurable appraisal workflows per department
- Custom approval chains
- Conditional logic (if rating < 3, require PIP)

---

## Appendix A: Glossary

| Term | Definition |
|------|------------|
| Appraisal Cycle | Time period for performance evaluation (e.g., Jan 1 - Dec 31) |
| Goal Setting Period | Specific timeframe when managers set employee goals |
| Evaluation Period | Specific timeframe when appraisals are completed |
| Weighted Goal | Goal with assigned percentage weightage (total = 100%) |
| Competency | Skill or behavior measured in appraisal (from master list) |
| 360-Degree Feedback | Multi-source feedback from peers, subordinates, manager |
| Reviewer | Person who approves appraisal after manager completes it (often manager's manager) |
| Self-Assessment | Employee's own rating of their performance |
| Goal Score | Weighted average of goal ratings |
| Competency Score | Simple average of competency ratings |
| KaizenAuth | Organization's SSO authentication system |
| Force-Close | Admin action to close cycle despite incomplete appraisals |
| Acknowledgment | Employee confirms receipt and review of final appraisal |
| Hierarchy Level | Position in organizational structure (0=employee, 5=CEO) |
| Audit Trail | Log of all system actions for compliance and security |

---

## Appendix B: User Stories

### B.1 HR User Stories
1. As HR, I want to create an appraisal cycle with specific dates so that I can schedule annual reviews.
2. As HR, I want to import employee data in bulk so that I can quickly onboard new hires.
3. As HR, I want to view organization-wide reports so that I can identify performance trends.
4. As HR, I want to force-close a cycle when necessary so that I can finalize appraisals despite missing data.
5. As HR, I want to export all appraisal data so that I can archive it for compliance.

### B.2 Manager User Stories
1. As a Manager, I want to set weighted goals for my team so that they know what's expected.
2. As a Manager, I want to select competencies for each employee so that I can tailor evaluations to their role.
3. As a Manager, I want to edit goals before the employee submits so that I can adjust to changing priorities.
4. As a Manager, I want to view my team's performance dashboard so that I can identify top performers and underperformers.
5. As a Manager, I want to request 360-degree feedback so that I get comprehensive input on employee performance.
6. As a Manager, I want to import goals in bulk so that I can quickly set objectives for my entire team.

### B.3 Employee User Stories
1. As an Employee, I want to view my goals so that I know what I'm being evaluated on.
2. As an Employee, I want to upload supporting documents so that I can provide evidence of my achievements.
3. As an Employee, I want to complete self-assessment so that I can share my perspective on my performance.
4. As an Employee, I want to see my ratings in real-time so that I know where I stand.
5. As an Employee, I want to view my appraisal history so that I can track my progress over time.
6. As an Employee, I want to add comments during acknowledgment so that I can express disagreement if needed.

### B.4 Reviewer User Stories
1. As a Reviewer, I want to review appraisals submitted to me so that I can ensure fairness and consistency.
2. As a Reviewer, I want to reject appraisals with comments so that managers can revise ratings when needed.
3. As a Reviewer, I want to see revision history so that I can track how the appraisal evolved.
4. As a Reviewer, I want to approve appraisals quickly so that employees receive timely feedback.

---

## Appendix C: Database Schema (High-Level)

### C.1 Core Tables

**users**
- user_id (PK)
- username
- email
- password_hash (for non-SSO users)
- role_id (FK → roles)
- kaizen_auth_id (SSO identifier)
- created_at
- last_login

**employees**
- employee_id (PK)
- user_id (FK → users)
- first_name
- last_name
- email
- department_id (FK → departments)
- manager_id (FK → employees.employee_id) [self-referencing]
- hierarchy_level (0-5)
- join_date
- status (Active, Inactive)
- created_at
- updated_at

**departments**
- department_id (PK)
- department_name
- parent_department_id (FK → departments.department_id) [self-referencing]
- department_head_id (FK → employees.employee_id)
- created_at

**roles**
- role_id (PK)
- role_name (Admin, HR, Manager, Employee)
- permissions (JSON or separate permissions table)

**appraisal_cycles**
- cycle_id (PK)
- cycle_name
- goal_setting_start_date
- goal_setting_end_date
- evaluation_start_date
- evaluation_end_date
- cycle_end_date
- status (Active, Closed, Future)
- created_by (FK → users)
- created_at

**appraisals**
- appraisal_id (PK)
- cycle_id (FK → appraisal_cycles)
- employee_id (FK → employees)
- manager_id (FK → employees)
- reviewer_id (FK → employees)
- status (Goal Setting, In Progress, Employee Submitted, Manager Rating, etc.)
- employee_self_assessment_submitted (boolean)
- employee_self_assessment_date
- manager_submitted_date
- reviewer_approved_date
- employee_acknowledged_date
- employee_acknowledgment_comments
- goal_score (calculated)
- competency_score (calculated)
- goals_locked (boolean)
- revision_count
- created_at
- updated_at

**goals**
- goal_id (PK)
- appraisal_id (FK → appraisals)
- goal_title
- goal_description
- weightage_percent
- target
- measurement_criteria
- display_order
- created_at
- updated_at

**goal_ratings**
- rating_id (PK)
- goal_id (FK → goals)
- rater_type (Self, Manager)
- rater_id (FK → employees)
- rating (1-5)
- comments (text)
- created_at

**goal_audit_log**
- log_id (PK)
- goal_id (FK → goals)
- changed_by (FK → users)
- change_type (Created, Updated, Deleted)
- old_value (JSON)
- new_value (JSON)
- changed_at

**competencies_master**
- competency_id (PK)
- competency_name
- description
- category (Technical, Behavioral, Leadership, etc.)
- status (Active, Inactive)
- created_at

**employee_competencies**
- id (PK)
- appraisal_id (FK → appraisals)
- competency_id (FK → competencies_master)
- display_order

**competency_ratings**
- rating_id (PK)
- appraisal_id (FK → appraisals)
- competency_id (FK → competencies_master)
- rater_type (Self, Manager)
- rater_id (FK → employees)
- rating (1-5)
- comments (text, mandatory)
- created_at

**feedback_360**
- feedback_id (PK)
- appraisal_id (FK → appraisals)
- reviewer_id (FK → employees)
- feedback_type (Peer, Subordinate, Manager)
- overall_rating (1-5)
- comments (text)
- created_at

**appraisal_revisions**
- revision_id (PK)
- appraisal_id (FK → appraisals)
- reviewer_id (FK → employees)
- action (Rejected, Approved)
- comments (text)
- created_at

**documents**
- document_id (PK)
- appraisal_id (FK → appraisals)
- uploaded_by (FK → users)
- file_name
- file_path
- file_type
- file_size
- uploaded_at

**notifications**
- notification_id (PK)
- user_id (FK → users)
- notification_type
- message
- link_url
- is_read (boolean)
- created_at

**audit_logs**
- log_id (PK)
- user_id (FK → users)
- action
- table_name
- record_id
- old_value (JSON)
- new_value (JSON)
- ip_address
- created_at

---

## Appendix D: Kaizen UI/UX Integration

### D.1 Design Guidelines Reference
- Obtain Kaizen UI/UX guidelines document from organization
- Follow color scheme, typography, spacing, component styles
- Ensure brand consistency across all pages

### D.2 Key UI Components
- Navigation menu (top/side navigation per Kaizen standards)
- Data tables with sorting, filtering, pagination
- Forms with validation feedback
- Modal dialogs for confirmations
- Progress indicators for multi-step workflows
- Notification toasts/alerts
- Dashboard widgets and charts
- Responsive layout for mobile/tablet

### D.3 Accessibility
- WCAG 2.1 Level AA compliance (recommended)
- Keyboard navigation support
- Screen reader compatible
- High contrast mode support

---

## Appendix E: KaizenAuth SSO Integration

### E.1 Integration Requirements
- Obtain KaizenAuth integration documentation
- Obtain KaizenAuth SDK/library
- Review reference code from existing applications

### E.2 Authentication Flow
1. User visits PMS application
2. System redirects to KaizenAuth login page
3. User authenticates with KaizenAuth
4. KaizenAuth returns user details (ID, email, name, role) via token/callback
5. PMS creates/updates local user session
6. User redirected to PMS dashboard

### E.3 User Provisioning
- First login: Create user account in PMS database
- Subsequent logins: Update user details if changed in KaizenAuth
- Map KaizenAuth roles to PMS roles (Admin, HR, Manager, Employee)

---

## Document Approval

| Role | Name | Signature | Date |
|------|------|-----------|------|
| Business Owner | | | |
| HR Head | | | |
| IT Head | | | |
| Project Manager | | | |

---

**END OF REQUIREMENTS DOCUMENT**
