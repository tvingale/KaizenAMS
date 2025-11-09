# Manager Rating - Mockup Explanation

**File:** `appraisals_rate.html`
**User Role:** Manager
**Workflow Stage:** Manager Rating (after employee self-assessment)
**Permission Required:** `appraisal.rate` (via `canRateEmployee()`)

---

## 1. Design Rationale

### Why This Page Exists
After the employee completes self-assessment, the manager rates the employee's performance on the same goals and competencies. This creates a comparison between self-perception and manager assessment.

### Key Design Decisions

**1. Side-by-Side Comparison View**
- **Why:** Managers need to see employee self-ratings while providing their own ratings to understand gaps in perception.
- **UX Benefit:** Context-aware rating, promotes fair assessment based on employee's self-view.

**2. Auto-Calculated Scores**
- **Why:** Real-time feedback on performance scores helps managers understand the impact of their ratings.
- **Formula Display:** Shows calculation transparency (weighted average for goals, simple average for competencies).

**3. Mandatory Comments for Competencies**
- **Why:** Behavioral assessments require justification and examples. Technical ratings alone are insufficient.
- **Enforcement:** Cannot submit without comments for each competency.

**4. Document Access**
- **Why:** Employees upload supporting evidence. Managers must review before rating.
- **Implementation:** Read-only document viewer inline on rating page.

**5. 360 Feedback Integration**
- **Why:** Managers may want peer input before finalizing ratings.
- **UX:** Optional link to request 360 feedback (opens in new flow).

---

## 2. Database Field Mappings

### 2.1 Employee Banner

| UI Element | Data Source | SQL Query |
|------------|-------------|-----------|
| **Full Name** | `employees.first_name`, `employees.last_name` | `CONCAT(first_name, ' ', last_name)` |
| **Employee Code** | `employees.employee_code` | Direct |
| **Designation** | `employees.designation` | Direct |
| **Cycle Name** | `appraisal_cycles.cycle_name` | Direct |

---

### 2.2 Goals Rating Section

| UI Element | Data Source | Notes |
|------------|-------------|-------|
| **Goal Title** | `goals.goal_title` | Display |
| **Goal Description** | `goals.description` | Display |
| **Weightage** | `goals.weightage_percentage` | Display as "X%" |
| **Employee Self-Rating** | `goal_ratings.rating` (WHERE rating_type='self') | Display 1-5 with star visualization |
| **Employee Self-Comments** | `goal_ratings.comments` (WHERE rating_type='self') | Display if provided |
| **Manager Rating Input** | New data → `goal_ratings.rating` (rating_type='manager') | 1-5 scale buttons |
| **Manager Comments Input** | New data → `goal_ratings.comments` (rating_type='manager') | Optional textarea |

**SQL to Fetch Goals with Self-Ratings:**
```sql
SELECT
    g.goal_id,
    g.goal_title,
    g.description,
    g.weightage_percentage,
    gr_self.rating as self_rating,
    gr_self.comments as self_comments,
    gr_mgr.rating as manager_rating,
    gr_mgr.comments as manager_comments
FROM goals g
LEFT JOIN goal_ratings gr_self ON g.goal_id = gr_self.goal_id AND gr_self.rating_type = 'self'
LEFT JOIN goal_ratings gr_mgr ON g.goal_id = gr_mgr.goal_id AND gr_mgr.rating_type = 'manager'
WHERE g.appraisal_id = ?
ORDER BY g.created_at ASC
```

---

### 2.3 Competencies Rating Section

| UI Element | Data Source | Notes |
|------------|-------------|-------|
| **Competency Name** | `competencies_master.competency_name` | Via `employee_competencies` |
| **Competency Description** | `competencies_master.description` | Display |
| **Category Badge** | `competencies_master.category` | technical/behavioral/leadership |
| **Employee Self-Rating** | `competency_ratings.rating` (rating_type='self') | 1-5 scale |
| **Employee Self-Comments** | `competency_ratings.comments` (rating_type='self') | MANDATORY by employee |
| **Manager Rating Input** | New data → `competency_ratings.rating` (rating_type='manager') | 1-5 scale buttons |
| **Manager Comments Input** | New data → `competency_ratings.comments` (rating_type='manager') | MANDATORY textarea |

**SQL to Fetch Competencies with Self-Ratings:**
```sql
SELECT
    ec.employee_competency_id,
    cm.competency_id,
    cm.competency_name,
    cm.description,
    cm.category,
    cr_self.rating as self_rating,
    cr_self.comments as self_comments,
    cr_mgr.rating as manager_rating,
    cr_mgr.comments as manager_comments
FROM employee_competencies ec
JOIN competencies_master cm ON ec.competency_id = cm.competency_id
LEFT JOIN competency_ratings cr_self ON ec.employee_competency_id = cr_self.employee_competency_id AND cr_self.rating_type = 'self'
LEFT JOIN competency_ratings cr_mgr ON ec.employee_competency_id = cr_mgr.employee_competency_id AND cr_mgr.rating_type = 'manager'
WHERE ec.appraisal_id = ?
ORDER BY cm.category, cm.competency_name
```

---

### 2.4 Uploaded Documents

| UI Element | Data Source | Notes |
|------------|-------------|-------|
| **File Name** | `appraisal_documents.file_name` | Display with download link |
| **File Size** | `appraisal_documents.file_size` | Format as MB/KB |
| **Upload Date** | `appraisal_documents.uploaded_at` | Format as "Nov 8, 2025" |
| **Uploaded By** | `employees.first_name`, `employees.last_name` | Via `uploaded_by` FK |

**SQL to Fetch Documents:**
```sql
SELECT
    ad.document_id,
    ad.file_name,
    ad.file_path,
    ad.file_size,
    ad.uploaded_at,
    CONCAT(e.first_name, ' ', e.last_name) as uploaded_by_name
FROM appraisal_documents ad
JOIN employees e ON ad.uploaded_by = e.employee_id
WHERE ad.appraisal_id = ?
ORDER BY ad.uploaded_at DESC
```

---

### 2.5 Score Calculations

**Goal Score (Weighted Average):**
```php
$goalScore = 0;
foreach ($goals as $goal) {
    $goalScore += ($goal['manager_rating'] * $goal['weightage_percentage']) / 100;
}
// Result: 0.00 to 5.00
```

**Competency Score (Simple Average):**
```php
$totalRating = 0;
$count = count($competencies);
foreach ($competencies as $competency) {
    $totalRating += $competency['manager_rating'];
}
$competencyScore = $totalRating / $count;
// Result: 0.00 to 5.00
```

**Overall Rating (Average of Two Scores):**
```php
$overallRating = ($goalScore + $competencyScore) / 2;
// Result: 0.00 to 5.00
```

---

### 2.6 Form Submission

**Action:** `POST to rate.php`

**Form Data:**
```php
$_POST = [
    'csrf_token' => 'token_value',
    'appraisal_id' => 312,
    'goal_ratings' => [
        1 => ['rating' => 4, 'comments' => 'Exceeded targets'],
        2 => ['rating' => 5, 'comments' => ''],
        3 => ['rating' => 3, 'comments' => 'Met expectations']
    ],
    'competency_ratings' => [
        5 => ['rating' => 4, 'comments' => 'Strong problem-solving skills demonstrated'],
        8 => ['rating' => 4, 'comments' => 'Code quality excellent with proper documentation'],
        15 => ['rating' => 5, 'comments' => 'Outstanding team collaboration']
    ]
];
```

**Database Operations (Transaction):**

1. **Insert/Update Goal Ratings:**
```sql
INSERT INTO goal_ratings
    (goal_id, rating_type, rating, comments, rated_by, rated_at)
VALUES
    (?, 'manager', ?, ?, ?, NOW())
ON DUPLICATE KEY UPDATE
    rating = VALUES(rating),
    comments = VALUES(comments),
    rated_at = NOW()
```

2. **Insert/Update Competency Ratings:**
```sql
INSERT INTO competency_ratings
    (employee_competency_id, rating_type, rating, comments, rated_by, rated_at)
VALUES
    (?, 'manager', ?, ?, ?, NOW())
ON DUPLICATE KEY UPDATE
    rating = VALUES(rating),
    comments = VALUES(comments),
    rated_at = NOW()
```

3. **Calculate and Update Scores:**
```sql
UPDATE appraisals
SET
    goal_score = ?,
    competency_score = ?,
    overall_rating = ?,
    status = 'pending_review',
    manager_submitted_at = NOW(),
    updated_by = ?,
    updated_at = NOW()
WHERE appraisal_id = ?
```

---

## 3. Business Logic & Validation

### 3.1 Access Control

**Permission Check:**
```php
$accessControl = AccessControl::requireAccess();

// Must have rating permission
if (!$accessControl->canRateEmployee()) {
    header('Location: ../dashboard.php?error=access_denied');
    exit;
}

// Must be direct manager
if (!$accessControl->isManagerOf($employeeId)) {
    header('Location: ../dashboard.php?error=not_your_employee');
    exit;
}
```

**Appraisal Status Check:**
```php
// Can only rate if status is 'employee_submitted'
if ($appraisal['status'] !== 'employee_submitted') {
    header('Location: view.php?id=' . $appraisalId . '&error=invalid_status');
    exit;
}
```

**Employee Self-Assessment Check:**
```php
// Verify employee has completed self-assessment
$stmt = $db->prepare("
    SELECT COUNT(*) as self_rating_count
    FROM goal_ratings
    WHERE goal_id IN (SELECT goal_id FROM goals WHERE appraisal_id = ?)
      AND rating_type = 'self'
");
$stmt->execute([$appraisalId]);
$result = $stmt->fetch();

if ($result['self_rating_count'] == 0) {
    header('Location: view.php?id=' . $appraisalId . '&error=no_self_assessment');
    exit;
}
```

---

### 3.2 Validation Rules

**Client-Side (JavaScript):**
- All goals must have ratings (1-5)
- All competencies must have ratings (1-5)
- All competencies must have comments (mandatory)
- Comments for competencies: minimum 10 characters
- Disable submit button until all required fields filled

**Server-Side (PHP):**
```php
// Validate all goal ratings present
$goalIds = array_keys($_POST['goal_ratings']);
$stmt = $db->prepare("SELECT COUNT(*) as goal_count FROM goals WHERE appraisal_id = ?");
$stmt->execute([$appraisalId]);
$expectedGoalCount = $stmt->fetchColumn();

if (count($goalIds) != $expectedGoalCount) {
    $errors[] = 'All goals must be rated';
}

// Validate all competency ratings present
$competencyIds = array_keys($_POST['competency_ratings']);
$stmt = $db->prepare("SELECT COUNT(*) as comp_count FROM employee_competencies WHERE appraisal_id = ?");
$stmt->execute([$appraisalId]);
$expectedCompCount = $stmt->fetchColumn();

if (count($competencyIds) != $expectedCompCount) {
    $errors[] = 'All competencies must be rated';
}

// Validate ratings are 1-5
foreach ($_POST['goal_ratings'] as $goalId => $ratingData) {
    if ($ratingData['rating'] < 1 || $ratingData['rating'] > 5) {
        $errors[] = "Invalid rating for goal ID: $goalId";
    }
}

foreach ($_POST['competency_ratings'] as $compId => $ratingData) {
    if ($ratingData['rating'] < 1 || $ratingData['rating'] > 5) {
        $errors[] = "Invalid rating for competency ID: $compId";
    }

    // Mandatory comments for competencies
    if (empty(trim($ratingData['comments']))) {
        $errors[] = "Comments are mandatory for all competencies";
    }

    if (strlen(trim($ratingData['comments'])) < 10) {
        $errors[] = "Competency comments must be at least 10 characters";
    }
}
```

---

### 3.3 Score Calculation Logic

**GoalRateLogic.php Method:**
```php
public function calculateScores($appraisalId) {
    // Fetch all goals with manager ratings and weightages
    $stmt = $this->db->prepare("
        SELECT g.goal_id, g.weightage_percentage, gr.rating
        FROM goals g
        JOIN goal_ratings gr ON g.goal_id = gr.goal_id
        WHERE g.appraisal_id = ? AND gr.rating_type = 'manager'
    ");
    $stmt->execute([$appraisalId]);
    $goals = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Calculate weighted average
    $goalScore = 0;
    foreach ($goals as $goal) {
        $goalScore += ($goal['rating'] * $goal['weightage_percentage']) / 100;
    }

    // Fetch all competency ratings
    $stmt = $this->db->prepare("
        SELECT cr.rating
        FROM employee_competencies ec
        JOIN competency_ratings cr ON ec.employee_competency_id = cr.employee_competency_id
        WHERE ec.appraisal_id = ? AND cr.rating_type = 'manager'
    ");
    $stmt->execute([$appraisalId]);
    $competencies = $stmt->fetchAll(PDO::FETCH_COLUMN);

    // Calculate simple average
    $competencyScore = array_sum($competencies) / count($competencies);

    // Calculate overall
    $overallRating = ($goalScore + $competencyScore) / 2;

    return [
        'goal_score' => round($goalScore, 2),
        'competency_score' => round($competencyScore, 2),
        'overall_rating' => round($overallRating, 2)
    ];
}
```

---

### 3.4 State Management

**Appraisal Status Transitions:**
- **Before:** `employee_submitted` (employee completed self-assessment)
- **After:** `pending_review` (manager submitted ratings, awaiting reviewer)

**If No Reviewer Assigned:**
```php
// Check if reviewer assigned
$stmt = $db->prepare("SELECT reviewer_id FROM appraisals WHERE appraisal_id = ?");
$stmt->execute([$appraisalId]);
$appraisal = $stmt->fetch();

if (empty($appraisal['reviewer_id'])) {
    // No reviewer - can share directly with employee
    $newStatus = 'approved'; // Skip review, treat as auto-approved
} else {
    $newStatus = 'pending_review';
}
```

---

## 4. User Workflow Context

### Where This Page Fits

**Previous Step:**
- Employee completed self-assessment
- Status: `employee_submitted`
- File: `appraisals_self_assess.html`

**Current Step:**
- Manager rates employee goals/competencies
- File: `appraisals_rate.html` *(this page)*

**Next Step:**
- If reviewer assigned: Reviewer reviews appraisal (`appraisals_review.html`)
- If no reviewer: Manager shares with employee (`appraisals_share.php`)

---

### Entry Points

1. **From My Team Dashboard:**
   - Manager clicks "Rate" button for employee
   - URL: `rate.php?appraisal_id=312`

2. **From Notification:**
   - "Employee X completed self-assessment"
   - Link: `rate.php?appraisal_id=312`

3. **From Appraisal View:**
   - Manager clicks "Complete Rating" button
   - URL: `rate.php?appraisal_id=312`

---

## 5. Component Breakdown

### 5.1 Controller: `src/appraisals/rate.php`

**Responsibilities:**
- Authenticate user (KaizenSSO)
- Authorize (canRateEmployee + isManagerOf)
- Verify appraisal status
- Fetch appraisal data with self-ratings
- Fetch uploaded documents
- Handle form submission
- Calculate scores
- Update database
- Send notifications
- Redirect on success

**Max 150 lines**

---

### 5.2 Logic Class: `src/includes/logic/GoalRateLogic.php`

**Methods:**
```php
class GoalRateLogic {

    // Fetch goals with self-ratings
    public function getGoalsWithSelfRatings($appraisalId) {
        // Returns: Array of goals with self-ratings
    }

    // Fetch competencies with self-ratings
    public function getCompetenciesWithSelfRatings($appraisalId) {
        // Returns: Array of competencies with self-ratings
    }

    // Fetch uploaded documents
    public function getDocuments($appraisalId) {
        // Returns: Array of documents
    }

    // Validate manager ratings
    public function validateRatings($appraisalId, $goalRatings, $competencyRatings) {
        // Returns: ['valid' => true/false, 'errors' => [...]]
    }

    // Save manager ratings (transaction)
    public function saveRatings($appraisalId, $goalRatings, $competencyRatings, $managerId) {
        // 1. Insert/update goal ratings
        // 2. Insert/update competency ratings
        // 3. Calculate scores
        // 4. Update appraisal status
        // Returns: true/false
    }

    // Calculate performance scores
    public function calculateScores($appraisalId) {
        // Returns: ['goal_score' => X, 'competency_score' => Y, 'overall_rating' => Z]
    }

    // Check if can rate appraisal
    public function canRateAppraisal($appraisalId) {
        // Checks: status, employee self-assessment complete
        // Returns: true/false
    }
}
```

**Max 500 lines**

---

### 5.3 View Template: `src/includes/views/rate.php`

**Required Variables:**
```php
<?php
/**
 * Required Variables:
 *
 * @var array $employee - Employee information
 *   - employee_id, full_name, employee_code, designation
 *
 * @var array $appraisal - Appraisal information
 *   - appraisal_id, cycle_name, status
 *
 * @var array $goals - Goals with self-ratings
 *   - goal_id, goal_title, description, weightage_percentage
 *   - self_rating, self_comments, manager_rating, manager_comments
 *
 * @var array $competencies - Competencies with self-ratings
 *   - employee_competency_id, competency_name, description, category
 *   - self_rating, self_comments, manager_rating, manager_comments
 *
 * @var array $documents - Uploaded documents
 *   - document_id, file_name, file_size, uploaded_at, uploaded_by_name
 *
 * @var array $scores - Calculated scores (if draft exists)
 *   - goal_score, competency_score, overall_rating
 *
 * @var string $csrfToken - CSRF protection token
 */
?>
```

**Max 500 lines**

---

### 5.4 CSS File: `src/includes/styles/rate.css`

**Specific Styles:**
- `.comparison-view` - Side-by-side self vs manager rating layout
- `.rating-buttons` - Large clickable rating buttons (1-5)
- `.score-display` - Real-time score calculation display
- `.document-list` - Document viewer list styling
- `.mandatory-indicator` - Red asterisk for mandatory comments

---

## 6. Error Handling

### Client-Side Errors
- **Missing ratings:** Disable submit button, highlight incomplete sections
- **Missing mandatory comments:** Show inline error under textarea
- **Invalid rating values:** Prevent selection outside 1-5 range

### Server-Side Errors
- **Invalid appraisal ID:** Redirect to team list
- **Not authorized:** Redirect with error message
- **Invalid status:** Cannot rate if not `employee_submitted`
- **Missing self-assessment:** Cannot proceed without employee ratings
- **Validation errors:** Show errors, retain form data
- **Database errors:** Generic error, log details

---

## 7. Notifications & Activity Logging

### Notifications

**To Reviewer (if assigned):**
```php
if (!empty($appraisal['reviewer_id'])) {
    NotificationHelper::send([
        'user_id' => $appraisal['reviewer_id'],
        'type' => 'review_requested',
        'title' => 'New Appraisal Ready for Review',
        'message' => "Manager completed ratings for {$employee['full_name']}. Please review.",
        'link' => '/appraisals/review.php?appraisal_id=' . $appraisalId
    ]);
}
```

**To Employee (if no reviewer):**
```php
if (empty($appraisal['reviewer_id'])) {
    NotificationHelper::send([
        'user_id' => $employeeId,
        'type' => 'appraisal_completed',
        'title' => 'Appraisal Completed',
        'message' => 'Your manager has completed your appraisal. Please acknowledge.',
        'link' => '/appraisals/acknowledge.php?appraisal_id=' . $appraisalId
    ]);
}
```

### Activity Logging
```php
ActivityLogger::log([
    'user_id' => $managerId,
    'action' => 'manager_rating_completed',
    'module' => 'appraisals',
    'record_id' => $appraisalId,
    'details' => [
        'employee_id' => $employeeId,
        'goal_score' => $scores['goal_score'],
        'competency_score' => $scores['competency_score'],
        'overall_rating' => $scores['overall_rating']
    ]
]);
```

---

## 8. Performance Considerations

### Database Queries
- **Page Load:** 4 queries (appraisal info, goals with ratings, competencies with ratings, documents)
- **Optimization:** Use JOINs to fetch related data in fewer queries
- **Caching:** Consider caching competency master data

### Score Calculation
- **Real-time:** Calculate on every rating change for immediate feedback
- **Backend:** Recalculate on submission for accuracy
- **Storage:** Store calculated scores in `appraisals` table for quick retrieval

---

## 9. Testing Checklist

### Functional Tests
- [ ] Can rate all goals (1-5)
- [ ] Can rate all competencies (1-5)
- [ ] Cannot submit without rating all goals
- [ ] Cannot submit without rating all competencies
- [ ] Cannot submit without comments for competencies
- [ ] Score calculations are accurate (weighted avg for goals, simple avg for competencies)
- [ ] Can view employee self-ratings
- [ ] Can view uploaded documents
- [ ] Form data persists on validation errors
- [ ] Success redirect after submission

### Permission Tests
- [ ] Manager can rate direct reports
- [ ] Manager cannot rate non-direct reports
- [ ] Non-managers cannot access page
- [ ] Cannot rate if employee hasn't submitted self-assessment

### Workflow Tests
- [ ] Can only rate in 'employee_submitted' status
- [ ] Status changes to 'pending_review' after submission
- [ ] Scores saved correctly in database
- [ ] Notifications sent to reviewer (if assigned)
- [ ] Activity logged

### Edge Cases
- [ ] Appraisal with no goals (shouldn't exist, but validate)
- [ ] Appraisal with no competencies (shouldn't exist, but validate)
- [ ] Employee deleted between self-assessment and manager rating
- [ ] Concurrent rating by multiple managers (shouldn't happen, but prevent)
- [ ] Extremely long comments (database field length limit)

---

## 10. Future Enhancements

1. **Rating Guidance:**
   - Tooltips explaining each rating level (1-5) with examples
   - "Bell curve" distribution guidance

2. **Comparison Analytics:**
   - Show percentage difference between self and manager ratings
   - Highlight significant gaps for discussion

3. **Templates:**
   - Comment templates for common performance areas
   - Pre-filled suggestions based on role

4. **Draft Auto-Save:**
   - Auto-save ratings every 30 seconds
   - Prevent data loss

5. **360 Feedback Preview:**
   - If 360 feedback requested, show summary before finalizing ratings
   - Integrate peer insights into rating decision

6. **Historical Comparison:**
   - Show previous cycle ratings for same employee
   - Track performance trends

---

## Summary

This mockup represents the critical manager rating step where the manager assesses employee performance. Key features:

1. **Comparison View:** See self-ratings while rating
2. **Auto-Calculated Scores:** Real-time feedback on performance scores
3. **Mandatory Validation:** Ensure all ratings and comments provided
4. **Document Review:** Access employee-uploaded evidence
5. **Workflow Integration:** Proper status transitions and notifications

The implementation requires careful score calculation, comprehensive validation, and transaction handling to ensure data integrity.
