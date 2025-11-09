# Request 360-Degree Feedback - Mockup Explanation

**File:** `appraisals_360_request.html`
**User Role:** Manager
**Workflow Stage:** Step 6 (Optional)
**Permission Required:** `feedback.request_360` (via `canRequest360Feedback()`)

---

## 1. Design Rationale

**Optional Step in Workflow:** 360-degree feedback is optional but valuable for holistic performance assessment

**Maximum 5 Reviewers:** Limits prevent survey fatigue and ensure quality feedback from most relevant peers

**Named Feedback (Not Anonymous):** AMS uses named 360 feedback to promote accountability and constructive comments

**Search-Based Selection:** Allows manager to search entire organization, not just department (cross-functional feedback)

**Cannot Select Self or Appraised Employee:** Business rule prevents conflicts of interest

**Notifications:** Each selected reviewer receives notification with ability to accept/decline

---

## 2. Database Field Mappings

### Employee Being Appraised (Read-Only Display)

| UI Element | Data Source | SQL |
|------------|-------------|-----|
| Employee Name | `employees.first_name`, `employees.last_name` | Display |
| Employee ID | `employees.employee_code` | Display |
| Designation | `employees.designation` | Display |
| Department | `departments.department_name` | via JOIN |
| Appraisal Cycle | `appraisal_cycles.cycle_name` | via JOIN |
| Appraisal Status | `appraisals.status` | Should be 'manager_rating' or later |

**SQL to Fetch Employee Info:**
```sql
SELECT
    e.employee_id,
    e.employee_code,
    CONCAT(e.first_name, ' ', e.last_name) as employee_name,
    e.designation,
    d.department_name,
    ac.cycle_name,
    a.status,
    a.appraisal_id
FROM appraisals a
JOIN employees e ON a.employee_id = e.employee_id
JOIN departments d ON e.department_id = d.department_id
JOIN appraisal_cycles ac ON a.cycle_id = ac.cycle_id
WHERE a.appraisal_id = ?
    AND a.manager_id = ? -- Current user must be manager
    AND a.status IN ('manager_rating', 'pending_review', 'revision_requested')
```

### Employee Search Results

| UI Element | Data Source | Notes |
|------------|-------------|-------|
| Employee Name | `employees.first_name`, `employees.last_name` | Searchable |
| Employee Code | `employees.employee_code` | Searchable |
| Designation | `employees.designation` | Display |
| Department | `departments.department_name` | Display |

**SQL for Employee Search:**
```sql
SELECT
    e.employee_id,
    e.employee_code,
    CONCAT(e.first_name, ' ', e.last_name) as employee_name,
    e.designation,
    d.department_name
FROM employees e
JOIN departments d ON e.department_id = d.department_id
WHERE e.is_active = 1
    AND e.is_deleted = 0
    AND e.employee_id != ? -- Exclude appraised employee
    AND (
        CONCAT(e.first_name, ' ', e.last_name) LIKE ?
        OR e.employee_code LIKE ?
    )
ORDER BY e.first_name, e.last_name
LIMIT 20
```

### Save 360 Feedback Requests

| UI Element | Table.Field | Notes |
|------------|-------------|-------|
| Selected Reviewer | `feedback_360.reviewer_id` | Foreign key to employees |
| Appraisal ID | `feedback_360.appraisal_id` | Foreign key |
| Request Status | `feedback_360.status` | Default 'requested' |
| Requested By | `feedback_360.requested_by` | Manager employee_id |
| Requested At | `feedback_360.requested_at` | TIMESTAMP |

**Insert SQL (Bulk Insert for Multiple Reviewers):**
```sql
INSERT INTO feedback_360 (
    appraisal_id,
    reviewer_id,
    status,
    requested_by,
    requested_at
) VALUES
    (?, ?, 'requested', ?, NOW()),
    (?, ?, 'requested', ?, NOW()),
    (?, ?, 'requested', ?, NOW())
-- ... up to 5 reviewers
```

### Notifications

| UI Element | Table.Field | Notes |
|------------|-------------|-------|
| Notification | `notifications.notification_text` | "You have been requested to provide 360 feedback for [Employee]" |
| Link | `notifications.action_link` | `/appraisals/feedback_360_provide.php?id={feedback_360_id}` |
| Recipient | `notifications.employee_id` | reviewer_id |

**Insert Notification SQL (for each reviewer):**
```sql
INSERT INTO notifications (
    employee_id,
    notification_type,
    notification_text,
    action_link,
    is_read,
    created_at
) VALUES (
    ?, -- reviewer_id
    '360_feedback_request',
    'You have been requested to provide 360-degree feedback for [Employee Name]',
    '/appraisals/feedback_360_provide.php?id=?',
    0,
    NOW()
)
```

---

## 3. Business Logic & Validation

### Access Control

**Permission:** Manager must have `feedback.request_360` permission (via `canRequest360Feedback()`)

**Manager Verification:**
```php
if (!$accessControl->canRequest360Feedback()) {
    header('Location: ../dashboard.php?error=access_denied');
    exit;
}

// Verify current user is manager of this appraisal
if ($appraisal['manager_id'] != $employeeId) {
    header('Location: ../dashboard.php?error=not_your_appraisal');
    exit;
}
```

### Business Rules

**1. Maximum 5 Reviewers:**
```php
if (count($selectedReviewers) > 5) {
    $errors[] = 'You can select a maximum of 5 reviewers.';
}
```

**2. Cannot Select Self (Appraised Employee):**
```php
foreach ($selectedReviewers as $reviewerId) {
    if ($reviewerId == $appraisal['employee_id']) {
        $errors[] = 'Cannot select the appraised employee as a reviewer.';
    }
}
```

**3. Cannot Select Manager as Reviewer:**
```php
// Optional rule - managers already provide ratings
foreach ($selectedReviewers as $reviewerId) {
    if ($reviewerId == $appraisal['manager_id']) {
        $errors[] = 'Manager already provides direct ratings. Cannot be selected as 360 reviewer.';
    }
}
```

**4. No Duplicate Reviewers:**
```php
if (count($selectedReviewers) !== count(array_unique($selectedReviewers))) {
    $errors[] = 'Duplicate reviewers detected.';
}
```

**5. Check for Existing Requests (Prevent Duplicates):**
```php
// Check if 360 feedback already requested for this appraisal
$stmt = $db->prepare("
    SELECT COUNT(*) as existing_count
    FROM feedback_360
    WHERE appraisal_id = ?
        AND status != 'declined'
");
$stmt->execute([$appraisalId]);
$existingCount = $stmt->fetchColumn();

if ($existingCount > 0) {
    $errors[] = '360 feedback requests have already been sent for this appraisal.';
}
```

**6. Appraisal Status Check:**
```php
// Can only request 360 feedback during manager_rating or later (before approved)
$allowedStatuses = ['manager_rating', 'pending_review', 'revision_requested'];
if (!in_array($appraisal['status'], $allowedStatuses)) {
    $errors[] = 'Cannot request 360 feedback at this stage.';
}
```

**7. Only Active Employees Can Be Reviewers:**
```php
// Already handled in search query (is_active=1, is_deleted=0)
```

---

## 4. Workflow Context

### Previous Steps
- Step 1: Manager set goals
- Step 2: Manager selected competencies
- Step 3: Employee completed self-assessment
- Step 4: Manager rated employee
- Step 5: Manager completed rating

### Current Step (Optional)
**Step 6: Request 360 Feedback**
- Manager selects up to 5 peer reviewers
- System sends notifications to reviewers
- Reviewers can accept or decline
- **This is OPTIONAL** - manager can skip and go directly to submit for review

### Next Steps
- **If 360 requested:** Wait for reviewers to provide feedback
- **If skipped or completed:** Manager submits appraisal for reviewer approval (status → `pending_review`)

### Entry Points
1. From `appraisals_rate.php` → "Request 360 Feedback" button
2. From appraisal dashboard → "Request 360 Feedback" link

### Exit Points
1. After sending requests → Redirect to `appraisal_view.php?id={appraisal_id}` with success message
2. Cancel → Back to `appraisals_rate.php?id={appraisal_id}`

---

## 5. Component Breakdown

### 4-Component Structure

**1. Controller:** `src/appraisals/feedback_360_request.php` (max 150 lines)
- Authenticate manager using KaizenSSO
- Check `canRequest360Feedback()` permission
- Verify manager owns this appraisal
- Fetch appraisal details
- Handle form submission
- Create Logic class instance
- Call `sendFeedbackRequests()` method
- Render view with data

**2. Logic Class:** `src/includes/logic/Feedback360RequestLogic.php` (max 500 lines)

**Methods:**
```php
class Feedback360RequestLogic {
    private $db;
    private $employeeId;

    public function __construct($db, $employeeId) {
        $this->db = $db;
        $this->employeeId = $employeeId;
    }

    /**
     * Get appraisal details for 360 feedback request
     */
    public function getAppraisalDetails($appraisalId) {
        // Returns: employee info, appraisal status, cycle info
    }

    /**
     * Search employees for potential reviewers
     */
    public function searchEmployees($searchTerm, $excludeEmployeeId) {
        // Returns: array of matching employees (max 20)
    }

    /**
     * Validate reviewer selection
     */
    public function validateReviewers($appraisalId, $reviewerIds) {
        // Checks: max 5, no duplicates, no self, no manager, appraisal status
        // Returns: array of errors (empty if valid)
    }

    /**
     * Send 360 feedback requests to selected reviewers
     */
    public function sendFeedbackRequests($appraisalId, $reviewerIds) {
        // 1. Validate reviewers
        // 2. Begin transaction
        // 3. Insert into feedback_360 (bulk)
        // 4. Create notifications for each reviewer
        // 5. Log activity
        // 6. Commit transaction
        // Returns: success boolean + message
    }

    /**
     * Check if 360 feedback already requested
     */
    public function has360Requested($appraisalId) {
        // Returns: boolean
    }
}
```

**3. View Template:** `src/includes/views/feedback_360_request.php` (max 500 lines)
- Employee info banner
- Search interface for employees
- Selected reviewers list (dynamic)
- Counter (X / 5)
- Action buttons (Send Requests, Cancel)
- Confirmation modal

**Required Variables (from controller):**
```php
// Required variables:
// $appraisal - Array with employee info, appraisal details
// $canRequest - Boolean permission check result
// $hasExistingRequests - Boolean (true if already sent)
// $logic - Instance of Feedback360RequestLogic
```

**4. CSS File:** `src/includes/styles/feedback_360_request.css`
- Search box styling
- Reviewer card layout
- Empty state styling
- Counter badge
- Responsive design

---

## 6. Error Handling

### Client-Side Validation (JavaScript)

**1. Maximum 5 Reviewers:**
- Disable "Add" buttons when count = 5
- Show warning alert
- Prevent adding more until one is removed

**2. Empty Selection:**
- Disable "Send Requests" button until at least 1 reviewer selected

**3. Search Input:**
- Show loading indicator during search
- Show "No results" message if search returns empty

### Server-Side Validation (PHP)

**1. Permission Denied:**
```php
if (!$accessControl->canRequest360Feedback()) {
    header('Location: ../dashboard.php?error=access_denied');
    exit;
}
```

**2. Not Manager of Appraisal:**
```php
if ($appraisal['manager_id'] != $employeeId) {
    $_SESSION['error_message'] = 'You are not authorized to request feedback for this appraisal.';
    header('Location: ../appraisals/list.php');
    exit;
}
```

**3. Invalid Appraisal Status:**
```php
if (!in_array($appraisal['status'], ['manager_rating', 'pending_review', 'revision_requested'])) {
    $_SESSION['error_message'] = 'Cannot request 360 feedback at this stage.';
    header('Location: ../appraisals/view.php?id=' . $appraisalId);
    exit;
}
```

**4. Already Requested:**
```php
if ($logic->has360Requested($appraisalId)) {
    $_SESSION['error_message'] = '360 feedback has already been requested for this appraisal.';
    header('Location: ../appraisals/view.php?id=' . $appraisalId);
    exit;
}
```

**5. Invalid Reviewer Selection:**
```php
$errors = $logic->validateReviewers($appraisalId, $reviewerIds);
if (!empty($errors)) {
    $_SESSION['error_message'] = implode(' ', $errors);
    // Redirect back to form
}
```

**6. Database Errors:**
```php
try {
    $result = $logic->sendFeedbackRequests($appraisalId, $reviewerIds);
} catch (Exception $e) {
    error_log('360 Feedback Request Error: ' . $e->getMessage());
    $_SESSION['error_message'] = 'An error occurred while sending feedback requests. Please try again.';
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;
}
```

---

## 7. Notifications & Logging

### Notifications Sent

**1. To Each Reviewer:**
- **Type:** `360_feedback_request`
- **Text:** "You have been requested to provide 360-degree feedback for [Employee Name] ([Employee ID])"
- **Action Link:** `/appraisals/feedback_360_provide.php?id={feedback_360_id}`
- **Email:** Optional email notification (if enabled in settings)

**2. To Manager (Confirmation):**
- **Type:** `360_feedback_sent`
- **Text:** "Your 360-degree feedback requests have been sent to [X] reviewer(s) for [Employee Name]"
- **Action Link:** `/appraisals/view.php?id={appraisal_id}`

### Activity Logging

**Insert into `activity_log` table:**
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
    ?, -- manager_id
    '360_feedback_requested',
    'appraisals',
    ?, -- appraisal_id
    JSON_OBJECT(
        'appraisal_id', ?,
        'employee_id', ?,
        'employee_name', ?,
        'reviewer_ids', JSON_ARRAY(?),
        'reviewer_count', ?
    ),
    ?,
    ?,
    NOW()
)
```

---

## 8. Performance Considerations

### Database Optimization

**1. Employee Search Query:**
- Index on `employees.first_name`, `employees.last_name`, `employees.employee_code`
- LIMIT 20 results to prevent slow searches
- Use FULLTEXT index if available

**2. Bulk Insert for Reviewers:**
```php
// Instead of 5 separate INSERT queries, use bulk insert
$placeholders = implode(',', array_fill(0, count($reviewerIds), '(?, ?, ?, ?, NOW())'));
$stmt = $db->prepare("INSERT INTO feedback_360 (appraisal_id, reviewer_id, status, requested_by, requested_at) VALUES $placeholders");
// Bind all values at once
```

**3. Bulk Notification Insert:**
```php
// Same approach for notifications - single query for all reviewers
```

**4. Transaction for Atomicity:**
```php
$db->beginTransaction();
try {
    // Insert feedback_360 records
    // Insert notifications
    // Log activity
    $db->commit();
} catch (Exception $e) {
    $db->rollBack();
    throw $e;
}
```

### Caching

**1. Employee Search Results:**
- Cache search results for 5 minutes (same search term)
- Use session storage or Redis

**2. Appraisal Details:**
- Cache appraisal details for page duration
- Invalidate on updates

---

## 9. Testing Checklist

### Functional Testing

- [ ] **Manager can access page for their team appraisals**
- [ ] **Non-managers cannot access page**
- [ ] **Employee search works correctly**
  - [ ] Search by name (partial match)
  - [ ] Search by employee ID
  - [ ] Search returns max 20 results
  - [ ] Appraised employee shows as "Cannot select self"
  - [ ] Manager shows as "Cannot select" (optional rule)
- [ ] **Add reviewer to selection**
  - [ ] Reviewer card appears with correct info
  - [ ] Counter updates (X / 5)
  - [ ] Empty state disappears
- [ ] **Remove reviewer from selection**
  - [ ] Reviewer card removed
  - [ ] Counter updates
  - [ ] Empty state reappears if all removed
- [ ] **Maximum 5 reviewers enforced**
  - [ ] Warning appears at limit
  - [ ] Cannot add 6th reviewer
- [ ] **Send button disabled when no reviewers selected**
- [ ] **Send button enabled when 1+ reviewers selected**
- [ ] **Confirmation modal shows correct count**
- [ ] **Submit creates feedback_360 records**
- [ ] **Notifications sent to all reviewers**
- [ ] **Activity logged correctly**
- [ ] **Success message displayed**
- [ ] **Redirect to appraisal view**

### Edge Cases

- [ ] **Already requested 360 feedback** → Show error, prevent duplicate
- [ ] **Appraisal in wrong status** → Access denied
- [ ] **Manager tries to select self** → Validation error
- [ ] **Manager tries to select appraised employee** → Validation error
- [ ] **Duplicate reviewers in selection** → Validation error
- [ ] **Inactive/deleted employee in search** → Not shown in results
- [ ] **Appraisal closed** → Cannot request feedback
- [ ] **Cycle closed** → Cannot request feedback

### Permission Testing

- [ ] **Manager role** → Can request for their team
- [ ] **Admin/HR role** → Can request for any employee (if permission granted)
- [ ] **Employee role** → Cannot access
- [ ] **Reviewer role** → Cannot access (can only provide feedback, not request)
- [ ] **No permission** → Access denied

### UI/UX Testing

- [ ] **Responsive design** (mobile, tablet, desktop)
- [ ] **Employee info banner displays correctly**
- [ ] **Search results scrollable** (max-height with overflow)
- [ ] **Reviewer cards styled consistently**
- [ ] **Empty state shows when no reviewers**
- [ ] **Counter updates in real-time**
- [ ] **Warning alert appears/disappears correctly**
- [ ] **Modal opens and closes properly**
- [ ] **Loading indicators during async operations**

### Integration Testing

- [ ] **Notification system integration**
- [ ] **Email notifications sent (if enabled)**
- [ ] **Activity logging integration**
- [ ] **KaizenSSO authentication**
- [ ] **Permission system integration**

---

## 10. Future Enhancements

### Phase 2 Enhancements

**1. Anonymous 360 Feedback Option:**
- Add setting to allow anonymous feedback
- Reviewer names hidden from employee and manager
- Only HR/Admin can see reviewer identities

**2. Suggested Reviewers:**
- AI/ML-based suggestions based on:
  - Worked with employee in same projects
  - Same department/cross-functional
  - Previous feedback history
  - Reporting relationships

**3. Reviewer Acceptance/Decline:**
- Allow reviewers to accept or decline request
- If declined, manager gets notification to select replacement
- Track acceptance rate

**4. Reminder System:**
- Automatic reminders to reviewers who haven't responded (after 3 days, 7 days)
- Escalation to manager if no response after 14 days

**5. Feedback Templates:**
- Pre-defined question templates for different roles
- Customizable questions per competency

**6. Bulk Request:**
- Request 360 feedback for multiple employees at once
- Select common reviewers for team appraisals

**7. 360 Feedback Reports:**
- Visual comparison of self, manager, and 360 ratings
- Identify strengths and development areas
- Export to PDF

**8. Historical 360 Data:**
- Track 360 feedback trends over multiple cycles
- Show improvement/decline in peer ratings

**9. Weighted 360 Feedback:**
- Allow manager to assign weights to different reviewers
- More weight to senior/closer collaborators

**10. Cross-Department Visibility Controls:**
- Settings to restrict reviewer selection to same department
- Or allow cross-department with approval

---

## Key Takeaways

**Critical Features:**
- Maximum 5 reviewers (prevents survey fatigue)
- Cannot select self or appraised employee
- Named feedback (not anonymous in Phase 1)
- Optional step in workflow
- Notifications sent to all reviewers

**Database Operations:**
- Bulk insert into `feedback_360` table
- Bulk insert into `notifications` table
- Transaction for atomicity
- Activity logging

**Validation Rules:**
- Manager must own appraisal
- Appraisal must be in correct status (manager_rating or later)
- No duplicate requests
- All reviewers must be active employees

**User Experience:**
- Real-time search and selection
- Visual feedback (counter, empty state, warnings)
- Confirmation before sending
- Clear success/error messages
