<?php
session_start();
include("connection.php");

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$search_param = '%' . $search . '%';

$sql = "SELECT d.docid, d.docname, d.docemail, d.doctel, s.sname
        FROM doctor d
        LEFT JOIN specialties s ON d.specialties = s.id
        WHERE d.docname LIKE ? OR d.docemail LIKE ? OR s.sname LIKE ?
        ORDER BY d.docname ASC";

$stmt = $database->prepare($sql);
$stmt->bind_param("sss", $search_param, $search_param, $search_param);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Doctors - EliteCare</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/public.css">
    <link rel="icon" type="image/png" href="pimage/favicon.png">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="pimage/favicon.png">
    <link rel="stylesheet" href="css/responsive-global.css">
</head>
<body>
    <?php $active_page = 'doctors'; include('includes/public-header.php'); ?>

    <main class="page-shell">
        <section class="hero-section">
            <div class="hero-grid">
                <div>
                    <div class="eyebrow"><i class="fa-solid fa-user-doctor"></i>Meet Our Doctors</div>
                    <h1 class="hero-title">Meet our expert doctors for quality healthcare services.</h1>
                    <p class="hero-lead">Browse our qualified healthcare specialists, view their expertise, and choose the right doctor for your medical needs.</p>
                    <div class="hero-actions">
                        <a href="login.php" class="btn btn-primary">Portal Login</a>
                        <a href="contactus.php" class="btn btn-secondary">Contact EliteCare</a>
                    </div>
                </div>

                <div class="hero-panel">
                    <div class="hero-card">
                        <div class="icon"><i class="fa-solid fa-magnifying-glass"></i></div>
                        <div>
                            <h3>Search by name</h3>
                            <p>Search for doctors based on their name or specialty and schedule your appointment quickly and easily.</p>
                        </div>
                    </div>
                    <div class="hero-card">
                        <div class="icon"><i class="fa-solid fa-hospital-user"></i></div>
                        <div>
                            <h3>Experienced Medical Specialists</h3>
                            <p>Each doctor's profile includes their specialty, experience, availability, and professional information to help patients make informed decisions.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <h2 class="section-title">Find Your Doctor</h2>
            <form method="GET" class="contact-form-box" style="padding: 18px; margin-bottom: 18px;">
                <div class="field-grid">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Search by name, email, or specialty</label>
                        <input type="text" name="search" class="form-control" placeholder="Type here..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    <div style="display:flex; align-items:end;">
                        <button type="submit" class="submit-btn">Search Doctors</button>
                    </div>
                </div>
            </form>

            <div class="doctor-grid">
                <?php
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $initial = strtoupper(substr($row['docname'] ?? 'D', 0, 1));
                        echo '<article class="doctor-card">';
                        echo '<div class="doctor-avatar">' . htmlspecialchars($initial) . '</div>';
                        echo '<h3 class="doctor-name">' . htmlspecialchars($row['docname']) . '</h3>';
                        echo '<p class="doctor-meta"><i class="fa-solid fa-envelope"></i> ' . htmlspecialchars($row['docemail']) . '</p>';
                        echo '<p class="doctor-meta"><i class="fa-solid fa-phone"></i> ' . htmlspecialchars($row['doctel'] ?? 'Not available') . '</p>';
                        echo '<div class="doctor-badge">' . htmlspecialchars($row['sname'] ?? 'General Clinic') . '</div>';
                        echo '</article>';
                    }
                } else {
                    echo '<p class="section-copy">No doctors found. Try a different search term.</p>';
                }
                ?>
            </div>
        </section>
    </main>

    <?php include('includes/public-footer.php'); ?>
</body>
</html>