# Acknowledge Appraisal (Employee) - Mockup Explanation

**File:** `appraisals_acknowledge.html`
**User Role:** Employee
**Workflow Stage:** Step 10 (Final Acknowledgment)
**Permission Required:** `appraisals.acknowledge` (via `canAcknowledgeAppraisal()`)

---

## 1. Design Rationale

**Employee-Centric View:** Employee sees their complete appraisal after approval and sharing by manager

**Prominent Scores Display:** Performance scores shown at top for immediate visibility and impact

**Read-Only Comprehensive Review:** Employee reviews all ratings (self, manager, 360) before acknowledging

**Optional Employee Comments:** Provides space for employee to add final thoughts or response

**Final Step Clarity:** Clear messaging that acknowledgment is the final step in appraisal cycle

**Print/Download Option:** Allows employee to keep personal copy for records

**Simple Single Action:** One clear button - "Acknowledge Appraisal" with confirmation

**Cannot Edit:** Employee cannot change any ratings or comments at this stage - appraisal is final

---

## 2. Database Field Mappings

### Appraisal Overview (Read-Only Display)

| UI Element | Data Source | SQL |
|------------|-------------|-----|
| Employee Name | `employees.first_name`, `employees.last_name` | Current user |
| Employee ID | `employees.employee_code` | Current user |
| Designation | `employees.designation` | Current user |
| Department | `departments.department_name` | via JOIN |
| Manager Name | Manager from `employees` | via JOIN |
| Appraisal Cycle | `appraisal_cycles.cycle_name` | via JOIN |
| Status | `appraisals.status` | Should be 'shared' |
| Goal Score | `appraisals.goal_score` | DECIMAL(3,2) |
| Competency Score | `appraisals.competency_score` | DECIMAL(3,2) |
| Overall Rating | `appraisals.overall_rating` | DECIMAL(3,2) |

**SQL to Fetch Appraisal for Acknowledgment:**
```sql
SELECT
    a.appraisal_id,
    a.status,
    a.goal_score,
    a.competency_score,
    a.overall_rating,
    a.manager_overall_comments,
    a.shared_at,
    -- Employee details (current user)
    CONCAT(e.first_name, ' ', e.last_name) as employee_name,
    e.employee_code,
    e.designation,
    d.department_name,
    -- Manager details
    CONCAT(m.first_name, ' ', m.last_name) as manager_name,
    -- Cycle details
    ac.cycle_name,
    ac.cycle_year,
    -- Reviewer approval comments (latest)
    ar.comments as reviewer_comments,
    CONCAT(r.first_name, ' ', r.last_name) as reviewer_name
FROM appraisals a
JOIN employees e ON a.employee_id = e.employee_id
JOIN departments d ON e.department_id = d.department_id
JOIN employees m ON a.manager_id = m.employee_id
JOIN appraisal_cycles ac ON a.cycle_id = ac.cycle_id
LEFT JOIN appraisal_revisions ar ON a.appraisal_id = ar.appraisal_id
    AND ar.action = 'approved'
    AND ar.created_at = (
        SELECT MAX(created_at)
        FROM appraisal_revisions
        WHERE appraisal_id = a.appraisal_id AND action = 'approved'
    )
LEFT JOIN employees r ON ar.reviewer_id = r.employee_id
WHERE a.appraisal_id = ?
    AND a.employee_id = ? -- Current user must be the employee
    AND a.status = 'shared'
```

### Goals with Ratings (Read-Only)

Same as appraisals_review.html - shows employee self-rating and manager rating side-by-side.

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

Same as appraisals_review.html - shows both self and manager ratings.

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

### 360 Feedback (Read-Only)

Same as appraisals_review.html - shows all completed 360 feedback.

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

### Supporting Documents (Read-Only)

Same as appraisals_review.html - shows all uploaded documents.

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

### Save Acknowledgment

| UI Element | Table.Field | Notes |
|------------|-------------|-------|
| Status | `appraisals.status` | Update to 'acknowledged' |
| Acknowledged At | `appraisals.acknowledged_at` | TIMESTAMP |
| Employee Comments | `appraisals.employee_acknowledgment_comments` | TEXT, optional |

**Update SQL (Acknowledge Appraisal):**
```sql
UPDATE appraisals
SET
    status = 'acknowledged',
    acknowledged_at = NOW(),
    employee_acknowledgment_comments = ?
WHERE appraisal_id = ?
    AND employee_id = ? -- Verify ownership
    AND status = 'shared'
```

---

## 3. Business Logic & Validation

### Access Control

**Permission:** Employee must have `appraisals.acknowledge` permission (via `canAcknowledgeAppraisal()`)

**Employee Verification:**
```php
if (!$accessControl->canAcknowledgeAppraisal()) {
    header('Location: ../dashboard.php?error=access_denied');
    exit;
}

// Verify current user is the employee being appraised
if ($appraisal['employee_id'] != $employeeId) {
    header('Location: ../dashboard.php?error=not_your_appraisal');
    exit;
}
```

### Business Rules

**1. Appraisal Must Be in 'shared' Status:**
```php
if ($appraisal['status'] != 'shared') {
    $_SESSION['error_message'] = 'This appraisal cannot be acknowledged at this time.';
    header('Location: ../appraisals/my_appraisals.php');
    exit;
}
```

**2. Employee Comments Optional:**
```php
// Employee comments are optional
// No minimum length requirement
// Can acknowledge without comments
```

**3. Cannot Acknowledge Twice:**
```php
// Status check prevents duplicate acknowledgment
// Once status changes to 'acknowledged', cannot resubmit
```

**4. Acknowledgment is Final:**
```php
// After acknowledgment, appraisal cycle is complete
// No further changes allowed to ratings or comments
// Only viewing is allowed after acknowledgment
```

**5. Appraisal Must Be Approved:**
```php
// Manager must have shared the appraisal (status='shared')
// Cannot acknowledge if status is still 'pending_review' or 'revision_requested'
```

**6. Notification Triggers:**
```php
// After acknowledgment, notify manager and reviewer
// Marks cycle completion for HR reporting
```

---

## 4. Workflow Context

### Previous Steps
- Step 1-7: Goal setting through 360 feedback (if applicable)
- Step 8: Reviewer approved appraisal (status → 'approved')
- Step 9: Manager shared appraisal with employee (status → 'shared')

### Current Step
**Step 10: Employee Acknowledges Appraisal (FINAL STEP)**
- Employee views final appraisal with all ratings and scores
- Reviews manager and reviewer comments
- Optionally adds final comments or response
- Acknowledges receipt and understanding
- Status: `shared` → `acknowledged`

### Next Steps
- **Cycle Complete:** Appraisal is finalized
- **Reporting:** Appraisal data available for HR reports and analytics
- **View Only:** Appraisal can only be viewed, not edited
- **Next Cycle:** Employee waits for next appraisal cycle

### Entry Points
1. From notification → "Acknowledge Appraisal" link
2. From My Appraisals → "Pending Acknowledgment" → Click appraisal
3. From email notification (if enabled)
4. From dashboard → "Action Required" widget

### Exit Points
1. After acknowledgment → Redirect to My Appraisals with success message
2. Print/Download → Generate PDF (if implemented)

---

## 5. Component Breakdown

### 4-Component Structure

**1. Controller:** `src/appraisals/acknowledge.php` (max 150 lines)
- Authenticate employee using KaizenSSO
- Check `canAcknowledgeAppraisal()` permission
- Verify employee owns this appraisal
- Fetch complete appraisal details
- Verify status = 'shared'
- Handle acknowledgment submission
- Create Logic class instance
- Render view with data

**2. Logic Class:** `src/includes/logic/AppraisalAcknowledgeLogic.php` (max 500 lines)

**Methods:**
```php
class AppraisalAcknowledgeLogic {
    private $db;
    private $employeeId;

    public function __construct($db, $employeeId) {
        $this->db = $db;
        $this->employeeId = $employeeId;
    }

    /**
     * Get complete appraisal for acknowledgment
     */
    public function getAppraisalForAcknowledgment($appraisalId) {
        // Returns: employee info, manager info, scores, manager comments, reviewer comments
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
        // Returns: array of completed 360 feedback
    }

    /**
     * Get supporting documents
     */
    public function getDocuments($appraisalId) {
        // Returns: array of uploaded documents
    }

    /**
     * Acknowledge appraisal
     */
    public function acknowledgeAppraisal($appraisalId, $employeeComments) {
        // 1. Verify status = 'shared'
        // 2. Verify employee owns appraisal
        // 3. Begin transaction
        // 4. Update appraisals (status='acknowledged', acknowledged_at, employee_acknowledgment_comments)
        // 5. Create notifications for manager and reviewer
        // 6. Log activity
        // 7. Commit transaction
        // Returns: success boolean + message
    }

    /**
     * Generate PDF for download (Phase 2)
     */
    public function generatePDF($appraisalId) {
        // Generate printable PDF version of appraisal
        // Returns: PDF file path
    }
}
```

**3. View Template:** `src/includes/views/appraisal_acknowledge.php` (max 500 lines)
- Employee info banner (own info)
- Prominent scores section at top
- Manager and reviewer overall comments
- Complete READ-ONLY appraisal view
  - Goals section (side-by-side: self vs manager)
  - Competencies section (side-by-side: self vs manager)
  - 360 feedback section (if available)
  - Supporting documents
- Optional employee comments textarea
- Print/Download button
- Acknowledge button
- Confirmation modal

**Required Variables (from controller):**
```php
// Required variables:
// $appraisal - Array with employee info, manager info, scores, comments, status
// $goals - Array of goals with self and manager ratings
// $competencies - Array of competencies with self and manager ratings
// $feedback360 - Array of 360 feedback (empty if none)
// $documents - Array of uploaded documents
// $canAcknowledge - Boolean permission check result
// $logic - Instance of AppraisalAcknowledgeLogic
```

**4. CSS File:** `src/includes/styles/appraisal_acknowledge.css`
- Prominent scores section styling
- Side-by-side comparison layout
- Print-friendly styles
- Employee comments textarea
- Responsive design

---

## 6. Error Handling

### Client-Side Validation (JavaScript)

**1. Confirmation Required:**
- Show warning modal before acknowledgment
- Explain that acknowledgment is final
- Show scores recap in modal

**2. Print Functionality:**
- Ensure all sections visible when printing
- Hide navigation and buttons
- Format for A4/Letter paper

### Server-Side Validation (PHP)

**1. Permission Denied:**
```php
if (!$accessControl->canAcknowledgeAppraisal()) {
    header('Location: ../dashboard.php?error=access_denied');
    exit;
}
```

**2. Not Employee's Appraisal:**
```php
if ($appraisal['employee_id'] != $employeeId) {
    $_SESSION['error_message'] = 'You are not authorized to acknowledge this appraisal.';
    header('Location: ../appraisals/my_appraisals.php');
    exit;
}
```

**3. Invalid Status:**
```php
if ($appraisal['status'] != 'shared') {
    $_SESSION['error_message'] = 'This appraisal is not ready for acknowledgment.';
    header('Location: ../appraisals/my_appraisals.php');
    exit;
}
```

**4. Already Acknowledged:**
```php
if ($appraisal['status'] == 'acknowledged') {
    $_SESSION['info_message'] = 'You have already acknowledged this appraisal.';
    header('Location: ../appraisals/view.php?id=' . $appraisalId);
    exit;
}
```

**5. Database Errors:**
```php
try {
    $result = $logic->acknowledgeAppraisal($appraisalId, $employeeComments);
} catch (Exception $e) {
    error_log('Appraisal Acknowledgment Error: ' . $e->getMessage());
    $_SESSION['error_message'] = 'An error occurred. Please try again.';
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;
}
```

---

## 7. Notifications & Logging

### Notifications Sent

**1. To Manager:**
- **Type:** `appraisal_acknowledged`
- **Text:** "[Employee Name] has acknowledged their appraisal for [Cycle Name]."
- **Action Link:** `/appraisals/view.php?id={appraisal_id}`

**2. To Reviewer:**
- **Type:** `appraisal_acknowledged`
- **Text:** "[Employee Name] has acknowledged their appraisal. The cycle is now complete."
- **Action Link:** `/appraisals/view.php?id={appraisal_id}`

**3. To HR/Admin (Optional):**
- **Type:** `appraisal_cycle_completed`
- **Text:** "Appraisal cycle completed for [Employee Name]."
- **Action Link:** `/appraisals/view.php?id={appraisal_id}`

### Activity Logging

**Acknowledgment:**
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
    ?, -- employee_id (current user)
    'appraisal_acknowledged',
    'appraisals',
    ?, -- appraisal_id
    JSON_OBJECT(
        'appraisal_id', ?,
        'cycle_name', ?,
        'goal_score', ?,
        'competency_score', ?,
        'overall_rating', ?,
        'has_employee_comments', ?
    ),
    ?,
    ?,
    NOW()
)
```

---

## 8. Performance Considerations

### Database Optimization

**1. Single Query for Complete Appraisal:**
```php
// Fetch appraisal, goals, competencies, 360 feedback, documents in one query
// Reduces database calls
```

**2. Index on appraisals:**
```sql
CREATE INDEX idx_appraisals_employee_status ON appraisals(employee_id, status);
```

### Frontend Performance

**1. Print CSS Optimization:**
- Separate print stylesheet
- Hide unnecessary elements
- Optimize for paper size

**2. PDF Generation (Phase 2):**
- Generate PDF on-demand
- Cache generated PDFs for quick re-download
- Background job for large appraisals

---

## 9. Testing Checklist

### Functional Testing

- [ ] **Employee can access own appraisal**
- [ ] **Other employees cannot access**
- [ ] **Complete appraisal displayed correctly**
- [ ] **Scores prominently shown at top**
- [ ] **Goals and competencies in side-by-side layout**
- [ ] **360 feedback shown if available**
- [ ] **Documents downloadable**
- [ ] **Manager and reviewer comments visible**
- [ ] **Employee comments textarea functional** (optional)
- [ ] **Print button works**
  - [ ] Print preview shows all content
  - [ ] Navigation and buttons hidden in print
  - [ ] Format suitable for A4/Letter paper
- [ ] **Acknowledge button works**
  - [ ] Confirmation modal appears
  - [ ] Scores recap shown in modal
  - [ ] Employee comments previewed if entered
  - [ ] Status changes to 'acknowledged'
  - [ ] acknowledged_at timestamp set
  - [ ] Employee comments saved (if provided)
  - [ ] Notifications sent to manager and reviewer
  - [ ] Activity logged
  - [ ] Redirect to My Appraisals
- [ ] **Cannot acknowledge twice**
- [ ] **Success message displayed after acknowledgment**

### Edge Cases

- [ ] **Appraisal not in 'shared' status** → Access denied
- [ ] **Appraisal already acknowledged** → Redirect to view page
- [ ] **No 360 feedback** → Section hidden or empty state shown
- [ ] **No documents** → Section hidden or empty state shown
- [ ] **Very long employee comments** → Handled gracefully
- [ ] **Print on mobile** → Works or disabled with message

### Permission Testing

- [ ] **Employee role** → Can acknowledge own appraisal
- [ ] **Manager role** → Cannot acknowledge (unless employee of another manager)
- [ ] **Reviewer role** → Cannot acknowledge
- [ ] **HR/Admin role** → Cannot acknowledge (unless employee)

### UI/UX Testing

- [ ] **Responsive design** (mobile, tablet, desktop)
- [ ] **Scores section prominent and eye-catching**
- [ ] **Side-by-side layout clear**
- [ ] **Print output professional**
- [ ] **Modal confirmation clear**
- [ ] **Success/error messages helpful**

### Integration Testing

- [ ] **Notification system integration**
- [ ] **Activity logging integration**
- [ ] **KaizenSSO authentication**
- [ ] **Permission system integration**
- [ ] **PDF generation** (if implemented)

---

## 10. Future Enhancements

### Phase 2 Enhancements

**1. Structured Employee Response:**
- Instead of free-text comments, provide structured questions:
  - Satisfaction with appraisal process (1-5)
  - Agreement with manager ratings (1-5)
  - Development goals for next cycle
  - Manager feedback (anonymous)

**2. PDF Generation:**
- Auto-generate professional PDF of complete appraisal
- Include company branding and signatures
- Email PDF to employee automatically
- Archive PDFs for compliance

**3. Digital Signature:**
- Require digital signature instead of just button click
- More formal acknowledgment
- Legal compliance for some industries

**4. Acknowledgment Deadline:**
- Set deadline for employee to acknowledge (e.g., 7 days)
- Send reminders if not acknowledged
- Auto-acknowledge after deadline with notification

**5. Goal Setting for Next Cycle:**
- Allow employee to draft goals for next cycle during acknowledgment
- Shows forward-thinking and engagement
- Manager reviews and finalizes for next cycle

**6. Development Plan Creation:**
- Based on appraisal results, create development plan
- Identify training needs
- Set learning objectives for next cycle

**7. Comparison with Previous Cycles:**
- Show employee's performance trends over time
- Graphs and charts for visual representation
- Identify improvement or decline areas

**8. Peer Comparison (Anonymous):**
- Show how employee's rating compares to department average
- Anonymous benchmarking
- Motivational or informative

**9. Exit Survey (Optional):**
- Brief survey about appraisal process
- Feedback on manager's effectiveness
- Improve future appraisal cycles

**10. Social Recognition:**
- For high performers, option to share achievement on internal social platform
- Public recognition for outstanding ratings

**11. Career Path Suggestions:**
- Based on competency ratings, suggest career paths
- Recommend roles that align with strengths
- Integration with career development module

**12. Email Receipt:**
- Auto-send email confirmation after acknowledgment
- Includes summary of scores
- Link to view full appraisal anytime

---

## Key Takeaways

**Critical Features:**
- READ-ONLY comprehensive view of final appraisal
- Prominent display of performance scores
- Side-by-side comparison (self vs manager)
- Optional employee comments
- Simple, clear acknowledgment process
- Print/Download option for personal records

**Database Operations:**
- Update `appraisals.status` to 'acknowledged'
- Set `appraisals.acknowledged_at` timestamp
- Save `appraisals.employee_acknowledgment_comments` (optional)
- Notifications to manager and reviewer
- Activity logging

**Validation Rules:**
- Status must be 'shared'
- Employee must own the appraisal
- Cannot acknowledge twice
- Employee comments optional (no validation)

**Workflow Impact:**
- Final step in appraisal cycle
- Marks cycle completion
- Unlocks reporting and analytics
- Appraisal archived for future reference
