# View Appraisal (Comprehensive READ-ONLY) - Mockup Explanation

**File:** `appraisals_view.html`
**User Roles:** Employee (own), Manager (team), Reviewer (assigned), HR (all), Admin (all)
**Workflow Stage:** View Only (All Stages)
**Permission Required:** `appraisals.view` (via `canViewAppraisals()`) + role-based access control

---

## 1. Design Rationale

**Multi-Role Access:** Single comprehensive view accessible by different roles with appropriate permission checks

**Complete Information Display:** Shows ALL appraisal data in one place - no need to navigate multiple pages

**Progressive Disclosure:** Primary information (scores, goals, competencies) always visible, secondary information (360 feedback, documents, audit trail) collapsible

**Visual Timeline:** Clear chronological representation of appraisal workflow progress

**Prominent Scores:** Performance scores displayed at top for immediate understanding of results

**Print-Optimized:** Professional print layout for PDF generation and archival

**Permission-Based Actions:** Buttons and sections show/hide based on user role and appraisal status

**Read-Only by Design:** No editing capability - purely for viewing and understanding complete appraisal

---

## 2. Database Field Mappings

### Appraisal Overview

| UI Element | Data Source | SQL |
|------------|-------------|-----|
| Appraisal ID | `appraisals.appraisal_id` | Display |
| Status | `appraisals.status` | Badge with color coding |
| Employee Name | `employees.first_name`, `employees.last_name` | Display |
| Employee Photo | `employees.profile_photo_url` | Image or initials fallback |
| Employee ID | `employees.employee_code` | Display |
| Designation | `employees.designation` | Display |
| Department | `departments.department_name` | via JOIN |
| Manager Name | Manager from `employees` | via JOIN |
| Reviewer Name | Reviewer from `employees` | via JOIN (if applicable) |
| Cycle Name | `appraisal_cycles.cycle_name` | Display |
| Cycle Period | `appraisal_cycles.cycle_year` | Display |

**SQL for Complete Appraisal Overview:**
```sql
SELECT
    a.appraisal_id,
    a.status,
    a.goal_score,
    a.competency_score,
    a.overall_rating,
    a.manager_overall_comments,
    a.employee_acknowledgment_comments,
    a.created_at,
    a.goals_set_at,
    a.employee_submitted_at,
    a.manager_submitted_at,
    a.approved_at,
    a.shared_at,
    a.acknowledged_at,
    -- Employee details
    e.employee_id,
    CONCAT(e.first_name, ' ', e.last_name) as employee_name,
    e.employee_code,
    e.designation,
    e.profile_photo_url,
    d.department_name,
    -- Manager details
    CONCAT(m.first_name, ' ', m.last_name) as manager_name,
    m.designation as manager_designation,
    -- Reviewer details (if applicable)
    CONCAT(r.first_name, ' ', r.last_name) as reviewer_name,
    ar.comments as reviewer_comments,
    ar.created_at as reviewed_at,
    -- Cycle details
    ac.cycle_name,
    ac.cycle_year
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
```

### Timeline/Audit Trail

| UI Element | Table.Field | Notes |
|------------|-------------|-------|
| Goals Set | `appraisals.goals_set_at` | Timestamp |
| Self-Assessment | `appraisals.employee_submitted_at` | Timestamp |
| Manager Rating | `appraisals.manager_submitted_at` | Timestamp |
| Reviewed | `appraisals.approved_at` | Timestamp |
| Shared | `appraisals.shared_at` | Timestamp |
| Acknowledged | `appraisals.acknowledged_at` | Timestamp |
| Action Details | `activity_log` | Full audit trail |

**SQL for Audit Trail:**
```sql
SELECT
    al.activity_log_id,
    al.action,
    al.created_at,
    al.details,
    CONCAT(e.first_name, ' ', e.last_name) as user_name,
    e.designation
FROM activity_log al
JOIN employees e ON al.employee_id = e.employee_id
WHERE al.module = 'appraisals'
    AND al.record_id = ?
ORDER BY al.created_at ASC
```

### Goals, Competencies, 360 Feedback, Documents

Same queries as in previous explanation files (appraisals_review.html, appraisals_acknowledge.html).

### Revision History (If Applicable)

**SQL for All Revisions:**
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
ORDER BY ar.created_at ASC
```

---

## 3. Business Logic & Validation

### Access Control (Role-Based)

**Permission:** User must have `appraisals.view` permission (via `canViewAppraisals()`)

**Access Rules by Role:**

**1. Employee:**
```php
// Can view ONLY their own appraisals
if ($userRole == 'employee' && $appraisal['employee_id'] != $employeeId) {
    header('Location: ../dashboard.php?error=access_denied');
    exit;
}
```

**2. Manager:**
```php
// Can view appraisals of direct reports
if ($userRole == 'manager' && $appraisal['manager_id'] != $employeeId) {
    // Check if employee is a direct report
    if (!$accessControl->isManagerOf($appraisal['employee_id'])) {
        header('Location: ../dashboard.php?error=access_denied');
        exit;
    }
}
```

**3. Reviewer:**
```php
// Can view appraisals they have reviewed
$stmt = $db->prepare("
    SELECT COUNT(*) as count
    FROM appraisal_revisions
    WHERE appraisal_id = ? AND reviewer_id = ?
");
$stmt->execute([$appraisalId, $employeeId]);
$hasReviewed = $stmt->fetchColumn() > 0;

if ($userRole == 'reviewer' && !$hasReviewed) {
    header('Location: ../dashboard.php?error=access_denied');
    exit;
}
```

**4. HR:**
```php
// Can view ALL appraisals (no restrictions)
if ($accessControl->hasRole('hr')) {
    // Full access to all appraisals
}
```

**5. Admin:**
```php
// Can view ALL appraisals (no restrictions)
// Admin has all HR permissions
if ($accessControl->hasRole('admin')) {
    // Full access to all appraisals (via HR permissions)
}
```

### Business Rules

**1. Visibility Based on Status:**
```php
// Some sections only visible at certain statuses
if ($appraisal['status'] == 'goal_setting') {
    // Only goals section visible
    $showCompetencies = false;
    $showRatings = false;
}

if (in_array($appraisal['status'], ['acknowledged', 'shared'])) {
    // All sections visible
    $showAllSections = true;
}
```

**2. 360 Feedback Visibility:**
```php
// 360 feedback visible only after manager shares appraisal
if ($appraisal['status'] != 'shared' && $appraisal['status'] != 'acknowledged') {
    if ($userRole == 'employee') {
        $show360Feedback = false; // Employee can't see peer feedback until shared
    }
}
```

**3. Sensitive Comments Visibility:**
```php
// Manager comments on employee might be sensitive
// Only show after appraisal is shared
if ($userRole == 'employee' && $appraisal['status'] != 'shared' && $appraisal['status'] != 'acknowledged') {
    $showManagerComments = false;
}
```

**4. Document Download Permission:**
```php
// All users with view access can download documents
// But external links might be logged for audit
```

**5. Print/Export Permission:**
```php
// All roles can print their own or accessible appraisals
// PDF export might be role-restricted (e.g., only after acknowledgment)
```

---

## 4. Workflow Context

### Entry Points
1. From My Appraisals List → Click "View" button
2. From Team Appraisals (Manager) → Click appraisal row
3. From Pending Reviews (Reviewer) → Click "View" link
4. From Appraisal Reports (HR/Admin) → Click employee name
5. From notification → Click appraisal link
6. From search → Global appraisal search results
7. Direct URL with appraisal ID (with permission check)

### Use Cases

**Employee:**
- View own appraisal status
- Track progress through workflow
- Review goals and competencies set by manager
- See self-assessment submissions
- View final ratings after manager shares
- Read 360 feedback from peers
- Review scores and overall rating
- Print copy for personal records

**Manager:**
- Monitor team appraisals progress
- Review completed appraisals
- Verify goals and ratings submitted
- Check 360 feedback responses
- Prepare for one-on-one discussions
- Export for reporting

**Reviewer:**
- Review appraisals assigned for approval
- Verify accuracy and completeness
- Check for anomalies or concerns
- Track revision history

**HR/Admin:**
- Audit appraisals across organization
- Generate reports and analytics
- Investigate complaints or disputes
- Compliance and record-keeping
- Identify trends and patterns

---

## 5. Component Breakdown

### 4-Component Structure

**1. Controller:** `src/appraisals/view.php` (max 150 lines)
- Authenticate user using KaizenSSO
- Check `canViewAppraisals()` permission
- Verify role-based access to this appraisal
- Fetch complete appraisal details
- Determine which sections to show based on role and status
- Create Logic class instance
- Render view with data

**2. Logic Class:** `src/includes/logic/AppraisalViewLogic.php` (max 500 lines)

**Methods:**
```php
class AppraisalViewLogic {
    private $db;
    private $employeeId;

    public function __construct($db, $employeeId) {
        $this->db = $db;
        $this->employeeId = $employeeId;
    }

    /**
     * Get complete appraisal details
     */
    public function getCompleteAppraisal($appraisalId) {
        // Returns: employee info, manager info, reviewer info, scores, status, all timestamps
    }

    /**
     * Check if current user can access this appraisal
     */
    public function canAccessAppraisal($appraisalId) {
        // Role-based access control
        // Returns: boolean
    }

    /**
     * Get goals with all ratings (self, manager, 360)
     */
    public function getGoalsWithAllRatings($appraisalId) {
        // Returns: array of goals with employee, manager, and aggregated 360 ratings
    }

    /**
     * Get competencies with all ratings
     */
    public function getCompetenciesWithAllRatings($appraisalId) {
        // Returns: array of competencies with all ratings
    }

    /**
     * Get 360 feedback details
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
     * Get complete audit trail
     */
    public function getAuditTrail($appraisalId) {
        // Returns: chronological array of all actions taken on this appraisal
    }

    /**
     * Get revision history
     */
    public function getRevisionHistory($appraisalId) {
        // Returns: array of all reviewer approve/reject actions
    }

    /**
     * Get timeline milestones
     */
    public function getTimelineMilestones($appraisalId) {
        // Returns: array of key dates (goals set, submitted, rated, reviewed, shared, acknowledged)
    }

    /**
     * Generate PDF (Phase 2)
     */
    public function generatePDF($appraisalId) {
        // Generate printable PDF version
        // Returns: PDF file path or download stream
    }

    /**
     * Email appraisal copy (Phase 2)
     */
    public function emailCopy($appraisalId, $recipientEmail) {
        // Send PDF copy via email
        // Returns: success boolean + message
    }
}
```

**3. View Template:** `src/includes/views/appraisal_view.php` (max 500 lines)
- Employee info banner with photo
- Appraisal overview with timeline
- Prominent scores section
- Goals section (all ratings)
- Competencies section (all ratings)
- Manager overall comments
- Reviewer comments
- 360 feedback section (collapsible)
- Supporting documents (collapsible)
- Employee acknowledgment (if acknowledged)
- Complete audit trail (collapsible)
- Revision history (collapsible, if applicable)
- Action buttons (Print, Export, Email, Back)

**Required Variables (from controller):**
```php
// Required variables:
// $appraisal - Array with complete appraisal data, employee info, scores
// $goals - Array of goals with all ratings
// $competencies - Array of competencies with all ratings
// $feedback360 - Array of 360 feedback
// $documents - Array of uploaded documents
// $auditTrail - Array of all actions taken
// $revisionHistory - Array of reviewer actions
// $timeline - Array of key milestone dates
// $userRole - Current user's role (employee/manager/reviewer/admin/hr)
// $canEdit - Boolean (based on status and permissions)
// $canExport - Boolean (based on role)
// $logic - Instance of AppraisalViewLogic
```

**4. CSS File:** `src/includes/styles/appraisal_view.css`
- Comprehensive layout styling
- Timeline visualization
- Collapsible sections
- Print-optimized styles
- Progress bars for scores
- Document grid layout
- Responsive design

---

## 6. Error Handling

### Client-Side

**1. Collapsible Sections:**
- Smooth expand/collapse transitions
- Icon rotation on toggle
- Remember user preferences (localStorage)

**2. Print Preparation:**
- Expand all collapsible sections before print
- Hide navigation and action buttons
- Optimize layout for A4/Letter

**3. PDF Download:**
- Show loading indicator during generation
- Handle errors if PDF fails to generate

### Server-Side Validation (PHP)

**1. Permission Denied:**
```php
if (!$accessControl->canViewAppraisals()) {
    header('Location: ../dashboard.php?error=access_denied');
    exit;
}
```

**2. Role-Based Access Violation:**
```php
if (!$logic->canAccessAppraisal($appraisalId)) {
    $_SESSION['error_message'] = 'You are not authorized to view this appraisal.';
    header('Location: ../appraisals/list.php');
    exit;
}
```

**3. Appraisal Not Found:**
```php
if (!$appraisal) {
    $_SESSION['error_message'] = 'Appraisal not found.';
    header('Location: ../appraisals/list.php');
    exit;
}
```

**4. Invalid Appraisal ID:**
```php
if (!is_numeric($appraisalId) || $appraisalId <= 0) {
    $_SESSION['error_message'] = 'Invalid appraisal ID.';
    header('Location: ../appraisals/list.php');
    exit;
}
```

---

## 7. Notifications & Logging

### Activity Logging

**View Action:**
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
    ?, -- current user
    'appraisal_viewed',
    'appraisals',
    ?, -- appraisal_id
    JSON_OBJECT(
        'appraisal_id', ?,
        'employee_id', ?,
        'employee_name', ?,
        'viewer_role', ?
    ),
    ?,
    ?,
    NOW()
)
```

**PDF Export:**
```sql
-- Log PDF downloads for audit trail
INSERT INTO activity_log (...) VALUES (...'appraisal_pdf_exported'...)
```

### No Notifications Sent
- Viewing appraisals is a read-only action
- No notifications triggered
- Only audit logging for compliance

---

## 8. Performance Considerations

### Database Optimization

**1. Single Complex Query:**
- Fetch all data in one query using JOINs
- Reduces database round trips
- Use LEFT JOINs for optional data (360 feedback, revisions)

**2. Caching:**
```php
// Cache appraisal data for 5 minutes
$cacheKey = "appraisal_view_{$appraisalId}";
$cachedData = $cache->get($cacheKey);

if (!$cachedData) {
    $data = $logic->getCompleteAppraisal($appraisalId);
    $cache->set($cacheKey, $data, 300); // 5 minutes
}
```

**3. Lazy Load Sections:**
```javascript
// Load 360 feedback and audit trail via AJAX only when expanded
// Reduces initial page load time
```

**4. Index Optimization:**
```sql
CREATE INDEX idx_appraisals_view ON appraisals(appraisal_id, status);
CREATE INDEX idx_activity_log_appraisal ON activity_log(module, record_id);
```

### Frontend Performance

**1. Progressive Loading:**
- Load main content first
- Lazy load collapsible sections
- Defer PDF generation until requested

**2. Image Optimization:**
- Use CDN for profile photos
- Lazy load images
- Fallback to initials for missing photos

**3. Print Performance:**
- Generate PDF on server-side (avoid client-side rendering issues)
- Cache generated PDFs for re-download

---

## 9. Testing Checklist

### Functional Testing

- [ ] **Employee can view own appraisals**
- [ ] **Employee cannot view others' appraisals**
- [ ] **Manager can view direct reports' appraisals**
- [ ] **Manager cannot view non-direct reports' appraisals**
- [ ] **Reviewer can view reviewed appraisals**
- [ ] **Reviewer cannot view non-reviewed appraisals**
- [ ] **HR can view all appraisals**
- [ ] **Admin can view all appraisals**
- [ ] **All sections display correctly**
  - [ ] Overview with timeline
  - [ ] Scores section prominent
  - [ ] Goals with side-by-side ratings
  - [ ] Competencies with side-by-side ratings
  - [ ] Manager comments
  - [ ] Reviewer comments
  - [ ] 360 feedback (if exists)
  - [ ] Documents (if exist)
  - [ ] Employee acknowledgment (if acknowledged)
  - [ ] Audit trail
  - [ ] Revision history (if exists)
- [ ] **Collapsible sections work**
  - [ ] Expand/collapse smoothly
  - [ ] Icon rotates correctly
- [ ] **Print button works**
  - [ ] All sections expanded in print
  - [ ] Navigation hidden
  - [ ] Professional layout
- [ ] **Export PDF works** (if implemented)
- [ ] **Email copy works** (if implemented)
- [ ] **Back button returns to list**
- [ ] **Edit button shows disabled if no permission**

### Edge Cases

- [ ] **Appraisal in draft status** → Limited sections visible
- [ ] **No 360 feedback** → Section hidden or empty state
- [ ] **No documents** → Section hidden or empty state
- [ ] **No revision history** → Section hidden
- [ ] **Very long comments** → Scrollable or truncated with "Read more"
- [ ] **Missing profile photo** → Initials fallback works
- [ ] **Invalid appraisal ID** → Error message, redirect
- [ ] **Deleted employee** → Graceful handling

### Permission Testing

- [ ] **Employee role** → Own appraisals only
- [ ] **Manager role** → Direct reports only
- [ ] **Reviewer role** → Reviewed appraisals only
- [ ] **HR role** → All appraisals
- [ ] **Admin role** → All appraisals (via HR permissions)

### UI/UX Testing

- [ ] **Responsive design** (mobile, tablet, desktop)
- [ ] **Timeline visualization clear**
- [ ] **Scores section prominent and eye-catching**
- [ ] **Collapsible icons intuitive**
- [ ] **Print output professional**
- [ ] **Loading states for AJAX sections**

### Integration Testing

- [ ] **Activity logging integration**
- [ ] **KaizenSSO authentication**
- [ ] **Permission system integration**
- [ ] **PDF generation library** (if implemented)
- [ ] **Email sending** (if implemented)

---

## 10. Future Enhancements

### Phase 2 Enhancements

**1. Advanced PDF Export:**
- Professional template with company branding
- Digital signatures
- Watermark for draft appraisals
- Email directly from view page

**2. Comparison View:**
- Compare multiple appraisals side-by-side
- Year-over-year comparison for same employee
- Department/team benchmarking

**3. Analytics Dashboard:**
- Embed mini-analytics (trend graphs, peer comparison)
- Show improvement over time
- Competency radar charts

**4. Interactive Timeline:**
- Click timeline events to jump to relevant section
- Filter view by timeline stage
- Show who performed each action

**5. Comments/Notes (Manager/Reviewer):**
- Allow managers to add private notes
- Reviewer can add follow-up comments
- Version control for notes

**6. Smart Recommendations:**
- AI-suggested development areas based on ratings
- Training course recommendations
- Career path suggestions

**7. Export Options:**
- Export to Excel for analysis
- Export to Word for editing
- JSON export for API integration

**8. Sharing Controls:**
- Generate shareable link with expiry
- Share specific sections only (e.g., scores without comments)
- Access logs for shared links

**9. Mobile App View:**
- Optimized mobile layout
- Offline viewing capability
- Push notifications for updates

**10. Accessibility:**
- Screen reader support
- High contrast mode
- Keyboard navigation
- WCAG 2.1 AA compliance

**11. Audit Compliance:**
- Tamper-proof PDF with hash
- Blockchain-based verification (for critical industries)
- Regulatory compliance reports

**12. Collaborative Viewing:**
- Real-time co-viewing during one-on-one meetings
- Annotation tools for discussions
- Session recording for compliance

---

## Key Takeaways

**Critical Features:**
- Multi-role access with role-based visibility controls
- Comprehensive single-page view of complete appraisal
- Prominent scores display for quick understanding
- Progressive disclosure via collapsible sections
- Professional print/export capabilities
- Complete audit trail for transparency

**Database Operations:**
- Complex JOIN query fetching all related data
- Activity logging for view actions
- Caching for performance optimization

**Access Control:**
- Role-based access rules
  - Employee: Own only
  - Manager: Direct reports only
  - Reviewer: Reviewed appraisals only
  - HR: All appraisals
  - Admin: All appraisals (via HR permissions)
- Status-based section visibility
- Permission-based action buttons

**User Experience:**
- Clean, professional layout
- Easy navigation with collapsible sections
- Print-optimized design
- Responsive for all devices
- Fast load times with optimization
