# Performance Management System (PMS) - Project Setup

**Date:** November 8, 2025
**Status:** Phase 0 Complete, Phase 1 In Progress

---

## ✅ Completed Setup Tasks

### 1. Project Structure Created

```
PMS/
├── docs/
│   ├── REQUIREMENTS.md ✅
│   ├── PHP_FILE_STRUCTURE_FRAMEWORK.md ✅
│   ├── PERMISSION_DEVELOPER_GUIDE.md ✅
│   ├── ui-guidelines/
│   │   ├── kaizen-ui-cheat-sheet.html ✅
│   │   └── ui_ux_guidelines.md ✅
│   ├── design/
│   │   ├── er-diagrams/ (empty, ready for ER diagram)
│   │   ├── mockups/ (empty, ready for page mockups)
│   │   └── component-designs/ (empty, ready for component specs)
│   ├── data-models/ (empty, ready for table specs)
│   ├── permission-models/ (empty, ready for permission model)
│   └── testing/ (empty, ready for test scenarios)
├── database/
│   └── schema/ (empty, ready for SQL files)
├── src/
│   ├── config.php ✅
│   ├── includes/
│   │   ├── kaizen_sso.php ✅
│   │   ├── KaizenAuthAPI.php ✅
│   │   ├── AccessControl.php ✅
│   │   ├── ActivityLogger.php ✅
│   │   ├── database.php ✅
│   │   ├── FileUploader.php ✅
│   │   ├── UserHelper.php ✅
│   │   ├── header.php ✅
│   │   ├── footer.php ✅
│   │   ├── logic/ (ready for business logic classes)
│   │   ├── views/ (ready for view templates)
│   │   └── styles/ (ready for CSS files)
│   ├── assets/
│   │   ├── js/
│   │   │   └── user-search.js ✅
│   │   ├── css/ (empty)
│   │   └── images/ (empty)
│   ├── admin/ (ready for HR/Admin modules)
│   ├── api/
│   │   └── user_search.php ✅
│   └── errors/ (empty, will add 403.php, 404.php, 500.php)
└── PROJECT_SETUP.md (this file)
```

### 2. Configuration Complete

**File:** `src/config.php`

**Application Settings:**
- App Name: Performance Management System (PMS)
- Version: 1.0.0
- Environment: Development
- Base URL: https://ams.kaizenapps.co.in

**Database Configuration:**
- Host: localhost
- Database: kaizenap_ams_db
- User: kaizenap_ams_user
- Password: ********** (configured)

**KaizenAuth SSO:**
- Auth URL: https://auth.kaizenapps.co.in
- App ID: kaizen_ams_dd6af5a5
- App Secret: ********** (configured)

**System Limits:**
- Rating Scale: 1-5
- Max Goals per Employee: 10
- Max Competencies per Employee: 7
- Max File Size: 10 MB
- Max Files per Appraisal: 20
- Records per Page: 25

### 3. Framework Files Copied from KaizenIMS

**Core Authentication & Authorization:**
- ✅ `kaizen_sso.php` - KaizenAuth SSO integration
- ✅ `KaizenAuthAPI.php` - API client for user operations
- ✅ `AccessControl.php` - RBAC with Pattern C methods (needs PMS permissions added)

**Database & Utilities:**
- ✅ `database.php` - PDO database connection
- ✅ `ActivityLogger.php` - Audit trail logging
- ✅ `FileUploader.php` - Secure file upload handling
- ✅ `UserHelper.php` - User data fetching utilities

**UI Components:**
- ✅ `header.php` - Application header with navigation (needs PMS menus)
- ✅ `footer.php` - Application footer with scripts
- ✅ `user-search.js` - User search component
- ✅ `user_search.php` - User search API endpoint

**Documentation:**
- ✅ PHP File Structure Framework guide
- ✅ Permission Developer Guide (Pattern C)
- ✅ Kaizen UI/UX Guidelines
- ✅ UI Cheat Sheet

---

## 📋 Next Steps (Phase 1: Design)

### A. Database Design

**1. Create ER Diagram** (PRIORITY 1)
- Design visual representation of all 18+ tables
- Show relationships and cardinality
- Define primary and foreign keys
- Save as: `docs/design/er-diagrams/PMS_ER_DIAGRAM.png`

**2. Create Permission Model** (PRIORITY 2)
- List all permissions needed for PMS
- Define AccessControl Pattern C methods
- Map permissions to user roles
- Save as: `docs/permission-models/PMS_PERMISSION_MODEL.md`

**3. Create Data Model Documents** (PRIORITY 3)
- Detailed table specifications
- Column definitions with types and constraints
- Indexes and foreign keys
- Sample data
- Save as: `docs/data-models/PMS_DATA_MODEL.md`

### B. Database Schema

**4. Write SQL Schema Files** (PRIORITY 4)
```
database/schema/
├── 01_core_tables.sql       (users, roles, permissions, role_permissions)
├── 02_master_tables.sql     (departments, competencies_master)
├── 03_appraisal_tables.sql  (cycles, appraisals, goals, ratings, etc.)
├── 04_audit_tables.sql      (audit_logs, notifications, status_history)
└── 05_seed_data.sql         (sample/test data)
```

### C. Permission Implementation

**5. Update AccessControl.php** (PRIORITY 5)
- Add all PMS-specific `canXxx()` methods
- Follow Pattern C strictly
- Test permission checks

**6. Seed Permissions Table** (PRIORITY 6)
- Insert all permission records into database
- Assign permissions to roles

### D. Component Design (Optional for Phase 1)

**7. Create Page Mockups** (OPTIONAL)
- Design HTML mockups for key pages
- Follow Kaizen UI guidelines
- Save in: `docs/design/mockups/`

**8. Create Component Design Documents** (OPTIONAL)
- Detail each page's 4-component structure
- Map mockups to database fields
- Define validation rules and business logic
- Save in: `docs/design/component-designs/`

---

## 🏗️ Implementation Order (Phase 3)

Once design is complete, implement modules in this order:

1. **Authentication & Dashboard**
   - Login/logout flow
   - Basic dashboard with role-based navigation

2. **Master Data (Admin Section)**
   - Department management
   - Competency master list management
   - Employee management

3. **Appraisal Cycle Management**
   - Create/edit/view cycles
   - Set cycle dates and periods

4. **Goal Setting Module**
   - Manager sets goals with weightage
   - Goal editing until employee submits
   - Goal change tracking and notifications

5. **Competency Selection**
   - Manager selects up to 7 competencies per employee

6. **Employee Self-Assessment**
   - Employee rates own goals and competencies
   - Submit locks goals permanently

7. **Manager Rating**
   - Manager rates employee on goals and competencies
   - Request 360-degree feedback

8. **360-Degree Feedback**
   - Manager selects peer reviewers
   - Reviewers provide named feedback

9. **Reviewer Workflow**
   - Reviewer approves or rejects with comments
   - Track unlimited revisions

10. **Manager Share & Employee Acknowledgment**
    - Manager explicitly shares finalized appraisal
    - Employee acknowledges with optional comments

11. **Scoring & Calculation**
    - Auto-calculate Goal Score (weighted)
    - Auto-calculate Competency Score (average)

12. **Reports & Analytics**
    - Performance history
    - Department dashboard
    - Pending appraisals tracker
    - Rating distribution analysis

13. **Import/Export**
    - Employee bulk import
    - Goal bulk import
    - Appraisal export (Excel, PDF)
    - Analytics export

14. **Document Management**
    - File upload during appraisal cycle
    - Secure storage and access control

15. **Notifications**
    - In-app notification system
    - Notification bell with unread count

---

## 📐 Development Standards

### File Structure (4-Component)

Every page must follow this pattern:

**1. Controller** (`src/{module}/{action}.php`) - Max 150 lines
```php
// 1. Dependencies
// 2. Authentication (KaizenSSO)
// 3. Authorization (Pattern C)
// 4. CSRF Protection
// 5. Helpers (Logic class)
// 6. Form Handling
// 7. Data Fetching
// 8. Page Setup
// 9. Render (header + view + footer)
```

**2. Logic Class** (`src/includes/logic/{Module}{Action}Logic.php`) - Max 500 lines
```php
// Business logic
// Database queries (prepared statements)
// Validation
// Transactions
// Activity logging
```

**3. View Template** (`src/includes/views/{module}_{action}.php`) - Max 500 lines
```html
<!-- HTML presentation layer -->
<!-- Bootstrap 5 components -->
<!-- Permission-based rendering -->
<!-- CSRF tokens in forms -->
```

**4. CSS File** (`src/includes/styles/{module}_{action}.css`)
```css
/* Module-specific styling */
/* Organized sections */
/* Responsive design */
```

### Naming Conventions

| Item | Pattern | Example |
|------|---------|---------|
| Database | `{app}_db` | `pms_db` or use `kaizenap_ams_db` |
| Tables | `{module}_{entity}` | `appraisal_cycles`, `goals` |
| Permissions | `{module}.{action}` | `appraisal.rate`, `cycles.manage` |
| PHP Controllers | `{module}/{action}.php` | `appraisals/create.php` |
| Logic Classes | `{Module}{Action}Logic.php` | `AppraisalCreateLogic.php` |
| Views | `{module}_{action}.php` | `appraisal_create.php` |
| CSS | `{module}_{action}.css` | `appraisal_create.css` |

### Security Checklist

Every page must have:
- ✅ KaizenAuth SSO authentication
- ✅ Pattern C permission check
- ✅ CSRF token validation (forms)
- ✅ Prepared statements (SQL)
- ✅ Output escaping (`htmlspecialchars()`)
- ✅ Activity logging
- ✅ Input validation

---

## 🧪 Testing Strategy

### Test Levels

1. **Unit Testing** (Optional)
   - Test logic classes in isolation
   - Use PHPUnit

2. **Integration Testing** (Mandatory)
   - Test complete workflows
   - Use test database with sample data

3. **User Acceptance Testing** (Mandatory)
   - Real users test in staging
   - Follow test scenarios

4. **Security Testing** (Mandatory)
   - SQL injection attempts
   - XSS attempts
   - CSRF bypass attempts
   - Permission bypass attempts

---

## 📚 Reference Documentation

**Framework & Patterns:**
- `docs/PHP_FILE_STRUCTURE_FRAMEWORK.md` - 4-component structure
- `docs/PERMISSION_DEVELOPER_GUIDE.md` - Pattern C permissions
- `docs/NEW_MODULE_DEVELOPMENT_GUIDE.md` - Complete development workflow

**Requirements:**
- `docs/REQUIREMENTS.md` - Complete functional & non-functional requirements
- Covers all 40+ features, workflows, permissions, security

**UI/UX:**
- `docs/ui-guidelines/kaizen-ui-cheat-sheet.html` - Quick reference
- `docs/ui-guidelines/ui_ux_guidelines.md` - Complete guidelines

**KaizenIMS Reference:**
- Source code available at: `C:\Users\tejas\Documents\Apps\KaizenIMS\src\`
- Use as reference for proven patterns

---

## 🔑 Key Configuration

**KaizenAuth Integration:**
```php
// In config.php
define('KAIZEN_AUTH_URL', 'https://auth.kaizenapps.co.in');
define('KAIZEN_APP_ID', 'kaizen_ams_dd6af5a5');
define('KAIZEN_APP_SECRET', 'dec22d56...');
```

**Database Connection:**
```php
// Auto-loaded via database.php
// Connection available as $db (PDO instance)
```

**File Upload Limits:**
- Max file size: 10 MB
- Max files per appraisal: 20
- Allowed types: PDF, DOC, DOCX, XLS, XLSX, CSV, JPG, PNG, PPT, PPTX

---

## ⚠️ Important Notes

1. **Never commit config.php with credentials** - Add to .gitignore
2. **Always use prepared statements** - No raw SQL with user input
3. **Always escape output** - Use `htmlspecialchars()` or `e()` helper
4. **Follow file size limits** - Controller ≤150, Logic ≤500, View ≤500 lines
5. **Use Pattern C** - No direct `hasPermission()` calls in pages
6. **Log all activities** - Use ActivityLogger for audit trail
7. **Test permissions** - Verify access control on every page
8. **Validate CSRF tokens** - On all form submissions

---

## 📞 Support & Resources

**KaizenAuth Documentation:**
- URL: https://auth.kaizenapps.co.in/docs
- API: https://auth.kaizenapps.co.in/api

**Database:**
- Host: localhost
- Database: kaizenap_ams_db
- Use phpMyAdmin or MySQL Workbench

**Development Server:**
- URL: https://ams.kaizenapps.co.in
- Document root: (configure Apache/Nginx to point to `src/`)

---

## ✅ Quality Gates

Before proceeding to next phase, ensure:

**Phase 0 (Setup) - COMPLETE ✅**
- [x] Project structure created
- [x] Base files copied from KaizenIMS
- [x] Config.php created with credentials
- [x] Documentation in place

**Phase 1 (Design) - IN PROGRESS ⏳**
- [ ] ER diagram complete
- [ ] Permission model documented
- [ ] Data model documented
- [ ] Database schema SQL written
- [ ] AccessControl.php updated
- [ ] Design review completed
- [ ] Stakeholder approval obtained

**DO NOT PROCEED TO PHASE 2 (Implementation) UNTIL PHASE 1 COMPLETE!**

---

**Last Updated:** November 8, 2025
**Next Milestone:** Complete ER Diagram and Permission Model
**Target Date:** TBD
