# PMS Production Folder Structure

**Version:** 1.0
**Date:** November 8, 2025
**Document Root:** `/src/`

---

## Complete Folder Tree

```
PMS/
│
├── src/                                    ← Document Root (Apache/Nginx)
│   │
│   ├── index.php                           Landing page
│   ├── sso.php                             KaizenAuth SSO entry
│   ├── logout.php                          Logout handler
│   ├── dashboard.php                       Role-based dashboard
│   ├── config.php                          Configuration
│   ├── .htaccess                           Apache rules
│   │
│   ├── includes/                           Backend Components
│   │   ├── kaizen_sso.php
│   │   ├── KaizenAuthAPI.php
│   │   ├── AccessControl.php
│   │   ├── ActivityLogger.php
│   │   ├── database.php
│   │   ├── FileUploader.php
│   │   ├── UserHelper.php
│   │   ├── header.php
│   │   ├── footer.php
│   │   ├── logic/                          Business Logic Classes
│   │   │   ├── CycleCreateLogic.php
│   │   │   ├── GoalSetLogic.php
│   │   │   ├── SelfAssessLogic.php
│   │   │   ├── ManagerRatingLogic.php
│   │   │   └── ...
│   │   ├── views/                          View Templates
│   │   │   ├── cycles_list.php
│   │   │   ├── cycles_create.php
│   │   │   ├── goals_set.php
│   │   │   └── ...
│   │   └── styles/                         CSS Files
│   │       ├── common.css
│   │       ├── dashboard.css
│   │       └── ...
│   │
│   ├── admin/                              HR/Admin Module
│   │   ├── dashboard.php
│   │   ├── cycles/
│   │   │   ├── list.php
│   │   │   ├── create.php
│   │   │   ├── edit.php
│   │   │   ├── view.php
│   │   │   ├── close.php
│   │   │   └── force_close.php
│   │   ├── employees/
│   │   │   ├── list.php
│   │   │   ├── create.php
│   │   │   ├── edit.php
│   │   │   ├── view.php
│   │   │   ├── import.php
│   │   │   └── export.php
│   │   ├── departments/
│   │   │   ├── list.php
│   │   │   ├── create.php
│   │   │   ├── edit.php
│   │   │   ├── view.php
│   │   │   └── hierarchy.php
│   │   ├── competencies/
│   │   │   ├── list.php
│   │   │   ├── create.php
│   │   │   ├── edit.php
│   │   │   ├── import.php
│   │   │   └── export.php
│   │   └── reports/
│   │       ├── organization.php
│   │       ├── rating_distribution.php
│   │       ├── pending_appraisals.php
│   │       └── export.php
│   │
│   ├── appraisals/                         Core Appraisal Module
│   │   ├── my_appraisal.php                Employee overview
│   │   ├── my_team.php                     Manager team list
│   │   ├── view.php                        View details
│   │   ├── history.php                     Appraisal history
│   │   ├── goals/
│   │   │   ├── set.php
│   │   │   ├── edit.php
│   │   │   ├── view.php
│   │   │   ├── import.php
│   │   │   └── history.php
│   │   ├── competencies/
│   │   │   ├── select.php
│   │   │   └── view.php
│   │   ├── self_assess/
│   │   │   ├── index.php
│   │   │   ├── submit.php
│   │   │   └── view.php
│   │   ├── rate/
│   │   │   ├── index.php
│   │   │   ├── submit.php
│   │   │   └── view.php
│   │   ├── feedback_360/
│   │   │   ├── request.php
│   │   │   ├── provide.php
│   │   │   ├── view.php
│   │   │   └── list.php
│   │   ├── review/
│   │   │   ├── pending.php
│   │   │   ├── review.php
│   │   │   ├── approve.php
│   │   │   ├── reject.php
│   │   │   └── history.php
│   │   ├── acknowledge/
│   │   │   ├── index.php
│   │   │   ├── submit.php
│   │   │   └── view.php
│   │   └── documents/
│   │       ├── upload.php
│   │       ├── list.php
│   │       ├── download.php
│   │       └── delete.php
│   │
│   ├── reports/                            Reports Module
│   │   ├── index.php
│   │   ├── my_performance.php
│   │   ├── team_performance.php
│   │   ├── department_dashboard.php
│   │   ├── rating_distribution.php
│   │   ├── pending_tracker.php
│   │   └── export.php
│   │
│   ├── notifications/                      Notifications
│   │   ├── list.php
│   │   ├── mark_read.php
│   │   └── clear_all.php
│   │
│   ├── profile/                            User Profile
│   │   ├── view.php
│   │   └── edit.php
│   │
│   ├── api/                                API Endpoints
│   │   ├── user_search.php
│   │   ├── department_search.php
│   │   ├── competency_search.php
│   │   ├── validate_goals.php
│   │   ├── calculate_scores.php
│   │   ├── notifications_count.php
│   │   └── appraisal_status.php
│   │
│   ├── assets/                             Static Assets
│   │   ├── css/
│   │   │   ├── bootstrap.min.css
│   │   │   ├── kaizen-theme.css
│   │   │   ├── datatables.min.css
│   │   │   └── app.css
│   │   ├── js/
│   │   │   ├── jquery.min.js
│   │   │   ├── bootstrap.bundle.min.js
│   │   │   ├── datatables.min.js
│   │   │   ├── user-search.js
│   │   │   ├── goal-weightage-validator.js
│   │   │   ├── notification-handler.js
│   │   │   └── app.js
│   │   ├── images/
│   │   │   ├── logo.png
│   │   │   ├── favicon.ico
│   │   │   └── placeholders/
│   │   └── vendor/
│   │       ├── bootstrap/
│   │       ├── jquery/
│   │       ├── datatables/
│   │       └── fontawesome/
│   │
│   ├── uploads/                            User Uploads
│   │   ├── appraisal_documents/
│   │   │   └── {appraisal_id}/
│   │   └── temp/
│   │
│   ├── errors/                             Error Pages
│   │   ├── 403.php
│   │   ├── 404.php
│   │   └── 500.php
│   │
│   └── logs/                               Log Files
│       ├── error.log
│       ├── activity.log
│       └── audit.log
│
├── database/                               Database Scripts
│   └── schema/
│       ├── 01_core_tables.sql
│       ├── 02_master_tables.sql
│       ├── 03_appraisal_tables.sql
│       ├── 04_support_tables.sql
│       └── 05_seed_data.sql
│
└── docs/                                   Documentation
    ├── REQUIREMENTS.md
    ├── PHP_FILE_STRUCTURE_FRAMEWORK.md
    ├── PERMISSION_DEVELOPER_GUIDE.md
    ├── NEW_MODULE_DEVELOPMENT_GUIDE.md
    ├── FOLDER_STRUCTURE_AND_PAGE_INVENTORY.md
    ├── PRODUCTION_FOLDER_STRUCTURE.md
    ├── PROJECT_SETUP.md
    ├── PROGRESS_SUMMARY.md
    ├── ui-guidelines/
    │   ├── kaizen-ui-cheat-sheet.html
    │   └── ui_ux_guidelines.md
    ├── design/
    │   ├── er-diagrams/
    │   │   └── PMS_ER_DIAGRAM.md
    │   ├── mockups/
    │   └── component-designs/
    ├── data-models/
    ├── permission-models/
    └── testing/
```

---

## File Counts by Type

### PHP Controllers (UI Pages): 60 files
- Admin module: 23 pages
- Appraisal module: 25 pages
- Reports module: 6 pages
- Profile/Notifications: 3 pages
- Error pages: 3 pages

### PHP Handlers (Non-UI): 20 files
- API endpoints: 7 files
- Form submission handlers: 8 files
- Export handlers: 4 files
- Auth handlers: 3 files

### Logic Classes: ~25 files
- One per major operation
- Located in `includes/logic/`

### View Templates: ~50 files
- One per UI page
- Located in `includes/views/`

### CSS Files: ~30 files
- One per page/module
- Plus common/global styles
- Located in `includes/styles/`

### JavaScript Files: ~10 files
- Vendor libraries (jQuery, Bootstrap, DataTables)
- Custom components (user-search, validators)
- App-specific scripts

---

## Key Design Decisions

### 1. Document Root
- Apache/Nginx points to `/src/` directory
- All public files accessible directly
- `includes/` not directly accessible (use `require_once`)

### 2. Module Organization
- Group by feature/role: `admin/`, `appraisals/`, `reports/`
- Sub-folders by entity/action: `admin/cycles/`, `appraisals/goals/`

### 3. 4-Component Structure
Every UI page follows:
- **Controller:** `src/{module}/{action}.php`
- **Logic:** `src/includes/logic/{Module}{Action}Logic.php`
- **View:** `src/includes/views/{module}_{action}.php`
- **CSS:** `src/includes/styles/{module}_{action}.css`

### 4. Shared Components
- `header.php` & `footer.php` - UI shell
- `AccessControl.php` - Permissions (Pattern C)
- `ActivityLogger.php` - Audit trail
- Common JS/CSS in `assets/`

### 5. Security
- `uploads/` outside web root in production
- `logs/` outside web root
- `.htaccess` prevents direct access to sensitive files
- CSRF tokens on all forms
- Prepared statements for all SQL

---

## URL Structure

### Admin/HR URLs
```
/admin/dashboard.php
/admin/cycles/list.php
/admin/cycles/create.php
/admin/employees/list.php
/admin/employees/import.php
/admin/reports/organization.php
```

### Manager URLs
```
/appraisals/my_team.php
/appraisals/goals/set.php?employee_id=123
/appraisals/rate/index.php?appraisal_id=456
/appraisals/feedback_360/request.php?appraisal_id=456
```

### Employee URLs
```
/appraisals/my_appraisal.php
/appraisals/self_assess/index.php?appraisal_id=456
/appraisals/documents/upload.php?appraisal_id=456
/appraisals/acknowledge/index.php?appraisal_id=456
/reports/my_performance.php
```

### Reviewer URLs
```
/appraisals/review/pending.php
/appraisals/review/review.php?appraisal_id=456
/appraisals/review/history.php?appraisal_id=456
```

### API URLs (AJAX)
```
/api/user_search.php?q=john
/api/validate_goals.php
/api/notifications_count.php
```

---

## Apache Configuration

### .htaccess (in /src/)
```apache
# Prevent directory listing
Options -Indexes

# Protect sensitive files
<FilesMatch "(config\.php|\.htaccess)">
    Order allow,deny
    Deny from all
</FilesMatch>

# Prevent access to includes directory if accessed directly
RedirectMatch 404 /includes/.*\.php$

# Rewrite rules (if using URL rewriting)
RewriteEngine On
RewriteBase /

# Redirect to HTTPS
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Custom error pages
ErrorDocument 403 /errors/403.php
ErrorDocument 404 /errors/404.php
ErrorDocument 500 /errors/500.php
```

---

## Deployment Checklist

### Before Deployment
- [ ] Update `config.php` with production settings
- [ ] Set `DEBUG_MODE = false`
- [ ] Set `ENVIRONMENT = 'production'`
- [ ] Move `uploads/` outside document root
- [ ] Move `logs/` outside document root
- [ ] Configure `.htaccess` properly
- [ ] Set correct file permissions (755 folders, 644 files)
- [ ] Install SSL certificate
- [ ] Configure database connection
- [ ] Test KaizenAuth SSO integration
- [ ] Run database migrations
- [ ] Seed permissions and roles

### After Deployment
- [ ] Test all critical workflows
- [ ] Verify file uploads work
- [ ] Check error logging
- [ ] Verify HTTPS redirect
- [ ] Test access control (try to access unauthorized pages)
- [ ] Monitor error logs
- [ ] Set up automated backups

---

## File Permissions (Linux)

```bash
# Folders: 755 (rwxr-xr-x)
find /path/to/PMS/src -type d -exec chmod 755 {} \;

# PHP files: 644 (rw-r--r--)
find /path/to/PMS/src -type f -name "*.php" -exec chmod 644 {} \;

# CSS/JS files: 644
find /path/to/PMS/src -type f \( -name "*.css" -o -name "*.js" \) -exec chmod 644 {} \;

# Uploads folder: 775 (writable by web server)
chmod 775 /path/to/PMS/src/uploads
chown -R www-data:www-data /path/to/PMS/src/uploads

# Logs folder: 775
chmod 775 /path/to/PMS/src/logs
chown -R www-data:www-data /path/to/PMS/src/logs

# Config file: 640 (rw-r-----)
chmod 640 /path/to/PMS/src/config.php
chown www-data:www-data /path/to/PMS/src/config.php
```

---

## Summary

- **Total Files:** ~200 files
- **Total Folders:** ~40 folders
- **UI Pages:** 60 pages
- **API Endpoints:** 7 endpoints
- **Logic Classes:** ~25 classes
- **View Templates:** ~50 templates

**Organized by:**
- User role (admin, manager, employee, reviewer)
- Feature module (cycles, goals, ratings, feedback, reports)
- 4-component structure (controller, logic, view, css)

**Security:**
- KaizenAuth SSO
- RBAC with Pattern C
- CSRF protection
- Prepared statements
- File upload validation
- Audit logging

---

## Page Classification: UI vs Non-UI

### UI Pages (Require Mockups) - 60 Total

**Purpose:** These pages render HTML and require mockup design, view templates, and CSS styling.

#### A. Common Pages (4 pages)
1. `dashboard.php` - Role-based dashboard
2. `errors/403.php` - Access Denied
3. `errors/404.php` - Not Found
4. `errors/500.php` - Server Error

#### B. Admin/HR Module (23 pages)
5. `admin/dashboard.php` - HR/Admin Dashboard
6. `admin/cycles/list.php` - List Cycles
7. `admin/cycles/create.php` - Create Cycle ✅ **Phase 1 Mockup Complete**
8. `admin/cycles/edit.php` - Edit Cycle
9. `admin/cycles/view.php` - View Cycle
10. `admin/cycles/close.php` - Close Cycle (with confirmation)
11. `admin/cycles/force_close.php` - Force Close (with warnings)
12. `admin/employees/list.php` - List Employees
13. `admin/employees/create.php` - Add Employee
14. `admin/employees/edit.php` - Edit Employee
15. `admin/employees/view.php` - View Employee Details
16. `admin/employees/import.php` - Import Employees (Bulk)
17. `admin/employees/edit_roles.php` - Manage Roles ✅ **Phase 0 Mockup Complete**
18. `admin/employees/edit_permissions.php` - Manage Permissions ✅ **Phase 0 Mockup Complete**
19. `admin/departments/list.php` - List Departments
20. `admin/departments/create.php` - Add Department
21. `admin/departments/edit.php` - Edit Department
22. `admin/departments/view.php` - View Department
23. `admin/departments/hierarchy.php` - Organization Chart
24. `admin/competencies/list.php` - List Competencies
25. `admin/competencies/create.php` - Add Competency
26. `admin/competencies/edit.php` - Edit Competency
27. `admin/competencies/import.php` - Import Competencies
28. `admin/reports/organization.php` - Organization Report
29. `admin/reports/rating_distribution.php` - Rating Analytics

#### C. Appraisal Module - Employee View (7 pages)
30. `appraisals/my_appraisal.php` - My Appraisal Overview
31. `appraisals/view.php` - View Appraisal (Detailed) ✅ **Phase 1 Mockup Complete**
32. `appraisals/history.php` - My Appraisal History
33. `appraisals/self_assess/index.php` - Self-Assessment Form ✅ **Phase 1 Mockup Complete**
34. `appraisals/self_assess/view.php` - View Submitted Assessment
35. `appraisals/acknowledge/index.php` - Acknowledgment Form ✅ **Phase 1 Mockup Complete**
36. `appraisals/acknowledge/view.php` - View Acknowledgment

#### D. Appraisal Module - Manager View (15 pages)
37. `appraisals/my_team.php` - My Team List
38. `appraisals/goals/set.php` - Set Goals ✅ **Phase 1 Mockup Complete**
39. `appraisals/goals/edit.php` - Edit Goals
40. `appraisals/goals/view.php` - View Goals
41. `appraisals/goals/import.php` - Import Goals (Bulk)
42. `appraisals/goals/history.php` - Goal Change History
43. `appraisals/competencies/select.php` - Select Competencies ✅ **Phase 1 Mockup Complete**
44. `appraisals/competencies/view.php` - View Selected Competencies
45. `appraisals/rate/index.php` - Rate Employee ✅ **Phase 1 Mockup Complete**
46. `appraisals/rate/view.php` - View Ratings
47. `appraisals/feedback_360/request.php` - Request 360 Feedback ✅ **Phase 1 Mockup Complete**
48. `appraisals/feedback_360/list.php` - Pending 360 Requests
49. `appraisals/feedback_360/view.php` - View 360 Feedback
50. `appraisals/documents/upload.php` - Upload Documents
51. `appraisals/documents/list.php` - List Documents

#### E. Appraisal Module - Reviewer View (4 pages)
52. `appraisals/review/pending.php` - Pending Reviews List
53. `appraisals/review/review.php` - Review Appraisal ✅ **Phase 1 Mockup Complete**
54. `appraisals/review/reject.php` - Reject Form (with comments)
55. `appraisals/review/history.php` - Revision History

#### F. 360 Feedback (1 page)
56. `appraisals/feedback_360/provide.php` - Provide 360 Feedback ✅ **Phase 1 Mockup Complete**

#### G. Reports Module (5 pages)
57. `reports/index.php` - Reports Dashboard
58. `reports/my_performance.php` - My Performance History
59. `reports/team_performance.php` - Team Dashboard
60. `reports/department_dashboard.php` - Department Analytics
61. `reports/pending_tracker.php` - Pending Tracker

#### H. Notifications & Profile (3 pages)
62. `notifications/list.php` - Notification List
63. `profile/view.php` - View Profile
64. `profile/edit.php` - Edit Profile

**Total UI Pages:** 60 pages (12 mockups complete, 48 remaining)

---

### NON-UI Pages (No Mockups Needed) - 20+ Pages

**Purpose:** These pages handle backend operations, API responses, or file downloads without rendering full HTML UI.

#### A. Authentication (3 pages)
- `index.php` - Landing redirect
- `sso.php` - SSO entry point
- `logout.php` - Logout handler

#### B. Form Handlers / Redirects (8 pages)
- `appraisals/self_assess/submit.php` - Submit self-assessment
- `appraisals/rate/submit.php` - Submit manager rating
- `appraisals/acknowledge/submit.php` - Submit acknowledgment
- `appraisals/review/approve.php` - Approve appraisal
- `appraisals/documents/delete.php` - Delete document
- `appraisals/documents/download.php` - Download document
- `notifications/mark_read.php` - AJAX mark as read
- `notifications/clear_all.php` - AJAX clear all

#### C. Export Handlers (4 pages)
- `admin/employees/export.php` - Export employees (CSV/Excel)
- `admin/competencies/export.php` - Export competencies
- `admin/reports/export.php` - Export admin reports
- `reports/export.php` - Export reports

#### D. API Endpoints (7 pages)
- `api/user_search.php` - User autocomplete (AJAX)
- `api/department_search.php` - Department autocomplete (AJAX)
- `api/competency_search.php` - Competency search (AJAX)
- `api/validate_goals.php` - Goal validation (AJAX)
- `api/calculate_scores.php` - Score calculation (AJAX)
- `api/notifications_count.php` - Notification count (AJAX)
- `api/appraisal_status.php` - Appraisal status check (AJAX)

#### E. Includes (Non-rendering)
- All files in `includes/` (except `header.php` and `footer.php`)
- All files in `includes/logic/` (Business logic classes)
- All CSS files in `includes/styles/` (Styling only, not mockups)

**Total NON-UI Pages:** 20+ pages

---

## Mockup Design Requirements

### Standard Elements (All Mockups Must Include)

#### 1. Header Component
- KaizenFlow logo and AMS branding
- Role-based navigation menu (collapsible sidebar)
- User info dropdown (profile, logout)
- Notification bell icon with unread count badge
- Search (if applicable to the module)

#### 2. Breadcrumbs
- Show navigation path (Home > Module > Action)
- Clickable links for navigation history
- Current page highlighted (not clickable)

#### 3. Page Title & Action Bar
- Clear page title (H2 heading)
- Primary action buttons (Create, Edit, Save, Export, etc.)
- Secondary actions (Cancel, Back, Help)
- Help icon/tooltip for page guidance

#### 4. Main Content Area
- **Forms:** Proper validation indicators (required fields, error states, success states)
- **Tables:** DataTables integration (sorting, filtering, pagination, search)
- **Cards:** Bootstrap cards for summary info and grouped content
- **Progress Indicators:** Visual workflow stage indicators
- **Status Badges:** Color-coded status (Active, Pending, Closed, Draft, etc.)
- **Employee Info Banners:** Gradient backgrounds with employee details

#### 5. Messages Area
- Success alerts (green, dismissible)
- Error alerts (red, dismissible)
- Warning alerts (yellow, dismissible)
- Info alerts (blue, dismissible)

#### 6. Footer Component
- Copyright notice (© 2025 KaizenFlow)
- App version display
- Support/help links
- Privacy policy link

#### 7. Modals & Dialogs
- Confirmation dialogs for destructive actions
- Delete warnings with "Are you sure?" prompts
- Help modals with contextual guidance
- Form validation modals

---

### Bootstrap 5 Components Reference

**Use These Components in Mockups:**

- **Forms:**
  - Form controls (input, textarea, select)
  - Floating labels
  - Validation states (is-valid, is-invalid)
  - Input groups with icons

- **Tables:**
  - Striped tables (`.table-striped`)
  - Hover effect (`.table-hover`)
  - Bordered (`.table-bordered`)
  - DataTables integration for advanced features

- **Cards:**
  - Card headers with titles
  - Card bodies with content
  - Card footers with actions

- **Badges:**
  - Status indicators (Active, Pending, Closed, etc.)
  - Color variants (primary, success, danger, warning, info)

- **Buttons:**
  - Primary (`.btn-primary`) for main actions
  - Secondary (`.btn-secondary`) for cancel/back
  - Success (`.btn-success`) for save/submit
  - Danger (`.btn-danger`) for delete
  - Outline variants (`.btn-outline-*`)

- **Alerts:**
  - Dismissible alerts (`.alert-dismissible`)
  - Color variants (success, danger, warning, info)

- **Modals:**
  - Confirmation modals
  - Warning modals for destructive actions

- **Tabs:**
  - Multi-section forms with tab navigation

- **Progress Bars:**
  - Workflow stage indicators
  - Upload progress

- **Tooltips & Popovers:**
  - Help text on hover
  - Field explanations

- **Spinners:**
  - Loading indicators during AJAX operations

- **Pagination:**
  - For list/table pages

---

### Mockup Naming Convention

**File Location:** `docs/design/mockups/`

**Naming Pattern:** `{serial_number}_{module}_{action}.html`

**Examples:**
- `01_admin_employees_edit_roles.html`
- `03_admin_cycles_create.html`
- `04_appraisals_goals_set.html`
- `06_appraisals_self_assess.html`
- `12_appraisals_view.html`

**Serial Numbers Align with File Tracking Table** (see below)

---

## Mockup Creation Strategy & Priorities

### Phase 1: Core Workflow (Priority 1) - 10 Mockups ✅ **COMPLETE**

**Purpose:** Critical path through the system - appraisal lifecycle

1. ✅ `03_admin_cycles_create.html` - Create Appraisal Cycle
2. ✅ `04_appraisals_goals_set.html` - Manager Sets Goals
3. ✅ `05_appraisals_competencies_select.html` - Manager Selects Competencies
4. ✅ `06_appraisals_self_assess.html` - Employee Self-Assessment
5. ✅ `07_appraisals_rate.html` - Manager Rates Employee
6. ✅ `08_appraisals_360_request.html` - Manager Requests 360 Feedback
7. ✅ `09_appraisals_360_provide.html` - Provide 360 Feedback
8. ✅ `10_appraisals_review.html` - Reviewer Reviews Appraisal
9. ✅ `11_appraisals_acknowledge.html` - Employee Acknowledges
10. ✅ `12_appraisals_view.html` - View Complete Appraisal

**Estimated Time:** ~12 hours ✅ **COMPLETED**

---

### Phase 2: Dashboards (Priority 2) - 5 Mockups ❌ **NOT STARTED**

**Purpose:** User entry points for each role

11. `dashboard.php` - Main Dashboard (role-based routing)
12. `admin/dashboard.php` - HR/Admin Dashboard
13. `appraisals/my_appraisal.php` - Employee Appraisal Overview
14. `appraisals/my_team.php` - Manager Team View
15. `appraisals/review/pending.php` - Reviewer Pending List

**Estimated Time:** ~6 hours

---

### Phase 3: Master Data (Priority 3) - 9 Mockups ❌ **NOT STARTED**

**Purpose:** Admin functionality for system setup

16. `admin/employees/list.php` - Employee List
17. `admin/employees/create.php` - Add Employee
18. `admin/departments/list.php` - Department List
19. `admin/departments/create.php` - Add Department
20. `admin/departments/hierarchy.php` - Organization Chart
21. `admin/competencies/list.php` - Competency List
22. `admin/competencies/create.php` - Add Competency
23. `admin/cycles/list.php` - Cycle List
24. `admin/cycles/view.php` - View Cycle Details

**Estimated Time:** ~10 hours

---

### Phase 4: Reports & Analytics (Priority 4) - 6 Mockups ❌ **NOT STARTED**

**Purpose:** Performance analytics and tracking

25. `reports/my_performance.php` - Employee Performance History
26. `reports/team_performance.php` - Manager Team Dashboard
27. `admin/reports/organization.php` - HR Org-wide Report
28. `admin/reports/rating_distribution.php` - Rating Distribution
29. `reports/pending_tracker.php` - Pending Appraisals Tracker
30. `reports/department_dashboard.php` - Department Analytics

**Estimated Time:** ~8 hours

---

### Phase 5: Supporting Features (Priority 5) - 10 Mockups ❌ **NOT STARTED**

**Purpose:** Additional features and enhancements

31. `admin/employees/import.php` - Import Employees
32. `appraisals/goals/import.php` - Import Goals
33. `appraisals/goals/history.php` - Goal Change History
34. `appraisals/documents/upload.php` - Upload Documents
35. `appraisals/documents/list.php` - Document List
36. `appraisals/feedback_360/view.php` - View 360 Feedback
37. `appraisals/review/history.php` - Revision History
38. `appraisals/history.php` - Employee Appraisal History
39. `notifications/list.php` - Notification List
40. `profile/view.php` - User Profile

**Estimated Time:** ~12 hours

---

### Phase 6: Error & Edge Cases (Priority 6) - 4 Mockups ❌ **NOT STARTED**

**Purpose:** Error handling and edge case UI

41. `errors/403.php` - Access Denied
42. `errors/404.php` - Not Found
43. `errors/500.php` - Server Error
44. `admin/cycles/force_close.php` - Force Close Warning

**Estimated Time:** ~3 hours

---

**Total Mockups to Create:** 44 mockups
**Total Estimated Time:** ~51 hours
**Completed:** 12 mockups (27%) - Phase 0 (2) + Phase 1 (10)
**Remaining:** 32 mockups (73%)

---

## UI Pattern Groups & Consistency Guide

**Purpose:** Categorize all 60 UI pages into pattern groups to ensure consistency across similar page types

### Overview

All 60 UI pages are grouped into **12 UI pattern categories**. Each category defines:
- Standard UI elements and layout
- Common features and behaviors
- Consistent design patterns
- Reusable components

**Benefits:**
- Visual consistency across similar pages
- Faster development using templates
- Better user experience (users learn once, use everywhere)
- Easier maintenance

---

### Pattern Category 1: List/Index Pages (14 pages) 📋

**Standard Features:** DataTables integration, action buttons, bulk actions, export buttons, search, filter, sort, pagination

**Pages:** `admin/employees/list.php`, `admin/departments/list.php`, `admin/competencies/list.php`, `admin/cycles/list.php`, `admin/reports/pending_appraisals.php`, `appraisals/my_team.php`, `appraisals/review/pending.php`, `appraisals/feedback_360/list.php`, `appraisals/documents/list.php`, `appraisals/goals/history.php`, `appraisals/review/history.php`, `reports/index.php`, `reports/pending_tracker.php`, `notifications/list.php`

---

### Pattern Category 2: Create/Add Forms (9 pages) ➕

**Standard Features:** Form validation, required field indicators, success/error messages, confirmation modals

**Pages:** `admin/employees/create.php`, `admin/departments/create.php`, `admin/competencies/create.php`, `admin/cycles/create.php` ✅, `appraisals/goals/set.php` ✅, `appraisals/competencies/select.php` ✅, `admin/reports/organization.php`

---

### Pattern Category 3: Edit Forms (8 pages) ✏️

**Standard Features:** Pre-filled values, update button, delete button, change tracking, audit trail

**Pages:** `admin/employees/edit.php`, `admin/employees/edit_roles.php` ✅, `admin/employees/edit_permissions.php` ✅, `admin/departments/edit.php`, `admin/competencies/edit.php`, `appraisals/goals/edit.php`, `profile/edit.php`

---

### Pattern Category 4: View/Details Pages (10 pages) 👁️

**Standard Features:** Card-based layout, read-only sections, action buttons, expandable sections, print/export

**Pages:** `admin/employees/view.php`, `admin/departments/view.php`, `admin/departments/hierarchy.php`, `admin/cycles/view.php`, `appraisals/view.php` ✅, `appraisals/goals/view.php`, `appraisals/competencies/view.php`, `appraisals/self_assess/view.php`, `appraisals/rate/view.php`, `profile/view.php`

---

### Pattern Category 5: Dashboards (4 pages) 📊

**Standard Features:** KPI cards, charts/graphs, quick actions, recent activity, filters

**Pages:** `dashboard.php`, `admin/dashboard.php`, `appraisals/my_appraisal.php`, `appraisals/my_team.php`

---

### Pattern Category 6: Rating Forms (4 pages) ⭐

**Standard Features:** 1-5 rating scale, comment boxes, save draft, submit confirmation, score calculation

**Pages:** `appraisals/self_assess/index.php` ✅, `appraisals/rate/index.php` ✅, `appraisals/feedback_360/provide.php` ✅, `appraisals/review/reject.php`

---

### Pattern Category 7: Review/Approval Pages (3 pages) ✅

**Standard Features:** Read-only view, approval history, approve/reject buttons, reviewer comments, audit trail

**Pages:** `appraisals/review/review.php` ✅, `admin/cycles/close.php`, `admin/cycles/force_close.php`

---

### Pattern Category 8: Acknowledgment/Confirmation Pages (2 pages) ✔️

**Standard Features:** Prominent score display, optional response section, print/download, acknowledgment checkbox

**Pages:** `appraisals/acknowledge/index.php` ✅, `appraisals/acknowledge/view.php`

---

### Pattern Category 9: Import/Upload Pages (4 pages) 📤

**Standard Features:** File upload dropzone, template download, validation results, preview, error highlighting

**Pages:** `admin/employees/import.php`, `admin/competencies/import.php`, `appraisals/goals/import.php`, `appraisals/documents/upload.php`

---

### Pattern Category 10: Report/Analytics Pages (6 pages) 📈

**Standard Features:** Filter panel, KPI cards, interactive charts, data tables, export buttons, drill-down

**Pages:** `reports/my_performance.php`, `reports/team_performance.php`, `reports/department_dashboard.php`, `admin/reports/organization.php`, `admin/reports/rating_distribution.php`, `admin/reports/pending_appraisals.php`

---

### Pattern Category 11: Request/Action Pages (2 pages) 📨

**Standard Features:** Entity selection, autocomplete search, validation, confirmation, notification preview

**Pages:** `appraisals/feedback_360/request.php` ✅, `appraisals/feedback_360/view.php`

---

### Pattern Category 12: Error Pages (3 pages) ⚠️

**Standard Features:** Error code/icon, clear message, suggested actions, minimal navigation

**Pages:** `errors/403.php`, `errors/404.php`, `errors/500.php`

---

### UI Pattern Summary Table

| # | Pattern Category | Pages | Template File | Key Features |
|---|------------------|-------|---------------|--------------|
| 1 | List/Index | 14 | `list_page_template.html` | DataTables, search, filter, sort, pagination |
| 2 | Create Forms | 9 | `create_form_template.html` | Validation, required fields, success messages |
| 3 | Edit Forms | 8 | `edit_form_template.html` | Pre-filled values, delete button, audit trail |
| 4 | View/Details | 10 | `view_page_template.html` | Read-only, sections, print/export |
| 5 | Dashboards | 4 | `dashboard_template.html` | KPIs, charts, quick actions |
| 6 | Rating Forms | 4 | `rating_form_template.html` | 1-5 scale, comments, score calculation |
| 7 | Review/Approval | 3 | `review_approval_template.html` | Read-only view, approve/reject |
| 8 | Acknowledgment | 2 | `acknowledgment_template.html` | Score display, optional response |
| 9 | Import/Upload | 4 | `import_upload_template.html` | File upload, validation, preview |
| 10 | Reports/Analytics | 6 | `report_analytics_template.html` | Charts, filters, export |
| 11 | Request/Action | 2 | `request_action_template.html` | Entity selection, confirmation |
| 12 | Error Pages | 3 | `error_page_template.html` | Clear message, suggestions |

**Total:** 60 UI pages across 12 pattern categories

---

### UI Consistency Rules

**Visual:** Kaizen Red (#C53A3A) for primary actions, Bootstrap 5 colors for status, consistent spacing/fonts
**Behavioral:** Forms validate on blur/submit, success messages auto-dismiss, confirmations use modals
**Functional:** Same search/export/pagination across all similar pages

---

## Complete File Inventory & Development Tracker

**Legend:**
- ✅ = Complete
- ⏳ = In Progress
- ❌ = Not Started
- N/A = Not Applicable

**File Types:**
- **UI** = User Interface page (requires mockup, view template, CSS)
- **API** = API endpoint (JSON response, no UI)
- **Logic** = Business logic class
- **Include** = Shared component (header, footer, helpers)
- **Config** = Configuration file
- **Static** = CSS/JS/Image asset

---

### Phase 0: Permission System (2 UI Files)

| # | File Path | Type | Mockup | Component Design | Coding | Testing | Notes |
|---|-----------|------|--------|------------------|--------|---------|-------|
| 1 | `src/admin/employees/edit_roles.php` | UI | ✅ | ❌ | ❌ | ❌ | Manage employee roles |
| 2 | `src/admin/employees/edit_permissions.php` | UI | ✅ | ❌ | ❌ | ❌ | Manage permission overrides |

**Phase 0 Progress:** 2/2 mockups complete (100%)

---

### Phase 1: Core Appraisal Workflow (10 UI Files)

| # | File Path | Type | Mockup | Component Design | Coding | Testing | Notes |
|---|-----------|------|--------|------------------|--------|---------|-------|
| 3 | `src/admin/cycles/create.php` | UI | ✅ | ❌ | ❌ | ❌ | Create appraisal cycle |
| 4 | `src/appraisals/goals/set.php` | UI | ✅ | ❌ | ❌ | ❌ | Manager sets goals |
| 5 | `src/appraisals/competencies/select.php` | UI | ✅ | ❌ | ❌ | ❌ | Manager selects competencies |
| 6 | `src/appraisals/self_assess/index.php` | UI | ✅ | ❌ | ❌ | ❌ | Employee self-assessment |
| 7 | `src/appraisals/rate/index.php` | UI | ✅ | ❌ | ❌ | ❌ | Manager rating |
| 8 | `src/appraisals/feedback_360/request.php` | UI | ✅ | ❌ | ❌ | ❌ | Request 360 feedback |
| 9 | `src/appraisals/feedback_360/provide.php` | UI | ✅ | ❌ | ❌ | ❌ | Provide 360 feedback |
| 10 | `src/appraisals/review/review.php` | UI | ✅ | ❌ | ❌ | ❌ | Reviewer approval |
| 11 | `src/appraisals/acknowledge/index.php` | UI | ✅ | ❌ | ❌ | ❌ | Employee acknowledgment |
| 12 | `src/appraisals/view.php` | UI | ✅ | ❌ | ❌ | ❌ | View complete appraisal |

**Phase 1 Progress:** 10/10 mockups complete (100%)

---

### Root Level Files (7 Files)

| # | File Path | Type | Mockup | Component Design | Coding | Testing | Notes |
|---|-----------|------|--------|------------------|--------|---------|-------|
| 13 | `src/index.php` | UI | ❌ | ❌ | ❌ | ❌ | Landing page |
| 14 | `src/dashboard.php` | UI | ❌ | ❌ | ❌ | ❌ | Role-based dashboard |
| 15 | `src/sso.php` | Include | N/A | ❌ | ❌ | ❌ | KaizenAuth SSO entry |
| 16 | `src/logout.php` | Include | N/A | ❌ | ❌ | ❌ | Logout handler |
| 17 | `src/config.php` | Config | N/A | N/A | ✅ | ❌ | Configuration |
| 18 | `src/.htaccess` | Config | N/A | N/A | ❌ | ❌ | Apache rules |

---

### Admin Module - Cycles (6 Files)

| # | File Path | Type | Mockup | Component Design | Coding | Testing | Notes |
|---|-----------|------|--------|------------------|--------|---------|-------|
| 19 | `src/admin/cycles/list.php` | UI | ❌ | ❌ | ❌ | ❌ | List all cycles |
| 20 | `src/admin/cycles/create.php` | UI | ✅ | ❌ | ❌ | ❌ | Create cycle (Phase 1) |
| 21 | `src/admin/cycles/edit.php` | UI | ❌ | ❌ | ❌ | ❌ | Edit cycle |
| 22 | `src/admin/cycles/view.php` | UI | ❌ | ❌ | ❌ | ❌ | View cycle details |
| 23 | `src/admin/cycles/close.php` | UI | ❌ | ❌ | ❌ | ❌ | Close cycle |
| 24 | `src/admin/cycles/force_close.php` | UI | ❌ | ❌ | ❌ | ❌ | Force close cycle |

---

### Admin Module - Employees (7 Files)

| # | File Path | Type | Mockup | Component Design | Coding | Testing | Notes |
|---|-----------|------|--------|------------------|--------|---------|-------|
| 25 | `src/admin/employees/list.php` | UI | ❌ | ❌ | ❌ | ❌ | List employees |
| 26 | `src/admin/employees/create.php` | UI | ❌ | ❌ | ❌ | ❌ | Add employee |
| 27 | `src/admin/employees/edit.php` | UI | ❌ | ❌ | ❌ | ❌ | Edit employee |
| 28 | `src/admin/employees/view.php` | UI | ❌ | ❌ | ❌ | ❌ | View employee |
| 29 | `src/admin/employees/import.php` | UI | ❌ | ❌ | ❌ | ❌ | Bulk import |
| 30 | `src/admin/employees/export.php` | API | N/A | ❌ | ❌ | ❌ | Export employees |
| 31 | `src/admin/employees/edit_roles.php` | UI | ✅ | ❌ | ❌ | ❌ | Manage roles (Phase 0) |
| 32 | `src/admin/employees/edit_permissions.php` | UI | ✅ | ❌ | ❌ | ❌ | Manage permissions (Phase 0) |

---

### Admin Module - Departments (5 Files)

| # | File Path | Type | Mockup | Component Design | Coding | Testing | Notes |
|---|-----------|------|--------|------------------|--------|---------|-------|
| 33 | `src/admin/departments/list.php` | UI | ❌ | ❌ | ❌ | ❌ | List departments |
| 34 | `src/admin/departments/create.php` | UI | ❌ | ❌ | ❌ | ❌ | Create department |
| 35 | `src/admin/departments/edit.php` | UI | ❌ | ❌ | ❌ | ❌ | Edit department |
| 36 | `src/admin/departments/view.php` | UI | ❌ | ❌ | ❌ | ❌ | View department |
| 37 | `src/admin/departments/hierarchy.php` | UI | ❌ | ❌ | ❌ | ❌ | Department tree |

---

### Admin Module - Competencies (5 Files)

| # | File Path | Type | Mockup | Component Design | Coding | Testing | Notes |
|---|-----------|------|--------|------------------|--------|---------|-------|
| 38 | `src/admin/competencies/list.php` | UI | ❌ | ❌ | ❌ | ❌ | List competencies |
| 39 | `src/admin/competencies/create.php` | UI | ❌ | ❌ | ❌ | ❌ | Create competency |
| 40 | `src/admin/competencies/edit.php` | UI | ❌ | ❌ | ❌ | ❌ | Edit competency |
| 41 | `src/admin/competencies/import.php` | UI | ❌ | ❌ | ❌ | ❌ | Bulk import |
| 42 | `src/admin/competencies/export.php` | API | N/A | ❌ | ❌ | ❌ | Export competencies |

---

### Admin Module - Reports (5 Files)

| # | File Path | Type | Mockup | Component Design | Coding | Testing | Notes |
|---|-----------|------|--------|------------------|--------|---------|-------|
| 43 | `src/admin/reports/organization.php` | UI | ❌ | ❌ | ❌ | ❌ | Org-wide dashboard |
| 44 | `src/admin/reports/rating_distribution.php` | UI | ❌ | ❌ | ❌ | ❌ | Rating analytics |
| 45 | `src/admin/reports/pending_appraisals.php` | UI | ❌ | ❌ | ❌ | ❌ | Pending tracker |
| 46 | `src/admin/reports/export.php` | API | N/A | ❌ | ❌ | ❌ | Export reports |
| 47 | `src/admin/dashboard.php` | UI | ❌ | ❌ | ❌ | ❌ | Admin dashboard |

---

### Appraisals Module - Core (4 Files)

| # | File Path | Type | Mockup | Component Design | Coding | Testing | Notes |
|---|-----------|------|--------|------------------|--------|---------|-------|
| 48 | `src/appraisals/my_appraisal.php` | UI | ❌ | ❌ | ❌ | ❌ | Employee overview |
| 49 | `src/appraisals/my_team.php` | UI | ❌ | ❌ | ❌ | ❌ | Manager team list |
| 50 | `src/appraisals/view.php` | UI | ✅ | ❌ | ❌ | ❌ | View appraisal (Phase 1) |
| 51 | `src/appraisals/history.php` | UI | ❌ | ❌ | ❌ | ❌ | Appraisal history |

---

### Appraisals Module - Goals (5 Files)

| # | File Path | Type | Mockup | Component Design | Coding | Testing | Notes |
|---|-----------|------|--------|------------------|--------|---------|-------|
| 52 | `src/appraisals/goals/set.php` | UI | ✅ | ❌ | ❌ | ❌ | Set goals (Phase 1) |
| 53 | `src/appraisals/goals/edit.php` | UI | ❌ | ❌ | ❌ | ❌ | Edit goals |
| 54 | `src/appraisals/goals/view.php` | UI | ❌ | ❌ | ❌ | ❌ | View goals |
| 55 | `src/appraisals/goals/import.php` | UI | ❌ | ❌ | ❌ | ❌ | Bulk import goals |
| 56 | `src/appraisals/goals/history.php` | UI | ❌ | ❌ | ❌ | ❌ | Goal change history |

---

### Appraisals Module - Competencies (2 Files)

| # | File Path | Type | Mockup | Component Design | Coding | Testing | Notes |
|---|-----------|------|--------|------------------|--------|---------|-------|
| 57 | `src/appraisals/competencies/select.php` | UI | ✅ | ❌ | ❌ | ❌ | Select competencies (Phase 1) |
| 58 | `src/appraisals/competencies/view.php` | UI | ❌ | ❌ | ❌ | ❌ | View competencies |

---

### Appraisals Module - Self Assessment (3 Files)

| # | File Path | Type | Mockup | Component Design | Coding | Testing | Notes |
|---|-----------|------|--------|------------------|--------|---------|-------|
| 59 | `src/appraisals/self_assess/index.php` | UI | ✅ | ❌ | ❌ | ❌ | Self-assessment (Phase 1) |
| 60 | `src/appraisals/self_assess/submit.php` | API | N/A | ❌ | ❌ | ❌ | Submit handler |
| 61 | `src/appraisals/self_assess/view.php` | UI | ❌ | ❌ | ❌ | ❌ | View submission |

---

### Appraisals Module - Manager Rating (3 Files)

| # | File Path | Type | Mockup | Component Design | Coding | Testing | Notes |
|---|-----------|------|--------|------------------|--------|---------|-------|
| 62 | `src/appraisals/rate/index.php` | UI | ✅ | ❌ | ❌ | ❌ | Manager rating (Phase 1) |
| 63 | `src/appraisals/rate/submit.php` | API | N/A | ❌ | ❌ | ❌ | Submit handler |
| 64 | `src/appraisals/rate/view.php` | UI | ❌ | ❌ | ❌ | ❌ | View rating |

---

### Appraisals Module - 360 Feedback (4 Files)

| # | File Path | Type | Mockup | Component Design | Coding | Testing | Notes |
|---|-----------|------|--------|------------------|--------|---------|-------|
| 65 | `src/appraisals/feedback_360/request.php` | UI | ✅ | ❌ | ❌ | ❌ | Request 360 (Phase 1) |
| 66 | `src/appraisals/feedback_360/provide.php` | UI | ✅ | ❌ | ❌ | ❌ | Provide 360 (Phase 1) |
| 67 | `src/appraisals/feedback_360/view.php` | UI | ❌ | ❌ | ❌ | ❌ | View 360 feedback |
| 68 | `src/appraisals/feedback_360/list.php` | UI | ❌ | ❌ | ❌ | ❌ | Pending feedback list |

---

### Appraisals Module - Review (5 Files)

| # | File Path | Type | Mockup | Component Design | Coding | Testing | Notes |
|---|-----------|------|--------|------------------|--------|---------|-------|
| 69 | `src/appraisals/review/pending.php` | UI | ❌ | ❌ | ❌ | ❌ | Pending reviews list |
| 70 | `src/appraisals/review/review.php` | UI | ✅ | ❌ | ❌ | ❌ | Review appraisal (Phase 1) |
| 71 | `src/appraisals/review/approve.php` | API | N/A | ❌ | ❌ | ❌ | Approve handler |
| 72 | `src/appraisals/review/reject.php` | API | N/A | ❌ | ❌ | ❌ | Reject handler |
| 73 | `src/appraisals/review/history.php` | UI | ❌ | ❌ | ❌ | ❌ | Revision history |

---

### Appraisals Module - Acknowledgment (3 Files)

| # | File Path | Type | Mockup | Component Design | Coding | Testing | Notes |
|---|-----------|------|--------|------------------|--------|---------|-------|
| 74 | `src/appraisals/acknowledge/index.php` | UI | ✅ | ❌ | ❌ | ❌ | Acknowledge (Phase 1) |
| 75 | `src/appraisals/acknowledge/submit.php` | API | N/A | ❌ | ❌ | ❌ | Submit handler |
| 76 | `src/appraisals/acknowledge/view.php` | UI | ❌ | ❌ | ❌ | ❌ | View acknowledgment |

---

### Appraisals Module - Documents (4 Files)

| # | File Path | Type | Mockup | Component Design | Coding | Testing | Notes |
|---|-----------|------|--------|------------------|--------|---------|-------|
| 77 | `src/appraisals/documents/upload.php` | API | N/A | ❌ | ❌ | ❌ | Upload handler |
| 78 | `src/appraisals/documents/list.php` | UI | ❌ | ❌ | ❌ | ❌ | List documents |
| 79 | `src/appraisals/documents/download.php` | API | N/A | ❌ | ❌ | ❌ | Download handler |
| 80 | `src/appraisals/documents/delete.php` | API | N/A | ❌ | ❌ | ❌ | Delete handler |

---

### Reports Module (7 Files)

| # | File Path | Type | Mockup | Component Design | Coding | Testing | Notes |
|---|-----------|------|--------|------------------|--------|---------|-------|
| 81 | `src/reports/index.php` | UI | ❌ | ❌ | ❌ | ❌ | Reports dashboard |
| 82 | `src/reports/my_performance.php` | UI | ❌ | ❌ | ❌ | ❌ | Employee performance |
| 83 | `src/reports/team_performance.php` | UI | ❌ | ❌ | ❌ | ❌ | Manager team report |
| 84 | `src/reports/department_dashboard.php` | UI | ❌ | ❌ | ❌ | ❌ | Dept dashboard |
| 85 | `src/reports/rating_distribution.php` | UI | ❌ | ❌ | ❌ | ❌ | Rating analytics |
| 86 | `src/reports/pending_tracker.php` | UI | ❌ | ❌ | ❌ | ❌ | Pending tracker |
| 87 | `src/reports/export.php` | API | N/A | ❌ | ❌ | ❌ | Export handler |

---

### Notifications Module (3 Files)

| # | File Path | Type | Mockup | Component Design | Coding | Testing | Notes |
|---|-----------|------|--------|------------------|--------|---------|-------|
| 88 | `src/notifications/list.php` | UI | ❌ | ❌ | ❌ | ❌ | Notifications list |
| 89 | `src/notifications/mark_read.php` | API | N/A | ❌ | ❌ | ❌ | Mark as read |
| 90 | `src/notifications/clear_all.php` | API | N/A | ❌ | ❌ | ❌ | Clear all |

---

### Profile Module (2 Files)

| # | File Path | Type | Mockup | Component Design | Coding | Testing | Notes |
|---|-----------|------|--------|------------------|--------|---------|-------|
| 91 | `src/profile/view.php` | UI | ❌ | ❌ | ❌ | ❌ | View profile |
| 92 | `src/profile/edit.php` | UI | ❌ | ❌ | ❌ | ❌ | Edit profile |

---

### API Endpoints (7 Files)

| # | File Path | Type | Mockup | Component Design | Coding | Testing | Notes |
|---|-----------|------|--------|------------------|--------|---------|-------|
| 93 | `src/api/user_search.php` | API | N/A | ❌ | ❌ | ❌ | User autocomplete |
| 94 | `src/api/department_search.php` | API | N/A | ❌ | ❌ | ❌ | Dept autocomplete |
| 95 | `src/api/competency_search.php` | API | N/A | ❌ | ❌ | ❌ | Competency search |
| 96 | `src/api/validate_goals.php` | API | N/A | ❌ | ❌ | ❌ | Goal validation |
| 97 | `src/api/calculate_scores.php` | API | N/A | ❌ | ❌ | ❌ | Score calculation |
| 98 | `src/api/notifications_count.php` | API | N/A | ❌ | ❌ | ❌ | Notification count |
| 99 | `src/api/appraisal_status.php` | API | N/A | ❌ | ❌ | ❌ | Status check |

---

### Error Pages (3 Files)

| # | File Path | Type | Mockup | Component Design | Coding | Testing | Notes |
|---|-----------|------|--------|------------------|--------|---------|-------|
| 100 | `src/errors/403.php` | UI | ❌ | ❌ | ❌ | ❌ | Access denied |
| 101 | `src/errors/404.php` | UI | ❌ | ❌ | ❌ | ❌ | Not found |
| 102 | `src/errors/500.php` | UI | ❌ | ❌ | ❌ | ❌ | Server error |

---

### Includes - Core Components (8 Files)

| # | File Path | Type | Mockup | Component Design | Coding | Testing | Notes |
|---|-----------|------|--------|------------------|--------|---------|-------|
| 103 | `src/includes/kaizen_sso.php` | Include | N/A | N/A | ✅ | ❌ | SSO integration |
| 104 | `src/includes/KaizenAuthAPI.php` | Include | N/A | N/A | ✅ | ❌ | Auth API client |
| 105 | `src/includes/AccessControl.php` | Include | N/A | N/A | ✅ | ❌ | RBAC Pattern C |
| 106 | `src/includes/ActivityLogger.php` | Include | N/A | N/A | ✅ | ❌ | Audit logging |
| 107 | `src/includes/database.php` | Include | N/A | N/A | ✅ | ❌ | PDO connection |
| 108 | `src/includes/FileUploader.php` | Include | N/A | N/A | ✅ | ❌ | Upload handler |
| 109 | `src/includes/UserHelper.php` | Include | N/A | N/A | ✅ | ❌ | User utilities |
| 110 | `src/includes/header.php` | Include | N/A | ❌ | ❌ | ❌ | Page header |
| 111 | `src/includes/footer.php` | Include | N/A | ❌ | ❌ | ❌ | Page footer |

---

### Includes - Logic Classes (25 Files)

| # | File Path | Type | Mockup | Component Design | Coding | Testing | Notes |
|---|-----------|------|--------|------------------|--------|---------|-------|
| 112 | `src/includes/logic/CycleCreateLogic.php` | Logic | N/A | ❌ | ❌ | ❌ | Cycle creation |
| 113 | `src/includes/logic/CycleListLogic.php` | Logic | N/A | ❌ | ❌ | ❌ | Cycle listing |
| 114 | `src/includes/logic/EmployeeManageLogic.php` | Logic | N/A | ❌ | ❌ | ❌ | Employee CRUD |
| 115 | `src/includes/logic/RoleManagementLogic.php` | Logic | N/A | ❌ | ❌ | ❌ | Role assignment |
| 116 | `src/includes/logic/PermissionOverrideLogic.php` | Logic | N/A | ❌ | ❌ | ❌ | Permission overrides |
| 117 | `src/includes/logic/GoalSetLogic.php` | Logic | N/A | ❌ | ❌ | ❌ | Goal setting |
| 118 | `src/includes/logic/CompetencySelectLogic.php` | Logic | N/A | ❌ | ❌ | ❌ | Competency selection |
| 119 | `src/includes/logic/SelfAssessLogic.php` | Logic | N/A | ❌ | ❌ | ❌ | Self-assessment |
| 120 | `src/includes/logic/GoalRateLogic.php` | Logic | N/A | ❌ | ❌ | ❌ | Manager rating |
| 121 | `src/includes/logic/Feedback360RequestLogic.php` | Logic | N/A | ❌ | ❌ | ❌ | 360 request |
| 122 | `src/includes/logic/Feedback360ProvideLogic.php` | Logic | N/A | ❌ | ❌ | ❌ | 360 provide |
| 123 | `src/includes/logic/AppraisalReviewLogic.php` | Logic | N/A | ❌ | ❌ | ❌ | Reviewer approval |
| 124 | `src/includes/logic/AppraisalAcknowledgeLogic.php` | Logic | N/A | ❌ | ❌ | ❌ | Acknowledgment |
| 125 | `src/includes/logic/AppraisalViewLogic.php` | Logic | N/A | ❌ | ❌ | ❌ | View appraisal |
| 126 | `src/includes/logic/DocumentUploadLogic.php` | Logic | N/A | ❌ | ❌ | ❌ | Document handling |
| 127 | `src/includes/logic/ReportGeneratorLogic.php` | Logic | N/A | ❌ | ❌ | ❌ | Report generation |
| 128 | `src/includes/logic/DashboardLogic.php` | Logic | N/A | ❌ | ❌ | ❌ | Dashboard data |
| 129 | `src/includes/logic/NotificationLogic.php` | Logic | N/A | ❌ | ❌ | ❌ | Notifications |
| 130 | `src/includes/logic/DepartmentLogic.php` | Logic | N/A | ❌ | ❌ | ❌ | Dept management |
| 131 | `src/includes/logic/CompetencyMasterLogic.php` | Logic | N/A | ❌ | ❌ | ❌ | Competency master |
| 132 | `src/includes/logic/ImportExportLogic.php` | Logic | N/A | ❌ | ❌ | ❌ | Bulk operations |
| 133 | `src/includes/logic/ScoreCalculationLogic.php` | Logic | N/A | ❌ | ❌ | ❌ | Score formulas |
| 134 | `src/includes/logic/WorkflowLogic.php` | Logic | N/A | ❌ | ❌ | ❌ | Status transitions |
| 135 | `src/includes/logic/ValidationLogic.php` | Logic | N/A | ❌ | ❌ | ❌ | Data validation |
| 136 | `src/includes/logic/AuditLogic.php` | Logic | N/A | ❌ | ❌ | ❌ | Audit trail |

---

### Includes - View Templates (50 Files)

| # | File Path | Type | Mockup | Component Design | Coding | Testing | Notes |
|---|-----------|------|--------|------------------|--------|---------|-------|
| 137 | `src/includes/views/cycles_list.php` | View | N/A | ❌ | ❌ | ❌ | Cycles list view |
| 138 | `src/includes/views/cycles_create.php` | View | N/A | ❌ | ❌ | ❌ | Create cycle view |
| 139 | `src/includes/views/cycles_edit.php` | View | N/A | ❌ | ❌ | ❌ | Edit cycle view |
| 140 | `src/includes/views/employees_list.php` | View | N/A | ❌ | ❌ | ❌ | Employees list |
| 141 | `src/includes/views/employees_edit_roles.php` | View | N/A | ❌ | ❌ | ❌ | Edit roles view |
| 142 | `src/includes/views/employees_edit_permissions.php` | View | N/A | ❌ | ❌ | ❌ | Edit permissions |
| 143 | `src/includes/views/departments_list.php` | View | N/A | ❌ | ❌ | ❌ | Departments list |
| 144 | `src/includes/views/competencies_list.php` | View | N/A | ❌ | ❌ | ❌ | Competencies list |
| 145 | `src/includes/views/goals_set.php` | View | N/A | ❌ | ❌ | ❌ | Set goals view |
| 146 | `src/includes/views/competencies_select.php` | View | N/A | ❌ | ❌ | ❌ | Select comp view |
| 147 | `src/includes/views/self_assess.php` | View | N/A | ❌ | ❌ | ❌ | Self-assess view |
| 148 | `src/includes/views/rate.php` | View | N/A | ❌ | ❌ | ❌ | Rating view |
| 149 | `src/includes/views/feedback_360_request.php` | View | N/A | ❌ | ❌ | ❌ | 360 request view |
| 150 | `src/includes/views/feedback_360_provide.php` | View | N/A | ❌ | ❌ | ❌ | 360 provide view |
| 151 | `src/includes/views/appraisal_review.php` | View | N/A | ❌ | ❌ | ❌ | Review view |
| 152 | `src/includes/views/appraisal_acknowledge.php` | View | N/A | ❌ | ❌ | ❌ | Acknowledge view |
| 153 | `src/includes/views/appraisal_view.php` | View | N/A | ❌ | ❌ | ❌ | Full appraisal view |
| 154 | `src/includes/views/dashboard_admin.php` | View | N/A | ❌ | ❌ | ❌ | Admin dashboard |
| 155 | `src/includes/views/dashboard_manager.php` | View | N/A | ❌ | ❌ | ❌ | Manager dashboard |
| 156 | `src/includes/views/dashboard_employee.php` | View | N/A | ❌ | ❌ | ❌ | Employee dashboard |
| 157 | `src/includes/views/my_appraisal.php` | View | N/A | ❌ | ❌ | ❌ | My appraisal view |
| 158 | `src/includes/views/my_team.php` | View | N/A | ❌ | ❌ | ❌ | Team list view |
| 159 | `src/includes/views/reports_org.php` | View | N/A | ❌ | ❌ | ❌ | Org reports |
| 160 | `src/includes/views/reports_team.php` | View | N/A | ❌ | ❌ | ❌ | Team reports |
| 161 | `src/includes/views/notifications_list.php` | View | N/A | ❌ | ❌ | ❌ | Notifications |
| 162-186 | *[Additional 25 view templates for remaining pages]* | View | N/A | ❌ | ❌ | ❌ | Various views |

---

### Includes - CSS Files (30 Files)

| # | File Path | Type | Mockup | Component Design | Coding | Testing | Notes |
|---|-----------|------|--------|------------------|--------|---------|-------|
| 187 | `src/includes/styles/common.css` | Static | N/A | N/A | ❌ | ❌ | Global styles |
| 188 | `src/includes/styles/dashboard.css` | Static | N/A | N/A | ❌ | ❌ | Dashboard |
| 189 | `src/includes/styles/cycles_create.css` | Static | N/A | N/A | ❌ | ❌ | Create cycle |
| 190 | `src/includes/styles/goals_set.css` | Static | N/A | N/A | ❌ | ❌ | Set goals |
| 191 | `src/includes/styles/competencies_select.css` | Static | N/A | N/A | ❌ | ❌ | Select comp |
| 192 | `src/includes/styles/self_assess.css` | Static | N/A | N/A | ❌ | ❌ | Self-assess |
| 193 | `src/includes/styles/rate.css` | Static | N/A | N/A | ❌ | ❌ | Rating |
| 194 | `src/includes/styles/feedback_360_request.css` | Static | N/A | N/A | ❌ | ❌ | 360 request |
| 195 | `src/includes/styles/feedback_360_provide.css` | Static | N/A | N/A | ❌ | ❌ | 360 provide |
| 196 | `src/includes/styles/appraisal_review.css` | Static | N/A | N/A | ❌ | ❌ | Review |
| 197 | `src/includes/styles/appraisal_acknowledge.css` | Static | N/A | N/A | ❌ | ❌ | Acknowledge |
| 198 | `src/includes/styles/appraisal_view.css` | Static | N/A | N/A | ❌ | ❌ | View appraisal |
| 199 | `src/includes/styles/employees_edit_roles.css` | Static | N/A | N/A | ❌ | ❌ | Edit roles |
| 200 | `src/includes/styles/employees_edit_permissions.css` | Static | N/A | N/A | ❌ | ❌ | Edit permissions |
| 201-216 | *[Additional 16 CSS files for remaining pages]* | Static | N/A | N/A | ❌ | ❌ | Various styles |

---

## Summary Statistics

### Overall Progress

| Category | Total Files | Mockup Complete | Component Design | Coding Done | Testing Done |
|----------|-------------|-----------------|------------------|-------------|--------------|
| **Phase 0** | 2 | ✅ 2 (100%) | ❌ 0 (0%) | ❌ 0 (0%) | ❌ 0 (0%) |
| **Phase 1** | 10 | ✅ 10 (100%) | ❌ 0 (0%) | ❌ 0 (0%) | ❌ 0 (0%) |
| **UI Files** | 60 | 12 (20%) | 0 (0%) | 0 (0%) | 0 (0%) |
| **API Files** | 20 | N/A | 0 (0%) | 0 (0%) | 0 (0%) |
| **Logic Classes** | 25 | N/A | 0 (0%) | 0 (0%) | 0 (0%) |
| **View Templates** | 50 | N/A | 0 (0%) | 0 (0%) | 0 (0%) |
| **CSS Files** | 30 | N/A | N/A | 0 (0%) | N/A |
| **Include Files** | 9 | N/A | N/A | 6 (67%) | 0 (0%) |
| **Config Files** | 2 | N/A | N/A | 1 (50%) | 0 (0%) |
| **TOTAL** | ~216 | 12/60 UI | 0/216 | 7/216 (3%) | 0/216 (0%) |

### Files Ready for Implementation

**Mockups Complete (12 files):**
1. admin_employees_edit_roles.php
2. admin_employees_edit_permissions.php
3. admin/cycles/create.php
4. appraisals/goals/set.php
5. appraisals/competencies/select.php
6. appraisals/self_assess/index.php
7. appraisals/rate/index.php
8. appraisals/feedback_360/request.php
9. appraisals/feedback_360/provide.php
10. appraisals/review/review.php
11. appraisals/acknowledge/index.php
12. appraisals/view.php

**Next Phase Priorities:**
1. Complete component designs for Phase 0 & Phase 1 files (12 files)
2. Implement supporting pages (dashboards, lists)
3. Complete remaining mockups (48 UI files)
4. Build API endpoints (20 files)
5. Complete all Logic classes (25 files)

---

## Development Sequence & Dependencies

**Strategy:** Build from foundation upward, ensuring each layer is testable before proceeding to dependent features.

### Phase 0: Foundation & Infrastructure (Sequence 1-18)

| Seq | File(s) | Type | Reason | Can Test |
|-----|---------|------|--------|----------|
| 1 | `src/config.php` | Config | App configuration, already done | ✅ Already complete |
| 2 | `src/.htaccess` | Config | Apache security rules | Check file access restrictions |
| 3 | `src/includes/database.php` | Include | Database connection | ✅ Already complete |
| 4 | `src/includes/kaizen_sso.php` | Include | SSO authentication | ✅ Already complete |
| 5 | `src/includes/KaizenAuthAPI.php` | Include | Auth API client | ✅ Already complete |
| 6 | `src/includes/ActivityLogger.php` | Include | Audit logging | ✅ Already complete |
| 7 | `src/includes/FileUploader.php` | Include | File upload handler | ✅ Already complete |
| 8 | `src/includes/UserHelper.php` | Include | User utilities | ✅ Already complete |
| 9 | `src/includes/AccessControl.php` | Include | RBAC Pattern C | ✅ Already complete |
| 10 | `src/sso.php` | Include | SSO entry point | Login flow |
| 11 | `src/logout.php` | Include | Logout handler | Logout flow |
| 12 | `src/errors/403.php` | UI | Access denied page | Direct access |
| 13 | `src/errors/404.php` | UI | Not found page | Direct access |
| 14 | `src/errors/500.php` | UI | Server error page | Direct access |
| 15 | `src/includes/header.php` | Include | Page header with navigation | Visual check |
| 16 | `src/includes/footer.php` | Include | Page footer | Visual check |
| 17 | `src/index.php` | UI | Landing/login page | First user entry point |
| 18 | `src/dashboard.php` + Logic | UI | Role-based dashboard | Login → Dashboard flow |

**Milestone 1:** ✅ User can login, see dashboard, logout

---

### Phase 1: Database Schema Creation (Sequence 19)

| Seq | File(s) | Type | Reason | Can Test |
|-----|---------|------|--------|----------|
| 19 | `database/schema/*.sql` | SQL | Create all 18 Phase 1 tables + seed data | Query database directly |

**Tables Created:**
- Core: roles, permissions, role_permissions, user_roles, user_permissions
- Master: employees, departments, competencies_master
- Appraisal: appraisal_cycles, appraisals, goals, goal_ratings
- Competency: employee_competencies, competency_ratings
- Feedback: feedback_360
- Review: appraisal_revisions
- Documents: appraisal_documents

**Milestone 2:** ✅ Database ready with seed data (roles, permissions, sample departments, competencies)

---

### Phase 2: Permission System (Sequence 20-23)

**Purpose:** Foundation for all other features - must work before proceeding

| Seq | File(s) | Type | Reason | Can Test |
|-----|---------|------|--------|----------|
| 20 | `src/includes/logic/RoleManagementLogic.php` | Logic | Role assignment business logic | Unit tests |
| 21a | `src/admin/employees/edit_roles.php` (Controller) | UI | Role management - Controller | - |
| 21b | `src/includes/views/employees_edit_roles.php` (View) | View | Role management - View | - |
| 21c | `src/includes/styles/employees_edit_roles.css` | CSS | Role management - Styles | Visual check |
| 21 | **#1 Complete** | - | Test: Assign/remove roles (Admin, HR, Reviewer) | ✅ Role assignment works |
| 22 | `src/includes/logic/PermissionOverrideLogic.php` | Logic | Permission override business logic | Unit tests |
| 23a | `src/admin/employees/edit_permissions.php` (Controller) | UI | Permission override - Controller | - |
| 23b | `src/includes/views/employees_edit_permissions.php` (View) | View | Permission override - View | - |
| 23c | `src/includes/styles/employees_edit_permissions.css` | CSS | Permission override - Styles | Visual check |
| 23 | **#2 Complete** | - | Test: Grant/revoke individual permissions | ✅ Permission system fully functional |

**Milestone 3:** ✅ Complete permission system operational

---

### Phase 3: Master Data Management (Sequence 24-35)

**Purpose:** Required before creating appraisals

#### A. Employee Management (Needed First)

| Seq | File(s) | Type | Reason | Can Test |
|-----|---------|------|--------|----------|
| 24 | `src/includes/logic/EmployeeManageLogic.php` | Logic | Employee CRUD operations | Unit tests |
| 25 | `src/admin/employees/list.php` + View + CSS | UI | View all employees | See employee list |
| 26 | `src/admin/employees/create.php` + View + CSS | UI | Add new employee | Create test employee |
| 27 | `src/admin/employees/edit.php` + View + CSS | UI | Edit employee | Update employee data |
| 28 | `src/admin/employees/view.php` + View + CSS | UI | View employee details | See employee profile |
| 29 | `src/api/user_search.php` | API | User autocomplete (used by many pages) | AJAX search |

**Milestone 4:** ✅ Employee management complete

#### B. Department Management

| Seq | File(s) | Type | Reason | Can Test |
|-----|---------|------|--------|----------|
| 30 | `src/includes/logic/DepartmentLogic.php` | Logic | Department CRUD | Unit tests |
| 31 | `src/admin/departments/list.php` + View + CSS | UI | View departments | See department list |
| 32 | `src/admin/departments/create.php` + View + CSS | UI | Create department | Add new department |
| 33 | `src/admin/departments/edit.php` + View + CSS | UI | Edit department | Update department |
| 34 | `src/admin/departments/hierarchy.php` + View + CSS | UI | Department tree | See org structure |
| 35 | `src/api/department_search.php` | API | Department autocomplete | AJAX search |

**Milestone 5:** ✅ Department management complete

#### C. Competency Master Management

| Seq | File(s) | Type | Reason | Can Test |
|-----|---------|------|--------|----------|
| 36 | `src/includes/logic/CompetencyMasterLogic.php` | Logic | Competency CRUD | Unit tests |
| 37 | `src/admin/competencies/list.php` + View + CSS | UI | View competencies | See competency library |
| 38 | `src/admin/competencies/create.php` + View + CSS | UI | Create competency | Add new competency |
| 39 | `src/admin/competencies/edit.php` + View + CSS | UI | Edit competency | Update competency |
| 40 | `src/api/competency_search.php` | API | Competency autocomplete | AJAX search |

**Milestone 6:** ✅ All master data management complete

---

### Phase 4: Appraisal Cycle Management (Sequence 41-43)

**Purpose:** Must create cycle before appraisals can begin

| Seq | File(s) | Type | Reason | Can Test |
|-----|---------|------|--------|----------|
| 41 | `src/includes/logic/CycleCreateLogic.php` | Logic | Cycle CRUD operations | Unit tests |
| 42 | `src/includes/logic/CycleListLogic.php` | Logic | Cycle listing logic | Unit tests |
| 43a | `src/admin/cycles/create.php` (Controller) | UI | Create cycle - Controller | - |
| 43b | `src/includes/views/cycles_create.php` (View) | View | Create cycle - View | - |
| 43c | `src/includes/styles/cycles_create.css` | CSS | Create cycle - Styles | Visual check |
| 43 | **#3 Complete** | - | Test: Create appraisal cycle with dates | ✅ Cycle created successfully |
| 44 | `src/admin/cycles/list.php` + View + CSS | UI | View all cycles | See cycle list |
| 45 | `src/admin/cycles/edit.php` + View + CSS | UI | Edit cycle | Update cycle dates |
| 46 | `src/admin/cycles/view.php` + View + CSS | UI | View cycle details | See cycle progress |

**Milestone 7:** ✅ Cycle management operational

---

### Phase 5: Core Appraisal Workflow - Part 1 (Manager Actions) (Sequence 47-54)

**Purpose:** Manager initiates appraisal process

#### A. Goal Setting

| Seq | File(s) | Type | Reason | Can Test |
|-----|---------|------|--------|----------|
| 47 | `src/includes/logic/GoalSetLogic.php` | Logic | Goal CRUD + weightage validation | Unit tests |
| 48 | `src/includes/logic/ValidationLogic.php` | Logic | Data validation helper | Unit tests |
| 49 | `src/api/validate_goals.php` | API | Real-time goal validation (weightage = 100%) | AJAX validation |
| 50a | `src/appraisals/goals/set.php` (Controller) | UI | Set goals - Controller | - |
| 50b | `src/includes/views/goals_set.php` (View) | View | Set goals - View | - |
| 50c | `src/includes/styles/goals_set.css` | CSS | Set goals - Styles | Visual check |
| 50 | **#4 Complete** | - | Test: Manager sets 1-10 goals, total 100% weightage | ✅ Goals created |

#### B. Competency Selection

| Seq | File(s) | Type | Reason | Can Test |
|-----|---------|------|--------|----------|
| 51 | `src/includes/logic/CompetencySelectLogic.php` | Logic | Competency assignment (max 7) | Unit tests |
| 52a | `src/appraisals/competencies/select.php` (Controller) | UI | Select competencies - Controller | - |
| 52b | `src/includes/views/competencies_select.php` (View) | View | Select competencies - View | - |
| 52c | `src/includes/styles/competencies_select.css` | CSS | Select competencies - Styles | Visual check |
| 52 | **#5 Complete** | - | Test: Manager selects up to 7 competencies | ✅ Competencies assigned |

#### C. Supporting Pages for Managers

| Seq | File(s) | Type | Reason | Can Test |
|-----|---------|------|--------|----------|
| 53 | `src/appraisals/my_team.php` + View + CSS | UI | Manager team list (shows all appraisals) | See team members |
| 54 | `src/appraisals/goals/edit.php` + View + CSS | UI | Edit goals (before employee submits) | Modify goals |

**Milestone 8:** ✅ Manager can initiate appraisals (goals + competencies set)

---

### Phase 6: Core Appraisal Workflow - Part 2 (Employee Actions) (Sequence 55-59)

**Purpose:** Employee self-assessment

| Seq | File(s) | Type | Reason | Can Test |
|-----|---------|------|--------|----------|
| 55 | `src/includes/logic/DocumentUploadLogic.php` | Logic | File upload handling | Unit tests |
| 56 | `src/appraisals/documents/upload.php` | API | Upload documents (max 20, 10MB each) | AJAX upload |
| 57 | `src/includes/logic/SelfAssessLogic.php` | Logic | Self-assessment submission + goal locking | Unit tests |
| 58a | `src/appraisals/self_assess/index.php` (Controller) | UI | Self-assessment - Controller | - |
| 58b | `src/includes/views/self_assess.php` (View) | View | Self-assessment - View | - |
| 58c | `src/includes/styles/self_assess.css` | CSS | Self-assessment - Styles | Visual check |
| 58 | **#6 Complete** | - | Test: Employee rates own goals/competencies, uploads docs | ✅ Self-assessment submitted |
| 59 | `src/appraisals/my_appraisal.php` + View + CSS | UI | Employee appraisal overview | See own appraisal status |

**Critical Test:** After employee submits, verify goals are LOCKED (manager cannot edit)

**Milestone 9:** ✅ Employee can complete self-assessment, goals locked

---

### Phase 7: Core Appraisal Workflow - Part 3 (Manager Rating) (Sequence 60-62)

**Purpose:** Manager rates employee performance

| Seq | File(s) | Type | Reason | Can Test |
|-----|---------|------|--------|----------|
| 60 | `src/includes/logic/GoalRateLogic.php` | Logic | Manager rating + score calculation | Unit tests |
| 61 | `src/includes/logic/ScoreCalculationLogic.php` | Logic | Calculate weighted scores | Unit tests |
| 62 | `src/api/calculate_scores.php` | API | Real-time score calculation | AJAX calculation |
| 63a | `src/appraisals/rate/index.php` (Controller) | UI | Manager rating - Controller | - |
| 63b | `src/includes/views/rate.php` (View) | View | Manager rating - View | - |
| 63c | `src/includes/styles/rate.css` | CSS | Manager rating - Styles | Visual check |
| 63 | **#7 Complete** | - | Test: Manager rates employee, see auto-calculated scores | ✅ Ratings submitted, scores calculated |

**Milestone 10:** ✅ Manager can rate employee, scores auto-calculated

---

### Phase 8: 360 Feedback (Optional - Sequence 64-67)

**Purpose:** Peer feedback (optional step)

| Seq | File(s) | Type | Reason | Can Test |
|-----|---------|------|--------|----------|
| 64 | `src/includes/logic/Feedback360RequestLogic.php` | Logic | Request peer feedback (max 5 reviewers) | Unit tests |
| 65a | `src/appraisals/feedback_360/request.php` (Controller) | UI | Request 360 - Controller | - |
| 65b | `src/includes/views/feedback_360_request.php` (View) | View | Request 360 - View | - |
| 65c | `src/includes/styles/feedback_360_request.css` | CSS | Request 360 - Styles | Visual check |
| 65 | **#8 Complete** | - | Test: Manager requests feedback from peers | ✅ 360 feedback requested |
| 66 | `src/includes/logic/Feedback360ProvideLogic.php` | Logic | Provide peer feedback | Unit tests |
| 67a | `src/appraisals/feedback_360/provide.php` (Controller) | UI | Provide 360 - Controller | - |
| 67b | `src/includes/views/feedback_360_provide.php` (View) | View | Provide 360 - View | - |
| 67c | `src/includes/styles/feedback_360_provide.css` | CSS | Provide 360 - Styles | Visual check |
| 67 | **#9 Complete** | - | Test: Peer provides feedback | ✅ 360 feedback submitted |
| 68 | `src/appraisals/feedback_360/list.php` + View + CSS | UI | Pending feedback list (for reviewers) | See pending requests |

**Milestone 11:** ✅ 360 feedback workflow complete (optional)

---

### Phase 9: Reviewer Approval (Sequence 69-72)

**Purpose:** Reviewer approves or rejects appraisal

| Seq | File(s) | Type | Reason | Can Test |
|-----|---------|------|--------|----------|
| 69 | `src/includes/logic/AppraisalReviewLogic.php` | Logic | Review approval/rejection + revision tracking | Unit tests |
| 70 | `src/includes/logic/WorkflowLogic.php` | Logic | Status transition management | Unit tests |
| 71a | `src/appraisals/review/review.php` (Controller) | UI | Review appraisal - Controller | - |
| 71b | `src/includes/views/appraisal_review.php` (View) | View | Review appraisal - View | - |
| 71c | `src/includes/styles/appraisal_review.css` | CSS | Review appraisal - Styles | Visual check |
| 71 | **#10 Complete** | - | Test: Reviewer approves/rejects with comments | ✅ Review submitted |
| 72 | `src/appraisals/review/pending.php` + View + CSS | UI | Pending reviews list | See pending appraisals |
| 73 | `src/appraisals/review/history.php` + View + CSS | UI | Revision history | See all review actions |

**Milestone 12:** ✅ Reviewer workflow operational

---

### Phase 10: Employee Acknowledgment (Sequence 74-76)

**Purpose:** Employee acknowledges final appraisal

| Seq | File(s) | Type | Reason | Can Test |
|-----|---------|------|--------|----------|
| 74 | `src/includes/logic/AppraisalAcknowledgeLogic.php` | Logic | Acknowledgment submission | Unit tests |
| 75a | `src/appraisals/acknowledge/index.php` (Controller) | UI | Acknowledge - Controller | - |
| 75b | `src/includes/views/appraisal_acknowledge.php` (View) | View | Acknowledge - View | - |
| 75c | `src/includes/styles/appraisal_acknowledge.css` | CSS | Acknowledge - Styles | Visual check |
| 75 | **#11 Complete** | - | Test: Employee acknowledges appraisal | ✅ Appraisal acknowledged (FINAL STEP) |

**Milestone 13:** ✅ Complete appraisal workflow end-to-end functional

---

### Phase 11: View Complete Appraisal (Sequence 76)

**Purpose:** Multi-role comprehensive view

| Seq | File(s) | Type | Reason | Can Test |
|-----|---------|------|--------|----------|
| 76 | `src/includes/logic/AppraisalViewLogic.php` | Logic | Fetch complete appraisal data | Unit tests |
| 77a | `src/appraisals/view.php` (Controller) | UI | View appraisal - Controller | - |
| 77b | `src/includes/views/appraisal_view.php` (View) | View | View appraisal - View | - |
| 77c | `src/includes/styles/appraisal_view.css` | CSS | View appraisal - Styles | Visual check |
| 77 | **#12 Complete** | - | Test: All roles can view appraisal with proper permissions | ✅ View works for all roles |
| 78 | `src/appraisals/documents/list.php` + View + CSS | UI | View uploaded documents | See document list |
| 79 | `src/appraisals/documents/download.php` | API | Download document | Download file |
| 80 | `src/appraisals/history.php` + View + CSS | UI | Appraisal history for employee | See past appraisals |

**Milestone 14:** ✅ All 12 Phase 0 + Phase 1 pages complete and tested

---

### Phase 12: Notifications System (Sequence 81-85)

**Purpose:** User notifications for workflow events

| Seq | File(s) | Type | Reason | Can Test |
|-----|---------|------|--------|----------|
| 81 | `src/includes/logic/NotificationLogic.php` | Logic | Notification creation and management | Unit tests |
| 82 | `src/api/notifications_count.php` | API | Get unread count (for header badge) | AJAX call |
| 83 | `src/notifications/list.php` + View + CSS | UI | View all notifications | See notification list |
| 84 | `src/notifications/mark_read.php` | API | Mark as read | AJAX action |
| 85 | `src/notifications/clear_all.php` | API | Clear all notifications | AJAX action |

**Milestone 15:** ✅ Notification system operational

---

### Phase 13: Reporting & Analytics (Sequence 86-95)

**Purpose:** Performance reports and analytics

| Seq | File(s) | Type | Reason | Can Test |
|-----|---------|------|--------|----------|
| 86 | `src/includes/logic/ReportGeneratorLogic.php` | Logic | Report generation logic | Unit tests |
| 87 | `src/reports/index.php` + View + CSS | UI | Reports dashboard | See available reports |
| 88 | `src/reports/my_performance.php` + View + CSS | UI | Employee performance history | See own trends |
| 89 | `src/reports/team_performance.php` + View + CSS | UI | Manager team report | See team analytics |
| 90 | `src/reports/department_dashboard.php` + View + CSS | UI | Department analytics | See dept performance |
| 91 | `src/admin/reports/organization.php` + View + CSS | UI | Organization-wide dashboard | See org metrics |
| 92 | `src/admin/reports/rating_distribution.php` + View + CSS | UI | Rating distribution analytics | See rating patterns |
| 93 | `src/admin/reports/pending_appraisals.php` + View + CSS | UI | Pending appraisals tracker | Track completion |
| 94 | `src/reports/export.php` | API | Export reports to Excel/CSV | Download report |
| 95 | `src/admin/reports/export.php` | API | Export admin reports | Download admin data |

**Milestone 16:** ✅ Reporting system complete

---

### Phase 14: Advanced Features (Sequence 96-105)

**Purpose:** Import/export, bulk operations, profile management

| Seq | File(s) | Type | Reason | Can Test |
|-----|---------|------|--------|----------|
| 96 | `src/includes/logic/ImportExportLogic.php` | Logic | Bulk import/export operations | Unit tests |
| 97 | `src/admin/employees/import.php` + View + CSS | UI | Bulk import employees | Upload CSV |
| 98 | `src/admin/employees/export.php` | API | Export employee list | Download CSV |
| 99 | `src/admin/competencies/import.php` + View + CSS | UI | Bulk import competencies | Upload CSV |
| 100 | `src/admin/competencies/export.php` | API | Export competencies | Download CSV |
| 101 | `src/appraisals/goals/import.php` + View + CSS | UI | Bulk import goals | Upload goals CSV |
| 102 | `src/profile/view.php` + View + CSS | UI | View user profile | See profile |
| 103 | `src/profile/edit.php` + View + CSS | UI | Edit user profile | Update profile |
| 104 | `src/admin/cycles/close.php` + View + CSS | UI | Close cycle (normal) | Close cycle |
| 105 | `src/admin/cycles/force_close.php` + View + CSS | UI | Force close cycle (admin only) | Force close |

**Milestone 17:** ✅ Advanced features complete

---

### Phase 15: Admin Dashboard & Monitoring (Sequence 106-108)

**Purpose:** Admin overview and system monitoring

| Seq | File(s) | Type | Reason | Can Test |
|-----|---------|------|--------|----------|
| 106 | `src/includes/logic/DashboardLogic.php` | Logic | Dashboard data aggregation | Unit tests |
| 107 | `src/admin/dashboard.php` + View + CSS | UI | Admin dashboard | See admin overview |
| 108 | `src/api/appraisal_status.php` | API | Get appraisal status summary | AJAX status check |

**Milestone 18:** ✅ Admin dashboard operational

---

## Summary of Development Phases

**Total Sequences:** 108 development steps

**Critical Path (Must Complete in Order):**
1. **Foundation (1-18):** Infrastructure, auth, basic UI
2. **Database (19):** Create schema and seed data
3. **Permissions (20-23):** Role and permission management
4. **Master Data (24-40):** Employees, departments, competencies
5. **Cycles (41-46):** Appraisal cycle management
6. **Core Workflow (47-75):** Goals → Self-assess → Rate → Review → Acknowledge
7. **View & Docs (76-80):** Complete appraisal view
8. **Supporting (81-108):** Notifications, reports, advanced features

**Parallel Development Opportunities:**
- After Seq 46 (Cycle complete), teams can work on:
  - Team A: Goals + Competencies (47-54)
  - Team B: Notifications (81-85)
  - Team C: Employee management enhancements (97-98)

**Testing Milestones:**
- **Milestone 3 (Seq 23):** Permission system fully tested
- **Milestone 7 (Seq 46):** Cycle management tested
- **Milestone 14 (Seq 80):** Complete appraisal workflow end-to-end tested
- **Milestone 18 (Seq 108):** Full application tested and ready for production

**Estimated Timeline:**
- Foundation & Infrastructure: 2-3 days
- Permissions & Master Data: 3-4 days
- Core Workflow (Goals → Acknowledge): 8-10 days
- Supporting Features: 4-5 days
- **Total: 17-22 days** (1 developer, full-time)

---

**END OF PRODUCTION FOLDER STRUCTURE**
