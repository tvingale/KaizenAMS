# Review Appraisal (Reviewer Approval) - Mockup Explanation

**File:** `appraisals_review.html`
**User Role:** Reviewer
**Workflow Stage:** Step 8 (Approval/Rejection)
**Permission Required:** `appraisals.review` (via `canReviewAppraisal()`)

---

## 1. Design Rationale

**Comprehensive READ-ONLY View:** Reviewer sees complete appraisal including all ratings, scores, comments, and 360 feedback before making decision

**Side-by-Side Comparison:** Shows employee self-ratings vs manager ratings for easy comparison and anomaly detection

**Calculated Scores Prominent:** Goal Score, Competency Score, and Overall Rating displayed clearly for quick assessment

**Revision History Tracking:** Shows all previous rejections and comments to track improvement and revision progress

**Mandatory Revision Comments:** Requires minimum 20 characters to ensure reviewers provide specific, actionable feedback when rejecting

**Two Clear Actions:** Approve (green) or Request Revision (yellow) - no ambiguity

**Cannot Edit Ratings:** Reviewer provides oversight but cannot change ratings - ensures manager/employee ownership

---

## 2. Database Field Mappings

### Appraisal Overview (Read-Only Display)

| UI Element | Data Source | SQL |
|------------|-------------|-----|
| Employee Name | `employees.first_name`, `employees.last_name` | Display |
| Employee ID | `employees.employee_code` | Display |
| Designation | `employees.designation` | Display |
| Department | `departments.department_name` | via JOIN |
| Manager Name | Manager from `employees` | via JOIN |
| Appraisal Cycle | `appraisal_cycles.cycle_name` | via JOIN |
| Status | `appraisals.status` | Should be 'pending_review' |
| Revision Count | `appraisals.revision_count` | INT, default 0 |

**SQL to Fetch Appraisal Overview:**
```sql
SELECT
    a.appraisal_id,
    a.status,
    a.revision_count,
    a.goal_score,
    a.competency_score,
    a.overall_rating,
    a.manager_submitted_at,
    -- Employee details
    CONCAT(e.first_name, ' ', e.last_name) as employee_name,
    e.employee_code,
    e.designation,
    d.department_name,
    -- Manager details
    CONCAT(m.first_name, ' ', m.last_name) as manager_name,
    -- Cycle details
    ac.cycle_name
FROM appraisals a
JOIN employees e ON a.employee_id = e.employee_id
JOIN departments d ON e.department_id = d.department_id
JOIN employees m ON a.manager_id = m.employee_id
JOIN appraisal_cycles ac ON a.cycle_id = ac.cycle_id
WHERE a.appraisal_id = ?
    AND a.status = 'pending_review'
```

### Goals with Ratings (Read-Only)

| UI Element | Table.Field | Notes |
|------------|-------------|-------|
| Goal Title | `goals.goal_title` | Display |
| Goal Description | `goals.description` | Display |
| Weightage % | `goals.weightage_percentage` | Display |
| Employee Rating | `goal_ratings.rating` | rating_type='self' |
| Employee Comments | `goal_ratings.comments` | rating_type='self' |
| Manager Rating | `goal_ratings.rating` | rating_type='manager' |
| Manager Comments | `goal_ratings.comments` | rating_type='manager' |

**SQL for Goals with Ratings:**
```sql
SELECT
    g.goal_id,
    g.goal_title,
    g.description,
    g.weightage_percentage,
    -- Employee self-rating
    gr_self.rating as employee_rating,
    gr_self.comments as employee_comments,
    -- Manager rating
    gr_mgr.rating as manager_rating,
    gr_mgr.comments as manager_comments
FROM goals g
LEFT JOIN goal_ratings gr_self ON g.goal_id = gr_self.goal_id AND gr_self.rating_type = 'self'
LEFT JOIN goal_ratings gr_mgr ON g.goal_id = gr_mgr.goal_id AND gr_mgr.rating_type = 'manager'
WHERE g.appraisal_id = ?
    AND g.is_deleted = 0
ORDER BY g.goal_id ASC
```

### Competencies with Ratings (Read-Only)

| UI Element | Table.Field | Notes |
|------------|-------------|-------|
| Competency Name | `competencies_master.competency_name` | via employee_competencies |
| Description | `competencies_master.description` | Display |
| Category | `competencies_master.category` | Badge |
| Employee Rating | `competency_ratings.rating` | rating_type='self' |
| Employee Comments | `competency_ratings.comments` | rating_type='self' |
| Manager Rating | `competency_ratings.rating` | rating_type='manager' |
| Manager Comments | `competency_ratings.comments` | rating_type='manager' |

**SQL for Competencies with Ratings:**
```sql
SELECT
    cm.competency_id,
    cm.competency_name,
    cm.description,
    cm.category,
    -- Employee self-rating
    cr_self.rating as employee_rating,
    cr_self.comments as employee_comments,
    -- Manager rating
    cr_mgr.rating as manager_rating,
    cr_mgr.comments as manager_comments
FROM employee_competencies ec
JOIN competencies_master cm ON ec.competency_id = cm.competency_id
LEFT JOIN competency_ratings cr_self ON ec.competency_id = cr_self.competency_id
    AND cr_self.appraisal_id = ec.appraisal_id
    AND cr_self.rating_type = 'self'
LEFT JOIN competency_ratings cr_mgr ON ec.competency_id = cr_mgr.competency_id
    AND cr_mgr.appraisal_id = ec.appraisal_id
    AND cr_mgr.rating_type = 'manager'
WHERE ec.appraisal_id = ?
    AND ec.is_deleted = 0
ORDER BY cm.category, cm.competency_name
```

### 360 Feedback (Read-Only, If Available)

| UI Element | Table.Field | Notes |
|------------|-------------|-------|
| Reviewer Name | `employees` name | via feedback_360.reviewer_id |
| Submitted Date | `feedback_360.submitted_at` | TIMESTAMP |
| Goal Ratings | `feedback_360.goal_ratings` | JSON |
| Competency Ratings | `feedback_360.competency_ratings` | JSON |
| Overall Comments | `feedback_360.overall_comments` | TEXT |

**SQL for 360 Feedback:**
```sql
SELECT
    f360.feedback_360_id,
    CONCAT(e.first_name, ' ', e.last_name) as reviewer_name,
    e.designation as reviewer_designation,
    f360.goal_ratings,
    f360.competency_ratings,
    f360.overall_comments,
    f360.submitted_at
FROM feedback_360 f360
JOIN employees e ON f360.reviewer_id = e.employee_id
WHERE f360.appraisal_id = ?
    AND f360.status = 'completed'
ORDER BY f360.submitted_at DESC
```

### Calculated Scores (Read-Only)

| UI Element | Table.Field | Calculation |
|------------|-------------|-------------|
| Goal Score | `appraisals.goal_score` | Weighted average of manager goal ratings |
| Competency Score | `appraisals.competency_score` | Simple average of manager competency ratings |
| Overall Rating | `appraisals.overall_rating` | (Goal Score + Competency Score) / 2 |

### Supporting Documents (Read-Only)

| UI Element | Table.Field | Notes |
|------------|-------------|-------|
| File Name | `appraisal_documents.file_name` | Display |
| File Size | `appraisal_documents.file_size` | Display in KB/MB |
| Upload Date | `appraisal_documents.uploaded_at` | Display |
| Download Link | `appraisal_documents.file_path` | Download URL |

**SQL for Documents:**
```sql
SELECT
    document_id,
    file_name,
    file_size,
    file_path,
    uploaded_at
FROM appraisal_documents
WHERE appraisal_id = ?
    AND is_deleted = 0
ORDER BY uploaded_at DESC
```

### Revision History (Read-Only)

| UI Element | Table.Field | Notes |
|------------|-------------|-------|
| Revision Number | Calculated | revision_count |
| Action | `appraisal_revisions.action` | 'approved' or 'revision_requested' |
| Reviewer Name | `employees` name | via appraisal_revisions.reviewer_id |
| Comments | `appraisal_revisions.comments` | TEXT |
| Date | `appraisal_revisions.created_at` | TIMESTAMP |

**SQL for Revision History:**
```sql
SELECT
    ar.revision_id,
    ar.action,
    ar.comments,
    ar.created_at,
    CONCAT(e.first_name, ' ', e.last_name) as reviewer_name
FROM appraisal_revisions ar
JOIN employees e ON ar.reviewer_id = e.employee_id
WHERE ar.appraisal_id = ?
ORDER BY ar.created_at DESC
```

### Save Reviewer Decision

**Approve Appraisal:**
```sql
-- 1. Insert into appraisal_revisions
INSERT INTO appraisal_revisions (
    appraisal_id,
    reviewer_id,
    action,
    comments,
    created_at
) VALUES (
    ?, -- appraisal_id
    ?, -- reviewer_id (current user)
    'approved',
    'Appraisal approved', -- Standard message or optional comments
    NOW()
);

-- 2. Update appraisals status
UPDATE appraisals
SET status = 'approved',
    approved_at = NOW(),
    approved_by = ?
WHERE appraisal_id = ?
    AND status = 'pending_review';
```

**Request Revision:**
```sql
-- 1. Insert into appraisal_revisions
INSERT INTO appraisal_revisions (
    appraisal_id,
    reviewer_id,
    action,
    comments,
    created_at
) VALUES (
    ?, -- appraisal_id
    ?, -- reviewer_id (current user)
    'revision_requested',
    ?, -- Mandatory reviewer comments (min 20 chars)
    NOW()
);

-- 2. Update appraisals status and increment revision count
UPDATE appraisals
SET status = 'revision_requested',
    revision_count = revision_count + 1
WHERE appraisal_id = ?
    AND status = 'pending_review';
```

---

## 3. Business Logic & Validation

### Access Control

**Permission:** Reviewer must have `appraisals.review` permission (via `canReviewAppraisal()`)

**Reviewer Verification:**
```php
if (!$accessControl->canReviewAppraisal()) {
    header('Location: ../dashboard.php?error=access_denied');
    exit;
}

// Optional: Verify reviewer is assigned to this appraisal
// In Phase 1, any user with reviewer role can review any appraisal
// In Phase 2, implement assigned reviewer concept
```

### Business Rules

**1. Appraisal Must Be in 'pending_review' Status:**
```php
if ($appraisal['status'] != 'pending_review') {
    $_SESSION['error_message'] = 'This appraisal is not pending review.';
    header('Location: ../appraisals/list.php');
    exit;
}
```

**2. Manager Cannot Review Own Team's Appraisals (Optional Rule):**
```php
// Prevent conflict of interest
if ($appraisal['manager_id'] == $employeeId) {
    $_SESSION['error_message'] = 'You cannot review appraisals for your own team members.';
    header('Location: ../appraisals/list.php');
    exit;
}
```

**3. Revision Comments Mandatory (Minimum 20 Characters):**
```php
if ($action == 'request_revision') {
    if (empty($comments) || strlen(trim($comments)) < 20) {
        $errors[] = 'Revision comments must be at least 20 characters.';
    }
}
```

**4. Approval Comments Optional:**
```php
// Comments are optional when approving
// System can use default message: "Appraisal approved"
```

**5. Cannot Approve/Reject Twice:**
```php
// Status check prevents duplicate actions
// Once status changes from 'pending_review', cannot resubmit
```

**6. Track Revision Count:**
```php
// Increment revision_count only on rejection
// Helps identify appraisals stuck in revision loop
```

**7. Maximum Revisions (Optional Limit):**
```php
if ($appraisal['revision_count'] >= 3) {
    // After 3 rejections, escalate to HR or auto-approve
    $_SESSION['warning_message'] = 'This appraisal has been revised 3 times. Consider escalating to HR.';
}
```

---

## 4. Workflow Context

### Previous Steps
- Step 1-5: Goal setting, self-assessment, manager rating
- Step 6-7: Optional 360 feedback requested and received
- Step 8: Manager submitted appraisal for review (status → 'pending_review')

### Current Step
**Step 8: Reviewer Approval/Rejection**
- Reviewer views complete appraisal (READ-ONLY)
- Reviews all ratings, scores, comments, 360 feedback
- Makes decision: Approve or Request Revision
- If approved → Appraisal proceeds to sharing with employee
- If rejected → Manager must revise and resubmit

### Next Steps
**If Approved:**
- Status: `pending_review` → `approved`
- Manager receives notification: "Appraisal approved - ready to share with employee"
- Manager can now share appraisal with employee (status → `shared`)

**If Revision Requested:**
- Status: `pending_review` → `revision_requested`
- Manager receives notification with reviewer comments
- Manager must revise and resubmit (status → `pending_review` again)
- Revision count increments

### Entry Points
1. From Reviewer Dashboard → "Pending Reviews" → Click appraisal
2. From notification → Click "Review Appraisal" link
3. From appraisal list → "Review" button

### Exit Points
1. After approval → Redirect to reviewer dashboard with success message
2. After rejection → Redirect to reviewer dashboard with success message
3. Back button → Return to pending reviews list

---

## 5. Component Breakdown

### 4-Component Structure

**1. Controller:** `src/appraisals/review.php` (max 150 lines)
- Authenticate user using KaizenSSO
- Check `canReviewAppraisal()` permission
- Fetch appraisal details with all ratings
- Verify status = 'pending_review'
- Handle approve/reject actions
- Create Logic class instance
- Render view with data

**2. Logic Class:** `src/includes/logic/AppraisalReviewLogic.php` (max 500 lines)

**Methods:**
```php
class AppraisalReviewLogic {
    private $db;
    private $employeeId;

    public function __construct($db, $employeeId) {
        $this->db = $db;
        $this->employeeId = $employeeId;
    }

    /**
     * Get complete appraisal details for review
     */
    public function getAppraisalForReview($appraisalId) {
        // Returns: employee info, manager info, cycle info, scores, status, revision count
    }

    /**
     * Get goals with both self and manager ratings
     */
    public function getGoalsWithRatings($appraisalId) {
        // Returns: array of goals with employee_rating, employee_comments, manager_rating, manager_comments
    }

    /**
     * Get competencies with both self and manager ratings
     */
    public function getCompetenciesWithRatings($appraisalId) {
        // Returns: array of competencies with ratings from both sides
    }

    /**
     * Get 360 feedback (if available)
     */
    public function get360Feedback($appraisalId) {
        // Returns: array of completed 360 feedback with reviewer names, ratings, comments
    }

    /**
     * Get supporting documents
     */
    public function getDocuments($appraisalId) {
        // Returns: array of uploaded documents
    }

    /**
     * Get revision history
     */
    public function getRevisionHistory($appraisalId) {
        // Returns: array of all previous reviewer decisions (approve/reject) with comments
    }

    /**
     * Validate revision request
     */
    public function validateRevisionRequest($comments) {
        // Checks: comments not empty, >= 20 characters
        // Returns: array of errors (empty if valid)
    }

    /**
     * Approve appraisal
     */
    public function approveAppraisal($appraisalId) {
        // 1. Verify status = 'pending_review'
        // 2. Begin transaction
        // 3. Insert into appraisal_revisions (action='approved')
        // 4. Update appraisals (status='approved', approved_at, approved_by)
        // 5. Create notification for manager
        // 6. Log activity
        // 7. Commit transaction
        // Returns: success boolean + message
    }

    /**
     * Request revision (reject)
     */
    public function requestRevision($appraisalId, $comments) {
        // 1. Validate comments
        // 2. Verify status = 'pending_review'
        // 3. Begin transaction
        // 4. Insert into appraisal_revisions (action='revision_requested', comments)
        // 5. Update appraisals (status='revision_requested', revision_count++)
        // 6. Create notification for manager with reviewer comments
        // 7. Log activity
        // 8. Commit transaction
        // Returns: success boolean + message
    }

    /**
     * Check if reviewer is manager of this appraisal (conflict check)
     */
    public function isManagerConflict($appraisalId) {
        // Returns: boolean (true if current user is manager of this appraisal)
    }
}
```

**3. View Template:** `src/includes/views/appraisal_review.php` (max 500 lines)
- Employee info banner with revision count badge
- Complete READ-ONLY appraisal view
  - Goals section (side-by-side: self vs manager)
  - Competencies section (side-by-side: self vs manager)
  - 360 feedback section (if available)
  - Calculated scores section
  - Supporting documents
- Revision history section
- Action buttons (Approve, Request Revision)
- Approval confirmation modal
- Revision request modal with comments textarea

**Required Variables (from controller):**
```php
// Required variables:
// $appraisal - Array with employee info, manager info, scores, status, revision_count
// $goals - Array of goals with self and manager ratings
// $competencies - Array of competencies with self and manager ratings
// $feedback360 - Array of 360 feedback (empty if none)
// $documents - Array of uploaded documents
// $revisionHistory - Array of previous reviewer decisions
// $canReview - Boolean permission check result
// $logic - Instance of AppraisalReviewLogic
```

**4. CSS File:** `src/includes/styles/appraisal_review.css`
- Side-by-side comparison layout
- Color-coded ratings (blue for employee, red for manager, green for scores)
- Revision history timeline
- Document grid
- Action button styling
- Responsive design

---

## 6. Error Handling

### Client-Side Validation (JavaScript)

**1. Empty Revision Comments:**
- Disable "Confirm" button in rejection modal until >= 20 characters entered
- Show character counter in real-time
- Turn red if under minimum

**2. Confirmation Required:**
- Show warning modals for both approve and reject actions
- Explain consequences before proceeding

### Server-Side Validation (PHP)

**1. Permission Denied:**
```php
if (!$accessControl->canReviewAppraisal()) {
    header('Location: ../dashboard.php?error=access_denied');
    exit;
}
```

**2. Invalid Status:**
```php
if ($appraisal['status'] != 'pending_review') {
    $_SESSION['error_message'] = 'This appraisal cannot be reviewed at this time.';
    header('Location: ../appraisals/list.php');
    exit;
}
```

**3. Manager Conflict (Optional):**
```php
if ($logic->isManagerConflict($appraisalId)) {
    $_SESSION['error_message'] = 'You cannot review your own team member\'s appraisal.';
    header('Location: ../appraisals/list.php');
    exit;
}
```

**4. Invalid Revision Comments:**
```php
$errors = $logic->validateRevisionRequest($comments);
if (!empty($errors)) {
    $_SESSION['error_message'] = implode(' ', $errors);
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;
}
```

**5. Database Errors:**
```php
try {
    $result = $logic->approveAppraisal($appraisalId);
} catch (Exception $e) {
    error_log('Appraisal Approval Error: ' . $e->getMessage());
    $_SESSION['error_message'] = 'An error occurred. Please try again.';
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;
}
```

---

## 7. Notifications & Logging

### Notifications Sent

**1. To Manager (On Approval):**
- **Type:** `appraisal_approved`
- **Text:** "Your appraisal for [Employee Name] has been approved by [Reviewer Name]. You can now share it with the employee."
- **Action Link:** `/appraisals/view.php?id={appraisal_id}`

**2. To Manager (On Revision Request):**
- **Type:** `appraisal_revision_requested`
- **Text:** "[Reviewer Name] has requested revisions for [Employee Name]'s appraisal. Comments: [Reviewer Comments]"
- **Action Link:** `/appraisals/rate.php?id={appraisal_id}`

**3. Optional: To HR/Admin (On Multiple Revisions):**
- **Type:** `appraisal_multiple_revisions`
- **Text:** "[Employee Name]'s appraisal has been revised [X] times. Please review."
- **Action Link:** `/appraisals/view.php?id={appraisal_id}`

### Activity Logging

**Approval:**
```sql
INSERT INTO activity_log (
    employee_id,
    action,
    module,
    record_id,
    details,
    ip_address,
    user_agent,
    created_at
) VALUES (
    ?, -- reviewer_id
    'appraisal_approved',
    'appraisals',
    ?, -- appraisal_id
    JSON_OBJECT(
        'appraisal_id', ?,
        'employee_id', ?,
        'employee_name', ?,
        'goal_score', ?,
        'competency_score', ?,
        'overall_rating', ?
    ),
    ?,
    ?,
    NOW()
)
```

**Revision Request:**
```sql
INSERT INTO activity_log (
    employee_id,
    action,
    module,
    record_id,
    details,
    ip_address,
    user_agent,
    created_at
) VALUES (
    ?, -- reviewer_id
    'appraisal_revision_requested',
    'appraisals',
    ?, -- appraisal_id
    JSON_OBJECT(
        'appraisal_id', ?,
        'employee_id', ?,
        'employee_name', ?,
        'revision_count', ?,
        'reviewer_comments', ?
    ),
    ?,
    ?,
    NOW()
)
```

---

## 8. Performance Considerations

### Database Optimization

**1. Single Complex Query:**
```php
// Fetch appraisal, goals, competencies, 360 feedback, documents in one query using JOINs
// Reduces database round trips from 6 queries to 1
```

**2. Index on appraisals:**
```sql
CREATE INDEX idx_appraisals_status_reviewer ON appraisals(status);
```

**3. Index on appraisal_revisions:**
```sql
CREATE INDEX idx_revisions_appraisal ON appraisal_revisions(appraisal_id);
```

### Frontend Performance

**1. Lazy Load 360 Feedback Section:**
- Only load if 360 feedback exists
- Reduces initial page load time

**2. Collapsible Sections:**
- Goals, competencies, 360 feedback, documents, revision history all collapsible
- Load collapsed by default, expand on click

---

## 9. Testing Checklist

### Functional Testing

- [ ] **Reviewer can access pending review appraisals**
- [ ] **Non-reviewers cannot access**
- [ ] **Complete appraisal displayed (goals, competencies, scores, documents)**
- [ ] **Side-by-side comparison visible** (self vs manager ratings)
- [ ] **360 feedback shown if available**
- [ ] **Revision history shown if exists**
- [ ] **Revision count badge displays correctly**
- [ ] **Approve button works**
  - [ ] Confirmation modal appears
  - [ ] Approval inserts into appraisal_revisions
  - [ ] Status changes to 'approved'
  - [ ] Notification sent to manager
  - [ ] Activity logged
  - [ ] Redirect to dashboard
- [ ] **Request Revision button works**
  - [ ] Modal appears with comments textarea
  - [ ] Character counter updates in real-time
  - [ ] Validation prevents submission if < 20 chars
  - [ ] Revision inserts into appraisal_revisions
  - [ ] Status changes to 'revision_requested'
  - [ ] Revision count increments
  - [ ] Notification sent to manager with comments
  - [ ] Activity logged
  - [ ] Redirect to dashboard

### Edge Cases

- [ ] **Appraisal not in 'pending_review' status** → Access denied
- [ ] **Manager tries to review own team** → Conflict warning (optional)
- [ ] **Appraisal already approved** → Cannot review again
- [ ] **Multiple reviewers** → Ensure only one can approve
- [ ] **Revision count = 3** → Warning/escalation
- [ ] **No 360 feedback** → Section hidden or shows empty state
- [ ] **No documents** → Section hidden or shows empty state

### Permission Testing

- [ ] **Reviewer role** → Can review appraisals
- [ ] **Manager role** → Cannot review (unless also has reviewer role)
- [ ] **Employee role** → Cannot review
- [ ] **HR/Admin role** → Can review (if permission granted)

### UI/UX Testing

- [ ] **Responsive design** (mobile, tablet, desktop)
- [ ] **Side-by-side layout clear**
- [ ] **Color coding consistent** (blue=employee, red=manager, green=scores)
- [ ] **Modals open/close properly**
- [ ] **Character counter accurate**
- [ ] **Validation errors clear**
- [ ] **Success messages display**

### Integration Testing

- [ ] **Notification system integration**
- [ ] **Activity logging integration**
- [ ] **KaizenSSO authentication**
- [ ] **Permission system integration**

---

## 10. Future Enhancements

### Phase 2 Enhancements

**1. Assigned Reviewer:**
- Instead of any reviewer, assign specific reviewer per appraisal
- Track who is responsible for each review

**2. Multiple Reviewer Approval:**
- Require approval from 2+ reviewers
- Implement voting/consensus mechanism

**3. Reviewer Comments on Ratings:**
- Allow reviewer to add comments to specific goals/competencies
- Visible to manager and employee as feedback

**4. Calibration Sessions:**
- Group multiple appraisals for comparative review
- Ensure consistency in ratings across department

**5. Reviewer Workload Dashboard:**
- Show pending reviews count
- Sort by priority (overdue, revision count, etc.)

**6. Auto-Escalation:**
- If reviewer doesn't act within X days, escalate to senior reviewer

**7. Reviewer Analytics:**
- Track approval vs rejection rate per reviewer
- Identify overly lenient or strict reviewers

**8. Inline Editing (Phase 3):**
- Allow reviewer to adjust ratings if major discrepancies found
- Requires approval from manager

**9. Rejection Templates:**
- Pre-defined rejection reasons
- Common feedback templates for efficiency

**10. Comparison with Historical Data:**
- Show employee's previous appraisal scores
- Identify trends (improving, declining, stagnant)

---

## Key Takeaways

**Critical Features:**
- Comprehensive READ-ONLY view of complete appraisal
- Side-by-side comparison (self vs manager ratings)
- Mandatory revision comments (min 20 chars)
- Revision tracking and history
- Two clear actions: Approve or Request Revision

**Database Operations:**
- Insert into `appraisal_revisions` table
- Update `appraisals.status` ('approved' or 'revision_requested')
- Increment `appraisals.revision_count` on rejection
- Notification to manager
- Activity logging

**Validation Rules:**
- Status must be 'pending_review'
- Revision comments mandatory and >= 20 characters
- Cannot approve/reject same appraisal twice

**Workflow Impact:**
- Approval → Manager can share with employee
- Rejection → Manager must revise and resubmit
- Revision count tracks improvement iterations
