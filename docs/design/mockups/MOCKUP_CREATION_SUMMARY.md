# AMS Appraisal Workflow Mockups - Creation Summary

**Date:** 2025-11-09
**Status:** In Progress
**Total Files Required:** 14 files (7 mockups + 7 explanations)

---

## Files Created (Completed)

### 1. Employee Self-Assessment ✅
**Mockup:** `appraisals_self_assess.html` - **COMPLETED**
**Explanation:** `appraisals_self_assess_EXPLANATION.md` - **COMPLETED**

**Key Features:**
- Real-time progress indicator (goals rated, competencies rated, documents uploaded)
- Side-by-side goal and competency rating sections (1-5 scale)
- Visual rating buttons with descriptions (Poor, Below, Meets, Exceeds, Outstanding)
- Document upload section (max 20 files, 10MB each)
- Mandatory comments for competencies, optional for goals
- Prominent warning about goal locking after submission
- Confirmation modal before final submit
- Save as draft functionality
- Status change: `in_progress` → `employee_submitted`
- Goal locking: `goals_locked = 1` (permanent)

**Database Tables:**
- `appraisals` (status update, goals_locked flag)
- `goals` (read)
- `goal_ratings` (insert/update with rating_type='self')
- `employee_competencies` (read)
- `competency_ratings` (insert/update with rating_type='self')
- `appraisal_documents` (insert)

---

### 2. Manager Rating ✅
**Mockup:** `appraisals_rate.html` - **COMPLETED**
**Explanation:** `appraisals_rate_EXPLANATION.md` - **IN PROGRESS**

**Key Features:**
- Side-by-side comparison layout (employee self-rating vs manager rating)
- Employee's self-rating displayed prominently with comments
- Manager rating section with 1-5 scale buttons
- Auto-calculated performance scores:
  - Goal Score (weighted average)
  - Competency Score (simple average)
  - Overall Rating
- View employee's uploaded documents
- Optional: Link to request 360 feedback before submission
- Mandatory comments for competencies, optional for goals
- Status change: `employee_submitted` → `manager_rating`
- Calculate and save scores after submission

**Database Tables:**
- `appraisals` (status update, goal_score, competency_score)
- `goals` + `goal_ratings` (read self-ratings, insert manager ratings)
- `employee_competencies` + `competency_ratings` (read self, insert manager)
- `appraisal_documents` (read)

---

## Files Pending (To Be Created)

### 3. Request 360 Feedback
**Mockup:** `appraisals_360_request.html` - **PENDING**
**Explanation:** `appraisals_360_request_EXPLANATION.md` - **PENDING**

**Key Features Planned:**
- Search and select peer reviewers (employees)
- Minimum 1, maximum 5 reviewers
- Cannot select self or the appraised employee
- Show selected reviewers with remove option
- Send notifications to selected reviewers
- Permission: `feedback.request_360`

**Database Tables:**
- `employees` (search for reviewers)
- `feedback_360` (insert with status='requested')
- `notifications` (send to reviewers)

---

### 4. Provide 360 Feedback
**Mockup:** `appraisals_360_provide.html` - **PENDING**
**Explanation:** `appraisals_360_provide_EXPLANATION.md` - **PENDING**

**Key Features Planned:**
- Peer reviewer provides feedback for colleague
- Shows colleague's goals and competencies (READ-ONLY, no ratings visible)
- Rate goals (1-5, optional comments)
- Rate competencies (1-5, MANDATORY comments)
- Overall comments section
- Feedback is NAMED (not anonymous)
- Permission: `feedback.provide_360`

**Database Tables:**
- `feedback_360` (update with ratings JSON, comments, status='completed')
- `goals` (read)
- `employee_competencies` + `competencies_master` (read)

---

### 5. Reviewer Review & Approval
**Mockup:** `appraisals_review.html` - **PENDING**
**Explanation:** `appraisals_review_EXPLANATION.md` - **PENDING**

**Key Features Planned:**
- Complete READ-ONLY view of appraisal
- Shows: goals, competencies, self-ratings, manager ratings, 360 feedback, scores
- Two actions: Approve or Reject with comments
- Rejection allows unlimited revisions (all tracked)
- Reviewer cannot edit ratings (comments only)
- If manager = reviewer, review step still required
- Track revision count
- Permission: `appraisal.review`
- Status: `pending_review` → `approved` OR `revision_requested`

**Database Tables:**
- Complete appraisal data (all tables joined)
- `appraisal_revisions` (insert with action='approved'/'rejected')
- `appraisals` (status update, increment revision_count if rejected)

---

### 6. Employee Acknowledgment
**Mockup:** `appraisals_acknowledge.html` - **PENDING**
**Explanation:** `appraisals_acknowledge_EXPLANATION.md` - **PENDING**

**Key Features Planned:**
- Employee views final appraisal (READ-ONLY)
- Shows: all ratings, scores, 360 feedback, reviewer comments
- Acknowledge button with confirmation
- Optional: Employee comments on appraisal
- Permission: `appraisal.acknowledge`
- Status: `shared` → `acknowledged`

**Database Tables:**
- Complete appraisal data (all tables)
- `appraisals` (status update, acknowledged_at timestamp, employee_comments)

---

### 7. View Complete Appraisal
**Mockup:** `appraisals_view.html` - **PENDING**
**Explanation:** `appraisals_view_EXPLANATION.md` - **PENDING**

**Key Features Planned:**
- Comprehensive READ-ONLY view of entire appraisal
- Accessible by: Employee (own), Manager (team), Reviewer (assigned), HR/Admin (all)
- Sections:
  - Employee information banner
  - Goals with all ratings (self, manager, 360 if available)
  - Competencies with all ratings
  - 360 feedback results (if requested)
  - Calculated scores
  - Timeline/history of workflow stages
  - Uploaded documents
  - Reviewer comments and revision history
- Print/Export button
- Permission: varies by role

**Database Tables:**
- All appraisal-related tables joined
- `appraisal_revisions` (history)
- `activity_logs` (audit trail)

---

## Design Consistency Across All Mockups

All mockups follow these standards:

### UI Pattern
- Fixed top navbar (60px height)
- Collapsible left sidebar (240px width)
- Kaizen Red (#C53A3A) as primary color
- Bootstrap 5-inspired components
- Font Awesome 6 icons
- Responsive design (mobile-friendly)

### Employee Info Banner
- Gradient background (brand-primary to brand-primary-dark)
- Avatar with initials
- Employee name, code, designation, cycle name

### Rating Scale (Consistent 1-5)
- 1 = Poor
- 2 = Below Expectations
- 3 = Meets Expectations
- 4 = Exceeds Expectations
- 5 = Outstanding

### Visual Rating Buttons
- Large clickable buttons (not radio inputs)
- Selected state: full brand-primary background
- Hover state: subtle highlight

### Form Patterns
- CSRF token validation
- Client-side validation (JavaScript)
- Server-side validation (documented in explanation)
- Success/error alerts
- Confirmation modals for irreversible actions

### Explanation File Structure
All explanation files follow this 10-section format:

1. **Design Rationale** - Why the page exists, key design decisions
2. **Database Field Mappings** - UI element → table.field → SQL queries
3. **Business Logic & Validation** - Access control, validation rules, state management
4. **User Workflow Context** - Where it fits, entry points
5. **Component Breakdown** - 4-component structure (Controller, Logic, View, CSS)
6. **Error Handling** - Client/server errors, error display
7. **Notifications & Activity Logging** - Triggers, logs
8. **Performance Considerations** - Query optimization, caching
9. **Testing Checklist** - Functional, permission, workflow, edge case tests
10. **Future Enhancements** - Ideas for improvement

---

## Next Steps

To complete the remaining 10 files:

1. Create `appraisals_rate_EXPLANATION.md` (complete the explanation for manager rating)
2. Create `appraisals_360_request.html` + explanation
3. Create `appraisals_360_provide.html` + explanation
4. Create `appraisals_review.html` + explanation
5. Create `appraisals_acknowledge.html` + explanation
6. Create `appraisals_view.html` + explanation

---

## File Locations

All files are located in:
```
C:\Users\tejas\Documents\Apps\PMS\docs\design\mockups\
```

**Naming Convention:**
- Mockups: `appraisals_{action}.html`
- Explanations: `appraisals_{action}_EXPLANATION.md`

---

## Database Schema Reference

All mockups reference these core tables:

- `appraisals` - Main appraisal records
- `appraisal_cycles` - Performance review cycles
- `goals` - Employee goals with weightage
- `goal_ratings` - Ratings for goals (self, manager)
- `competencies_master` - Organization competency library
- `employee_competencies` - Competencies assigned to appraisal
- `competency_ratings` - Ratings for competencies
- `feedback_360` - 360-degree feedback
- `appraisal_revisions` - Reviewer approval history
- `appraisal_documents` - Uploaded files
- `employees` - Employee master
- `departments` - Department structure
- `notifications` - User notifications
- `activity_logs` - Audit trail

---

## Permission Model Reference

All mockups use **Pattern C** (semantic canXxx() methods):

- `canSetGoals()` - Manager setting goals/competencies
- `canSubmitSelfAssessment()` - Employee self-assessment
- `canRateEmployee()` - Manager rating
- `canRequest360Feedback()` - Request peer feedback
- `canProvide360Feedback()` - Provide peer feedback
- `canReviewAppraisal()` - Reviewer approval
- `canAcknowledgeAppraisal()` - Employee acknowledgment
- `canViewAppraisal()` - View complete appraisal (role-based)

---

## Workflow Status Progression

```
goal_setting → in_progress → employee_submitted → manager_rating →
pending_review → [revision_requested → manager_rating] → approved →
shared → acknowledged → closed
```

---

## Technical Notes

### File Structure Framework
All pages follow the **4-component structure**:

1. **Controller** (`src/appraisals/{action}.php`) - Max 150 lines
2. **Logic Class** (`src/includes/logic/{Action}Logic.php`) - Max 500 lines
3. **View Template** (`src/includes/views/appraisals_{action}.php`) - Max 500 lines
4. **CSS File** (`src/includes/styles/appraisals_{action}.css`)

### Security Requirements
- KaizenSSO authentication
- Pattern C permission checks
- CSRF token validation
- Input sanitization
- Prepared statements for SQL
- Activity logging
- Error handling

---

## Usage

These mockups serve as:

1. **Visual Reference** - UI/UX for developers
2. **Functional Specification** - What the page does
3. **Database Guide** - Exact SQL queries to use
4. **Validation Reference** - All rules documented
5. **Testing Checklist** - What to test before deployment

---

**Created By:** Claude (Anthropic)
**Project:** Performance Management System (PMS)
**Tech Stack:** PHP 7.4+, MySQL 8.0+, Bootstrap 5, jQuery
