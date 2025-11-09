# AMS UI Mockups

**Last Updated:** November 8, 2025
**Status:** Phase 1 In Progress
**App Name:** Appraisal Management System (AMS)

---

## Overview

This folder contains HTML mockups for all UI pages in the Appraisal Management System (AMS). Mockups are created following the Kaizen UI/UX guidelines with the KaizenFlow design system.

### Layout Structure (from KaizenIMS)

All mockups follow the hybrid navigation pattern:

**Top Bar (Fixed, Global):**
- Height: 60px
- Background: White with soft shadow
- Logo: KaizenFlow logo (36px height) + "Appraisal Management System"
- Right side: Notifications bell + User dropdown menu

**Left Sidebar (Collapsible, Module-Specific):**
- Width: 240px
- Background: White with soft shadow
- Positioned below top bar (top: 60px)
- Contains role-based navigation with expandable menu groups
- Toggle button in top bar

**Main Content Area:**
- Margin-left: 240px (sidebar width)
- Margin-top: 60px (navbar height)
- Responsive: Sidebar collapses on mobile (<768px)

## Mockup Purpose

- Visualize page layouts and user interactions
- Validate data fields against ER diagram
- Identify missing requirements before implementation
- Get stakeholder approval on UI/UX
- Serve as reference during development

---

## Phase 0: Permission System - 2 Mockups

**Status:** 2/2 Complete

| # | Page | File | Status | Notes |
|---|------|------|--------|-------|
| 1 | Manage Employee Roles | `admin_employees_edit_roles.html` | ✅ Complete | Assign/remove roles (Admin, HR, Reviewer), view role history |
| 2 | Manage Permission Overrides | `admin_employees_edit_permissions.html` | ✅ Complete | Grant/revoke individual permissions with justification, view override history |

---

## Phase 1: Core Workflow - 10 Mockups (Priority 1)

**Status:** 3/10 Complete

| # | Page | File | Status | Notes |
|---|------|------|--------|-------|
| 1 | Create Appraisal Cycle | `admin_cycles_create.html` | ✅ Complete | HR creates new appraisal cycle with timeline |
| 2 | Manager Sets Goals | `appraisals_goals_set.html` | ✅ Complete | Set goals with weightage (total 100%), dynamic add/remove |
| 3 | Manager Selects Competencies | `appraisals_competencies_select.html` | ✅ Complete | Select up to 7 competencies from master (with explanation file) |
| 4 | Employee Self-Assessment | `appraisals_self_assess.html` | ⏳ Pending | Rate own goals/competencies, locks goals |
| 5 | Manager Rating | `appraisals_rate.html` | ⏳ Pending | Rate employee goals/competencies |
| 6 | Request 360 Feedback | `appraisals_360_request.html` | ⏳ Pending | Select peer reviewers |
| 7 | Provide 360 Feedback | `appraisals_360_provide.html` | ⏳ Pending | Peer provides named feedback |
| 8 | Reviewer Review | `appraisals_review.html` | ⏳ Pending | Approve/reject with comments |
| 9 | Employee Acknowledgment | `appraisals_acknowledge.html` | ⏳ Pending | Employee acknowledges appraisal |
| 10 | View Complete Appraisal | `appraisals_view.html` | ⏳ Pending | Full appraisal details |

---

## Phase 2: Dashboards - 5 Mockups

**Status:** 0/5 Complete

| # | Page | File | Status | Notes |
|---|------|------|--------|-------|
| 1 | HR/Admin Dashboard | `admin_dashboard.html` | ⏳ Pending | Cycle overview, pending appraisals |
| 2 | Manager Dashboard | `manager_dashboard.html` | ⏳ Pending | My team, pending actions |
| 3 | Employee Dashboard | `employee_dashboard.html` | ⏳ Pending | My appraisal, tasks |
| 4 | Reviewer Dashboard | `reviewer_dashboard.html` | ⏳ Pending | Pending reviews |
| 5 | Department Dashboard | `reports_department_dashboard.html` | ⏳ Pending | Department performance analytics |

---

## Phase 3: Master Data Management - 9 Mockups

**Status:** 0/9 Complete

| # | Page | File | Status | Notes |
|---|------|------|--------|-------|
| 1 | List Cycles | `admin_cycles_list.html` | ⏳ Pending | All appraisal cycles |
| 2 | View Cycle | `admin_cycles_view.html` | ⏳ Pending | Cycle details, appraisals |
| 3 | List Employees | `admin_employees_list.html` | ⏳ Pending | Employee management |
| 4 | Add/Edit Employee | `admin_employees_edit.html` | ⏳ Pending | Employee form |
| 5 | Import Employees | `admin_employees_import.html` | ⏳ Pending | Bulk employee import |
| 6 | List Departments | `admin_departments_list.html` | ⏳ Pending | Department hierarchy |
| 7 | Add/Edit Department | `admin_departments_edit.html` | ⏳ Pending | Department form |
| 8 | List Competencies | `admin_competencies_list.html` | ⏳ Pending | Competency master library |
| 9 | Add/Edit Competency | `admin_competencies_edit.html` | ⏳ Pending | Competency form |

---

## Phase 4: Reports & Analytics - 6 Mockups

**Status:** 0/6 Complete

| # | Page | File | Status | Notes |
|---|------|------|--------|-------|
| 1 | My Performance Report | `reports_my_performance.html` | ⏳ Pending | Employee performance history |
| 2 | Team Performance Report | `reports_team_performance.html` | ⏳ Pending | Manager team analytics |
| 3 | Organization Report | `reports_organization.html` | ⏳ Pending | HR org-wide analytics |
| 4 | Rating Distribution | `reports_rating_distribution.html` | ⏳ Pending | Bell curve, distribution analysis |
| 5 | Pending Appraisals Tracker | `reports_pending_tracker.html` | ⏳ Pending | Track incomplete appraisals |
| 6 | Export Interface | `reports_export.html` | ⏳ Pending | Export data (Excel, PDF) |

---

## Phase 5: Supporting Features - 10 Mockups

**Status:** 0/10 Complete

| # | Page | File | Status | Notes |
|---|------|------|--------|-------|
| 1 | My Team List | `appraisals_my_team.html` | ⏳ Pending | Manager view of team appraisals |
| 2 | My Appraisal Overview | `appraisals_my_appraisal.html` | ⏳ Pending | Employee appraisal summary |
| 3 | View My Goals | `appraisals_goals_view.html` | ⏳ Pending | Employee goal details |
| 4 | Upload Documents | `appraisals_documents_upload.html` | ⏳ Pending | File upload interface |
| 5 | View Documents | `appraisals_documents_list.html` | ⏳ Pending | Document library |
| 6 | Appraisal History | `appraisals_history.html` | ⏳ Pending | Past appraisals |
| 7 | Notifications List | `notifications_list.html` | ⏳ Pending | In-app notifications |
| 8 | User Profile | `profile_view.html` | ⏳ Pending | User profile page |
| 9 | Import Goals | `appraisals_goals_import.html` | ⏳ Pending | Bulk goal import |
| 10 | Import Competencies | `admin_competencies_import.html` | ⏳ Pending | Bulk competency import |

---

## Phase 6: Error & Utility Pages - 4 Mockups

**Status:** 0/4 Complete

| # | Page | File | Status | Notes |
|---|------|------|--------|-------|
| 1 | 403 Forbidden | `errors_403.html` | ⏳ Pending | Access denied |
| 2 | 404 Not Found | `errors_404.html` | ⏳ Pending | Page not found |
| 3 | 500 Server Error | `errors_500.html` | ⏳ Pending | Server error |
| 4 | Login/SSO Redirect | `login.html` | ⏳ Pending | KaizenAuth SSO entry |

---

## Total Progress

- **Total Mockups:** 46
- **Completed:** 5 (with 1 detailed explanation file)
- **In Progress:** 0
- **Pending:** 41
- **Completion:** 10.9%

---

## Mockup Standards

All mockups must follow these standards:

### Technical Requirements:
- ✅ Bootstrap 5.3+ framework
- ✅ Font Awesome 6.4+ icons
- ✅ Responsive design (mobile, tablet, desktop)
- ✅ Kaizen color scheme (primary: #C53A3A - Kaizen Red)
- ✅ Follow Kaizen UI guidelines
- ✅ KaizenIMS hybrid navigation (fixed top bar + collapsible sidebar)

### Content Requirements:
- ✅ Include sample/realistic data
- ✅ Show all form fields from ER diagram
- ✅ Include validation messages
- ✅ Show permission-based elements (with comments)
- ✅ Include help text and tooltips
- ✅ Show success/error states

### Functional Requirements:
- ✅ Include CSRF token placeholder
- ✅ Show role-based navigation
- ✅ Include breadcrumbs
- ✅ Show notification bell
- ✅ Include form validation (client-side)
- ✅ Show loading states for async operations

---

## Mockup Approval Process

1. **Create mockup** following standards above
2. **Self-review** against ER diagram and requirements
3. **Update this README** with completion status
4. **Update PROGRESS_SUMMARY.md** with progress
5. **Get stakeholder approval** before freezing
6. **Identify ER diagram changes** needed based on UI insights
7. **Mark as approved** once sign-off received

---

## Files Created

### Phase 0 (Permission System):
1. ✅ `admin_employees_edit_roles.html` - Manage Employee Roles
   - Includes: KaizenIMS header/sidebar structure, AMS branding, employee info banner
   - Features: Automatic roles (read-only), assigned roles (editable), role assignment history
   - Permission Model: Hybrid RBAC with Employee/Manager (automatic) and Admin/HR/Reviewer (assigned)

2. ✅ `admin_employees_edit_permissions.html` - Manage Permission Overrides
   - Includes: KaizenIMS header/sidebar structure, AMS branding, permission by module view
   - Features: Grant/revoke permissions, mandatory justification, expiration date, override history
   - Permission Model: Individual permission overrides with audit trail

### Phase 1 (Core Workflow):
1. ✅ `admin_cycles_create.html` - Create Appraisal Cycle
   - Includes: KaizenIMS header/sidebar structure, AMS branding, KaizenFlow logo
   - Features: Timeline configuration, date validation, draft/active status

2. ✅ `appraisals_goals_set.html` - Manager Sets Goals
   - Includes: KaizenIMS header/sidebar structure, AMS branding, manager-specific navigation
   - Features: Dynamic goals (1-10), weightage validation (=100%), SMART framework, employee info banner

3. ✅ `appraisals_competencies_select.html` - Manager Selects Competencies
   - Includes: KaizenIMS header/sidebar structure, AMS branding, employee info banner
   - Features: Category-based selection (Technical/Behavioral/Leadership), max 7 limit, real-time preview, collapsible categories
   - **Explanation File:** `appraisals_competencies_select_EXPLANATION.md` (detailed design rationale, field mappings, validation rules)

---

**Updates Needed:**
- Continue with remaining Phase 1 mockups (competency selection, self-assessment, rating, etc.)

**Next:** Complete Phase 1 mockups (competency selection, self-assessment, rating, review, acknowledgment)
