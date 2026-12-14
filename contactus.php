<?php
// session_start must be at the very top before any output or HTML tags
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - EliteCare</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/public.css">
    <link rel="icon" type="image/png" href="pimage/favicon.png">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="pimage/favicon.png">
    <link rel="stylesheet" href="css/responsive-global.css">
</head>
<body>
    <?php $active_page = 'contact'; include('includes/public-header.php'); ?>

    <main class="page-shell">
        <section class="hero-section">
            <div class="hero-grid">
                <div>
                    <div class="eyebrow"><i class="fa-solid fa-headset"></i> Contact EliteCare</div>
                    <h1 class="hero-title">Simple support channels for patients and families.</h1>
                    <p class="hero-lead">We are always ready to assist you with appointments, medical inquiries, and healthcare services. Feel free to contact us anytime.</p>
                    <div class="hero-actions">
                        <a href="#contact-form" class="btn btn-primary">Send a Message</a>
                        <a href="login.php" class="btn btn-secondary">Portal Login</a>
                    </div>
                </div>

                <div class="hero-panel">
                    <div class="hero-card">
                        <div class="icon"><i class="fa-solid fa-location-dot"></i></div>
                        <div>
                            <h3>Visit Our Clinic</h3>
                            <p>123 Demo Street, Your City, India.</p>
                        </div>
                    </div>
                    <div class="hero-card">
                        <div class="icon"><i class="fa-solid fa-phone-volume"></i></div>
                        <div>
                            <h3>Call support</h3>
                            <p>+91 00000 00000 for help with bookings and queries.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <h2 class="section-title">Reach us directly</h2>
            <div class="contact-grid">
                <article class="contact-card">
                    <div class="icon"><i class="fa-solid fa-envelope"></i></div>
                    <div>
                        <h3>Email support</h3>
                        <p>support@example.com</p>
                    </div>
                </article>
                <article class="contact-card">
                    <div class="icon"><i class="fa-solid fa-clock"></i></div>
                    <div>
                        <h3>Working hours</h3>
                        <p>Monday to sunday, 8:00 AM to 12:00 PM.</p>
                    </div>
                </article>
            </div>
        </section>

        <section class="section" id="contact-form">
            <h2 class="section-title">Get In Touch</h2>
            <div class="contact-grid">
                <div>
                    <p class="section-copy">Have inquiries regarding doctor availability or clinical treatments?<br>Reach out to our front-desk help system anytime.</p>
                </div>
                <div class="contact-form-box">
                    <!-- Removed the inline JS alert and return false so mail.php can properly handle requests -->
                    <form action="mail.php" method="POST">
                        <div class="field-grid">
                            <div class="form-group">
                                <label>Your full name</label>
                                <input type="text" name="name" class="form-control" placeholder="John Doe" required>
                            </div>
                            <div class="form-group">
                                <label>Email address</label>
                                <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Your message</label>
                            <textarea class="form-control" name="message" rows="5" placeholder="Type your message here..." required style="resize: vertical;"></textarea>
                        </div>
                        <button type="submit" name="send" class="submit-btn">Send Message</button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <?php include('includes/public-footer.php'); ?>

</body>
</html>