# Employee Self-Assessment - Mockup Explanation

**File:** `appraisals_self_assess.html`
**User Role:** Employee
**Workflow Stage:** Self-Assessment (after manager sets goals/competencies)
**Permission Required:** `appraisal.self_assess` (via `canSubmitSelfAssessment()`)

---

## 1. Design Rationale

### Why This Page Exists
After the manager sets goals and competencies, the employee must complete a self-assessment by rating their own performance. This is a critical step in the appraisal workflow that locks the goals permanently once submitted.

### Key Design Decisions

**1. Progress Indicator at Top**
- **Why:** Employees need to know how much they've completed before submission.
- **UX Benefit:** Real-time feedback prevents incomplete submissions, shows work saved.
- **Metrics Shown:** Goals rated, Competencies rated, Documents uploaded.

**2. Prominent Warning Alert**
- **Why:** Goal locking is IRREVERSIBLE - employees must understand the impact.
- **Placement:** Top of form (cannot be missed).
- **Color:** Warning yellow (not error red) - indicates caution, not problem.

**3. Visual Rating Scale (1-5 Buttons)**
- **Why:** Radio buttons are too small; visual buttons are easier to click and see.
- **Selected State:** Full color fill makes selection obvious.
- **Labels:** Both numeric (1-5) and descriptive (Poor, Meets, Outstanding).

**4. Different Requirements for Goals vs. Competencies**
- **Goals:** Comments optional (ratings speak for themselves).
- **Competencies:** Comments MANDATORY (require justification and examples).
- **Visual Indicator:** Red asterisk and warning in card header.

**5. Document Upload Section**
- **Why:** Employees need to provide evidence of achievements.
- **Interaction:** Click anywhere in dashed box to upload.
- **Feedback:** Shows file icon (PDF/Excel/Word), name, size, and remove button.

**6. Save as Draft vs. Submit**
- **Why:** Long form - employees may not complete in one session.
- **Draft:** Saves progress, can return later, goals not locked.
- **Submit:** Final submission with confirmation modal.

**7. Confirmation Modal Before Submit**
- **Why:** Double-check decision before irreversible action (goal locking).
- **Content:** Bullet points explain exactly what happens.
- **Action:** Requires explicit "Yes, Submit" click.

---

## 2. Database Field Mappings

### 2.1 Employee Banner

| UI Element | Data Source | SQL Query |
|------------|-------------|-----------|
| **Avatar Initials** | `employees.first_name`, `employees.last_name` | `CONCAT(LEFT(first_name, 1), LEFT(last_name, 1))` |
| **Full Name** | `employees.first_name`, `employees.last_name` | `CONCAT(first_name, ' ', last_name)` |
| **Employee Code** | `employees.employee_code` | Direct: `EMP-312` |
| **Designation** | `employees.designation` | Direct: `Software Engineer` |
| **Cycle Name** | `appraisal_cycles.cycle_name` | Direct: `Annual Appraisal 2025` |

**SQL to Fetch Employee Info:**
```sql
SELECT
    e.employee_id,
    e.employee_code,
    e.first_name,
    e.last_name,
    e.designation,
    ac.cycle_name,
    a.appraisal_id,
    a.status,
    CONCAT(e.first_name, ' ', e.last_name) as full_name
FROM employees e
JOIN appraisals a ON e.employee_id = a.employee_id
JOIN appraisal_cycles ac ON a.cycle_id = ac.cycle_id
WHERE a.appraisal_id = ? -- From URL parameter
  AND e.employee_id = ? -- Current logged-in user
```

---

### 2.2 Goals Section

| UI Element | Data Source | Notes |
|------------|-------------|-------|
| **Goal Title** | `goals.goal_title` | Display as numbered list |
| **Goal Description** | `goals.description` | Full text |
| **Weightage** | `goals.weightage_percentage` | Display as "25% Weight" |
| **Self Rating** | `goal_ratings.rating` (rating_type='self') | 1-5 scale, pre-populate if exists |
| **Self Comments** | `goal_ratings.comments` (rating_type='self') | Optional, pre-populate if exists |

**SQL to Fetch Goals:**
```sql
SELECT
    g.goal_id,
    g.goal_title,
    g.description,
    g.weightage_percentage,
    gr.rating as self_rating,
    gr.comments as self_comments
FROM goals g
LEFT JOIN goal_ratings gr ON g.goal_id = gr.goal_id AND gr.rating_type = 'self'
WHERE g.appraisal_id = ?
ORDER BY g.created_at ASC
```

---

### 2.3 Competencies Section

| UI Element | Data Source | Notes |
|------------|-------------|-------|
| **Competency Name** | `competencies_master.competency_name` | Via `employee_competencies` join |
| **Competency Description** | `competencies_master.description` | Full text |
| **Category Badge** | `competencies_master.category` | Display as colored badge |
| **Self Rating** | `competency_ratings.rating` (rating_type='self') | 1-5 scale, pre-populate if exists |
| **Self Comments** | `competency_ratings.comments` (rating_type='self') | MANDATORY, pre-populate if exists |

**SQL to Fetch Competencies:**
```sql
SELECT
    ec.employee_competency_id,
    ec.competency_id,
    cm.competency_name,
    cm.description,
    cm.category,
    cr.rating as self_rating,
    cr.comments as self_comments
FROM employee_competencies ec
JOIN competencies_master cm ON ec.competency_id = cm.competency_id
LEFT JOIN competency_ratings cr ON ec.employee_competency_id = cr.employee_competency_id
    AND cr.rating_type = 'self'
WHERE ec.appraisal_id = ?
ORDER BY cm.category, cm.competency_name
```

---

### 2.4 Uploaded Documents

| UI Element | Data Source | Notes |
|------------|-------------|-------|
| **File Name** | `appraisal_documents.file_name` | Original filename |
| **File Size** | `appraisal_documents.file_size` | Display in MB |
| **File Icon** | Derived from `appraisal_documents.file_type` | PDF/Excel/Word/etc. |
| **File Path** | `appraisal_documents.file_path` | Server storage path |

**SQL to Fetch Uploaded Documents:**
```sql
SELECT
    document_id,
    file_name,
    file_size,
    file_type,
    file_path,
    uploaded_at
FROM appraisal_documents
WHERE appraisal_id = ?
  AND uploaded_by = ? -- Current user
  AND is_deleted = 0
ORDER BY uploaded_at DESC
```

---

### 2.5 Form Submission (Save as Draft)

**Action:** `POST to self_assess.php` with `save_draft=1`

**Form Data:**
```php
$_POST = [
    'csrf_token' => 'token_value',
    'appraisal_id' => 312,
    'save_draft' => 1,
    'goal_ratings' => [
        1 => ['rating' => 4, 'comments' => 'Completed ahead of schedule...'],
        2 => ['rating' => 3, 'comments' => 'Conducted average 12 code reviews...'],
        3 => ['rating' => '', 'comments' => ''] // Not rated yet
    ],
    'competency_ratings' => [
        1 => ['rating' => 4, 'comments' => 'Successfully debugged...'],
        2 => ['rating' => 4, 'comments' => 'Consistently write...'],
        3 => ['rating' => '', 'comments' => ''] // Not rated yet
    ],
    'documents' => [/* File uploads */]
];
```

**Database Operations (Draft Save):**

1. **Upsert Goal Ratings:**
```sql
-- For each goal
INSERT INTO goal_ratings (goal_id, rating_type, rating, comments, created_by, created_at)
VALUES (?, 'self', ?, ?, ?, NOW())
ON DUPLICATE KEY UPDATE
    rating = VALUES(rating),
    comments = VALUES(comments),
    updated_at = NOW(),
    updated_by = VALUES(created_by)
```

2. **Upsert Competency Ratings:**
```sql
-- For each competency
INSERT INTO competency_ratings (employee_competency_id, rating_type, rating, comments, created_by, created_at)
VALUES (?, 'self', ?, ?, ?, NOW())
ON DUPLICATE KEY UPDATE
    rating = VALUES(rating),
    comments = VALUES(comments),
    updated_at = NOW(),
    updated_by = VALUES(created_by)
```

3. **Upload Documents:**
```sql
-- For each uploaded file
INSERT INTO appraisal_documents
    (appraisal_id, file_name, file_size, file_type, file_path, uploaded_by, uploaded_at)
VALUES (?, ?, ?, ?, ?, ?, NOW())
```

4. **Status Remains:** `in_progress` (draft save doesn't change status)

---

### 2.6 Form Submission (Final Submit)

**Action:** `POST to self_assess.php` (no save_draft flag)

**Database Operations (Transaction):**

1. **Validate All Ratings Provided:**
```sql
-- Check all goals have self-ratings
SELECT COUNT(*) as goal_count FROM goals WHERE appraisal_id = ?;
SELECT COUNT(*) as rated_count FROM goal_ratings gr
JOIN goals g ON gr.goal_id = g.goal_id
WHERE g.appraisal_id = ? AND gr.rating_type = 'self';
-- goal_count must equal rated_count

-- Check all competencies have self-ratings AND comments
SELECT COUNT(*) as comp_count FROM employee_competencies WHERE appraisal_id = ?;
SELECT COUNT(*) as rated_count FROM competency_ratings cr
JOIN employee_competencies ec ON cr.employee_competency_id = ec.employee_competency_id
WHERE ec.appraisal_id = ?
  AND cr.rating_type = 'self'
  AND cr.rating IS NOT NULL
  AND cr.comments IS NOT NULL
  AND cr.comments != '';
-- comp_count must equal rated_count
```

2. **Save Ratings (same as draft):**
```sql
-- Use upsert queries from 2.5 above
```

3. **LOCK GOALS PERMANENTLY:**
```sql
UPDATE appraisals
SET
    status = 'employee_submitted',
    goals_locked = 1,
    employee_submitted_at = NOW(),
    updated_at = NOW(),
    updated_by = ?
WHERE appraisal_id = ?
```

4. **Create Notification for Manager:**
```sql
INSERT INTO notifications (user_id, type, title, message, link, created_at)
VALUES (
    ?, -- manager_id
    'appraisal_submitted',
    'Employee Submitted Self-Assessment',
    'Amit Patel has completed their self-assessment. You can now provide your ratings.',
    '/appraisals/rate.php?appraisal_id=312',
    NOW()
)
```

---

## 3. Business Logic & Validation

### 3.1 Access Control

**Permission Check (Controller):**
```php
$accessControl = AccessControl::requireAccess();

// Employee must have self_assess permission
if (!$accessControl->canSubmitSelfAssessment()) {
    header('Location: ../dashboard.php?error=access_denied');
    exit;
}

// Employee can only access their own appraisal
$stmt = $db->prepare("
    SELECT employee_id, status, goals_locked
    FROM appraisals
    WHERE appraisal_id = ?
");
$stmt->execute([$appraisalId]);
$appraisal = $stmt->fetch();

if ($appraisal['employee_id'] != $currentUserId) {
    header('Location: ../dashboard.php?error=not_your_appraisal');
    exit;
}
```

**Appraisal Status Check:**
```php
// Can only self-assess if status is 'in_progress'
if ($appraisal['status'] != 'in_progress') {
    header('Location: my_appraisal.php?error=already_submitted');
    exit;
}

// Double-check goals are not locked
if ($appraisal['goals_locked'] == 1) {
    header('Location: my_appraisal.php?error=already_submitted');
    exit;
}
```

**Cycle Active Check:**
```php
// Verify cycle is still active (evaluation not ended)
$stmt = $db->prepare("
    SELECT ac.status, ac.evaluation_end_date
    FROM appraisal_cycles ac
    JOIN appraisals a ON ac.cycle_id = a.cycle_id
    WHERE a.appraisal_id = ?
");
$stmt->execute([$appraisalId]);
$cycle = $stmt->fetch();

if ($cycle['status'] != 'active') {
    header('Location: my_appraisal.php?error=cycle_closed');
    exit;
}

if (strtotime($cycle['evaluation_end_date']) < time()) {
    header('Location: my_appraisal.php?error=cycle_ended');
    exit;
}
```

---

### 3.2 Validation Rules

**Client-Side (JavaScript):**
- All goal ratings required (1-5)
- All competency ratings required (1-5)
- All competency comments required (non-empty text)
- File size max 10MB per file
- Max 20 files total
- File type validation (extensions listed)
- Show confirmation modal before submit

**Server-Side (PHP):**

```php
$errors = [];

// 1. Validate all goals are rated
$stmt = $db->prepare("SELECT COUNT(*) as total FROM goals WHERE appraisal_id = ?");
$stmt->execute([$appraisalId]);
$goalCount = $stmt->fetchColumn();

$ratedGoals = 0;
foreach ($_POST['goal_ratings'] as $goalId => $data) {
    if (!empty($data['rating'])) {
        $ratedGoals++;

        // Validate rating range
        if ($data['rating'] < 1 || $data['rating'] > 5) {
            $errors[] = "Goal rating must be between 1 and 5";
        }
    }
}

if ($ratedGoals != $goalCount) {
    $errors[] = "All goals must be rated";
}

// 2. Validate all competencies are rated WITH comments
$stmt = $db->prepare("
    SELECT COUNT(*) as total
    FROM employee_competencies
    WHERE appraisal_id = ?
");
$stmt->execute([$appraisalId]);
$compCount = $stmt->fetchColumn();

$ratedComps = 0;
foreach ($_POST['competency_ratings'] as $compId => $data) {
    if (!empty($data['rating'])) {
        $ratedComps++;

        // Validate rating range
        if ($data['rating'] < 1 || $data['rating'] > 5) {
            $errors[] = "Competency rating must be between 1 and 5";
        }

        // Validate MANDATORY comments
        if (empty(trim($data['comments']))) {
            $errors[] = "Comments are mandatory for all competencies";
        }

        // Minimum comment length
        if (strlen(trim($data['comments'])) < 10) {
            $errors[] = "Competency comments must be at least 10 characters";
        }
    }
}

if ($ratedComps != $compCount) {
    $errors[] = "All competencies must be rated";
}

// 3. Validate file uploads
if (isset($_FILES['documents'])) {
    $files = $_FILES['documents'];

    // Count existing files
    $stmt = $db->prepare("
        SELECT COUNT(*)
        FROM appraisal_documents
        WHERE appraisal_id = ? AND is_deleted = 0
    ");
    $stmt->execute([$appraisalId]);
    $existingFiles = $stmt->fetchColumn();

    // Max 20 files total
    if ($existingFiles + count($files['name']) > 20) {
        $errors[] = "Maximum 20 files allowed";
    }

    // Validate each file
    $allowedTypes = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'csv', 'jpg', 'jpeg', 'png', 'ppt', 'pptx'];

    foreach ($files['name'] as $index => $fileName) {
        if ($files['error'][$index] === UPLOAD_ERR_OK) {
            // File size (10MB max)
            if ($files['size'][$index] > 10 * 1024 * 1024) {
                $errors[] = "File {$fileName} exceeds 10MB limit";
            }

            // File type
            $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            if (!in_array($ext, $allowedTypes)) {
                $errors[] = "File {$fileName} has invalid file type";
            }
        }
    }
}

// 4. CSRF token validation
if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    $errors[] = "Invalid security token";
}
```

---

### 3.3 State Management

**Draft Save:**
- Status: `in_progress` (unchanged)
- Goals Locked: `0` (unchanged)
- Redirect: Same page with success message

**Final Submit:**
- Status: `in_progress` → `employee_submitted`
- Goals Locked: `0` → `1` (PERMANENT)
- Timestamp: `employee_submitted_at = NOW()`
- Redirect: My Appraisal page with success message

---

## 4. User Workflow Context

### Where This Page Fits

**Previous Step:**
- Manager set goals and competencies
- Status changed to `in_progress`
- Employee received notification

**Current Step:**
- Employee completes self-assessment
- File: `appraisals_self_assess.html` *(this page)*

**Next Step:**
- Manager rates employee (can see self-ratings side-by-side)
- File: `appraisals_rate.html`

---

### Entry Points

1. **From Dashboard:**
   - "Complete Self-Assessment" button/card
   - URL: `self_assess.php?appraisal_id=312`

2. **From My Appraisal:**
   - "Start Self-Assessment" button
   - URL: `self_assess.php?appraisal_id=312`

3. **From Notification:**
   - Click notification link
   - URL: `self_assess.php?appraisal_id=312`

---

## 5. Component Breakdown (For Implementation)

### 5.1 Controller: `src/appraisals/self_assess.php`

**Responsibilities:**
- Authenticate user (KaizenSSO)
- Authorize access (canSubmitSelfAssessment + owns appraisal)
- Check appraisal status (must be `in_progress`)
- Check cycle status (must be active)
- Fetch appraisal data
- Fetch goals with self-ratings
- Fetch competencies with self-ratings
- Fetch uploaded documents
- Handle form submission (draft or final)
- File upload processing
- Redirect on success

**Maximum Lines:** 150 lines

---

### 5.2 Logic Class: `src/includes/logic/SelfAssessLogic.php`

**Methods:**
```php
class SelfAssessLogic {

    // Get appraisal with employee info
    public function getAppraisalData($appraisalId, $userId) {
        // Returns: employee info, appraisal, cycle
    }

    // Get goals with self-ratings (if exist)
    public function getGoalsWithRatings($appraisalId) {
        // Returns: array of goals with self_rating, self_comments
    }

    // Get competencies with self-ratings (if exist)
    public function getCompetenciesWithRatings($appraisalId) {
        // Returns: array of competencies with self_rating, self_comments
    }

    // Get uploaded documents
    public function getDocuments($appraisalId) {
        // Returns: array of documents
    }

    // Validate form submission
    public function validateSubmission($appraisalId, $goalRatings, $compRatings, $isDraft) {
        // Returns: ['valid' => true/false, 'errors' => [...]]
    }

    // Save as draft
    public function saveDraft($appraisalId, $goalRatings, $compRatings, $userId) {
        // Save ratings without changing status
        // Returns: true/false
    }

    // Submit self-assessment (final)
    public function submitSelfAssessment($appraisalId, $goalRatings, $compRatings, $userId) {
        // 1. Save ratings
        // 2. Lock goals
        // 3. Update status to employee_submitted
        // 4. Send notification to manager
        // 5. Log activity
        // Returns: true/false
    }

    // Upload document
    public function uploadDocument($appraisalId, $file, $userId) {
        // 1. Validate file
        // 2. Move to storage
        // 3. Insert DB record
        // Returns: ['success' => true/false, 'document_id' => X]
    }

    // Delete document
    public function deleteDocument($documentId, $userId) {
        // Soft delete
        // Returns: true/false
    }

    // Calculate completion percentage
    public function calculateProgress($appraisalId) {
        // Returns: ['goals_rated' => X, 'comps_rated' => Y, 'percentage' => Z]
    }
}
```

**Maximum Lines:** 500 lines

---

### 5.3 View Template: `src/includes/views/self_assess.php`

**Required Variables:**
```php
<?php
/**
 * Required Variables:
 *
 * @var array $employee - Employee information
 *   - employee_id, employee_code, full_name, designation
 *
 * @var array $appraisal - Appraisal information
 *   - appraisal_id, cycle_name, status
 *
 * @var array $goals - Goals with self-ratings
 *   - Each: goal_id, goal_title, description, weightage_percentage,
 *           self_rating, self_comments
 *
 * @var array $competencies - Competencies with self-ratings
 *   - Each: employee_competency_id, competency_id, competency_name,
 *           description, category, self_rating, self_comments
 *
 * @var array $documents - Uploaded documents
 *   - Each: document_id, file_name, file_size, file_type, uploaded_at
 *
 * @var array $progress - Progress statistics
 *   - goals_rated, goals_total, comps_rated, comps_total, doc_count, percentage
 *
 * @var string $csrfToken - CSRF protection token
 */
?>
```

**Maximum Lines:** 500 lines

---

### 5.4 CSS File: `src/includes/styles/self_assess.css`

**Specific Styles:**
- `.progress-indicator` - Progress bar and stats
- `.goal-item` - Goal card with rating buttons
- `.rating-btn` - Visual rating buttons (1-5)
- `.rating-btn.selected` - Selected state styling
- `.upload-section` - Dashed box for file upload
- `.file-item` - Uploaded file display
- `.modal` - Confirmation modal styling

---

## 6. Error Handling

### Client-Side Errors
- **Incomplete ratings:** Alert before showing submit modal
- **Missing competency comments:** Alert with specific message
- **File too large:** Alert before upload
- **Too many files:** Alert when limit reached

### Server-Side Errors
- **Not employee's appraisal:** Redirect to dashboard with error
- **Already submitted:** Redirect to my_appraisal with message
- **Cycle closed:** Show error, cannot submit
- **Incomplete ratings:** Show error list, retain form data
- **Invalid file upload:** Show error, allow retry
- **Database error:** Show generic error, log detailed error

**Error Display:**
```php
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'already_submitted':
            echo '<div class="alert alert-danger">
                You have already submitted your self-assessment.
            </div>';
            break;
        case 'cycle_closed':
            echo '<div class="alert alert-danger">
                The appraisal cycle has been closed. You can no longer submit.
            </div>';
            break;
    }
}
```

---

## 7. Notifications & Activity Logging

### Trigger Notifications

**After Final Submit:**
```php
// Notification to manager
NotificationHelper::send([
    'user_id' => $managerId,
    'type' => 'self_assessment_submitted',
    'title' => 'Employee Submitted Self-Assessment',
    'message' => $employeeName . ' has completed their self-assessment. You can now provide your ratings.',
    'link' => '/appraisals/rate.php?appraisal_id=' . $appraisalId
]);

// Notification to employee (confirmation)
NotificationHelper::send([
    'user_id' => $employeeId,
    'type' => 'self_assessment_confirmed',
    'title' => 'Self-Assessment Submitted Successfully',
    'message' => 'Your self-assessment has been submitted. Your manager will now provide their ratings.',
    'link' => '/appraisals/my_appraisal.php'
]);
```

### Activity Log

**Draft Save:**
```php
ActivityLogger::log([
    'user_id' => $employeeId,
    'action' => 'self_assessment_draft_saved',
    'module' => 'appraisals',
    'record_id' => $appraisalId,
    'details' => [
        'goals_rated' => count($goalRatings),
        'comps_rated' => count($compRatings)
    ]
]);
```

**Final Submit:**
```php
ActivityLogger::log([
    'user_id' => $employeeId,
    'action' => 'self_assessment_submitted',
    'module' => 'appraisals',
    'record_id' => $appraisalId,
    'details' => [
        'goals_locked' => true,
        'status_change' => 'in_progress -> employee_submitted',
        'document_count' => count($documents)
    ]
]);
```

---

## 8. Performance Considerations

### Database Queries
- **Page Load:** 4 queries (appraisal, goals, competencies, documents)
- **Optimization:** Consider single query with joins for goals/competencies
- **Draft Save:** Upsert queries (efficient for repeated saves)
- **File Upload:** Asynchronous if possible (AJAX)

### JavaScript
- **Real-time Progress:** Updates on every rating change
- **Auto-save:** Consider implementing auto-save every 2 minutes
- **File Validation:** Client-side before upload (saves bandwidth)

### File Storage
- **Location:** Outside web root for security
- **Naming:** UUID or timestamp-based to prevent collisions
- **Path:** Store relative path in DB

---

## 9. Testing Checklist

### Functional Tests
- [ ] Can rate all goals (1-5)
- [ ] Can add optional comments to goals
- [ ] Can rate all competencies (1-5)
- [ ] Cannot submit without competency comments
- [ ] Can upload files (all allowed types)
- [ ] Cannot upload files over 10MB
- [ ] Cannot upload more than 20 files
- [ ] Can remove uploaded files
- [ ] Progress indicator updates correctly
- [ ] Save as draft works (can return later)
- [ ] Confirmation modal shows before submit
- [ ] Final submit locks goals

### Permission Tests
- [ ] Employee can only access their own appraisal
- [ ] Cannot access if already submitted
- [ ] Cannot access if cycle closed
- [ ] Non-employees cannot access

### Workflow Tests
- [ ] Can submit only when status = 'in_progress'
- [ ] Status changes to 'employee_submitted' after submit
- [ ] Goals locked after submit (goals_locked = 1)
- [ ] Manager receives notification after submit
- [ ] Cannot access page after submission

### Edge Cases
- [ ] All goals rated but no competencies (blocked)
- [ ] All competencies rated but empty comments (blocked)
- [ ] Browser back button after submit (redirected)
- [ ] Session timeout during form fill (retained on login)
- [ ] File upload failure (shows error, allows retry)
- [ ] Network error during submit (transaction rollback)

### UI/UX Tests
- [ ] Progress bar shows correct percentage
- [ ] Rating buttons toggle correctly
- [ ] File upload shows immediately
- [ ] Modal closes on cancel
- [ ] Form retains data on validation error
- [ ] Mobile responsive

---

## 10. Future Enhancements

1. **Auto-Save Feature:**
   - Save draft automatically every 2 minutes
   - Show "Last saved at HH:MM" indicator
   - Prevent data loss on accidental close

2. **Rich Text Editor:**
   - Allow formatting in comments (bold, bullets, etc.)
   - Helpful for detailed achievement descriptions

3. **Goal Achievement Evidence:**
   - Link specific documents to specific goals
   - Show evidence inline with each goal

4. **Rating Guidance:**
   - Hover tooltip explaining each rating level
   - Examples of what constitutes "Exceeds" vs "Outstanding"

5. **Comparison with Last Cycle:**
   - Show previous cycle's self-ratings side-by-side
   - Help employee track improvement

6. **Video Upload:**
   - Allow video recordings for complex achievements
   - Store on CDN or video platform

7. **Peer Input:**
   - Allow employee to suggest peers for 360 feedback
   - Manager can approve/modify list

8. **Milestone Tracker:**
   - Show goal milestones/checkpoints within cycle
   - Track progress before final rating

---

## Summary

This mockup represents the employee's self-assessment form - a critical workflow step that permanently locks goals once submitted. The design prioritizes:

1. **Clear Progress Tracking:** Real-time indicator shows completion status
2. **Irreversible Action Warning:** Prominent alerts about goal locking
3. **Visual Rating System:** Large, clickable buttons for easy rating
4. **Flexible Completion:** Draft save allows returning later
5. **Evidence Upload:** Document support for achievement proof
6. **Mandatory Justification:** Competency comments required
7. **Confirmation Before Submit:** Modal prevents accidental submission

The implementation requires careful validation (especially for competency comments), proper transaction handling for goal locking, and integration with the notification system to alert the manager.
