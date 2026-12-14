<?php
/**
 * Shared Sidebar
 * ----------------
 * Include this on every admin page AFTER session_start().
 * It auto-detects the current file to highlight the active nav link.
 */

$current_page = basename($_SERVER['PHP_SELF']);

$nav_items = [
    'index.php'       => 'Dashboard',
    'doctors.php'      => 'Doctors',
    'schedule.php'      => 'Schedule',
    'patient.php'       => 'Patients',
    'appointment.php'   => 'Appointment',
];

$display_name = (isset($_SESSION['user']) && $_SESSION['user'] !== '') ? $_SESSION['user'] : 'admin@elite.com';
$initial      = strtoupper(substr($display_name, 0, 1));
?>
<!-- FontAwesome CDN -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

<!-- Mobile Header Bar for Admin -->
<div class="admin-mobile-header">
    <a href="index.php" class="brand-mobile">
        <span class="brand-icon">⚕</span>
        <span class="brand-text" style="color: #ffffff !important; font-weight: 800 !important; font-size: 17px !important;">Elite Clinic</span>
    </a>
    <div style="display: flex; align-items: center; gap: 8px;">
        <button class="menu-toggle-btn" id="adminMenuToggleBtn" onclick="toggleAdminSidebar()" aria-label="Toggle Navigation Menu">
            <i class="fas fa-bars"></i>
        </button>
        <div class="admin-mobile-profile-dropdown" style="position: relative;">
            <button class="admin-profile-btn" onclick="toggleAdminProfileMenu(event)" aria-label="Profile Menu" title="Profile & Account">
                <i class="fas fa-user-circle"></i>
            </button>
            <div class="admin-profile-menu" id="adminProfileMenu">
                <a href="profile.php"><i class="fas fa-user-gear"></i> Edit Profile</a>
                <a href="../logout.php" class="logout-item"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </div>
</div>

<!-- Overlay for Mobile Sidebar Drawer -->
<div class="sidebar-overlay" id="adminSidebarOverlay" onclick="toggleAdminSidebar()"></div>

<aside class="sidebar" id="adminSidebar">
    <div class="sidebar-brand">
        <span class="brand-icon">⚕</span>
        <span class="brand-name">EliteCare</span>
    </div>

    <div class="profile-card">
        <div class="profile-avatar"><?php echo htmlspecialchars($initial); ?></div>
        <div class="profile-info">
            <h3>Administrator</h3>
            <p><?php echo htmlspecialchars($display_name); ?></p>
        </div>
    </div>

    <nav class="nav-menu">
        <?php foreach ($nav_items as $file => $label): ?>
            <a href="<?php echo $file; ?>" class="<?php echo ($current_page === $file) ? 'active' : ''; ?>">
                <?php echo $label; ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <a href="../logout.php" class="logout-btn">Log out</a>
</aside>

<script>
function toggleAdminSidebar() {
    var sidebar = document.getElementById('adminSidebar');
    var overlay = document.getElementById('adminSidebarOverlay');
    if (sidebar && overlay) {
        sidebar.classList.toggle('active');
        overlay.classList.toggle('active');
    }
}

function toggleAdminProfileMenu(event) {
    event.stopPropagation();
    var menu = document.getElementById('adminProfileMenu');
    if (menu) {
        menu.classList.toggle('show');
    }
}

document.addEventListener('click', function(e) {
    var menu = document.getElementById('adminProfileMenu');
    if (menu && menu.classList.contains('show')) {
        var profileContainer = document.querySelector('.admin-mobile-profile-dropdown');
        if (profileContainer && !profileContainer.contains(e.target)) {
            menu.classList.remove('show');
        }
    }
});
</script>
