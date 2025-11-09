<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - ' : '' ?>Issue Management System - KaizenFlow</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Using system fonts as per Kaizen UI Design System -->
    
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- KaizenFlow Custom Styles -->
    <style>
        :root {
            /* Kaizen UI Design System - Official Design Tokens */
            --brand-primary: #C53A3A;
            --brand-primary-dark: #A72E2E;
            --neutral-100: #F6F7F8;
            --neutral-300: #E6E9EC;
            --neutral-600: #6B7280;
            --text-default: #111827;
            --white: #FFFFFF;

            --success: #16A34A;
            --warning: #F59E0B;
            --error: #DC2626;
            --info: #2563EB;
            --pending: #9CA3AF;

            --radius-sm: 6px;
            --radius-md: 8px;
            --radius-lg: 12px;
            --shadow-soft: 0 6px 18px rgba(16,24,40,0.06);
            
            /* Legacy aliases for compatibility */
            --kaizen-red: var(--brand-primary);
            --kaizen-red-dark: var(--brand-primary-dark);
            --kaizen-red-light: #f2dede;
            --kaizen-gray: var(--neutral-600);
            --kaizen-gray-light: var(--neutral-100);
            --kaizen-gray-dark: var(--text-default);
            --kaizen-black: var(--text-default);
            --kaizen-white: var(--white);
            
            /* Status Colors - Kaizen UI Semantic */
            --status-open: var(--info);
            --status-progress: var(--warning);
            --status-review: var(--info);
            --status-completed: var(--success);
            --status-cancelled: var(--pending);
            --status-expired: var(--pending);
            --status-escalated: var(--error);
            
            /* Priority Colors */
            --priority-low: var(--success);
            --priority-medium: var(--info);
            --priority-high: var(--warning);
            --priority-urgent: var(--error);
        }
        
        /* Typography - Kaizen UI Design System */
        body {
            font-family: "Segoe UI", system-ui, -apple-system, "Helvetica Neue", Arial, sans-serif;
            font-weight: 400;
            line-height: 1.5;
            color: var(--text-default);
            background-color: var(--neutral-100);
        }
        
        h1, h2, h3, h4, h5, h6, .h1, .h2, .h3, .h4, .h5, .h6 {
            font-family: "Segoe UI", system-ui, -apple-system, "Helvetica Neue", Arial, sans-serif;
            font-weight: 600;
            color: var(--text-default);
            margin-bottom: 16px;
        }

        h1 { font-size: 28px; }
        h2 { font-size: 22px; }
        h3 { font-size: 18px; }
        
        .font-weight-bold {
            font-weight: 600;
        }
        
        /* KaizenFlow Branding */
        .navbar-brand {
            font-family: "Segoe UI", system-ui, -apple-system, "Helvetica Neue", Arial, sans-serif;
            font-weight: 700;
            font-size: 1.3rem;
            color: var(--text-default) !important;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .navbar-logo {
            height: 36px;
            width: auto;
        }

        .navbar-brand:hover {
            text-decoration: none;
            color: var(--brand-primary) !important;
        }
        
        /* Navigation - Top Bar (Global) */
        .navbar {
            background: var(--white) !important;
            box-shadow: var(--shadow-soft);
            border-bottom: none;
        }
        
        .navbar-nav .nav-link {
            color: var(--text-default) !important;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 8px 12px;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link:focus {
            color: var(--brand-primary) !important;
            background-color: var(--neutral-100);
            border-radius: 8px;
        }

        .navbar-nav .nav-item.active .nav-link {
            background-color: var(--neutral-300);
            border-radius: 8px;
        }

        .dropdown-menu {
            border: 1px solid var(--neutral-300);
            border-radius: 12px;
            box-shadow: var(--shadow-soft);
            padding: 8px 0;
        }

        .dropdown-item {
            padding: 8px 16px;
            color: var(--text-default);
            transition: all 0.2s;
        }

        .dropdown-item:hover {
            background-color: var(--neutral-100);
            color: var(--text-default);
        }

        .dropdown-header {
            padding: 8px 16px;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-default);
        }

        .dropdown-divider {
            border-top: 1px solid var(--neutral-300);
            margin: 8px 0;
        }

        .navbar-toggler {
            border-color: var(--neutral-300);
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='%23111827' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        /* Buttons - Kaizen UI Design System */
        .btn {
            border-radius: 12px;
            font-weight: 600;
            box-shadow: var(--shadow-soft);
            padding: 10px 16px;
        }
        
        .btn:focus {
            outline: 3px solid rgba(197,58,58,.25);
        }
        
        .btn-primary {
            background-color: var(--brand-primary);
            border-color: var(--brand-primary);
            color: var(--white);
        }
        
        .btn-primary:hover,
        .btn-primary:focus,
        .btn-primary:active {
            background-color: var(--brand-primary-dark);
            border-color: var(--brand-primary-dark);
            color: var(--white);
        }
        
        .btn-secondary {
            background-color: var(--white);
            border: 1px solid var(--neutral-300);
            color: var(--text-default);
        }
        
        .btn-secondary:hover,
        .btn-secondary:focus,
        .btn-secondary:active {
            background-color: var(--neutral-100);
            border-color: var(--neutral-300);
            color: var(--text-default);
        }
        
        .btn-outline-primary {
            background-color: transparent;
            color: var(--brand-primary);
            border-color: var(--brand-primary);
            box-shadow: none;
        }
        
        .btn-outline-primary:hover,
        .btn-outline-primary:focus,
        .btn-outline-primary:active {
            background-color: var(--brand-primary);
            border-color: var(--brand-primary);
            color: var(--white);
        }
        
        .btn-success {
            background-color: var(--success);
            border-color: var(--success);
            color: var(--white);
        }
        
        .btn-warning {
            background-color: var(--warning);
            border-color: var(--warning);
            color: var(--text-default);
        }
        
        .btn-danger {
            background-color: var(--error);
            border-color: var(--error);
            color: var(--white);
        }
        
        /* Badges - Kaizen UI Design System */
        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 999px;
            color: var(--white);
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge.bg-success {
            background: var(--success);
        }
        
        .badge.bg-warning {
            background: var(--warning);
            color: var(--text-default);
        }
        
        .badge.bg-error {
            background: var(--error);
        }
        
        .badge.bg-pending {
            background: var(--pending);
        }
        
        .badge.bg-info {
            background: var(--info);
        }
        
        /* Cards - Kaizen UI Design System */
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: var(--shadow-soft);
            background: var(--white);
            margin-bottom: 24px;
        }

        .card-header {
            background: var(--white);
            color: var(--text-default);
            border-radius: 16px 16px 0 0 !important;
            border-bottom: 1px solid var(--neutral-300);
            font-weight: 600;
            padding: 16px 20px;
        }

        .card-body {
            padding: 20px;
        }
        
        /* Alerts - Kaizen UI Design System */
        .alert {
            border: none;
            border-radius: 12px;
            border-left: 4px solid;
            font-weight: 500;
            padding: 16px 20px;
            margin-bottom: 16px;
        }

        .alert-success {
            border-left-color: var(--success);
            background-color: rgba(22, 163, 74, 0.1);
            color: #166534;
        }

        .alert-danger {
            border-left-color: var(--error);
            background-color: rgba(220, 38, 38, 0.1);
            color: #991b1b;
        }

        .alert-warning {
            border-left-color: var(--warning);
            background-color: rgba(245, 158, 11, 0.1);
            color: #92400e;
        }

        .alert-info {
            border-left-color: var(--info);
            background-color: rgba(37, 99, 235, 0.1);
            color: #1e40af;
        }
        
        /* Tables - Kaizen UI Design System */
        .table {
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 0;
        }

        .table th {
            background-color: var(--neutral-100);
            font-weight: 600;
            color: var(--text-default);
            border-color: var(--neutral-300);
            padding: 12px 16px;
            font-size: 14px;
        }

        .table td {
            padding: 12px 16px;
            vertical-align: middle;
        }

        .table-hover tbody tr:hover {
            background-color: var(--neutral-100);
        }
        
        /* Forms - Kaizen UI Design System */
        .form-control {
            border-radius: 10px;
            border: 1px solid var(--neutral-300);
            padding: 10px 12px;
            font-size: 16px;
        }

        .form-control:focus {
            border-color: var(--info);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.25);
            outline: none;
        }

        .form-control.is-invalid {
            border-color: var(--error);
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-default);
        }

        .form-text {
            font-size: 12px;
            color: var(--neutral-600);
            margin-top: 4px;
        }

        .invalid-feedback {
            color: var(--error);
            font-size: 12px;
            margin-top: 4px;
        }
        
        /* Progress Bars */
        .progress {
            border-radius: var(--radius-sm);
            background-color: var(--neutral-100);
        }
        
        .progress-bar {
            background-color: var(--kaizen-red);
        }
        
        /* Breadcrumbs */
        .breadcrumb {
            background-color: transparent;
            padding: 0;
        }
        
        .breadcrumb-item + .breadcrumb-item::before {
            color: var(--kaizen-gray);
        }
        
        /* Custom Utilities */
        .text-kaizen-red { color: var(--kaizen-red) !important; }
        .bg-kaizen-red { background-color: var(--kaizen-red) !important; }
        .border-kaizen-red { border-color: var(--kaizen-red) !important; }
        
        /* Loading States */
        .btn-loading {
            position: relative;
            color: transparent !important;
        }
        
        .btn-loading::after {
            content: "";
            position: absolute;
            width: 16px;
            height: 16px;
            top: 50%;
            left: 50%;
            margin-left: -8px;
            margin-top: -8px;
            border: 2px solid transparent;
            border-top-color: currentColor;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Hybrid Navigation - Top Bar + Left Sidebar */
        .app-layout {
            display: flex;
            min-height: 100vh;
        }

        .left-sidebar {
            width: 240px;
            background: var(--white);
            box-shadow: var(--shadow-soft);
            position: fixed;
            left: 0;
            top: 60px;
            bottom: 0;
            overflow-y: auto;
            padding: 16px;
            transition: transform 0.3s ease;
            z-index: 999;
        }

        .left-sidebar.collapsed {
            transform: translateX(-240px);
        }

        .sidebar-nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 8px;
            color: var(--text-default);
            text-decoration: none;
            margin-bottom: 4px;
            transition: all 0.2s;
        }

        .sidebar-nav-item:hover {
            background: var(--neutral-100);
            color: var(--text-default);
            text-decoration: none;
        }

        .sidebar-nav-item.active {
            background: var(--neutral-300);
            font-weight: 600;
            color: var(--text-default);
        }

        .sidebar-nav-item i {
            width: 20px;
            text-align: center;
        }

        .main-content-wrapper {
            flex: 1;
            margin-left: 240px;
            margin-top: 60px;
            transition: margin-left 0.3s ease;
        }

        .main-content-wrapper.expanded {
            margin-left: 0;
        }

        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            height: 60px;
        }

        .sidebar-toggle {
            background: transparent;
            border: none;
            color: var(--text-default);
            font-size: 20px;
            cursor: pointer;
            padding: 8px 12px;
            margin-right: 12px;
        }

        /* KPI Card Style (Dashboard) */
        .kpi-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--white);
            border-radius: 16px;
            box-shadow: var(--shadow-soft);
            padding: 20px;
            margin-bottom: 16px;
        }

        .kpi-card .kpi-label {
            color: var(--neutral-600);
            font-size: 14px;
            margin-bottom: 8px;
        }

        .kpi-card .kpi-value {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-default);
        }

        /* Table Dropdown Fixes */
        .table-dropdown-select {
            min-width: 120px !important;
            width: auto !important;
            max-width: 250px;
            white-space: nowrap;
            display: inline-block;
        }

        .table-dropdown-select option {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 200px;
        }

        /* Fix table overflow for dropdowns */
        .table-responsive {
            overflow-x: auto;
            overflow-y: visible;
        }

        .table {
            overflow: visible;
        }

        /* Ensure dropdown menus aren't clipped */
        .table td {
            position: relative;
            overflow: visible;
        }

        /* Expandable Sidebar Menus */
        .sidebar-menu-group {
            position: relative;
        }

        .sidebar-menu-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 12px;
            color: var(--neutral-600);
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            cursor: pointer;
            border-radius: 8px;
            transition: all 0.2s ease;
            user-select: none;
        }

        .sidebar-menu-header:hover {
            background-color: var(--neutral-100);
            color: var(--text-default);
        }

        .sidebar-menu-toggle {
            font-size: 10px;
            transition: transform 0.2s ease;
        }

        .sidebar-menu-toggle.expanded {
            transform: rotate(90deg);
        }

        .sidebar-menu-items {
            overflow: hidden;
            transition: max-height 0.3s ease, opacity 0.3s ease;
            max-height: 0;
            opacity: 0;
        }

        .sidebar-menu-items.expanded {
            max-height: 500px;
            opacity: 1;
        }

        .sidebar-menu-items .sidebar-nav-item {
            margin-left: 16px;
            border-left: 2px solid var(--neutral-200);
            padding-left: 16px;
        }

        .sidebar-menu-items .sidebar-nav-item.active {
            border-left-color: var(--brand-primary);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .left-sidebar {
                transform: translateX(-240px);
            }

            .left-sidebar.show {
                transform: translateX(0);
            }

            .main-content-wrapper {
                margin-left: 0;
            }

            .container-fluid {
                padding-left: 15px;
                padding-right: 15px;
            }

            .card-body {
                padding: 16px;
            }

            .navbar,
            .card-header .dropdown {
                font-size: 0.9rem;
            }

            .navbar-logo {
                height: 32px;
            }

            .btn {
                font-size: 0.9rem;
            }
        }

        /* ============================================= */
        /* UNIVERSAL FIX: Dropdown Height Truncation Issue */
        /* DataTables-Proof Version - CANNOT BE OVERRIDDEN */
        /* ============================================= */

        /* FORCE ALL SELECT ELEMENTS TO SHOW FULL DROPDOWNS */
        select.form-control,
        select.form-control-sm,
        select.form-control-lg,
        html body select.form-control,
        html body select.form-control-sm,
        html body select.form-control-lg,
        .dataTables_wrapper select.form-control,
        .dataTables_wrapper select.form-control-sm,
        .dataTables_wrapper select.form-control-lg,
        #ims-table_wrapper select.form-control,
        #ims-table_wrapper select.form-control-sm,
        #ims-table_wrapper select.form-control-lg {
            z-index: 1000 !important;
            position: relative !important;
            max-height: none !important;
            height: auto !important;
        }

        /* FORCE ALL DROPDOWN MENUS TO BE VISIBLE */
        .dropdown-menu,
        html body .dropdown-menu,
        .dataTables_wrapper .dropdown-menu,
        #ims-table_wrapper .dropdown-menu {
            z-index: 1050 !important;
            max-height: none !important;
            overflow: visible !important;
            position: absolute !important;
        }

        /* FORCE ALL CONTAINERS TO ALLOW OVERFLOW */
        .table-responsive,
        html body .table-responsive,
        .dataTables_wrapper .table-responsive,
        .dataTables_wrapper,
        #ims-table_wrapper,
        #ims-table_wrapper .table-responsive {
            overflow: visible !important;
        }

        /* FORCE ALL TABLE ELEMENTS TO ALLOW OVERFLOW */
        .table,
        .table tr,
        .table td,
        .table th,
        html body .table,
        html body .table tr,
        html body .table td,
        html body .table th,
        .dataTables_wrapper .table,
        .dataTables_wrapper .table tr,
        .dataTables_wrapper .table td,
        .dataTables_wrapper .table th,
        #ims-table,
        #ims-table tr,
        #ims-table td,
        #ims-table th {
            overflow: visible !important;
        }

        /* FORCE ALL CONTAINER ELEMENTS TO ALLOW OVERFLOW */
        .container,
        .container-fluid,
        .card,
        .card-body,
        html body .container,
        html body .container-fluid,
        html body .card,
        html body .card-body,
        .dataTables_wrapper .container,
        .dataTables_wrapper .container-fluid,
        .dataTables_wrapper .card,
        .dataTables_wrapper .card-body {
            overflow: visible !important;
        }

        /* FORCE DROPDOWN ITEMS TO DISPLAY PROPERLY */
        .dropdown-item,
        html body .dropdown-item,
        .dataTables_wrapper .dropdown-item {
            white-space: nowrap !important;
            padding: 8px 16px !important;
            line-height: 1.5 !important;
            min-height: auto !important;
        }

        /* FORCE ALL SELECT ELEMENTS TO HAVE PROPER Z-INDEX AND POSITIONING */
        select.form-control,
        select.form-control-sm,
        select.form-control-lg,
        html body select.form-control,
        html body select.form-control-sm,
        html body select.form-control-lg {
            z-index: 1000 !important;
            position: relative !important;
        }

        /* FORCE SELECT OPTIONS TO DISPLAY PROPERLY */
        select option,
        html body select option,
        .dataTables_wrapper select option {
            padding: 4px 8px !important;
            line-height: 1.4 !important;
            min-height: auto !important;
            height: auto !important;
        }

        /* FORCE TABLE SELECTS TO HAVE PROPER Z-INDEX */
        .table select,
        html body .table select,
        .dataTables_wrapper .table select,
        #ims-table select {
            z-index: 1001 !important;
        }

        /* FORCE TABLE DROPDOWNS TO BE STATIC */
        .table .dropdown,
        html body .table .dropdown,
        .dataTables_wrapper .table .dropdown,
        #ims-table .dropdown {
            position: static !important;
        }

        /* ADDITIONAL DATATABLES-SPECIFIC OVERRIDES */
        .dataTables_wrapper .dataTables_scroll,
        .dataTables_wrapper .dataTables_scrollHead,
        .dataTables_wrapper .dataTables_scrollBody,
        .dataTables_wrapper .dataTables_scrollFoot,
        #ims-table_wrapper .dataTables_scroll,
        #ims-table_wrapper .dataTables_scrollHead,
        #ims-table_wrapper .dataTables_scrollBody,
        #ims-table_wrapper .dataTables_scrollFoot {
            overflow: visible !important;
        }
    </style>
</head>

<body>
    <!-- Top Navigation Bar (Global) -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <button class="sidebar-toggle" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>

<?php
                // Better path detection for subdirectories
                $isInSubdir = isset($_SERVER['REQUEST_URI']) && preg_match('#/(admin|8d|capa|rca|containment|kpi|workflow|notifications|reports|mobile)/#', $_SERVER['REQUEST_URI']);
                $pathPrefix = $isInSubdir ? '../' : '';
                ?>
            <a class="navbar-brand" href="<?= $pathPrefix ?>dashboard.php">
                <img src="<?= $pathPrefix ?>assets/images/kaizenflowlogo.png" alt="KaizenFlow" class="navbar-logo">
                Issue Management System
            </a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <!-- Notifications -->
                    <?php if (isset($user) && $user): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="javascript:void(0)" title="Notifications">
                            <i class="fas fa-bell"></i>
                        </a>
                    </li>

                    <!-- User dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="javascript:void(0)" data-toggle="dropdown" title="<?= htmlspecialchars($user['email'] ?? $user['username'] ?? '') ?>">
                            <i class="fas fa-user-circle"></i> <?= htmlspecialchars($user['name'] ?? $user['username'] ?? 'User') ?>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <h6 class="dropdown-header">
                                <?= htmlspecialchars($user['name'] ?? $user['username'] ?? 'User') ?>
                            </h6>
                            <small class="dropdown-item text-muted" style="padding-top: 2px;">
                                <?= htmlspecialchars($user['email'] ?? '') ?>
                            </small>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="<?= $pathPrefix ?>profile.php">
                                <i class="fas fa-user"></i> My Profile
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="<?= KAIZEN_AUTH_URL ?>/apps.php">
                                <i class="fas fa-th"></i> All Apps
                            </a>
                            <a class="dropdown-item" href="<?= $pathPrefix ?>logout.php">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </div>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Left Sidebar (Module-Specific) -->
    <div class="left-sidebar" id="leftSidebar">
        <?php
        $currentPath = $_SERVER['REQUEST_URI'];
        $isAdmin = strpos($currentPath, '/admin/') !== false;
        $isCapa = strpos($currentPath, '/capa/') !== false;
        $isContainment = strpos($currentPath, '/containment/') !== false;
        $isRca = strpos($currentPath, '/rca/') !== false;
        $is8d = strpos($currentPath, '/8d/') !== false;
        $basePath = '';
        if ($isAdmin) $basePath = '../';
        if ($isCapa || $isContainment || $isRca || $is8d) $basePath = '../';
        ?>

        <a href="<?= $basePath ?>dashboard.php"
           class="sidebar-nav-item <?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>">
            <i class="fas fa-gauge"></i> Dashboard
        </a>

        <!-- Issue Management -->
        <div class="sidebar-menu-group expanded" data-menu="issue-management">
            <div class="sidebar-menu-header" onclick="toggleMenu('issue-management')">
                <span>Issue Management</span>
                <i class="fas fa-chevron-right sidebar-menu-toggle expanded"></i>
            </div>
            <div class="sidebar-menu-items expanded">
                <a href="<?= $basePath ?>issue_list.php"
                   class="sidebar-nav-item <?= basename($_SERVER['PHP_SELF']) === 'issue_list.php' ? 'active' : '' ?>">
                    <i class="fas fa-exclamation-circle"></i> All Issues
                </a>
                <a href="<?= $basePath ?>issue_create.php"
                   class="sidebar-nav-item <?= basename($_SERVER['PHP_SELF']) === 'issue_create.php' ? 'active' : '' ?>">
                    <i class="fas fa-plus"></i> New Issue
                </a>
            </div>
        </div>

        <!-- IATF Modules -->
        <div class="sidebar-menu-group expanded" data-menu="iatf-modules">
            <div class="sidebar-menu-header" onclick="toggleMenu('iatf-modules')">
                <span>IATF Modules</span>
                <i class="fas fa-chevron-right sidebar-menu-toggle expanded"></i>
            </div>
            <div class="sidebar-menu-items expanded">
                <a href="<?= $basePath ?>containment/list.php"
                   class="sidebar-nav-item <?= $isContainment ? 'active' : '' ?>">
                    <i class="fas fa-shield"></i> 24H Containment
                </a>
                <a href="<?= $basePath ?>capa/list.php"
                   class="sidebar-nav-item <?= $isCapa ? 'active' : '' ?>">
                    <i class="fas fa-clipboard-list"></i> CAPA
                </a>
                <a href="<?= $basePath ?>8d/list.php"
                   class="sidebar-nav-item <?= $is8d ? 'active' : '' ?>">
                    <i class="fas fa-diagram-project"></i> 8D Problem Solving
                </a>
                <a href="<?= $basePath ?>rca/list.php"
                   class="sidebar-nav-item <?= $isRca ? 'active' : '' ?>">
                    <i class="fas fa-microscope"></i> RCA Tools
                </a>
            </div>
        </div>

        <!-- Master Data -->
        <?php if (isset($accessControl) && $accessControl->canManageMasters()): ?>
        <div class="sidebar-menu-group expanded" data-menu="master-data">
            <div class="sidebar-menu-header" onclick="toggleMenu('master-data')">
                <span>Master Data</span>
                <i class="fas fa-chevron-right sidebar-menu-toggle expanded"></i>
            </div>
            <div class="sidebar-menu-items expanded">
                <a href="<?= $basePath ?>admin/customers.php"
                   class="sidebar-nav-item <?= basename($_SERVER['PHP_SELF']) === 'customers.php' ? 'active' : '' ?>">
                    <i class="fas fa-building"></i> Customers
                </a>
                <a href="<?= $basePath ?>admin/suppliers.php"
                   class="sidebar-nav-item <?= basename($_SERVER['PHP_SELF']) === 'suppliers.php' ? 'active' : '' ?>">
                    <i class="fas fa-truck"></i> Suppliers
                </a>
                <a href="<?= $basePath ?>admin/products.php"
                   class="sidebar-nav-item <?= basename($_SERVER['PHP_SELF']) === 'products.php' ? 'active' : '' ?>">
                    <i class="fas fa-box"></i> Products
                </a>
                <a href="<?= $basePath ?>admin/processes.php"
                   class="sidebar-nav-item <?= basename($_SERVER['PHP_SELF']) === 'processes.php' ? 'active' : '' ?>">
                    <i class="fas fa-cogs"></i> Processes
                </a>
                <a href="<?= $basePath ?>admin/departments.php"
                   class="sidebar-nav-item <?= basename($_SERVER['PHP_SELF']) === 'departments.php' ? 'active' : '' ?>">
                    <i class="fas fa-sitemap"></i> Departments
                </a>
                <a href="<?= $basePath ?>admin/locations.php"
                   class="sidebar-nav-item <?= basename($_SERVER['PHP_SELF']) === 'locations.php' ? 'active' : '' ?>">
                    <i class="fas fa-map-marker-alt"></i> Locations
                </a>
                <a href="<?= $basePath ?>admin/defect_types.php"
                   class="sidebar-nav-item <?= basename($_SERVER['PHP_SELF']) === 'defect_types.php' ? 'active' : '' ?>">
                    <i class="fas fa-bug"></i> Defect Types
                </a>
                <a href="<?= $basePath ?>admin/categories.php"
                   class="sidebar-nav-item <?= basename($_SERVER['PHP_SELF']) === 'categories.php' ? 'active' : '' ?>">
                    <i class="fas fa-tags"></i> Categories
                </a>
            </div>
        </div>
        <?php endif; ?>

        <!-- Administration -->
        <?php if (isset($accessControl) && ($accessControl->canManageUsers() || $accessControl->canManageRoles() || $accessControl->canManageSettings())): ?>
        <div class="sidebar-menu-group expanded" data-menu="administration">
            <div class="sidebar-menu-header" onclick="toggleMenu('administration')">
                <span>Administration</span>
                <i class="fas fa-chevron-right sidebar-menu-toggle expanded"></i>
            </div>
            <div class="sidebar-menu-items expanded">
                <?php if ($accessControl->canManageUsers()): ?>
                <a href="<?= $basePath ?>module_users.php"
                   class="sidebar-nav-item <?= basename($_SERVER['PHP_SELF']) === 'module_users.php' ? 'active' : '' ?>">
                    <i class="fas fa-users-cog"></i> User Management
                </a>
                <?php endif; ?>


                <?php if ($accessControl->canManageRoles()): ?>
                <a href="<?= $basePath ?>admin/roles_permissions.php"
                   class="sidebar-nav-item <?= basename($_SERVER['PHP_SELF']) === 'roles_permissions.php' ? 'active' : '' ?>">
                    <i class="fas fa-key"></i> Roles & Permissions
                </a>
                <?php endif; ?>

                <?php if ($accessControl->canManageSettings()): ?>
                <a href="<?= $basePath ?>admin/sla_settings.php"
                   class="sidebar-nav-item <?= basename($_SERVER['PHP_SELF']) === 'sla_settings.php' ? 'active' : '' ?>">
                    <i class="fas fa-clock"></i> SLA Settings
                </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Main Content Wrapper -->
    <div class="main-content-wrapper" id="mainContent">
        <div class="container-fluid" style="padding: 24px;">

    <script>
        // Expandable Sidebar Menu Functionality
        function toggleMenu(menuId) {
            const menuGroup = document.querySelector(`[data-menu="${menuId}"]`);
            const menuItems = menuGroup.querySelector('.sidebar-menu-items');
            const toggle = menuGroup.querySelector('.sidebar-menu-toggle');

            // Toggle classes
            menuGroup.classList.toggle('expanded');
            menuGroup.classList.toggle('collapsed');
            menuItems.classList.toggle('expanded');
            toggle.classList.toggle('expanded');

            // Save menu state to localStorage
            const isExpanded = menuGroup.classList.contains('expanded');
            localStorage.setItem(`menu-${menuId}`, isExpanded ? 'expanded' : 'collapsed');
        }

        // Initialize menu states from localStorage on page load
        document.addEventListener('DOMContentLoaded', function() {
            const menuGroups = document.querySelectorAll('.sidebar-menu-group');

            menuGroups.forEach(group => {
                const menuId = group.getAttribute('data-menu');
                const savedState = localStorage.getItem(`menu-${menuId}`);

                // Only restore state if it was previously saved
                if (savedState) {
                    const menuItems = group.querySelector('.sidebar-menu-items');
                    const toggle = group.querySelector('.sidebar-menu-toggle');

                    if (savedState === 'expanded') {
                        group.classList.add('expanded');
                        group.classList.remove('collapsed');
                        menuItems.classList.add('expanded');
                        toggle.classList.add('expanded');
                    } else {
                        group.classList.add('collapsed');
                        group.classList.remove('expanded');
                        menuItems.classList.remove('expanded');
                        toggle.classList.remove('expanded');
                    }
                }
            });
        });

        // Enhanced sidebar toggle functionality
        function toggleSidebar() {
            const sidebar = document.getElementById('leftSidebar');
            const mainContent = document.getElementById('mainContent');

            sidebar.classList.toggle('show');

            // Save sidebar state
            const isVisible = sidebar.classList.contains('show');
            localStorage.setItem('sidebar-visible', isVisible ? 'true' : 'false');
        }

        // Initialize sidebar state
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('leftSidebar');
            const savedState = localStorage.getItem('sidebar-visible');

            // On mobile, default to hidden; on desktop, default to visible
            const isMobile = window.innerWidth <= 768;
            const shouldShow = savedState ? savedState === 'true' : !isMobile;

            if (shouldShow) {
                sidebar.classList.add('show');
            } else {
                sidebar.classList.remove('show');
            }
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            const sidebar = document.getElementById('leftSidebar');
            const isMobile = window.innerWidth <= 768;

            if (!isMobile) {
                // On desktop, always show sidebar
                sidebar.classList.add('show');
                localStorage.setItem('sidebar-visible', 'true');
            }
        });
    </script>