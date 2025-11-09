# Manager Sets Goals - Mockup Explanation

**File:** `appraisals_goals_set.html`
**User Role:** Manager
**Workflow Stage:** Goal Setting (Step 1 of 2)
**Permission Required:** `goals.set` (via `canSetGoals()`)

---

## 1. Design Rationale

**Dynamic Goal Management:** Add/remove goals dynamically (1-10 goals)

**Weightage Validation:** Real-time validation ensures total = 100%

**SMART Framework:** Structured fields encourage specific, measurable goals

---

## 2. Database Field Mappings

| UI Element | Table.Field | Notes |
|------------|-------------|-------|
| Goal Title | `goals.goal_title` | VARCHAR(200), required |
| Goal Description | `goals.description` | TEXT, required |
| Weightage % | `goals.weightage_percentage` | INT, 1-100, total must = 100% |
| Success Criteria | `goals.success_criteria` | TEXT, optional |
| Target Date | `goals.target_date` | DATE, optional |

**Insert SQL (bulk):**
```sql
INSERT INTO goals (
    appraisal_id, goal_title, description, weightage_percentage,
    success_criteria, target_date, created_by, created_at
) VALUES
    (?, ?, ?, ?, ?, ?, ?, NOW()),
    (?, ?, ?, ?, ?, ?, ?, NOW())
```

**Delete Existing (on save):**
```sql
DELETE FROM goals WHERE appraisal_id = ?
```

---

## 3. Business Logic & Validation

**Validation Rules:**
- Minimum 1 goal, maximum 10 goals
- Total weightage must equal exactly 100%
- Each weightage: 1-100%
- Goal title: required, max 200 chars
- Goal description: required, max 1000 chars
- Can only edit if `goals_locked = 0`

**Permission:** Manager must be direct manager of employee

**Status Check:** Can edit in `goal_setting` or `in_progress` status only

---

## 4. Workflow Context

**Previous:** Appraisal cycle created and active

**Current:** Manager sets goals for employee (Step 1/2)

**Next:** Manager selects competencies (Step 2/2)

---

## 5. Component Structure

- **Controller:** `src/appraisals/goals_set.php`
- **Logic:** `src/includes/logic/GoalSetLogic.php`
  - Methods: `getExistingGoals()`, `validateGoals()`, `saveGoals()`
- **View:** `src/includes/views/goals_set.php`
- **CSS:** `src/includes/styles/goals_set.css`

---

## 6. Key Features

- Dynamic add/remove goal rows
- Real-time weightage calculation (shows X/100%)
- Visual progress indicator
- SMART framework guidance
- Can save as draft or complete
- Employee info banner with context
