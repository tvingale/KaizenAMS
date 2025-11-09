# UI Pattern Templates

**Purpose:** Reusable HTML templates for the 12 UI pattern categories in PMS

**Usage:** Copy the appropriate template file when creating new pages to ensure consistency

---

## Available Templates

| # | Template File | Pattern Category | Use For | Pages Using This |
|---|---------------|------------------|---------|------------------|
| 1 | `list_page_template.html` | List/Index Pages (PHP Template) | Employee list, cycle list, etc. | 14 pages |
| 1a | `list_page_mockup.html` ✨ | List/Index Pages (Working Demo) | See live demo with sample data | Demo |
| 2 | `create_form_template.html` | Create Forms | Add employee, create cycle, etc. | 9 pages |
| 3 | `edit_form_template.html` | Edit Forms | Edit employee, edit roles, etc. | 8 pages |
| 4 | `view_page_template.html` | View/Details Pages | View employee, view appraisal, etc. | 10 pages |
| 5 | `dashboard_template.html` | Dashboards | Admin dashboard, employee overview | 4 pages |
| 6 | `rating_form_template.html` | Rating Forms | Self-assessment, manager rating | 4 pages |
| 7 | `review_approval_template.html` | Review/Approval | Review appraisal, close cycle | 3 pages |
| 8 | `acknowledgment_template.html` | Acknowledgment | Acknowledge appraisal | 2 pages |
| 9 | `import_upload_template.html` | Import/Upload | Import employees, upload docs | 4 pages |
| 10 | `report_analytics_template.html` | Reports/Analytics | Performance reports | 6 pages |
| 11 | `request_action_template.html` | Request/Action | Request 360 feedback | 2 pages |
| 12 | `error_page_template.html` | Error Pages | 403, 404, 500 errors | 3 pages |

---

## Mockup vs Template Files

**Mockup Files** (e.g., `list_page_mockup.html`):
- ✨ **Fully working demo** - Open directly in browser to see live functionality
- Contains sample data (no PHP, no database required)
- Perfect for:
  - Visual design reference
  - Testing UI/UX before coding
  - Demonstrating features to stakeholders
  - Learning DataTables, Bootstrap components
- **Features:**
  - Custom search box (top of page, always visible)
  - Working DataTables with pagination
  - Filter panel (collapsible)
  - Export buttons (CSV, Excel, PDF)
  - Confirmation modals
  - Responsive design

**Template Files** (e.g., `list_page_template.html`):
- 📝 **PHP integration template** - Copy and customize for production
- Contains PHP variables and logic placeholders
- Requires controller setup and database connection
- Use for actual development

**Recommendation:** View the mockup first to understand the design, then use the template for implementation.

---

## How to Use Templates

### Step 1: Choose the Right Template
Identify which UI pattern your new page belongs to (see `docs/PRODUCTION_FOLDER_STRUCTURE.md` → UI Pattern Groups)

### Step 2: Copy the Template
```bash
cp docs/ui-guidelines/templates/[template_name].html src/[module]/[page].php
```

### Step 3: Customize
1. Update page title and breadcrumb
2. Replace placeholder content
3. Add page-specific fields/features
4. Update controller logic and data bindings
5. Keep the standard structure and components

### Step 4: Create Supporting Files
Following the 4-component structure:
- **Controller:** `src/[module]/[page].php` (copy template here)
- **Logic:** `src/includes/logic/[Module][Action]Logic.php`
- **View:** `src/includes/views/[module]_[action].php` (extract view section from template)
- **CSS:** `src/includes/styles/[module]_[action].css` (page-specific styles)

---

## Template Structure

Each template includes:

### 1. Standard Components (All Templates)
```html
<!-- Header (includes/header.php) -->
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="../dashboard.php">Home</a></li>
        <li class="breadcrumb-item"><a href="list.php">Module</a></li>
        <li class="breadcrumb-item active">Page</li>
    </ol>
</nav>

<!-- Messages Area -->
<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible">...</div>
<?php endif; ?>

<!-- Main Content -->
<div class="container-fluid">
    <!-- Page-specific content -->
</div>

<!-- Footer (includes/footer.php) -->
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
```

### 2. Pattern-Specific Components

#### List Pages Include:
- Search box (top-right)
- Filter panel (collapsible)
- Action bar (Create/Import/Export buttons)
- DataTable with sortable columns
- Action column (last column)
- Pagination controls

#### Form Pages Include:
- Centered card (max-width: 800px)
- Section headers for field grouping
- Required field indicators (*)
- Validation error displays
- Help text under fields
- Action buttons (bottom: Cancel left, Save/Create right)

#### Dashboard Pages Include:
- KPI cards row (4 cards)
- Charts section (2-column grid)
- Recent activity table
- Quick action buttons

---

## Naming Conventions

### Template Files
- Format: `[pattern]_template.html`
- Example: `list_page_template.html`

### Production Files (When Using Template)
- Controller: `src/[module]/[action].php`
- View: `src/includes/views/[module]_[action].php`
- Logic: `src/includes/logic/[Module][Action]Logic.php`
- CSS: `src/includes/styles/[module]_[action].css`

Example:
```
Template: create_form_template.html
→ Controller: src/admin/employees/create.php
→ View: src/includes/views/employees_create.php
→ Logic: src/includes/logic/EmployeeCreateLogic.php
→ CSS: src/includes/styles/employees_create.css
```

---

## Key Sample Templates Provided

### 1. list_page_template.html
Complete example of DataTables integration with search, filter, pagination, and export

### 2. create_form_template.html
Form with validation, required fields, section grouping, and success handling

### 3. dashboard_template.html
KPI cards, Chart.js examples, quick actions, and recent activity table

### 4. error_page_template.html
Minimal layout with error code, message, and suggested actions

---

## Customization Guidelines

### DO:
- ✅ Keep the standard layout structure
- ✅ Use existing Bootstrap 5 classes
- ✅ Follow Kaizen color scheme (#C53A3A for primary)
- ✅ Include all standard components (header, breadcrumb, messages, footer)
- ✅ Maintain consistent spacing and typography
- ✅ Add page-specific features within the template structure

### DON'T:
- ❌ Remove standard components
- ❌ Change the overall layout structure
- ❌ Use inline styles (use external CSS file)
- ❌ Hardcode data (use PHP variables and logic classes)
- ❌ Skip validation or error handling
- ❌ Create inconsistent button placement or naming

---

## Testing Checklist (After Using Template)

### Visual
- [ ] Page matches the pattern layout
- [ ] All standard components present
- [ ] Responsive on mobile/tablet/desktop
- [ ] Colors match Kaizen theme
- [ ] Typography consistent

### Functional
- [ ] All links/buttons work
- [ ] Form validation works (client + server)
- [ ] Search/filter/pagination work (if applicable)
- [ ] Permission checks in place
- [ ] Error messages clear and helpful

### Performance
- [ ] Page loads quickly (<2 seconds)
- [ ] DataTables handles large datasets
- [ ] Images optimized
- [ ] No console errors

---

## Support

**Questions?** Check:
1. `docs/ui-guidelines/ui_ux_guidelines.md` - Overall UI/UX principles
2. `docs/PRODUCTION_FOLDER_STRUCTURE.md` - UI Pattern Groups details
3. `docs/PHP_FILE_STRUCTURE_FRAMEWORK.md` - 4-component structure guide
4. Existing mockups in `docs/design/mockups/` - See working examples

---

**Last Updated:** November 9, 2025
**Version:** 1.0
