<?php
/**
 * Shared Header
 * ----------------
 * Include this on every admin page AFTER session_start().
 * Set $page_title (and optionally $header_extra with extra HTML,
 * e.g. a search form) BEFORE including this file.
 */

if (!isset($today)) {
    date_default_timezone_set('Asia/Kolkata');
    $today = date('Y-m-d');
}
$header_user = $_SESSION['user'] ?? 'admin@elite.com';
$header_initial = strtoupper(substr($header_user, 0, 1));
$page_title = $page_title ?? 'Dashboard';
?>
<header class="top-header">
    <div class="header-left">
        <!-- <button class="back-btn" onclick="window.history.back();">← Back</button> -->
        <h2 class="page-title"><?php echo htmlspecialchars($page_title); ?></h2>
        <!-- <?php if (!empty($header_extra)) { echo $header_extra; } ?> -->
    </div>

    <div class="header-right">
        <div class="header-user-chip">
            <div class="header-user-avatar" aria-hidden="true"><?php echo htmlspecialchars($header_initial); ?></div>
            <div class="header-user-meta">
                <span class="header-user-role">Administrator</span>
                <strong class="header-user-email"><?php echo htmlspecialchars($header_user); ?></strong>
            </div>
        </div>

        <!-- <div class="date-badge">
            <span class="calendar-icon">📅</span>
            <div>
                <span>Today's Date</span>
                <strong><?php echo htmlspecialchars($today); ?></strong>
            </div>
        </div> -->

        <div class="header-actions">
            <a href="profile.php" class="header-action-btn header-profile-btn" title="Edit Profile" aria-label="Edit Profile">
                <i class="fas fa-user-gear"></i> Profile
            </a>
            <a href="../logout.php" class="header-action-btn header-logout-btn" title="Logout" aria-label="Logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
</header>
