<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - EliteCare</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/public.css">
    <link rel="icon" type="image/png" href="pimage/favicon.png">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="pimage/favicon.png">
    <link rel="stylesheet" href="css/responsive-global.css">
</head>
<body>
    <?php $active_page = 'about'; include('includes/public-header.php'); ?>

    <main class="page-shell">
        <section class="hero-section">
            <div class="hero-grid">
                <div>
                    <div class="eyebrow"><i class="fa-solid fa-circle-info"></i> About EliteCare</div>
                    <h1 class="hero-title">Built for a calmer, clearer healthcare experience.</h1>
                    <p class="hero-lead">We are committed to providing quality healthcare with experienced doctors, modern facilities, and compassionate patient care for individuals and families.</p>
                    <div class="hero-actions">
                        <a href="contactus.php" class="btn btn-primary">Contact Us</a>
                        <a href="login.php" class="btn btn-secondary">Portal Login</a>
                    </div>
                </div>

                <div class="hero-panel">
                    <div class="hero-card">
                        <div class="icon"><i class="fa-solid fa-heart-pulse"></i></div>
                        <div>
                            <h3>Patient first</h3>
                            <p>Every section is shaped around easier access, clearer actions, and less friction.</p>
                        </div>
                    </div>
                    <div class="hero-card">
                        <div class="icon"><i class="fa-solid fa-laptop-medical"></i></div>
                        <div>
                            <h3>Quality Healthcare Services</h3>
                            <p>Our clinic combines experienced medical professionals, advanced healthcare facilities, and an easy appointment system to deliver excellent patient care.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <h2 class="section-title">Who we are</h2>
            <p class="section-copy">We believe every patient deserves quality medical care. Our dedicated team works to provide personalized treatment, timely consultations, and a comfortable healthcare experience.</p>
            <div class="stats-grid" style="margin-top: 20px;">
                <div class="stat-card">
                    <p class="stat-number">Caring</p>
                    <p class="stat-label">Compassionate service</p>
                </div>
                <div class="stat-card">
                    <p class="stat-number">Smart</p>
                    <p class="stat-label">Digital workflows</p>
                </div>
                <div class="stat-card">
                    <p class="stat-number">Clear</p>
                    <p class="stat-label">Simple interface</p>
                </div>
                <div class="stat-card">
                    <p class="stat-number">Reliable</p>
                    <p class="stat-label">Clinic operations</p>
                </div>
            </div>
        </section>

        <section class="section">
            <h2 class="section-title">Mission and vision</h2>
            <div class="feature-grid">
                <article class="feature-card">
                    <div class="icon"><i class="fa-solid fa-bullseye"></i></div>
                    <h3>Mission</h3>
                    <p>Make healthcare information easy to understand and actions easy to complete.</p>
                </article>
                <article class="feature-card">
                    <div class="icon"><i class="fa-solid fa-eye"></i></div>
                    <h3>Vision</h3>
                    <p>We focus on patient satisfaction by delivering reliable healthcare services, professional medical advice, and convenient appointment scheduling.</p>
                </article>
                <article class="feature-card">
                    <div class="icon"><i class="fa-solid fa-people-group"></i></div>
                    <h3>Approach</h3>
                    <p>Use consistent design, fewer distractions, and clear actions across every page.</p>
                </article>
            </div>
        </section>

        <section class="section">
            <h2 class="section-title">What this system supports</h2>
            <div class="service-grid">
                <article class="service-card">
                    <div class="icon"><i class="fa-solid fa-calendar-check"></i></div>
                    <h3>Appointment booking</h3>
                    <small>Patients can book visits without having to guess the next step.</small>
                </article>
                <article class="service-card">
                    <div class="icon"><i class="fa-solid fa-user-doctor"></i></div>
                    <h3>Doctor information</h3>
                    <small>Profiles and schedules are easier to present in a clean portal layout.</small>
                </article>
                <article class="service-card">
                    <div class="icon"><i class="fa-solid fa-shield-heart"></i></div>
                    <h3>Patient support</h3>
                    <small>Help pages and contact details stay visible and reassuring.</small>
                </article>
            </div>
        </section>

        <section class="section">
            <h2 class="section-title">Why this design works</h2>
            <div class="why-grid">
                <div class="why-item">Calm colors</div>
                <div class="why-item">Clear hierarchy</div>
                <div class="why-item">Responsive cards</div>
                <div class="why-item">Easy reading</div>
                <div class="why-item">Clinic-focused content</div>
                <div class="why-item">Less clutter</div>
            </div>
        </section>
    </main>

    <?php include('includes/public-footer.php'); ?>

</body>
</html>