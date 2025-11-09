# Select Employee Competencies - Mockup Explanation

**File:** `appraisals_competencies_select.html`
**User Role:** Manager
**Workflow Stage:** Goal Setting (Step 2 of 2)
**Permission Required:** `goals.set` (via `canSetGoals()`)

---

## 1. Design Rationale

### Why This Page Exists
After setting goals for an employee, managers must select competencies from the organization's competency library. This is Step 2 of the goal-setting process. Competencies are standardized behavioral and technical skills that will be evaluated alongside goals.

### Key Design Decisions

**1. Category-Based Organization**
- **Why:** With potentially dozens of competencies in the library, categorizing them (Technical, Behavioral, Leadership) makes it easier for managers to find relevant ones.
- **UX Benefit:** Reduces cognitive load, allows quick scanning of relevant categories.

**2. Maximum 7 Competencies**
- **Why:** Based on research showing that 5-7 competencies provide comprehensive evaluation without overwhelming the review process.
- **Implementation:** Hard limit with visual feedback when reached.

**3. Real-Time Selection Preview**
- **Why:** Managers need immediate feedback on what they've selected without scrolling through categories.
- **UX Benefit:** Quick deselection via tags, visual count indicator shows progress toward limit.

**4. Checkbox + Card Click Pattern**
- **Why:** Larger click area (entire card) is more user-friendly than tiny checkboxes.
- **Accessibility:** Checkbox still present for screen readers and keyboard navigation.

**5. Visual Distinction for Selected Items**
- **Why:** Clear visual feedback prevents double-selection confusion.
- **Implementation:** Border color change + background tint + checkmark.

**6. Collapsible Categories**
- **Why:** Reduces visual clutter, allows managers to focus on one category at a time.
- **Default State:** Technical and Behavioral expanded (most common), Leadership collapsed.

---

## 2. Database Field Mappings

### 2.1 Employee Banner (Top)

| UI Element | Data Source | SQL Query |
|------------|-------------|-----------|
| **Avatar Initials** | Calculated from `employees.first_name`, `employees.last_name` | `CONCAT(LEFT(first_name, 1), LEFT(last_name, 1))` |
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
    CONCAT(e.first_name, ' ', e.last_name) as full_name
FROM employees e
JOIN appraisals a ON e.employee_id = a.employee_id
JOIN appraisal_cycles ac ON a.cycle_id = ac.cycle_id
WHERE a.appraisal_id = ? -- appraisal_id from URL parameter
```

---

### 2.2 Competency List

| UI Element | Data Source | Notes |
|------------|-------------|-------|
| **Competency Name** | `competencies_master.competency_name` | Display: `Problem Solving` |
| **Competency Description** | `competencies_master.description` | Full text description |
| **Category Badge** | `competencies_master.category` | ENUM: 'technical', 'behavioral', 'leadership' |
| **Competency ID** | `competencies_master.competency_id` | Hidden value for checkbox |
| **Is Active** | `competencies_master.is_active` | Filter: Only show active competencies |

**SQL to Fetch Competency Library:**
```sql
SELECT
    competency_id,
    competency_name,
    description,
    category
FROM competencies_master
WHERE is_active = 1
  AND is_deleted = 0
ORDER BY
    CASE category
        WHEN 'technical' THEN 1
        WHEN 'behavioral' THEN 2
        WHEN 'leadership' THEN 3
    END,
    competency_name ASC
```

---

### 2.3 Previously Selected Competencies (Pre-populate)

**SQL to Fetch Already Selected Competencies:**
```sql
SELECT
    ec.employee_competency_id,
    ec.competency_id,
    cm.competency_name
FROM employee_competencies ec
JOIN competencies_master cm ON ec.competency_id = cm.competency_id
WHERE ec.appraisal_id = ? -- appraisal_id from URL
ORDER BY ec.created_at ASC
```

**Why Pre-populate:**
- Manager may be editing existing competency selections
- Allows manager to return to this page and modify selections before employee self-assessment

---

### 2.4 Form Submission

**Action:** `POST to competencies_select.php`

**Form Data:**
```php
$_POST = [
    'csrf_token' => 'token_value',
    'appraisal_id' => 312,
    'competencies' => [5, 8, 15] // Array of competency IDs
];
```

**Database Operations (Transaction):**

1. **Delete existing selections:**
```sql
DELETE FROM employee_competencies
WHERE appraisal_id = ?
```

2. **Insert new selections:**
```sql
INSERT INTO employee_competencies
    (appraisal_id, competency_id, created_by, created_at)
VALUES
    (?, ?, ?, NOW()),
    (?, ?, ?, NOW()),
    (?, ?, ?, NOW())
-- Repeat for each selected competency
```

3. **Update appraisal status (if needed):**
```sql
UPDATE appraisals
SET
    competencies_selected = 1,
    updated_at = NOW(),
    updated_by = ?
WHERE appraisal_id = ?
```

---

## 3. Business Logic & Validation

### 3.1 Access Control

**Permission Check (Controller):**
```php
$accessControl = AccessControl::requireAccess();

// Manager must have goals.set permission
if (!$accessControl->canSetGoals()) {
    header('Location: ../dashboard.php?error=access_denied');
    exit;
}

// Manager must be the direct manager of this employee
if (!$accessControl->isManagerOf($employeeId)) {
    header('Location: ../dashboard.php?error=not_your_employee');
    exit;
}
```

**Appraisal Status Check:**
```php
// Can only edit competencies if appraisal status is 'goal_setting' or 'in_progress'
$allowedStatuses = ['goal_setting', 'in_progress'];

if (!in_array($appraisal['status'], $allowedStatuses)) {
    header('Location: view.php?id=' . $appraisalId . '&error=cannot_edit_competencies');
    exit;
}
```

**Goal Lock Check:**
```php
// If employee has submitted self-assessment, goals/competencies are LOCKED
if ($appraisal['goals_locked'] == 1) {
    header('Location: view.php?id=' . $appraisalId . '&error=goals_locked');
    exit;
}
```

---

### 3.2 Validation Rules

**Client-Side (JavaScript):**
- Minimum 1 competency required
- Maximum 7 competencies allowed
- Disable submit button if count = 0
- Show warning alert if trying to select beyond 7

**Server-Side (PHP):**
```php
// Validate competency count
if (count($_POST['competencies']) < 1) {
    $errors[] = 'At least 1 competency must be selected';
}

if (count($_POST['competencies']) > 7) {
    $errors[] = 'Maximum 7 competencies allowed';
}

// Validate all competency IDs exist and are active
$competencyIds = $_POST['competencies'];
$placeholders = implode(',', array_fill(0, count($competencyIds), '?'));

$stmt = $db->prepare("
    SELECT COUNT(*) as valid_count
    FROM competencies_master
    WHERE competency_id IN ($placeholders)
      AND is_active = 1
      AND is_deleted = 0
");
$stmt->execute($competencyIds);
$result = $stmt->fetch();

if ($result['valid_count'] != count($competencyIds)) {
    $errors[] = 'One or more selected competencies are invalid';
}

// Validate appraisal exists and belongs to manager
$stmt = $db->prepare("
    SELECT a.appraisal_id, a.status, a.goals_locked, e.manager_id
    FROM appraisals a
    JOIN employees e ON a.employee_id = e.employee_id
    WHERE a.appraisal_id = ?
");
$stmt->execute([$_POST['appraisal_id']]);
$appraisal = $stmt->fetch();

if (!$appraisal) {
    $errors[] = 'Appraisal not found';
}

if ($appraisal['manager_id'] != $currentUserId) {
    $errors[] = 'You are not authorized to edit this appraisal';
}

if ($appraisal['goals_locked'] == 1) {
    $errors[] = 'Competencies cannot be changed after employee self-assessment';
}
```

---

### 3.3 State Management

**Appraisal Status Transitions:**
- **Before:** `goal_setting` (goals defined, competencies pending)
- **After:** `in_progress` (goals + competencies complete, ready for employee)

**Trigger:**
```php
// After saving competencies, check if goals are also complete
$stmt = $db->prepare("
    SELECT COUNT(*) as goal_count
    FROM goals
    WHERE appraisal_id = ?
");
$stmt->execute([$appraisalId]);
$result = $stmt->fetch();

// If goals exist AND competencies selected, move to in_progress
if ($result['goal_count'] > 0) {
    $stmt = $db->prepare("
        UPDATE appraisals
        SET status = 'in_progress'
        WHERE appraisal_id = ?
          AND status = 'goal_setting'
    ");
    $stmt->execute([$appraisalId]);
}
```

---

## 4. User Workflow Context

### Where This Page Fits in the Process

**Previous Step:**
- Manager set goals with weightages totaling 100%
- File: `appraisals_goals_set.html`

**Current Step:**
- Manager selects 1-7 competencies from library
- File: `appraisals_competencies_select.html` *(this page)*

**Next Step:**
- Manager assigns reviewer (if applicable)
- Employee receives notification to start self-assessment
- File: `appraisals_self_assess.html`

---

### Entry Points to This Page

1. **From My Team List:**
   - Manager clicks "Set Competencies" button
   - URL: `competencies_select.php?appraisal_id=312`

2. **From Goal Setting Page:**
   - After saving goals, manager clicks "Next: Select Competencies"
   - URL: `competencies_select.php?appraisal_id=312`

3. **From Appraisal View:**
   - Manager clicks "Edit Competencies" (before employee submission)
   - URL: `competencies_select.php?appraisal_id=312`

---

## 5. Component Breakdown (For Implementation)

### 5.1 Controller: `src/appraisals/competencies_select.php`

**Responsibilities:**
- Authenticate user (KaizenSSO)
- Authorize access (canSetGoals + isManagerOf)
- Check appraisal status and lock status
- Fetch appraisal data
- Fetch competency library
- Fetch previously selected competencies
- Handle form submission
- Redirect on success

**Maximum Lines:** 150 lines

---

### 5.2 Logic Class: `src/includes/logic/CompetencySelectLogic.php`

**Methods:**
```php
class CompetencySelectLogic {

    // Fetch competency library (grouped by category)
    public function getCompetencyLibrary() {
        // Returns: ['technical' => [...], 'behavioral' => [...], 'leadership' => [...]]
    }

    // Fetch already selected competencies for appraisal
    public function getSelectedCompetencies($appraisalId) {
        // Returns: [5, 8, 15] (array of competency IDs)
    }

    // Validate competency selection
    public function validateSelection($appraisalId, $competencyIds) {
        // Returns: ['valid' => true/false, 'errors' => [...]]
    }

    // Save selected competencies (transaction)
    public function saveCompetencies($appraisalId, $competencyIds, $userId) {
        // 1. Delete existing
        // 2. Insert new
        // 3. Update appraisal status if needed
        // Returns: true/false
    }

    // Check if competencies can be edited
    public function canEditCompetencies($appraisalId) {
        // Checks: status, goals_locked
        // Returns: true/false
    }
}
```

**Maximum Lines:** 500 lines

---

### 5.3 View Template: `src/includes/views/competencies_select.php`

**Required Variables (passed from controller):**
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
 * @var array $competenciesLibrary - Grouped competencies
 *   - ['technical'] => [competency1, competency2, ...]
 *   - ['behavioral'] => [...]
 *   - ['leadership'] => [...]
 *
 * @var array $selectedCompetencies - Array of selected competency IDs
 *   - [5, 8, 15]
 *
 * @var int $goalCount - Number of goals already set
 *
 * @var string $csrfToken - CSRF protection token
 */
?>
```

**Maximum Lines:** 500 lines

---

### 5.4 CSS File: `src/includes/styles/competencies_select.css`

**Specific Styles:**
- `.competency-item` - Card styling with hover effects
- `.competency-item.selected` - Selected state styling
- `.selected-preview` - Preview box styling
- `.category-header` - Collapsible category header
- `.competency-badge` - Color-coded category badges

---

## 6. Error Handling

### Client-Side Errors
- **No competencies selected:** Disable submit button
- **7 competencies selected:** Show warning alert, prevent additional selections
- **Form validation:** Browser native validation for required fields

### Server-Side Errors
- **Invalid appraisal ID:** Redirect to team list with error
- **Not manager of employee:** Redirect to dashboard with access denied
- **Goals locked:** Redirect to appraisal view with error message
- **Invalid competency IDs:** Show error message, retain form data
- **Database error:** Show generic error, log detailed error

**Error Display:**
```php
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'goals_locked':
            echo '<div class="alert alert-danger">
                Competencies cannot be changed after employee self-assessment.
            </div>';
            break;
        case 'not_your_employee':
            echo '<div class="alert alert-danger">
                You can only manage appraisals for your direct reports.
            </div>';
            break;
    }
}
```

---

## 7. Notifications & Activity Logging

### Trigger Notifications
After saving competencies:

```php
// Notification to employee (if status changed to in_progress)
if ($statusChanged) {
    NotificationHelper::send([
        'user_id' => $employeeId,
        'type' => 'appraisal_ready',
        'title' => 'Appraisal Ready for Self-Assessment',
        'message' => 'Your manager has set goals and competencies. You can now start your self-assessment.',
        'link' => '/appraisals/self_assess.php?appraisal_id=' . $appraisalId
    ]);
}
```

### Activity Log
```php
ActivityLogger::log([
    'user_id' => $managerId,
    'action' => 'competencies_selected',
    'module' => 'appraisals',
    'record_id' => $appraisalId,
    'details' => [
        'employee_id' => $employeeId,
        'competency_count' => count($competencyIds),
        'competency_ids' => $competencyIds
    ]
]);
```

---

## 8. Performance Considerations

### Database Queries
- **Page Load:** 3 queries (employee info, competency library, selected competencies)
- **Optimization:** Consider caching competency library (changes infrequently)

### JavaScript
- **Real-time Updates:** Selected preview updates on every checkbox change
- **No AJAX:** Full form submission (simple, reliable)

---

## 9. Testing Checklist

### Functional Tests
- [ ] Can select 1 competency
- [ ] Can select 7 competencies (maximum)
- [ ] Cannot select 8th competency (warning shown)
- [ ] Can deselect from preview tags
- [ ] Selected items persist on form submission
- [ ] Category collapse/expand works
- [ ] Submit button disabled when no selection

### Permission Tests
- [ ] Manager can select competencies for direct reports
- [ ] Manager cannot select for non-direct reports
- [ ] Non-managers cannot access page

### Workflow Tests
- [ ] Can edit competencies in 'goal_setting' status
- [ ] Can edit competencies in 'in_progress' status
- [ ] Cannot edit competencies after employee submission
- [ ] Status changes to 'in_progress' when goals + competencies complete

### Edge Cases
- [ ] All competencies already selected (cannot select more)
- [ ] No competencies in library (show message)
- [ ] Competency deleted between page load and submission
- [ ] Multiple managers accessing same appraisal (concurrent edit)

---

## 10. Future Enhancements

1. **Suggested Competencies:**
   - AI-based suggestions based on employee role/designation
   - Show "commonly selected" competencies for this role

2. **Competency Search:**
   - Search bar to filter competencies by name/description
   - Useful when library grows large

3. **Competency Preview:**
   - Hover tooltip showing full description
   - Link to detailed competency definition

4. **Bulk Operations:**
   - "Copy from last cycle" - auto-select same competencies as previous appraisal
   - "Apply template" - pre-defined competency sets by role

5. **Drag-and-Drop Ordering:**
   - Allow managers to prioritize competencies
   - Affects display order during rating

---

## Summary

This mockup represents a critical step in the appraisal process where managers select standardized competencies that will be evaluated. The design prioritizes:

1. **Ease of Selection:** Large click areas, visual feedback
2. **Organization:** Category-based grouping with collapse/expand
3. **Limit Enforcement:** Clear visual indicators and hard limit at 7
4. **Real-time Preview:** Immediate feedback on selections
5. **Flexibility:** Easy to add/remove selections before final save

The implementation requires careful validation both client and server-side, proper transaction handling, and integration with the broader appraisal workflow status management.
