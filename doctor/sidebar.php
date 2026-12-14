<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
    :root {
        /* Sidebar / brand palette */
        --primary: #3b82f6;
        --primary-dark: #2563eb;
        --primary-soft: rgba(59, 130, 246, 0.12);
        --primary-glow: rgba(59, 130, 246, 0.35);
        --dark: #0f172a;
        --dark-panel: #131f36;
        --border: #1e293b;
        --text: #f1f5f9;
        --muted: #64748b;
        --muted-light: #94a3b8;
        --danger: #ef4444;
        --danger-soft: rgba(239, 68, 68, 0.1);
        --success: #22c55e;
        --success-soft: rgba(34, 197, 94, 0.12);
        --warning: #f59e0b;
        --warning-soft: rgba(245, 158, 11, 0.12);

        /* Main-content (light) surface palette */
        --bg-page: #f3f6fb;
        --surface: #ffffff;
        --border-light: #e5e9f2;
        --text-dark: #0f172a;
        --text-body: #334155;
        --text-soft: #64748b;

        /* Shape + elevation */
        --radius-sm: 8px;
        --radius-md: 12px;
        --radius-lg: 18px;
        --shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.05), 0 1px 3px rgba(15, 23, 42, 0.06);
        --shadow-md: 0 8px 24px rgba(15, 23, 42, 0.08);

        /* Type */
        --font: 'Inter', 'Segoe UI', -apple-system, sans-serif;
    }

    * { box-sizing: border-box; }

    /* Static & Fixed Sidebar container */
    .sidebar {
        width: 264px;
        flex-shrink: 0;
        background: var(--dark) !important;
        color: var(--text);
        padding: 0 14px 20px;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
        display: flex;
        flex-direction: column;
        font-family: var(--font);
        border-right: 1px solid var(--border);
        overflow-y: auto;
        transition: transform 0.3s ease;
        z-index: 1000;
    }

    /* Mobile Header & Toggle Button */
    .mobile-header {
        display: none;
        align-items: center;
        justify-content: space-between;
        background: var(--dark);
        color: var(--text);
        padding: 12px 20px;
        position: sticky;
        top: 0;
        z-index: 999;
        border-bottom: 1px solid var(--border);
    }

    .mobile-header .brand-mobile {
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 700;
        font-size: 16px;
        color: var(--text);
        text-decoration: none;
    }

    .mobile-header .brand-mobile span { color: var(--primary); }
    
    .menu-toggle-btn {
        background: rgba(255, 255, 255, 0.1);
        border: none;
        color: white;
        padding: 8px 12px;
        border-radius: var(--radius-sm);
        cursor: pointer;
        font-size: 16px;
    }

    .doctor-profile-btn {
        background: rgba(255, 255, 255, 0.1);
        border: none;
        color: white;
        padding: 8px 12px;
        border-radius: var(--radius-sm);
        cursor: pointer;
        font-size: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s ease;
    }

    .doctor-profile-btn:hover {
        background: rgba(255, 255, 255, 0.2);
    }

    .doctor-profile-menu {
        display: none;
        position: absolute;
        top: calc(100% + 8px);
        right: 0;
        background: var(--surface);
        border: 1px solid var(--border-light);
        border-radius: var(--radius-md);
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.15);
        min-width: 160px;
        z-index: 1001;
        overflow: hidden;
    }

    .doctor-profile-menu.show {
        display: flex;
        flex-direction: column;
    }

    .doctor-profile-menu a {
        padding: 10px 14px;
        color: var(--text-dark);
        text-decoration: none;
        font-size: 13.5px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: background 0.15s ease;
    }

    .doctor-profile-menu a:hover {
        background: var(--primary-soft);
        color: var(--primary);
    }

    .doctor-profile-menu a.logout-item:hover {
        background: var(--danger-soft);
        color: var(--danger);
    }

    /* Overlay for mobile */
    .sidebar-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 998;
    }

    /* Brand/logo section style */
    .sidebar-brand {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 24px 6px 20px;
        margin-bottom: 4px;
    }

    .sidebar-brand .brand-icon {
        width: 34px;
        height: 34px;
        background: linear-gradient(135deg, var(--primary), #2563eb);
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        color: white;
        flex-shrink: 0;
        box-shadow: 0 4px 10px var(--primary-glow);
    }

    .sidebar-brand .brand-text {
        font-size: 16.5px;
        font-weight: 700;
        letter-spacing: -0.2px;
        color: var(--text);
        line-height: 1.1;
    }

    .sidebar-brand .brand-text span {
        color: var(--primary);
    }

    .sidebar-brand .brand-sub {
        font-size: 10.5px;
        color: var(--muted);
        font-weight: 500;
        letter-spacing: 0.3px;
        margin-top: 1px;
    }

    /* Profile card style */
    .profile-card {
        text-align: center;
        padding: 20px 10px 22px;
        background: var(--dark-panel);
        border: 1px solid var(--border);
        border-radius: 12px;
        margin-bottom: 22px;
    }

    .avatar-wrap {
        position: relative;
        display: inline-block;
        margin-bottom: 12px;
    }

    .avatar {
        width: 62px;
        height: 62px;
        background: linear-gradient(135deg, #3b82f6, #6366f1);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        font-weight: 700;
        letter-spacing: 0.5px;
        box-shadow: 0 0 0 4px var(--primary-soft);
    }

    .status-dot {
        position: absolute;
        bottom: 2px;
        right: 2px;
        width: 13px;
        height: 13px;
        background: var(--success);
        border: 2px solid var(--dark-panel);
        border-radius: 50%;
    }

    .profile-info h3 {
        font-size: 15px;
        font-weight: 600;
        margin: 0 0 3px;
        color: var(--text);
    }

    .profile-info p {
        font-size: 11.5px;
        color: var(--muted);
        margin: 0;
        word-break: break-all;
    }

    /* Nav section label style */
    .nav-section-label {
        font-size: 10.5px;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: var(--muted);
        padding: 0 10px;
        margin: 16px 0 8px;
        font-weight: 700;
    }

    .nav-section-label:first-of-type {
        margin-top: 0;
    }

    /* Navigation links style */
    .nav-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .nav-links li {
        margin-bottom: 2px;
    }

    .nav-links li a {
        text-decoration: none;
        color: var(--muted-light);
        padding: 10px 12px;
        display: flex;
        align-items: center;
        border-radius: 8px;
        transition: all 0.18s ease;
        font-size: 14px;
        font-weight: 500;
        position: relative;
    }

    .nav-links li a i {
        margin-right: 11px;
        width: 17px;
        text-align: center;
        font-size: 13.5px;
        transition: transform 0.18s ease;
    }

    .nav-links li a:hover {
        background: rgba(255, 255, 255, 0.04);
        color: var(--text);
    }

    .nav-links li a:hover i {
        transform: translateX(1px);
    }

    .nav-links li a.active {
        background: var(--primary-soft);
        color: white;
        font-weight: 600;
    }

    .nav-links li a.active::before {
        content: '';
        position: absolute;
        left: -14px;
        top: 50%;
        transform: translateY(-50%);
        width: 3px;
        height: 20px;
        background: var(--primary);
        border-radius: 0 3px 3px 0;
    }

    .nav-links li a.active i {
        color: var(--primary);
    }

    .sidebar-spacer {
        flex: 1;
    }

    .sidebar-footer {
        border-top: 1px solid var(--border);
        padding-top: 14px;
        margin-top: 10px;
    }

    .btn-logout {
        background: transparent;
        color: #f87171;
        border: 1px solid rgba(239, 68, 68, 0.3);
        padding: 10px;
        border-radius: 8px;
        cursor: pointer;
        width: 100%;
        font-weight: 600;
        font-size: 13.5px;
        transition: all 0.18s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-logout:hover {
        background: var(--danger);
        color: white;
        border-color: var(--danger);
    }

    .sidebar::-webkit-scrollbar {
        width: 4px;
    }

    .sidebar::-webkit-scrollbar-thumb {
        background: var(--border);
        border-radius: 4px;
    }

    /* ===== Top Bar styles ===== */
    .top-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: var(--dark);
        color: var(--text);
        padding: 14px 22px;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-md);
        margin-bottom: 24px;
        font-family: var(--font);
    }

    .top-bar.top-bar-light {
        background: var(--surface);
        color: var(--text-dark);
        border: 1px solid var(--border-light);
        box-shadow: var(--shadow-sm);
    }

    .top-bar .back-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--text);
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        padding: 9px 16px;
        border-radius: var(--radius-sm);
        background: rgba(255, 255, 255, 0.06);
        transition: background 0.18s ease;
    }

    .top-bar .back-btn:hover { background: rgba(255, 255, 255, 0.16); }

    .top-bar.top-bar-light .back-btn {
        color: var(--text-dark);
        background: var(--bg-page);
    }

    .top-bar.top-bar-light .back-btn:hover { background: var(--border-light); }

    .top-bar-right {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .top-bar .date-badge {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.14);
        color: var(--text);
    }

    .top-bar .date-badge i { color: var(--primary); }

    .top-bar.top-bar-light .date-badge {
        background: var(--bg-page);
        border: 1px solid var(--border-light);
        color: var(--text-dark);
    }

    .top-bar .icon-btn {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.08);
        color: var(--text);
        text-decoration: none;
        font-size: 14px;
        transition: background 0.18s ease, color 0.18s ease;
    }

    .top-bar .icon-btn:hover { background: var(--primary); color: #fff; }
    .top-bar .icon-btn.logout:hover { background: var(--danger); color: #fff; }

    .top-bar.top-bar-light .icon-btn {
        background: var(--bg-page);
        color: var(--text-dark);
    }

    .top-bar.top-bar-light .icon-btn:hover { background: var(--primary); color: #fff; }
    .top-bar.top-bar-light .icon-btn.logout:hover { background: var(--danger); color: #fff; }

    /* Standardized Doctor Theme Color Palette & Buttons */
    .btn-add, .btn-submit, .btn-confirm, .btn-save, .btn-primary, .btn-edit,
    .search-container button, .search-box button {
        background: #2563eb !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 8px !important;
        font-weight: 600 !important;
        transition: all 0.2s ease !important;
        box-shadow: 0 2px 6px rgba(37, 99, 235, 0.25) !important;
    }

    .btn-add:hover, .btn-submit:hover, .btn-confirm:hover, .btn-save:hover, .btn-primary:hover, .btn-edit:hover,
    .search-container button:hover, .search-box button:hover {
        background: #1d4ed8 !important;
        transform: translateY(-1px) !important;
        box-shadow: 0 4px 10px rgba(37, 99, 235, 0.35) !important;
    }

    /* Action Icons / Table Action Buttons */
    .act-btn-view, .act-btn-edit, .btn-action-record-icon {
        background: #2563eb !important;
        color: #ffffff !important;
        border-radius: 8px !important;
        box-shadow: 0 2px 4px rgba(37, 99, 235, 0.25) !important;
        transition: all 0.2s ease !important;
    }

    .act-btn-view:hover, .act-btn-edit:hover, .btn-action-record-icon:hover {
        background: #1d4ed8 !important;
        transform: translateY(-1px) !important;
        box-shadow: 0 4px 8px rgba(37, 99, 235, 0.35) !important;
    }

    .act-btn-del, .btn-action-reject-icon {
        background: #ef4444 !important;
        color: #ffffff !important;
        border-radius: 8px !important;
        box-shadow: 0 2px 4px rgba(239, 68, 68, 0.25) !important;
        transition: all 0.2s ease !important;
    }

    .act-btn-del:hover, .btn-action-reject-icon:hover {
        background: #dc2626 !important;
        transform: translateY(-1px) !important;
        box-shadow: 0 4px 8px rgba(239, 68, 68, 0.35) !important;
    }

    .btn-action-accept-icon {
        background: #10b981 !important;
        color: #ffffff !important;
        border-radius: 8px !important;
        box-shadow: 0 2px 4px rgba(16, 185, 129, 0.25) !important;
        transition: all 0.2s ease !important;
    }

    .btn-action-accept-icon:hover {
        background: #059669 !important;
        transform: translateY(-1px) !important;
        box-shadow: 0 4px 8px rgba(16, 185, 129, 0.35) !important;
    }

    /* Universal Mobile & Tablet Responsiveness for Doctor Panel */
    html, body {
        overflow-x: clip;
        width: 100%;
    }

    .back-btn {
        display: none !important;
    }

    .content-body {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        box-sizing: border-box !important;
    }

    .table-responsive, .table-container, .table-wrapper {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        width: 100%;
    }

    @media (min-width: 993px) {
        .dashboard-container, .app-container, .main-layout {
            margin-left: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            display: flex !important;
        }

        .main-content, .main {
            margin-left: 264px !important;
            width: calc(100% - 264px) !important;
            max-width: calc(100% - 264px) !important;
            box-sizing: border-box !important;
            min-width: 0 !important;
        }

        .content-body {
            max-width: 100% !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 24px 32px !important;
            box-sizing: border-box !important;
        }
    }

    /* Dark Slate Header Rules for Doctor Panel (Matching Sidebar #0f172a, Straight Edge) */
    .top-bar, .top-bar-light, .top-header, .page-header, .mobile-header {
        position: sticky !important;
        top: 0 !important;
        z-index: 900 !important;
        background: #0f172a !important;
        color: #ffffff !important;
        border-bottom: 1px solid #1e293b !important;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.22) !important;
        border-radius: 0 !important;
    }

    .top-bar h1, .top-bar h2, .top-bar h3, .top-bar-light h3, .page-header .page-title,
    .top-bar a, .top-bar span, .top-bar div, .page-header h1, .page-header h2, .page-header h3 {
        color: #ffffff !important;
    }

    .top-bar p, .top-bar-light p, .page-header p, .top-bar .date-label {
        color: #94a3b8 !important;
    }

    .top-bar i, .top-bar-light i, .page-header i {
        color: #38bdf8 !important;
    }

    @media (max-width: 992px) {
        .mobile-header {
            position: sticky !important;
            top: 0 !important;
            z-index: 1000 !important;
            background: #0f172a !important;
            border-bottom: 1px solid #1e293b !important;
            border-radius: 0 !important;
        }

        .top-bar, .top-bar-light, .top-header, .page-header {
            display: none !important;
        }

        .top-bar h1, .top-bar h2, .top-bar h3, .top-bar-light h3, .page-header .page-title {
            color: #ffffff !important;
            font-size: 18px !important;
            font-weight: 700 !important;
            margin: 0 !important;
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
        }

        .top-bar i, .top-bar-light i, .page-header i {
            color: #38bdf8 !important;
            font-size: 18px !important;
        }

        .top-bar-right, .top-bar .date-badge, .top-bar .icon-btn,
        .page-header .header-right, .page-header .date-badge {
            display: none !important;
        }
        .dashboard-container, .app-container, .main-layout, .main-content {
            margin-left: 0 !important;
            width: 100% !important;
            flex-direction: column !important;
        }
        .mobile-header {
            display: flex !important;
        }
        .sidebar {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            transform: translateX(-100%) !important;
            height: 100vh !important;
            z-index: 1000 !important;
            box-shadow: 4px 0 24px rgba(15, 23, 42, 0.2) !important;
        }
        .sidebar.active {
            transform: translateX(0) !important;
        }
        .sidebar-overlay.active {
            display: block !important;
        }
        .stat-grid, .metrics-grid {
            grid-template-columns: repeat(2, 1fr) !important;
        }

        /* Modern Theme-Matched Mobile Card Transformation (<= 992px) */
        .table-container, .table-responsive, .table-wrapper {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
            overflow: visible !important;
            padding: 0 !important;
            margin: 12px 0 0 0 !important;
            width: 100% !important;
        }

        table, .session-table, .sub-table, .main-table {
            display: block !important;
            width: 100% !important;
            box-sizing: border-box !important;
            border: none !important;
            background: transparent !important;
        }

        table thead, .session-table thead, .sub-table thead {
            display: none !important;
        }

        table tbody, .session-table tbody, .sub-table tbody {
            display: flex !important;
            flex-direction: column !important;
            gap: 14px !important;
            width: 100% !important;
        }

        table tbody tr, .session-table tbody tr, .sub-table tbody tr {
            display: block !important;
            width: 100% !important;
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-left: 4px solid #2563eb !important;
            border-radius: 12px !important;
            padding: 14px 16px !important;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05) !important;
            box-sizing: border-box !important;
            transition: all 0.2s ease !important;
            position: relative !important;
            margin-bottom: 0 !important;
        }

        table tbody tr:hover, .session-table tbody tr:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08) !important;
        }

        table td, .session-table td, .sub-table td {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            padding: 9px 0 !important;
            border: none !important;
            border-bottom: 1px solid #f1f5f9 !important;
            font-size: 13.5px !important;
            color: #1e293b !important;
            text-align: right !important;
            background: transparent !important;
            width: 100% !important;
            box-sizing: border-box !important;
        }

        table td:last-child, .session-table td:last-child {
            border-bottom: none !important;
            padding-bottom: 0 !important;
            padding-top: 12px !important;
            margin-top: 4px !important;
            justify-content: flex-end !important;
            border-top: 1px dashed #e2e8f0 !important;
        }

        table td[data-label]::before, .session-table td[data-label]::before {
            content: attr(data-label) !important;
            font-weight: 700 !important;
            color: #64748b !important;
            font-size: 11px !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
            margin-right: 12px !important;
            text-align: left !important;
            flex-shrink: 0 !important;
        }

        .symptom-cell {
            max-width: none !important;
            white-space: normal !important;
            word-break: break-word !important;
            text-align: right !important;
        }

        .btn-actions-group-td, .btn-action-group {
            display: flex !important;
            justify-content: flex-end !important;
            align-items: center !important;
            gap: 8px !important;
            width: 100% !important;
        }
    }

    @media (max-width: 768px) {
        .content-body, .main-content {
            padding: 16px 14px !important;
        }
        .top-bar {
            padding: 12px 16px !important;
            flex-wrap: wrap !important;
            gap: 10px !important;
        }
        .top-bar-right {
            width: 100% !important;
            justify-content: space-between !important;
        }
        .banner {
            padding: 28px 20px !important;
            min-height: auto !important;
        }
        .banner h1 {
            font-size: 26px !important;
        }
        .search-container {
            width: 100% !important;
            max-width: 100% !important;
        }
        .stat-grid, .metrics-grid {
            grid-template-columns: 1fr !important;
        }
        .form-grid, .field-grid {
            grid-template-columns: 1fr !important;
        }
        .card, .form-container-box, .patient-card, .profile-card-full {
            padding: 18px 14px !important;
        }
    }
</style>

<?php
    $current_page = basename($_SERVER['PHP_SELF']);

    $initials = 'D';
    if (isset($username) && trim($username) !== '') {
        $parts = preg_split('/\s+/', trim($username));
        $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
    }

    $page_titles = array(
        'index.php'            => array('label' => 'Dashboard',        'icon' => 'fa-th-large'),
        'appointments.php'     => array('label' => 'Appointments',    'icon' => 'fa-calendar-check'),
        'scheduled.php'        => array('label' => 'Sessions',         'icon' => 'fa-clock'),
        'add-session.php'      => array('label' => 'Add Session',      'icon' => 'fa-clock'),
        'edit-session.php'     => array('label' => 'Edit Session',     'icon' => 'fa-clock'),
        'book-appointment.php' => array('label' => 'Book Appointment', 'icon' => 'fa-calendar-plus'),
        'patients.php'         => array('label' => 'Patients',         'icon' => 'fa-users'),
        'add_record.php'       => array('label' => 'Add Record',       'icon' => 'fa-notes-medical'),
        'patient_profile.php'  => array('label' => 'Patient Profile',  'icon' => 'fa-users'),
        'past_history.php'     => array('label' => 'Patient History',  'icon' => 'fa-notes-medical'),
        'messages.php'         => array('label' => 'Messages',         'icon' => 'fa-envelope'),
        'profile.php'          => array('label' => 'Profile Settings', 'icon' => 'fa-user-cog'),
    );
    $current_page_title = isset($page_titles[$current_page]) ? $page_titles[$current_page]['label'] : 'Dashboard';
    $current_page_icon  = isset($page_titles[$current_page]) ? $page_titles[$current_page]['icon']  : 'fa-th-large';
?>

<!-- Mobile Header with Hamburger Toggle & Profile Menu -->
<div class="mobile-header">
    <a href="index.php" class="brand-mobile" style="color: #ffffff !important; font-weight: 800 !important; font-size: 17px !important; text-decoration: none !important; display: flex !important; align-items: center !important; gap: 8px !important;">
        <i class="fas fa-briefcase-medical" style="color: #38bdf8 !important; font-size: 18px !important;"></i> <span style="color: #ffffff !important;">Elite<span style="color: #38bdf8 !important;">Care</span></span>
    </a>
    <div style="display: flex; align-items: center; gap: 8px;">
        <button class="menu-toggle-btn" id="menuToggleBtn" onclick="toggleSidebar()">
            <i class="fas fa-bars"></i>
        </button>
        <div class="doctor-mobile-profile-dropdown" style="position: relative;">
            <button class="doctor-profile-btn" onclick="toggleDoctorProfileMenu(event)" aria-label="Profile Menu" title="Profile & Account">
                <i class="fas fa-user-circle"></i>
            </button>
            <div class="doctor-profile-menu" id="doctorProfileMenu">
                <a href="profile.php"><i class="fas fa-user-gear"></i> Edit Profile</a>
                <a href="../logout.php" class="logout-item"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </div>
</div>

<!-- Sidebar Overlay for Mobile -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<nav class="sidebar" id="appSidebar">
    <!-- Brand/logo header -->
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="fas fa-briefcase-medical"></i></div>
        <div>
            <div class="brand-text">Elite<span>Care</span></div>
            <div class="brand-sub">Doctor Portal</div>
        </div>
    </div>

    <!-- Doctor profile summary -->
    <div class="profile-card">
        <div class="avatar-wrap">
            <div class="avatar"><?php echo htmlspecialchars($initials); ?></div>
            <span class="status-dot"></span>
        </div>
        <div class="profile-info">
            <h3>Dr. <?php echo isset($username) ? htmlspecialchars($username) : 'Doctor'; ?></h3>
            <p><?php echo isset($useremail) ? htmlspecialchars($useremail) : ''; ?></p>
        </div>
    </div>

    <div class="nav-section-label">Overview</div>
    <ul class="nav-links">
        <li><a href="index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>"><i class="fas fa-th-large"></i> Dashboard</a></li>
        <li><a href="appointments.php" class="<?php echo $current_page == 'appointments.php' ? 'active' : ''; ?>"><i class="fas fa-calendar-check"></i> Appointments</a></li>
        <li><a href="scheduled.php" class="<?php echo $current_page == 'scheduled.php' ? 'active' : ''; ?>"><i class="fas fa-clock"></i> Sessions</a></li>
    </ul>

    <div class="nav-section-label">Management</div>
    <ul class="nav-links">
        <li><a href="patients.php" class="<?php echo $current_page == 'patients.php' ? 'active' : ''; ?>"><i class="fas fa-users"></i> Patients</a></li>
        <li><a href="add_record.php" class="<?php echo $current_page == 'add_record.php' ? 'active' : ''; ?>"><i class="fas fa-notes-medical"></i> Add Record</a></li>
        <li><a href="past_history.php" class="<?php echo $current_page == 'past_history.php' ? 'active' : ''; ?>"><i class="fas fa-notes-medical"></i> Patient History</a></li>
        <li><a href="messages.php" class="<?php echo $current_page == 'messages.php' ? 'active' : ''; ?>"><i class="fas fa-envelope"></i> Messages</a></li>
        <li><a href="profile.php" class="<?php echo $current_page == 'profile.php' ? 'active' : ''; ?>"><i class="fas fa-user-cog"></i> Profile Settings</a></li>
    </ul>

    <div class="sidebar-spacer"></div>

    <div class="sidebar-footer">
        <a href="../logout.php" style="text-decoration:none;">
            <button class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</button>
        </a>
    </div>
</nav>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('appSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        sidebar.classList.toggle('active');
        overlay.classList.toggle('active');
    }

    function toggleDoctorProfileMenu(event) {
        event.stopPropagation();
        var menu = document.getElementById('doctorProfileMenu');
        if (menu) {
            menu.classList.toggle('show');
        }
    }

    document.addEventListener('click', function(e) {
        var menu = document.getElementById('doctorProfileMenu');
        if (menu && menu.classList.contains('show')) {
            var profileContainer = document.querySelector('.doctor-mobile-profile-dropdown');
            if (profileContainer && !profileContainer.contains(e.target)) {
                menu.classList.remove('show');
            }
        }
    });
</script>