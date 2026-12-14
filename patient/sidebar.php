<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    :root {
        --primary: #0d9488;
        --primary-dark: #0f766e;
        --primary-soft: rgba(13, 148, 136, 0.12);
        --primary-glow: rgba(13, 148, 136, 0.35);
        --dark: #01091d; /* Updated to header dark blue */
        --dark-panel: #0b1329; /* Adjusted panel background to blend with dark blue */
        --border: #1e293b;
        --text: #f1f5f9;
        --muted: #94a3b8;
        --muted-light: #cbd5e1;
        --danger: #ef4444;
        --danger-soft: rgba(239, 68, 68, 0.1);
        --success: #22c55e;
        --success-soft: rgba(34, 197, 94, 0.12);
        --warning: #f59e0b;
        --warning-soft: rgba(245, 158, 11, 0.12);

        --bg-page: #f2f7f6;
        --surface: #ffffff;
        --border-light: #e2e9e7;
        --text-dark: #0f172a;
        --text-body: #334155;
        --text-soft: #64748b;

        --radius-sm: 8px;
        --radius-md: 12px;
        --radius-lg: 18px;
        --shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.05), 0 1px 3px rgba(15, 23, 42, 0.06);
        --shadow-md: 0 8px 24px rgba(15, 23, 42, 0.08);

        --font: 'Inter', 'Segoe UI', -apple-system, sans-serif;
    }

    * { box-sizing: border-box; }

    /* Static & Fixed Sidebar container */
    .sidebar {
        width: 268px;
        flex-shrink: 0;
        background: #01091d !important; /* Exact header dark blue */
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
        border-right: 1px solid rgba(255, 255, 255, 0.15);
        overflow-y: auto;
        transition: transform 0.3s ease;
        z-index: 1000;
    }

    /* Mobile Header & Toggle Button */
    .mobile-header {
        display: none;
        align-items: center;
        justify-content: space-between;
        background: #01091d;
        color: var(--text);
        padding: 12px 20px;
        position: sticky;
        top: 0;
        z-index: 999;
        border-bottom: 1px solid rgba(255, 255, 255, 0.15);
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
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        color: white;
        flex-shrink: 0;
        box-shadow: 0 4px 10px var(--primary-glow);
    }

    .sidebar-brand .brand-text { font-size: 16.5px; font-weight: 700; letter-spacing: -0.2px; color: var(--text); line-height: 1.1; }
    .sidebar-brand .brand-text span { color: var(--primary); }
    .sidebar-brand .brand-sub { font-size: 10.5px; color: var(--muted); font-weight: 500; letter-spacing: 0.3px; margin-top: 1px; }

    /* Profile card style */
    .profile-card {
        text-align: center;
        padding: 20px 10px 22px;
        background: var(--dark-panel);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 12px;
        margin-bottom: 22px;
    }

    .avatar-wrap { position: relative; display: inline-block; margin-bottom: 12px; }

    .avatar {
        width: 62px;
        height: 62px;
        background: linear-gradient(135deg, var(--primary), #14b8a6);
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

    .status-dot { position: absolute; bottom: 2px; right: 2px; width: 13px; height: 13px; background: var(--success); border: 2px solid var(--dark-panel); border-radius: 50%; }
    .profile-info h3 { font-size: 15px; font-weight: 600; margin: 0 0 3px; color: var(--text); }
    .profile-info p { font-size: 11.5px; color: var(--muted); margin: 0; word-break: break-all; }

    /* Nav section label style */
    .nav-section-label { font-size: 10.5px; text-transform: uppercase; letter-spacing: 0.8px; color: var(--muted); padding: 0 10px; margin: 16px 0 8px; font-weight: 700; }
    .nav-section-label:first-of-type { margin-top: 0; }

    /* Navigation links style */
    .nav-links { list-style: none; padding: 0; margin: 0; }
    .nav-links li { margin-bottom: 2px; }
    .nav-links li a { text-decoration: none; color: var(--muted-light); padding: 10px 12px; display: flex; align-items: center; border-radius: 8px; transition: all 0.18s ease; font-size: 14px; font-weight: 500; position: relative; }
    .nav-links li a i { margin-right: 11px; width: 17px; text-align: center; font-size: 13.5px; transition: transform 0.18s ease; }
    .nav-links li a:hover { background: rgba(255, 255, 255, 0.08); color: var(--text); }
    .nav-links li a:hover i { transform: translateX(1px); }
    .nav-links li a.active { background: var(--primary-soft); color: white; font-weight: 600; }
    .nav-links li a.active::before { content: ''; position: absolute; left: -14px; top: 50%; transform: translateY(-50%); width: 3px; height: 20px; background: var(--primary); border-radius: 0 3px 3px 0; }
    .nav-links li a.active i { color: var(--primary); }

    .sidebar-spacer { flex: 1; }

    .sidebar-footer { border-top: 1px solid rgba(255, 255, 255, 0.1); padding-top: 14px; margin-top: 10px; }
    .btn-logout { background: transparent; color: #f87171; border: 1px solid rgba(239, 68, 68, 0.3); padding: 10px; border-radius: 8px; cursor: pointer; width: 100%; font-weight: 600; font-size: 13.5px; transition: all 0.18s ease; display: flex; align-items: center; justify-content: center; gap: 8px; }
    .btn-logout:hover { background: var(--danger); color: white; border-color: var(--danger); }

    .sidebar::-webkit-scrollbar { width: 4px; }
    .sidebar::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.2); border-radius: 4px; }

    /* Universal Mobile & Tablet Responsiveness for Patient Panel */
    html, body {
        overflow-x: clip;
        width: 100%;
    }

    .btn-back, .back-btn {
        display: none !important;
    }

    .table-box, .table-container, .table-wrapper {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        width: 100%;
    }

    /* Patient Mobile Profile Dropdown Styles */
    .mobile-header-right {
        display: flex;
        align-items: center;
        gap: 10px;
        position: relative;
    }

    .patient-profile-btn {
        background: rgba(255, 255, 255, 0.12);
        border: none;
        color: #ffffff;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s ease;
    }

    .patient-profile-btn:hover {
        background: var(--primary);
    }

    .patient-profile-menu {
        display: none;
        position: absolute;
        top: calc(100% + 8px);
        right: 0;
        background: #ffffff;
        border: 1px solid var(--border-light, #e2e9e7);
        border-radius: var(--radius-sm, 8px);
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.15);
        min-width: 160px;
        z-index: 1001;
        overflow: hidden;
    }

    .patient-profile-menu.show {
        display: flex;
        flex-direction: column;
    }

    .patient-profile-menu a {
        padding: 10px 14px;
        color: #0f172a;
        text-decoration: none;
        font-size: 13.5px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: background 0.15s ease;
    }

    .patient-profile-menu a:hover {
        background: #f1f5f9;
        color: var(--primary);
    }

    /* Unified Patient Portal Button System (#0d9488 Teal Theme) */
    .btn-book, .book-btn, .btn-confirm, .btn-primary, .btn-submit, .btn-save {
        background: #0d9488 !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        transition: all 0.2s ease !important;
        box-shadow: 0 2px 6px rgba(13, 148, 136, 0.25) !important;
    }

    .btn-book:hover, .book-btn:hover, .btn-confirm:hover, .btn-primary:hover, .btn-submit:hover, .btn-save:hover {
        background: #0f766e !important;
        transform: translateY(-1px) !important;
        box-shadow: 0 4px 10px rgba(13, 148, 136, 0.35) !important;
    }

    .search-container button, .search-box button {
        background: #0d9488 !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 999px !important;
        font-weight: 600 !important;
        transition: all 0.2s ease !important;
        box-shadow: 0 2px 6px rgba(13, 148, 136, 0.25) !important;
        padding: 9px 22px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
    }

    .search-container button:hover, .search-box button:hover {
        background: #0f766e !important;
        transform: translateY(-1px) !important;
        box-shadow: 0 4px 10px rgba(13, 148, 136, 0.35) !important;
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
            margin-left: 268px !important;
            width: calc(100% - 268px) !important;
            max-width: calc(100% - 268px) !important;
            box-sizing: border-box !important;
            min-width: 0 !important;
            flex: 1 !important;
        }

        .content-body {
            max-width: 100% !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 24px 32px !important;
            box-sizing: border-box !important;
        }
    }

    /* Sticky Header Rules for Patient Panel (Desktop & Mobile) */
    .page-header, .top-bar, .top-header, .header {
        position: sticky !important;
        top: 0 !important;
        z-index: 900 !important;
        background: #ffffff !important;
        color: #0f172a !important;
        border-bottom: 1px solid #e2e8f0 !important;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04) !important;
        backdrop-filter: blur(14px) !important;
        padding: 16px 36px !important;
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        width: 100% !important;
        box-sizing: border-box !important;
    }

    .page-header .page-title, .page-header h1, .page-header h2, .page-header h3,
    .page-header span, .top-bar h1, .top-bar h2, .top-bar h3, .top-bar .page-title {
        color: #0f172a !important;
        font-size: 19px !important;
        font-weight: 700 !important;
        margin: 0 !important;
    }

    .page-header p, .page-header .date-badge, .top-bar p, .top-bar .date-badge {
        color: #64748b !important;
        font-weight: 500 !important;
    }

    .page-header i, .top-bar i, .page-header .date-badge i, .top-bar .date-badge i {
        color: #0d9488 !important;
    }

    .page-header .icon-btn, .top-bar .icon-btn {
        background: #f1f5f9 !important;
        border: 1px solid #e2e8f0 !important;
        color: #0d9488 !important;
        width: 38px !important;
        height: 38px !important;
        border-radius: 50% !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        transition: all 0.18s ease !important;
        text-decoration: none !important;
    }

    .page-header .icon-btn:hover, .top-bar .icon-btn:hover {
        background: #0d9488 !important;
        color: #ffffff !important;
    }

    .page-header .icon-btn:hover i, .top-bar .icon-btn:hover i {
        color: #ffffff !important;
    }

    @media (max-width: 992px) {
        .patient-mobile-header, .mobile-header {
            position: sticky !important;
            top: 0 !important;
            z-index: 1000 !important;
            background: #01091d !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15) !important;
        }

        .page-header, .top-bar, .top-header {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            background: #ffffff !important;
            color: #0f172a !important;
            padding: 14px 20px !important;
            border-bottom: 1px solid #e2e8f0 !important;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04) !important;
            width: 100% !important;
            box-sizing: border-box !important;
            position: sticky !important;
            top: 57px !important;
            z-index: 990 !important;
        }

        .page-header .page-title, .top-bar h1, .top-bar h2, .top-bar h3, .top-bar .page-title {
            color: #0f172a !important;
            font-size: 16.5px !important;
            font-weight: 700 !important;
            margin: 0 !important;
        }

        .page-header .date-badge, .top-bar .date-badge {
            display: flex !important;
            align-items: center !important;
            gap: 6px !important;
            font-size: 12.5px !important;
            color: #64748b !important;
        }

        .dashboard-container, .main-layout, .main-content, .main {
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
        .stats-container, .stats-grid, .doctor-grid, .session-grid {
            grid-template-columns: 1fr !important;
        }

        /* Modern Theme-Matched Mobile Card Transformation for Patient Portal (<= 992px) */
        .table-box, .table-container, .table-responsive, .table-wrapper {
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
            border-left: 4px solid var(--primary, #0d9488) !important;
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
    }

    @media (max-width: 768px) {
        .content-body, .main, .main-content {
            padding: 16px 14px !important;
        }
        .page-header, .top-bar {
            display: none !important;
        }
        .banner {
            padding: 24px 18px !important;
            min-height: auto !important;
        }
        .banner h1 {
            font-size: 24px !important;
        }
        .search-container, .search-box {
            width: 100% !important;
            max-width: 100% !important;
        }
        .form-grid, .field-grid, .profile-grid {
            grid-template-columns: 1fr !important;
        }
        .card, .form-container-box, .profile-card-full, .profile-details {
            padding: 18px 14px !important;
        }
    }
</style>

<?php
    // Determine the current page filename so its nav link can be marked active
    $current_page = basename($_SERVER['PHP_SELF']);

    // Build initials from the patient's name for the avatar (e.g. "Priya Shah" -> "PS")
    $initials = 'P';
    if (isset($username) && trim($username) !== '') {
        $parts = preg_split('/\s+/', trim($username));
        $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
    }
?>

<!-- Mobile Header with Hamburger Toggle & Profile Dropdown -->
<div class="mobile-header">
    <a href="index.php" class="brand-mobile" style="color: #ffffff !important; font-weight: 800 !important; font-size: 17px !important; text-decoration: none !important; display: flex !important; align-items: center !important; gap: 8px !important;">
        <i class="fas fa-heart-pulse" style="color: #14b8a6 !important; font-size: 18px !important;"></i> <span style="color: #ffffff !important;">Elite<span style="color: #14b8a6 !important;">Care</span></span>
    </a>
    <div class="mobile-header-right">
        <div style="position: relative;">
            <button class="patient-profile-btn" onclick="togglePatientProfileMenu(event)" title="Account Menu">
                <i class="fas fa-user-circle"></i>
            </button>
            <div class="patient-profile-menu" id="patientProfileMenu">
                <a href="edit-profile.php"><i class="fas fa-user-edit"></i> Edit Profile</a>
                <a href="../logout.php" style="color: #ef4444;"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        <button class="menu-toggle-btn" id="menuToggleBtn" onclick="toggleSidebar()">
            <i class="fas fa-bars"></i>
        </button>
    </div>
</div>

<!-- Sidebar Overlay for Mobile -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<nav class="sidebar" id="appSidebar">
    <!-- Brand/logo header -->
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="fas fa-heart-pulse"></i></div>
        <div>
            <div class="brand-text">Elite<span>Care</span></div>
            <div class="brand-sub">Patient Portal</div>
        </div>
    </div>

    <!-- Patient profile summary -->
    <div class="profile-card">
        <div class="avatar-wrap">
            <div class="avatar"><?php echo htmlspecialchars($initials); ?></div>
            <span class="status-dot"></span>
        </div>
        <div class="profile-info">
            <h3><?php echo isset($username) ? htmlspecialchars($username) : 'Patient'; ?></h3>
            <p><?php echo isset($useremail) ? htmlspecialchars($useremail) : ''; ?></p>
        </div>
    </div>

    <div class="nav-section-label">Overview</div>
    <ul class="nav-links">
        <li><a href="index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>"><i class="fas fa-house"></i> Home</a></li>
        <li><a href="doctors.php" class="<?php echo $current_page == 'doctors.php' ? 'active' : ''; ?>"><i class="fas fa-user-doctor"></i> All Doctors</a></li>
    </ul>

    <div class="nav-section-label">My Care</div>
    <ul class="nav-links">
        <li><a href="schedule.php" class="<?php echo $current_page == 'schedule.php' ? 'active' : ''; ?>"><i class="fas fa-calendar-days"></i> Scheduled Sessions</a></li>
        <li><a href="appointment.php" class="<?php echo $current_page == 'appointment.php' ? 'active' : ''; ?>"><i class="fas fa-book-medical"></i> My Bookings</a></li>
        <li><a href="messages.php" class="<?php echo $current_page == 'messages.php' ? 'active' : ''; ?>"><i class="fas fa-envelope"></i> Messages</a></li>
        <li><a href="past-records.php" class="<?php echo $current_page == 'past-records.php' ? 'active' : ''; ?>"><i class="fas fa-clock-rotate-left"></i> Past Records</a></li>
        <li><a href="profile.php" class="<?php echo $current_page == 'profile.php' ? 'active' : ''; ?>"><i class="fas fa-user-gear"></i> My Profile</a></li>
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

    function togglePatientProfileMenu(e) {
        if (e) e.stopPropagation();
        const menu = document.getElementById('patientProfileMenu');
        if (menu) menu.classList.toggle('show');
    }

    document.addEventListener('click', function(e) {
        const menu = document.getElementById('patientProfileMenu');
        const btn = e.target.closest('.patient-profile-btn');
        if (menu && !btn && menu.classList.contains('show')) {
            menu.classList.remove('show');
        }
    });
</script>