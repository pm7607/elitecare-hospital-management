<?php
session_start();
if (!isset($_SESSION["user"]) || $_SESSION["user"] == "" || $_SESSION['usertype'] != 'a') {
    header("location: ../login.php");
    exit();
}
include("../connection.php");
date_default_timezone_set('Asia/Kolkata');
$today = date('Y-m-d');

if (isset($_GET['id'])) {
    $id = $database->real_escape_string($_GET['id']);
    $res = $database->query("SELECT d.*, sp.sname FROM doctor d 
                             INNER JOIN specialties sp ON d.specialties = sp.id 
                             WHERE d.docid='$id'");
    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
    } else {
        header("location: doctors.php");
        exit();
    }
} else {
    header("location: doctors.php");
    exit();
}

$page_title = 'Doctor Account Details';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Doctor - EliteCare</title>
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
            <div class="card view-card">
                <h2>Dr. <?php echo htmlspecialchars($row['docname']); ?></h2>

                <div class="table-responsive">
<table class="view-table">
                    <tr>
                        <th>Full Name:</th>
                        <td>Dr. <?php echo htmlspecialchars($row['docname']); ?></td>
                    </tr>
                    <tr>
                        <th>Email Address:</th>
                        <td><?php echo htmlspecialchars($row['docemail']); ?></td>
                    </tr>
                    <tr>
                        <th>NIC / ID Card:</th>
                        <td><?php echo htmlspecialchars($row['docnic']); ?></td>
                    </tr>
                    <tr>
                        <th>Telephone:</th>
                        <td><?php echo htmlspecialchars($row['doctel']); ?></td>
                    </tr>
                    <tr>
                        <th>Specialty:</th>
                        <td><span class="badge"><?php echo htmlspecialchars($row['sname']); ?></span></td>
                    </tr>
                    <tr>
                        <th>Address:</th>
                        <td><?php echo !empty($row['docaddress']) ? htmlspecialchars($row['docaddress']) : '<span style="color:var(--text-secondary);">Not provided</span>'; ?></td>
                    </tr>
                </table>
</div>

                <div class="form-actions" style="margin-top: 22px; display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="doctors.php" class="btn-secondary" style="text-decoration:none;">Back to Doctors</a>
                    <a href="edit-doctor.php?id=<?php echo $row['docid']; ?>" class="filter-btn" style="text-decoration:none;">Edit Doctor</a>
                </div>
            </div>
        </section>
    </main>
</div>

</body>
</html>