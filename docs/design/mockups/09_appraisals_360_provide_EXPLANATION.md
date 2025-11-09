# Provide 360-Degree Feedback - Mockup Explanation

**File:** `appraisals_360_provide.html`
**User Role:** Any Employee (selected as reviewer)
**Workflow Stage:** Peer Feedback (Step 7)
**Permission Required:** `feedback.provide_360` (via `canProvide360Feedback()`)

---

## 1. Design Rationale

**Named Feedback (Not Anonymous):** Promotes accountability and constructive feedback with reviewer's name visible

**Read-Only Goals/Competencies:** Reviewer sees what manager set but cannot modify them

**Mandatory Competency Comments:** Ensures specific, actionable feedback (minimum 10 characters)

**Optional Goal Comments:** Encourages but doesn't force comments on goals (peers may not have visibility into all goal achievements)

**Save as Draft:** Allows reviewers to complete feedback in multiple sessions

**Progress Indicator:** Shows completion status to encourage full feedback

**Overall Comments Section:** Provides space for holistic feedback beyond individual items

---

## 2. Database Field Mappings

### Feedback Request Details (Read-Only Display)

| UI Element | Data Source | SQL |
|------------|-------------|-----|
| Employee Name | `employees.first_name`, `employees.last_name` | Display |
| Employee ID | `employees.employee_code` | Display |
| Designation | `employees.designation` | Display |
| Department | `departments.department_name` | via JOIN |
| Appraisal Cycle | `appraisal_cycles.cycle_name` | via JOIN |
| Requested By | Manager name from `employees` | via JOIN |
| Reviewer Name | Current user from `employees` | Session + JOIN |

**SQL to Fetch Feedback Request Details:**
```sql
SELECT
    f360.feedback_360_id,
    f360.appraisal_id,
    f360.status,
    -- Employee being appraised
    CONCAT(e.first_name, ' ', e.last_name) as employee_name,
    e.employee_code,
    e.designation,
    d.department_name,
    -- Appraisal details
    ac.cycle_name,
    a.status as appraisal_status,
    -- Requesting manager
    CONCAT(m.first_name, ' ', m.last_name) as manager_name,
    -- Reviewer (current user)
    CONCAT(r.first_name, ' ', r.last_name) as reviewer_name
FROM feedback_360 f360
JOIN appraisals a ON f360.appraisal_id = a.appraisal_id
JOIN employees e ON a.employee_id = e.employee_id
JOIN departments d ON e.department_id = d.department_id
JOIN appraisal_cycles ac ON a.cycle_id = ac.cycle_id
JOIN employees m ON a.manager_id = m.employee_id
JOIN employees r ON f360.reviewer_id = r.employee_id
WHERE f360.feedback_360_id = ?
    AND f360.reviewer_id = ? -- Current user must be the assigned reviewer
    AND f360.status IN ('requested', 'in_progress')
```

### Goals (Read-Only Display)

| UI Element | Data Source | Notes |
|------------|-------------|-------|
| Goal Title | `goals.goal_title` | Display only |
| Goal Description | `goals.description` | Display only |
| Weightage % | `goals.weightage_percentage` | Display only |

**SQL for Goals:**
```sql
SELECT
    goal_id,
    goal_title,
    description,
    weightage_percentage
FROM goals
WHERE appraisal_id = ?
    AND is_deleted = 0
ORDER BY goal_id ASC
```

### Competencies (Read-Only Display)

| UI Element | Data Source | Notes |
|------------|-------------|-------|
| Competency Name | `competencies_master.competency_name` | via employee_competencies |
| Description | `competencies_master.description` | Display only |
| Category | `competencies_master.category` | Display as badge |

**SQL for Competencies:**
```sql
SELECT
    cm.competency_id,
    cm.competency_name,
    cm.description,
    cm.category
FROM employee_competencies ec
JOIN competencies_master cm ON ec.competency_id = cm.competency_id
WHERE ec.appraisal_id = ?
    AND ec.is_deleted = 0
ORDER BY cm.category, cm.competency_name
```

### Save 360 Feedback Data

| UI Element | Table.Field | Notes |
|------------|-------------|-------|
| Goal Ratings | `feedback_360.goal_ratings` | JSON field |
| Competency Ratings | `feedback_360.competency_ratings` | JSON field |
| Overall Comments | `feedback_360.overall_comments` | TEXT |
| Status | `feedback_360.status` | 'in_progress' (draft) or 'completed' (submit) |
| Submitted At | `feedback_360.submitted_at` | TIMESTAMP (only on submit) |

**JSON Structure for Goal Ratings:**
```json
{
  "1": {
    "goal_id": 1,
    "rating": 4,
    "comments": "Excellent progress on microservices migration..."
  },
  "2": {
    "goal_id": 2,
    "rating": 5,
    "comments": "Outstanding code quality improvements"
  }
}
```

**JSON Structure for Competency Ratings:**
```json
{
  "1": {
    "competency_id": 1,
    "rating": 5,
    "comments": "Demonstrates exceptional technical expertise in system design and architecture"
  },
  "2": {
    "competency_id": 2,
    "rating": 4,
    "comments": "Great team player, always willing to help colleagues and share knowledge"
  }
}
```

**Update SQL (Save as Draft):**
```sql
UPDATE feedback_360
SET
    goal_ratings = ?,
    competency_ratings = ?,
    overall_comments = ?,
    status = 'in_progress',
    updated_at = NOW()
WHERE feedback_360_id = ?
    AND reviewer_id = ? -- Verify ownership
    AND status IN ('requested', 'in_progress')
```

**Update SQL (Submit):**
```sql
UPDATE feedback_360
SET
    goal_ratings = ?,
    competency_ratings = ?,
    overall_comments = ?,
    status = 'completed',
    submitted_at = NOW(),
    updated_at = NOW()
WHERE feedback_360_id = ?
    AND reviewer_id = ? -- Verify ownership
    AND status IN ('requested', 'in_progress')
```

---

## 3. Business Logic & Validation

### Access Control

**Permission:** Reviewer must have `feedback.provide_360` permission (via `canProvide360Feedback()`)

**Reviewer Verification:**
```php
if (!$accessControl->canProvide360Feedback()) {
    header('Location: ../dashboard.php?error=access_denied');
    exit;
}

// Verify current user is the assigned reviewer
if ($feedbackRequest['reviewer_id'] != $employeeId) {
    header('Location: ../dashboard.php?error=not_your_feedback');
    exit;
}
```

### Business Rules

**1. All Goals Must Be Rated:**
```php
foreach ($goals as $goal) {
    if (!isset($goalRatings[$goal['goal_id']]) || empty($goalRatings[$goal['goal_id']]['rating'])) {
        $errors[] = 'Please rate all goals.';
        break;
    }
}
```

**2. All Competencies Must Be Rated:**
```php
foreach ($competencies as $comp) {
    if (!isset($compRatings[$comp['competency_id']]) || empty($compRatings[$comp['competency_id']]['rating'])) {
        $errors[] = 'Please rate all competencies.';
        break;
    }
}
```

**3. Competency Comments Mandatory (Minimum 10 Characters):**
```php
foreach ($compRatings as $compId => $compData) {
    if (empty($compData['comments']) || strlen(trim($compData['comments'])) < 10) {
        $errors[] = 'Competency comments must be at least 10 characters.';
        break;
    }
}
```

**4. Goal Comments Optional:**
```php
// Goal comments are encouraged but not mandatory
// No validation required
```

**5. Rating Range Validation:**
```php
foreach ($goalRatings as $goalData) {
    if ($goalData['rating'] < 1 || $goalData['rating'] > 5) {
        $errors[] = 'Goal ratings must be between 1 and 5.';
        break;
    }
}

foreach ($compRatings as $compData) {
    if ($compData['rating'] < 1 || $compData['rating'] > 5) {
        $errors[] = 'Competency ratings must be between 1 and 5.';
        break;
    }
}
```

**6. Status Check - Can Only Edit If Not Completed:**
```php
if ($feedbackRequest['status'] == 'completed') {
    $_SESSION['error_message'] = 'This feedback has already been submitted and cannot be edited.';
    header('Location: ../feedback_360/list.php');
    exit;
}
```

**7. Save as Draft - No Validation Required:**
```php
// When saving as draft, no validation - allow partial completion
if ($action == 'save_draft') {
    // Save without validation
}
```

**8. Submit - Full Validation Required:**
```php
if ($action == 'submit') {
    // Validate all ratings present
    // Validate all competency comments >= 10 chars
    // Validate rating ranges
}
```

---

## 4. Workflow Context

### Previous Steps
- Step 1-5: Appraisal workflow (goals set, self-assessment, manager rating)
- Step 6: Manager requested 360 feedback, notification sent to reviewer

### Current Step
**Step 7: Provide 360 Feedback (Peer Reviewer)**
- Reviewer rates colleague's goals and competencies
- Provides mandatory comments on competencies
- Can save as draft or submit
- Feedback is NAMED (reviewer identity visible)

### Next Steps
- **After submission:** Manager/Employee can view 360 feedback in appraisal view
- **If all reviewers complete:** Manager can proceed to submit for review
- **Workflow continues:** Reviewer review → Approval → Sharing → Acknowledgment

### Entry Points
1. From notification → Click "Provide Feedback" link
2. From 360 Feedback List → "Pending Feedbacks" → Click feedback item
3. From email notification (if enabled)

### Exit Points
1. After submission → Redirect to `feedback_360_list.php` with success message
2. Save as draft → Redirect to `feedback_360_list.php` with draft saved message
3. Back button → Return to pending feedbacks list

---

## 5. Component Breakdown

### 4-Component Structure

**1. Controller:** `src/appraisals/feedback_360_provide.php` (max 150 lines)
- Authenticate user using KaizenSSO
- Check `canProvide360Feedback()` permission
- Verify user is assigned reviewer
- Fetch feedback request details
- Fetch goals and competencies
- Handle form submission (draft/submit)
- Create Logic class instance
- Render view with data

**2. Logic Class:** `src/includes/logic/Feedback360ProvideLogic.php` (max 500 lines)

**Methods:**
```php
class Feedback360ProvideLogic {
    private $db;
    private $employeeId;

    public function __construct($db, $employeeId) {
        $this->db = $db;
        $this->employeeId = $employeeId;
    }

    /**
     * Get feedback request details
     */
    public function getFeedbackRequest($feedbackId) {
        // Returns: employee info, appraisal details, manager name, status
    }

    /**
     * Get goals for the appraisal (read-only)
     */
    public function getGoals($appraisalId) {
        // Returns: array of goals with title, description, weightage
    }

    /**
     * Get competencies for the appraisal (read-only)
     */
    public function getCompetencies($appraisalId) {
        // Returns: array of competencies with name, description, category
    }

    /**
     * Get existing feedback data (if saved as draft)
     */
    public function getExistingFeedback($feedbackId) {
        // Returns: goal_ratings JSON, competency_ratings JSON, overall_comments
    }

    /**
     * Validate feedback before submission
     */
    public function validateFeedback($feedbackId, $goalRatings, $compRatings) {
        // Checks:
        // - All goals rated
        // - All competencies rated
        // - All competency comments >= 10 chars
        // - All ratings between 1-5
        // Returns: array of errors (empty if valid)
    }

    /**
     * Save feedback as draft (no validation)
     */
    public function saveDraft($feedbackId, $goalRatings, $compRatings, $overallComments) {
        // 1. Encode ratings as JSON
        // 2. Update feedback_360 (status='in_progress')
        // 3. Log activity
        // Returns: success boolean + message
    }

    /**
     * Submit final feedback (with validation)
     */
    public function submitFeedback($feedbackId, $goalRatings, $compRatings, $overallComments) {
        // 1. Validate feedback
        // 2. Begin transaction
        // 3. Encode ratings as JSON
        // 4. Update feedback_360 (status='completed', submitted_at=NOW())
        // 5. Create notification for manager
        // 6. Log activity
        // 7. Commit transaction
        // Returns: success boolean + message
    }
}
```

**3. View Template:** `src/includes/views/feedback_360_provide.php` (max 500 lines)
- Employee info banner
- Progress indicator
- Goals section with rating scales
- Competencies section with mandatory comments
- Overall comments section
- Action buttons (Save Draft, Submit)
- Confirmation modal

**Required Variables (from controller):**
```php
// Required variables:
// $feedbackRequest - Array with employee info, appraisal details, manager name
// $goals - Array of goals with title, description, weightage
// $competencies - Array of competencies with name, description, category
// $existingFeedback - Array with saved ratings/comments (if draft exists)
// $canProvide - Boolean permission check result
// $logic - Instance of Feedback360ProvideLogic
```

**4. CSS File:** `src/includes/styles/feedback_360_provide.css`
- Rating scale styling (1-5 options)
- Progress indicator
- Competency comment validation
- Read-only badges
- Responsive design

---

## 6. Error Handling

### Client-Side Validation (JavaScript)

**1. Incomplete Ratings:**
- Count rated items vs total items
- Show error if not all rated on submit attempt
- Disable submit until all mandatory fields complete

**2. Competency Comments (Minimum 10 Characters):**
```javascript
function validateCompetencyComment(textarea, errorId, counterId) {
    const length = textarea.value.trim().length;
    if (length < 10 && length > 0) {
        // Show error, highlight field
        return false;
    }
    return true;
}
```

**3. Real-Time Progress Tracking:**
- Update progress bar as ratings are selected
- Show completion percentage
- Encourage full completion

### Server-Side Validation (PHP)

**1. Permission Denied:**
```php
if (!$accessControl->canProvide360Feedback()) {
    header('Location: ../dashboard.php?error=access_denied');
    exit;
}
```

**2. Not Assigned Reviewer:**
```php
if ($feedbackRequest['reviewer_id'] != $employeeId) {
    $_SESSION['error_message'] = 'You are not authorized to provide this feedback.';
    header('Location: ../feedback_360/list.php');
    exit;
}
```

**3. Already Submitted:**
```php
if ($feedbackRequest['status'] == 'completed') {
    $_SESSION['error_message'] = 'This feedback has already been submitted.';
    header('Location: ../feedback_360/list.php');
    exit;
}
```

**4. Incomplete Feedback (On Submit):**
```php
$errors = $logic->validateFeedback($feedbackId, $goalRatings, $compRatings);
if (!empty($errors)) {
    $_SESSION['error_message'] = implode(' ', $errors);
    // Redirect back to form with errors
}
```

**5. Invalid Rating Values:**
```php
foreach ($goalRatings as $rating) {
    if ($rating < 1 || $rating > 5) {
        $_SESSION['error_message'] = 'Invalid rating values. Ratings must be between 1 and 5.';
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }
}
```

**6. Database Errors:**
```php
try {
    $result = $logic->submitFeedback($feedbackId, $goalRatings, $compRatings, $overallComments);
} catch (Exception $e) {
    error_log('360 Feedback Submit Error: ' . $e->getMessage());
    $_SESSION['error_message'] = 'An error occurred while submitting feedback. Please try again.';
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;
}
```

---

## 7. Notifications & Logging

### Notifications Sent

**1. To Manager (On Submit):**
- **Type:** `360_feedback_received`
- **Text:** "[Reviewer Name] has submitted 360-degree feedback for [Employee Name]"
- **Action Link:** `/appraisals/view.php?id={appraisal_id}#feedback360`

**2. To Employee (Optional - Based on Settings):**
- **Type:** `360_feedback_received`
- **Text:** "New 360-degree feedback has been received for your appraisal"
- **Action Link:** `/appraisals/view.php?id={appraisal_id}#feedback360`
- **Note:** Only sent after appraisal is shared by manager

### Activity Logging

**Save as Draft:**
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
    '360_feedback_draft_saved',
    'appraisals',
    ?, -- feedback_360_id
    JSON_OBJECT(
        'feedback_360_id', ?,
        'appraisal_id', ?,
        'employee_id', ?,
        'employee_name', ?
    ),
    ?,
    ?,
    NOW()
)
```

**Submit Feedback:**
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
    '360_feedback_submitted',
    'appraisals',
    ?, -- feedback_360_id
    JSON_OBJECT(
        'feedback_360_id', ?,
        'appraisal_id', ?,
        'employee_id', ?,
        'employee_name', ?,
        'goal_count', ?,
        'competency_count', ?,
        'has_overall_comments', ?
    ),
    ?,
    ?,
    NOW()
)
```

---

## 8. Performance Considerations

### Database Optimization

**1. Single Query for All Data:**
```php
// Fetch feedback request, goals, and competencies in single complex query with JOINs
// Reduces round trips to database
```

**2. JSON Field for Ratings:**
- Store goal_ratings and competency_ratings as JSON
- Avoids creating separate tables for 360 feedback ratings
- Easier to query and update

**3. Index on feedback_360:**
```sql
CREATE INDEX idx_feedback_360_reviewer ON feedback_360(reviewer_id, status);
CREATE INDEX idx_feedback_360_appraisal ON feedback_360(appraisal_id);
```

### Frontend Performance

**1. Lazy Load Overall Comments:**
- Load only when user scrolls to that section
- Reduces initial page load time

**2. Debounce Comment Validation:**
```javascript
// Don't validate on every keystroke, wait 500ms after user stops typing
const debouncedValidation = debounce(validateCompetencyComment, 500);
```

**3. Local Storage for Draft:**
- Save to localStorage every 30 seconds
- Prevent data loss if browser crashes
- Warn user if unsaved changes exist on page leave

---

## 9. Testing Checklist

### Functional Testing

- [ ] **Reviewer can access feedback request assigned to them**
- [ ] **Non-reviewers cannot access feedback**
- [ ] **Employee info banner displays correctly**
- [ ] **All goals displayed (read-only)**
- [ ] **All competencies displayed (read-only)**
- [ ] **Rating scales work (1-5 for each item)**
- [ ] **Progress indicator updates as ratings selected**
- [ ] **Goal comments optional** (can submit without them)
- [ ] **Competency comments mandatory** (validation works)
  - [ ] Shows error if less than 10 characters
  - [ ] Character counter updates in real-time
- [ ] **Overall comments optional** (can submit without them)
- [ ] **Save as draft works**
  - [ ] Saves partial feedback
  - [ ] Status changes to 'in_progress'
  - [ ] Can reload and continue later
- [ ] **Submit works**
  - [ ] Validates all mandatory fields
  - [ ] Shows errors if validation fails
  - [ ] Confirmation modal appears
  - [ ] Status changes to 'completed'
  - [ ] Notification sent to manager
  - [ ] Activity logged
- [ ] **Cannot edit after submission**
- [ ] **Redirect to pending feedbacks list after save/submit**

### Edge Cases

- [ ] **Already submitted feedback** → Access denied
- [ ] **Feedback request cancelled by manager** → Access denied
- [ ] **Employee being appraised left organization** → Still can provide feedback
- [ ] **Browser crash** → Draft saved to localStorage (if implemented)
- [ ] **Rating without comment on competency** → Validation error
- [ ] **All goals rated but not all competencies** → Validation error
- [ ] **Invalid rating values (< 1 or > 5)** → Validation error

### Permission Testing

- [ ] **Assigned reviewer** → Can provide feedback
- [ ] **Non-assigned employee** → Cannot access
- [ ] **Manager** → Cannot provide 360 feedback (already provides direct rating)
- [ ] **HR/Admin** → Cannot provide 360 (unless assigned as reviewer)

### UI/UX Testing

- [ ] **Responsive design** (mobile, tablet, desktop)
- [ ] **Progress indicator accurate**
- [ ] **Rating buttons highlight when selected**
- [ ] **Character counter updates** for competency comments
- [ ] **Validation errors clear and helpful**
- [ ] **Confirmation modal text accurate**
- [ ] **Success messages display after save/submit**
- [ ] **Read-only badges visible** on goals/competencies sections

### Integration Testing

- [ ] **Notification system integration**
- [ ] **Activity logging integration**
- [ ] **KaizenSSO authentication**
- [ ] **Permission system integration**
- [ ] **JSON encoding/decoding** for ratings

---

## 10. Future Enhancements

### Phase 2 Enhancements

**1. Anonymous Feedback Option:**
- Add setting to hide reviewer name
- Only manager/HR can see reviewer identity
- Employee sees feedback but not who provided it

**2. Feedback Templates:**
- Pre-filled comment suggestions based on competency
- Industry best practices
- STAR method guidance (Situation, Task, Action, Result)

**3. Side-by-Side Comparison:**
- Show employee's self-rating alongside 360 rating field
- Helps reviewer provide balanced feedback

**4. Strengths & Development Areas:**
- Separate sections for what employee does well vs areas to improve
- More structured feedback format

**5. Rich Text Editor:**
- Allow formatting in comments (bold, italic, lists)
- Better readability for long feedback

**6. File Attachments:**
- Allow reviewers to attach supporting documents
- Screenshots, project examples, etc.

**7. Feedback on Specific Projects:**
- Tag feedback to specific projects employee worked on
- More contextual and relevant feedback

**8. Reviewer Guidance:**
- Tooltips and help text for each competency
- Examples of good feedback
- Dos and don'ts

**9. Feedback Revision:**
- Allow reviewers to edit within 24 hours of submission
- After 24 hours, feedback is locked

**10. Aggregate 360 Feedback View:**
- For employees with multiple reviewers
- Show average ratings, common themes, outliers
- Word cloud for common feedback terms

**11. Reviewer Effort Tracking:**
- Track time spent on providing feedback
- Recognize reviewers who provide detailed feedback
- Gamification (badges for helpful feedback)

**12. Decline/Skip Option:**
- Allow reviewer to decline if they don't have enough interaction with employee
- Mandatory reason for declining
- Manager gets notification to select replacement

---

## Key Takeaways

**Critical Features:**
- Named feedback (not anonymous in Phase 1)
- Mandatory competency comments (min 10 chars)
- Optional goal comments
- Save as draft functionality
- Progress tracking
- Real-time validation

**Database Operations:**
- Update `feedback_360` table with JSON ratings
- Status: 'requested' → 'in_progress' (draft) → 'completed' (submit)
- Notification to manager on submission
- Activity logging for audit trail

**Validation Rules:**
- All goals must be rated (1-5)
- All competencies must be rated (1-5)
- All competency comments >= 10 characters
- Goal comments optional
- Overall comments optional

**User Experience:**
- Clear progress indicator
- Real-time comment validation
- Confirmation before submission
- Cannot edit after submission
- Visual distinction between optional and mandatory fields
