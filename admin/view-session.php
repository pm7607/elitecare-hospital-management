<?php
session_start();
if (!isset($_SESSION["user"]) || $_SESSION["user"] == "" || $_SESSION['usertype'] != 'a') {
    header("location: ../login.php");
    exit();
}
include("../connection.php");
date_default_timezone_set('Asia/Kolkata');
$today = date('Y-m-d');

if (!isset($_GET['id'])) { header("location: schedule.php"); exit(); }

$id = intval($_GET['id']);
$sql = "SELECT s.*, d.docname FROM schedule s INNER JOIN doctor d ON s.docid = d.docid WHERE s.scheduleid = '$id'";
$result = $database->query($sql);
$row = $result->fetch_assoc();
if (!$row) { header("location: schedule.php"); exit(); }

$page_title = 'Session Details';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Session - EliteCare</title>
    <link rel="stylesheet" href="../css/admin.css">
    <!-- FontAwesome CDN -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../pimage/favicon.png">
    <link rel="shortcut icon" href="../favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="../pimage/favicon.png">
    <link rel="stylesheet" href="../css/responsive-global.css">
</head>
<body>
<div class="app-container">
    <?php include("includes/sidebar.php"); ?>

    <main class="main-content">
        <?php include("includes/header.php"); ?>

        <section class="content-body">
            <div class="card view-card" style="max-width:540px;">
                <h2><?php echo htmlspecialchars($row['title']); ?></h2>

                <div class="table-responsive">
<table class="view-table">
                    <tr><th>Doctor:</th><td><?php echo htmlspecialchars($row['docname']); ?></td></tr>
                    <tr><th>Date:</th><td><?php echo htmlspecialchars($row['scheduledate']); ?></td></tr>
                    <tr><th>Time:</th><td><?php echo htmlspecialchars($row['scheduletime']); ?></td></tr>
                    <tr><th>Number of Patients:</th><td><?php echo htmlspecialchars($row['nop']); ?></td></tr>
                </table>
</div>

                <div class="form-actions" style="margin-top: 22px; display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="schedule.php" class="btn-secondary" style="text-decoration:none;">Back to Schedule</a>
                    <a href="edit-session.php?id=<?php echo $row['scheduleid']; ?>" class="filter-btn" style="text-decoration:none;">Edit Session</a>
                </div>
            </div>
        </section>
    </main>
</div>
</body>
</html>