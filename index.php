<?php
session_start();
$_SESSION["user"] = "";
$_SESSION["usertype"] = "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EliteCare - Healthcare & Appointment Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/public.css">
    <link rel="icon" type="image/png" href="pimage/favicon.png">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="pimage/favicon.png">
    <link rel="stylesheet" href="css/responsive-global.css">
</head>
<body>
    <?php $active_page = 'home'; include('includes/public-header.php'); ?>

    <main class="page-shell">
        <section class="hero-section">
            <div class="hero-grid">
                <div>
                    <div class="eyebrow"><i class="fa-solid fa-heart-pulse"></i>EliteCare - Trusted Healthcare</div>
                    <h1 class="hero-title">Your Health Journey Starts Here</h1>
                    <p class="hero-lead">Welcome to EliteCare. Experience medical ecosystem redefined. Book top-tier specialist channels instantly, manage clinical treatments, and track diagnostics seamlessly with our advanced digital platform.</p>
                    <div class="hero-actions">
                        <a href="login.php" class="btn btn-primary">Book an Appointment</a>
                        <a href="aboutus.php" class="btn btn-secondary">Learn More</a>
                    </div>
                </div>

                <div class="hero-panel">
                    <div class="hero-card">
                        <div class="icon"><i class="fa-solid fa-calendar-check"></i></div>
                        <div>
                            <h3>Easy Scheduling</h3>
                            <p>Find available doctors, book appointments, and track your bookings in one place.</p>
                        </div>
                    </div>
                    <div class="hero-card">
                        <div class="icon"><i class="fa-solid fa-user-doctor"></i></div>
                        <div>
                            <h3>Trusted Specialists</h3>
<p>Find trusted doctors, explore healthcare services, and receive quality care with confidence.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <h2 class="section-title">Quick Clinic Overview</h2>
<p class="section-copy">Our clinic offers trusted medical care, expert consultations, and personalized treatment to help you and your family to stay healthy.<br>Explore our clinic, find the right doctor, and book your appointment in just a few clicks.</p>
            <div class="stats-grid">
                <div class="stat-card">
                    <p class="stat-number">24/7</p>
                    <p class="stat-label">Support access</p>
                </div>
                <div class="stat-card">
                    <p class="stat-number">15+</p>
                    <p class="stat-label">Medical specialists</p>
                </div>
                <div class="stat-card">
                    <p class="stat-number">1</p>
                    <p class="stat-label">Unified patient portal</p>
                </div>
                <div class="stat-card">
                    <p class="stat-number">Fast</p>
                    <p class="stat-label">Appointment flow</p>
                </div>
            </div>
        </section>

        <section class="section">
            <h2 class="section-title">What you can do here</h2>
            <div class="feature-grid">
                <article class="feature-card">
                    <div class="icon"><i class="fa-solid fa-book-medical"></i></div>
                    <h3>Book visits quickly</h3>
                    <p>Book appointments online, consult experienced doctors, manage your medical visits, and receive quality healthcare services with ease.</p>
                </article>
                <article class="feature-card">
                    <div class="icon"><i class="fa-solid fa-notes-medical"></i></div>
                    <h3>Manage care details</h3>
                    <p>Keep treatment and schedule information readable for both patients and staff.</p>
                </article>
                <article class="feature-card">
                    <div class="icon"><i class="fa-solid fa-shield-heart"></i></div>
                    <h3>Stay secure</h3>
                    <p>Simple, focused screens help the portal feel safe and less intimidating.</p>
                </article>
            </div>
        </section>

        <section class="section">
            <h2 class="section-title">Care made simple</h2>
            <div class="service-grid">
                <article class="service-card">
                    <div class="icon"><i class="fa-solid fa-stethoscope"></i></div>
                    <h3>Consultations</h3>
                    <small>Support for general and specialist consultation pages.</small>
                </article>
                <article class="service-card">
                    <div class="icon"><i class="fa-solid fa-calendar-days"></i></div>
                    <h3>Appointments</h3>
                    <small>Book, view, and manage visits with a straightforward process.</small>
                </article>
                <article class="service-card">
                    <div class="icon"><i class="fa-solid fa-prescription-bottle-medical"></i></div>
                    <h3>Records</h3>
                    <small>Make records and patient information easier to follow.</small>
                </article>
            </div>
        </section>

        <section class="section">
            <h2 class="section-title">A better flow for everyone</h2>
            <div class="why-grid">
                <div class="why-item">Easy for patients to understand</div>
                <div class="why-item">Cleaner portal navigation</div>
                <div class="why-item">Better clinic presentation</div>
                <div class="why-item">Responsive on mobile</div>
                <div class="why-item">Consistent colors and spacing</div>
                <div class="why-item">Less visual noise</div>
            </div>
        </section>
    </main>

    <?php include('includes/public-footer.php'); ?>

</body>  
</html>