# Create Appraisal Cycle - Mockup Explanation

**File:** `admin_cycles_create.html`
**User Role:** HR (Primary), Admin (has all HR permissions)
**Permission Required:** `cycles.manage` (via `canManageCycles()`)

---

## 1. Design Rationale

**Timeline-Based Approach:** Uses visual timeline to show sequential phases (goal setting → evaluation → closure)

**Date Validation:** Real-time client-side validation prevents overlapping periods

**Draft Mode:** Allows HR to create and review cycle before activation

---

## 2. Database Field Mappings

| UI Element | Table.Field | SQL Example |
|------------|-------------|-------------|
| Cycle Name | `appraisal_cycles.cycle_name` | VARCHAR(100) |
| Cycle Year | `appraisal_cycles.cycle_year` | INT |
| Status | `appraisal_cycles.status` | ENUM('draft', 'active', 'closed') |
| Description | `appraisal_cycles.description` | TEXT |
| Goal Setting Start | `appraisal_cycles.goal_setting_start_date` | DATE |
| Goal Setting End | `appraisal_cycles.goal_setting_end_date` | DATE |
| Evaluation Start | `appraisal_cycles.evaluation_start_date` | DATE |
| Evaluation End | `appraisal_cycles.evaluation_end_date` | DATE |
| Cycle End | `appraisal_cycles.cycle_end_date` | DATE |

**Insert SQL:**
```sql
INSERT INTO appraisal_cycles (
    cycle_name, cycle_year, status, description,
    goal_setting_start_date, goal_setting_end_date,
    evaluation_start_date, evaluation_end_date, cycle_end_date,
    created_by, created_at
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
```

---

## 3. Business Logic & Validation

**Validation Rules:**
- Goal Setting End Date > Goal Setting Start Date
- Evaluation Start Date > Goal Setting End Date (no overlap)
- Evaluation End Date > Evaluation Start Date
- Cycle End Date >= Evaluation End Date
- Only one active cycle allowed at a time

**Permission:** Only HR can create cycles (Admin also has this permission as they have all HR permissions)

---

## 4. Workflow Context

**Purpose:** Initialize new appraisal cycle for the organization

**Next Step:** After creation, managers can start setting goals for employees

---

## 5. Component Structure

- **Controller:** `src/admin/cycles/create.php` (max 150 lines)
- **Logic:** `src/includes/logic/CycleCreateLogic.php` (max 500 lines)
- **View:** `src/includes/views/cycles_create.php` (max 500 lines)
- **CSS:** `src/includes/styles/cycles_create.css`

---

## 6. Key Features

- Timeline visualization
- Real-time date validation
- Draft/Active status selection
- Auto-fill helper (evaluation dates based on goal dates)
- Responsive design
