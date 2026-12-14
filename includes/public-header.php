<?php
if (!isset($active_page)) {
    $active_page = 'home';
}

$nav_links = [
    'home' => ['label' => 'Home', 'href' => 'index.php'],
    'doctors' => ['label' => 'Doctors', 'href' => 'doctors.php'],
    'about' => ['label' => 'About Us', 'href' => 'aboutus.php'],
    'contact' => ['label' => 'Contact', 'href' => 'contactus.php'],
    'login' => ['label' => 'Portal Login', 'href' => 'login.php'],
];
?>
<nav class="navbar">
    <div class="nav-brand">
        <a href="index.php" class="logo-text">Elite<span>Care</span><span class="logo-sub">| YOUR HEALTH, OUR PRIORITY</span></a>
        <button class="mobile-toggle" id="mobileMenuToggle" aria-label="Toggle navigation menu" aria-expanded="false">
            <i class="fa-solid fa-bars" id="toggleIcon"></i>
        </button>
    </div>
    <div class="nav-links" id="navLinks">
        <?php foreach ($nav_links as $key => $item): ?>
            <a href="<?php echo $item['href']; ?>" class="<?php echo ($active_page === $key) ? 'active' : ''; ?>"><?php echo $item['label']; ?></a>
        <?php endforeach; ?>
    </div>
</nav>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var toggleBtn = document.getElementById('mobileMenuToggle');
    var navLinks = document.getElementById('navLinks');
    var toggleIcon = document.getElementById('toggleIcon');

    if (toggleBtn && navLinks) {
        toggleBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            var isOpen = navLinks.classList.toggle('active');
            toggleBtn.setAttribute('aria-expanded', isOpen);
            if (toggleIcon) {
                toggleIcon.className = isOpen ? 'fa-solid fa-xmark' : 'fa-solid fa-bars';
            }
        });

        document.addEventListener('click', function(e) {
            if (navLinks.classList.contains('active') && !navLinks.contains(e.target) && !toggleBtn.contains(e.target)) {
                navLinks.classList.remove('active');
                toggleBtn.setAttribute('aria-expanded', 'false');
                if (toggleIcon) {
                    toggleIcon.className = 'fa-solid fa-bars';
                }
            }
        });
    }
});
</script>