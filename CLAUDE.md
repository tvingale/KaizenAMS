# Performance Management System (PMS) - Claude Development Guide

@.claude/file-reading-policy.md

Always verify Database schema and user permissions are current before coding.

## PROJECT CONTEXT

**Application:** Performance Management System (PMS)
**Database:** kaizenap_ams_db
**Tech Stack:** PHP 7.4+, MySQL 8.0+, Bootstrap 5, jQuery, KaizenAuth SSO
**Framework:** PHP File Structure Framework (4-component for UI, 2-component for API)
**Permission System:** Pattern C (semantic `canXxx()` methods)
**Architecture:** MVC-style with Logic classes

## ABSOLUTE REQUIREMENTS

1. ✅ **VERIFY FIRST**: Read ALL relevant requirements sections BEFORE writing code
   - Check `docs/requirements/REQUIREMENTS.md` for feature specifications
   - Check `docs/design/er-diagrams/PMS_ER_DIAGRAM.md` for database structure
   - Check `docs/permission-models/` for permission definitions

2. ✅ **NO ASSUMPTIONS**: If names (table/column/function/permission) aren't in requirements - ASK
   - Table names follow pattern: `{module}_{entity}` (e.g., `appraisal_cycles`, `goals`)
   - Permission keys follow pattern: `{module}.{action}` (e.g., `appraisal.rate`, `cycles.manage`)

3. ✅ **NO HALLUCINATIONS**: Don't invent database structures, permissions, or logic
   - Use exact table/column names from ER diagram
   - Use exact permission keys from permission model

4. ✅ **EXACT NAMES**: Use exact names as written in requirements

5. ✅ **CHECKPOINT AFTER EACH COMPONENT**: Stop, verify, test before proceeding

6. ✅ **FOLLOW PATH STRUCTURE**: ALWAYS consult `docs/PRODUCTION_FOLDER_STRUCTURE.md` before writing ANY require/include statements
   - Document root is `/src/`
   - Includes use: `require_once __DIR__ . '/../includes/file.php'`
   - Config use: `require_once __DIR__ . '/../config.php'`
   - Logic classes: `require_once __DIR__ . '/../includes/logic/ClassLogic.php'`
   - Incorrect paths = 500 errors in production

7. ✅ **FOLLOW FILE STRUCTURE FRAMEWORK**: ALWAYS consult `docs/PHP_FILE_STRUCTURE_FRAMEWORK.md` for ALL PHP file development
   - **User-facing pages:** 4-component structure (Controller + Logic + View + CSS)
     - Controller: `src/{module}/{action}.php` (max 150 lines)
     - Logic: `src/includes/logic/{Module}{Action}Logic.php` (max 500 lines)
     - View: `src/includes/views/{module}_{action}.php` (max 500 lines)
     - CSS: `src/includes/styles/{module}_{action}.css`
   - **API endpoints:** 2-component structure (Interface + Logic)
     - Interface: `src/api/{endpoint}.php` (max 150 lines)
     - Logic: `src/includes/logic/{Endpoint}Logic.php` (max 500 lines)
   - Apply framework even to small files for consistency

8. ✅ **FOLLOW PATTERN C FOR PERMISSIONS**: ALWAYS use `canXxx()` methods for permission checks
   - Standard: `$accessControl->canViewAppraisals()`, `canCreateCycles()`, `canSetGoals()`
   - **NEVER** use `hasPermission()` directly or `requireAccess('permission.name')`
   - See `docs/PERMISSION_DEVELOPER_GUIDE.md` for adding new permissions

## PMS-SPECIFIC PATTERNS

### Module Structure
```
admin/          - HR/Admin features (cycles, employees, departments, competencies)
appraisals/     - Core appraisal workflow (goals, ratings, 360 feedback, review, acknowledgment)
reports/        - Analytics and reporting
api/            - AJAX endpoints
```

### Database Tables (Key Entities)
- **appraisal_cycles** - Performance review cycles
- **appraisals** - Main appraisal records
- **goals** - Employee goals with weightage
- **goal_ratings** - Ratings for goals (self, manager)
- **competencies_master** - Organization competency library
- **employee_competencies** - Competencies assigned to appraisal
- **competency_ratings** - Ratings for competencies
- **feedback_360** - 360-degree feedback
- **appraisal_revisions** - Reviewer approval history
- **employees** - Employee master with hierarchy
- **departments** - Department structure

### Permission Patterns
```php
// Cycle Management
$accessControl->canManageCycles()
$accessControl->canViewCycles()
$accessControl->canCloseCycles()

// Goals
$accessControl->canSetGoals()
$accessControl->canEditGoals()
$accessControl->canViewGoals()

// Appraisals
$accessControl->canSubmitSelfAssessment()
$accessControl->canRateEmployee()
$accessControl->canReviewAppraisal()
$accessControl->canAcknowledgeAppraisal()
$accessControl->canShareAppraisal()

// 360 Feedback
$accessControl->canRequest360Feedback()
$accessControl->canProvide360Feedback()
$accessControl->canView360Feedback()

// Reports
$accessControl->canViewDepartmentReports()
$accessControl->canViewOrgReports()

// Data Management
$accessControl->canExportData()
$accessControl->canImportData()
```

### Workflow States
Appraisals follow this status progression:
1. `goal_setting` - Manager setting goals
2. `in_progress` - Goals set, employee can upload documents
3. `employee_submitted` - Employee completed self-assessment (goals locked)
4. `manager_rating` - Manager rating employee
5. `pending_review` - Submitted to reviewer
6. `revision_requested` - Reviewer rejected, needs revision
7. `approved` - Reviewer approved
8. `shared` - Manager shared with employee
9. `acknowledged` - Employee acknowledged
10. `closed` - Finalized

## Core Workflow

1. Think → Read codebase → Write plan to `tasks/todo.md`
2. Get plan approved before starting
3. Execute tasks, marking complete as you go
4. Give high-level explanations at each step
5. Keep changes simple - minimize code impact
6. Add review section to `todo.md` when done
7. **Update all relevant documentation IN REAL-TIME (see Documentation Policy below)**

## Documentation Policy (CRITICAL)

**KEEP DOCS FOLDER CURRENT AT ALL TIMES:**

After **EVERY** action that changes the project state, you MUST immediately update relevant documentation in the `docs/` folder:

### When to Update Documentation:

**After Creating Files:**
- ✅ Update `docs/PROGRESS_SUMMARY.md` - Mark tasks complete, update status
- ✅ Update `docs/FOLDER_STRUCTURE_AND_PAGE_INVENTORY.md` - Add new pages/files
- ✅ Update phase-specific docs (mockups created → note in design docs)

**After Database Changes:**
- ✅ Update `docs/design/er-diagrams/PMS_ER_DIAGRAM.md` - Reflect schema changes
- ✅ Update `docs/data-models/` - Add new table specifications
- ✅ Update `docs/REQUIREMENTS.md` if business rules change

**After Permission Changes:**
- ✅ Update `docs/permission-models/PMS_PERMISSION_MODEL.md` - Add new permissions
- ✅ Update `docs/PERMISSION_DEVELOPER_GUIDE.md` if patterns change
- ✅ Document new `canXxx()` methods

**After Component Creation:**
- ✅ Update `docs/design/component-designs/` - Add component specifications
- ✅ Update `docs/PROGRESS_SUMMARY.md` - Track implementation progress

**After UI/Mockup Changes:**
- ✅ Update mockup inventory in design folder
- ✅ Update `docs/PROGRESS_SUMMARY.md` - Track mockup completion
- ✅ Note any ER diagram changes needed based on UI insights

**After Configuration Changes:**
- ✅ Update `docs/PROJECT_SETUP.md` - Document new settings
- ✅ Update `docs/REQUIREMENTS.md` if functional requirements change

### Documentation Update Rules:

1. **IMMEDIATE UPDATES**: Don't batch documentation updates - do them right after the action
2. **ACCURACY**: Documentation must reflect CURRENT state, not planned state
3. **COMPLETENESS**: If you create 5 mockups, update progress for all 5
4. **CONSISTENCY**: Keep all related docs in sync (e.g., if ER changes, update data model too)
5. **TRACEABILITY**: Document WHY changes were made (business requirement, bug fix, etc.)

### Before Marking Any Task Complete:

- ✅ All code changes implemented
- ✅ All tests passed
- ✅ **ALL relevant documentation updated**
- ✅ `docs/PROGRESS_SUMMARY.md` reflects current status
- ✅ Phase-specific documents updated

**Example:**
```markdown
# After creating admin_cycles_create.html mockup:

IMMEDIATE UPDATES REQUIRED:
1. docs/PROGRESS_SUMMARY.md - Mark "Create UI mockups" with progress
2. docs/design/mockups/README.md - List new mockup file
3. docs/FOLDER_STRUCTURE_AND_PAGE_INVENTORY.md - Update mockup count
```

**Documentation is not optional** - it's part of completing the task. Outdated docs are worse than no docs.

## Requirements Analysis (Before Planning)

**Must Understand:**
- WHO uses it? (Admin/HR/Manager/Employee/Reviewer)
- WHAT does it do? (Create appraisal, set goals, rate, review, etc.)
- WHERE is it used? (Which module/page)
- WHEN is it triggered? (Workflow stage)
- WHY is it needed? (Business requirement)
- HOW are errors handled? (Validation, rollback, notifications)

**PMS-Specific Questions:**
- Which appraisal workflow stage does this affect?
- Does this lock/unlock goals?
- Does this require reviewer approval?
- Does this trigger notifications?
- Does this affect scoring calculation?
- What happens to existing appraisals?
- Is this role-specific functionality?

**Edge Cases:**
- Empty/null data
- Missing permissions
- Invalid inputs
- Cycle not active/closed
- Goals already locked
- Appraisal in wrong status
- Reviewer = Manager scenario
- Employee transfers during cycle
- Performance limits (weightage = 100%, max 7 competencies, etc.)

**Ask About:**
- Existing similar features and patterns
- Affected files/modules
- Dependencies and impacts

## todo.md Format

```markdown
# Task: [Clear description]

## Context
- Current behavior: [Now]
- Desired behavior: [Goal]
- Affected files: [List]
- Workflow stage: [Which stage of appraisal lifecycle]

## Questions (Get answers first)
- [ ] [Question 1]

## Plan
- [ ] [Specific, measurable step]

## Testing
- [ ] Normal flow
- [ ] Errors & edge cases
- [ ] Permissions (Admin, HR, Manager, Employee, Reviewer)
- [ ] Workflow state transitions
- [ ] Goal locking/unlocking
- [ ] Score calculations
- [ ] Notifications

## Review
[Summary after completion]
```

## Implementation Rules

### Before Any Change:

- Read ENTIRE file to understand structure
- Verify paths against `docs/PRODUCTION_FOLDER_STRUCTURE.md` (especially for require/include)
- **Verify file structure against `docs/PHP_FILE_STRUCTURE_FRAMEWORK.md`**
- Check dependencies
- Follow existing patterns (from KaizenIMS where applicable)
- Consider impacts on appraisal workflow
- Check if goals should be locked/unlocked
- Verify cycle status constraints

### File Structure Requirements (MANDATORY):

**User-Facing Files (pages that render HTML):**
- MUST split into 4 components: Controller + Logic + View + CSS
- Controller: max 150 lines (authentication, routing, orchestration only)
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
- Logic Class: max 500 lines (business logic, DB queries, validation)
  - Naming: `{Module}{Action}Logic.php` (e.g., `GoalSetLogic.php`)
  - Methods: `handleAction()`, `getData()`, `validate()`, etc.
  - Use prepared statements for ALL queries
  - Use transactions for multi-step operations
  - Log activities using ActivityLogger
- View Template: max 500 lines (HTML structure, must have PHP header with required vars)
  - Naming: `{module}_{action}.php` (e.g., `goals_set.php`)
  - Location: `src/includes/views/`
  - Must document required variables in header comment
  - Use Bootstrap 5 components
  - Follow Kaizen UI guidelines
  - Show/hide elements based on permissions
- CSS File: separate stylesheet (no inline styles)
  - Naming: `{module}_{action}.css` (e.g., `goals_set.css`)
  - Location: `src/includes/styles/`
- **Apply even to small files** - prevents technical debt

**Non-User-Facing Files (APIs, helpers, utilities):**
- MUST split into 2 components: Interface + Logic
- Interface: max 150 lines (routing, validation, response formatting)
- Logic Class: max 500 lines (business logic)

**When Creating New Files:**
1. Always create all components from the start
2. Follow naming conventions strictly
3. Use templates from `docs/PHP_FILE_STRUCTURE_FRAMEWORK.md`
4. Document required variables in view template header
5. Add permission checks in controller
6. Add to navigation menu if applicable (in `includes/header.php`)

**When Refactoring Existing Files:**
1. Create backup: `{file}.backup_before_refactor_{YYYYMMDD}`
2. Extract in order: CSS → Logic → View → Controller
3. Add PHP header to view with required variables
4. Test thoroughly before marking complete
5. Document refactoring

### Complexity Limits:

- Task needs 5+ file changes? → Reconsider approach
- Function over 50 lines? → Break it down
- Controller over 150 lines? → Move logic to Logic class
- Logic class over 500 lines? → Split into multiple classes
- View over 500 lines? → Split into partials
- Copy-pasting code? → Create reusable function
- 3+ nesting levels? → Refactor

### Database Changes:

- Create migration file: `database/migrations/{YYYYMMDD}_{description}.sql`
- Follow ER diagram structure strictly
- Consider existing data with new constraints
- Check indexes on foreign keys
- All tables must have audit fields: created_at, updated_at, created_by, updated_by
- All master tables must have soft delete: is_deleted, deleted_at, deleted_by
- Ask before adding tables or changing schema

### PMS Business Rules:

**Goals:**
- Total weightage must equal 100%
- Minimum 1 goal, maximum 10 goals per appraisal
- Goals editable until employee submits self-assessment
- Once employee submits, goals are LOCKED permanently
- Goal changes tracked in `goal_audit_log`
- Goal changes trigger notifications

**Competencies:**
- Maximum 7 competencies per employee appraisal
- Selected from `competencies_master` table
- Can be changed until employee submits self-assessment

**Ratings:**
- Scale: 1-5 (1=Poor, 2=Below, 3=Meets, 4=Exceeds, 5=Outstanding)
- Goal ratings require comments (optional)
- Competency ratings require MANDATORY comments
- Two raters: self and manager

**Scoring:**
- Goal Score = Weighted average (Σ(rating × weightage %))
- Competency Score = Simple average (Σ(ratings) / count)
- Scores calculated after manager submits ratings
- Both scores displayed separately (not combined)

**Reviewer Workflow:**
- Reviewer can approve or reject with comments
- Unlimited revisions allowed (all tracked)
- Reviewer CANNOT edit ratings directly (comments only)
- If manager = reviewer, review step still required (formality)
- Rejection increments revision_count

**Documents:**
- Max 10 MB per file
- Max 20 files per appraisal
- Allowed: PDF, DOC, DOCX, XLS, XLSX, CSV, JPG, PNG, PPT, PPTX
- Can upload anytime during cycle (before closure)

**Cycles:**
- Phase 1: Only one active cycle at a time
- Cannot close cycle if appraisals incomplete
- Admin can force-close with confirmation (logs reason)
- Cycle dates must not overlap (evaluation_start > goal_setting_end)

## Security & Testing

### Every Feature Must Have:

- ✅ Input validation/sanitization
- ✅ **Permission checks BEFORE operations (use Pattern C: `canXxx()` methods)**
- ✅ Prepared statements for queries
- ✅ CSRF token validation on forms
- ✅ No sensitive data in logs
- ✅ Generic error messages to users
- ✅ Activity logging for audit trail
- ✅ Output escaping (`htmlspecialchars()` or `e()` helper)

### Permission Check Pattern (MANDATORY):

**ALWAYS use Pattern C** for permission checks:
```php
// CORRECT ✅ Pattern C
$accessControl = AccessControl::requireAccess();
if (!$accessControl->canSetGoals()) {
    header('Location: ../dashboard.php?error=access_denied');
    exit;
}

// WRONG ❌ Direct permission check
if (!$accessControl->hasPermission('goals.set')) { ... }

// WRONG ❌ Pattern A
$accessControl = AccessControl::requireAccess('goals.set');
```

**Why Pattern C?**
- ✅ Semantic clarity: `canSetGoals()` > `hasPermission('goals.set')`
- ✅ Self-documenting code
- ✅ IDE autocomplete support
- ✅ Type safety
- ✅ 100% consistency across application

### Test Before Complete:

**Standard Tests:**
- ✅ Happy path + invalid data + no permissions + edge cases
- ✅ Verify existing features still work
- ✅ Check performance and security

**PMS-Specific Tests:**
- ✅ Test with all user roles (Admin, HR, Manager, Employee, Reviewer)
- ✅ Test goal locking/unlocking
- ✅ Test weightage validation (must = 100%)
- ✅ Test workflow state transitions
- ✅ Test score calculations
- ✅ Test notification triggering
- ✅ Test with reviewer = manager scenario
- ✅ Test with closed/inactive cycles
- ✅ Test with maximum limits (7 competencies, 10 goals, 20 files)

### RED FLAGS - STOP & CLARIFY

If request involves:
- Removing security checks
- Hardcoding credentials
- Bypassing authentication
- Deleting audit logs
- "Temporary" security exceptions
- Direct cross-system DB access
- Executing user code
- Allowing goal edits after employee submission (violates core rule)
- Skipping reviewer approval
- Bypassing workflow states

→ **Explain security/business rule implications before proceeding**

## File Change Tracking (MANDATORY)

After ANY changes, list modified files with relative paths from project root:

**Files Updated:**
- `src/appraisals/goals/set.php` - [What changed]
- `src/includes/logic/GoalSetLogic.php` - [What changed]
- `src/includes/views/goals_set.php` - [What changed]
- `src/includes/styles/goals_set.css` - [What changed]
- `src/includes/AccessControl.php` - Added canSetGoals() method
- `docs/permission-models/PMS_PERMISSION_MODEL.md` - Documented goals.set permission

**Path Format:** Use forward slashes, include extension, show full relative path from project root

## Communication

### Progress Updates:
What was tried, what worked/didn't, surprises/blockers, next steps

### When Stuck:
Show what you tried, the error, suggest alternatives, ask specific questions

### Before Saying "Complete"

- ✅ All todos marked done
- ✅ Code follows existing patterns (from KaizenIMS where applicable)
- ✅ **File structure follows PHP_FILE_STRUCTURE_FRAMEWORK.md**
- ✅ No hardcoded values
- ✅ Comprehensive error handling
- ✅ **PMS business rules enforced** (weightage, locking, workflow states)
- ✅ Documentation updated (especially if added permissions or tables)
- ✅ Security maintained (permissions, CSRF, sanitization, prepared statements)
- ✅ Tests pass (all user roles, workflow states, edge cases)
- ✅ Activity logging added
- ✅ Notifications triggered if applicable
- ✅ Review written

---

## PMS Development Resources

**Key Documentation:**
- `docs/requirements/REQUIREMENTS.md` - Complete functional requirements
- `docs/design/er-diagrams/PMS_ER_DIAGRAM.md` - Database structure
- `docs/PRODUCTION_FOLDER_STRUCTURE.md` - File organization
- `docs/FOLDER_STRUCTURE_AND_PAGE_INVENTORY.md` - All pages and mockups needed
- `docs/PHP_FILE_STRUCTURE_FRAMEWORK.md` - 4-component structure
- `docs/PERMISSION_DEVELOPER_GUIDE.md` - Pattern C permission system
- `docs/NEW_MODULE_DEVELOPMENT_GUIDE.md` - Complete development workflow
- `docs/ui-guidelines/kaizen-ui-cheat-sheet.html` - UI components
- `docs/ui-guidelines/ui_ux_guidelines.md` - Design standards
- `docs/PROJECT_SETUP.md` - Setup guide
- `docs/PROGRESS_SUMMARY.md` - Current status

**Configuration:**
- `src/config.php` - App configuration
- KaizenAuth URL: https://auth.kaizenapps.co.in
- KaizenAuth App ID: kaizen_ams_dd6af5a5
- Database: kaizenap_ams_db

**Development Status:**
- Phase: Design (Mockups in progress)
- Next: Create mockups → Update ER diagram → Data model → Permission model → Component designs → Implementation

---

**When in doubt:** ASK → SIMPLE → SECURE → MAINTAINABLE → DOCUMENTED → **FOLLOW FRAMEWORK** → **ENFORCE BUSINESS RULES**
