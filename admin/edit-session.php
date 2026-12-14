<?php
session_start();
if (!isset($_SESSION["user"]) || $_SESSION["user"] == "" || $_SESSION['usertype'] != 'a') {
    header("location: ../login.php");
    exit();
}
include("../connection.php");
date_default_timezone_set('Asia/Kolkata');
$today = date('Y-m-d');
$error = '';

if (!isset($_GET['id'])) { header("location: schedule.php"); exit(); }
$id = intval($_GET['id']);

$sql = "SELECT * FROM schedule WHERE scheduleid = '$id'";
$result = $database->query($sql);
$row = $result->fetch_assoc();
if (!$row) { header("location: schedule.php"); exit(); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $database->real_escape_string($_POST['title']);
    $docid = $database->real_escape_string($_POST['docid']);
    $date = $database->real_escape_string($_POST['date']);
    $time = $database->real_escape_string($_POST['time']);
    $nop = $database->real_escape_string($_POST['nop']);

    // Backend validation for past dates
    if ($date < $today) {
        $error = '1'; // Past date error message flag
    } else {
        $update = "UPDATE schedule SET title='$title', docid='$docid', scheduledate='$date', scheduletime='$time', nop='$nop' WHERE scheduleid='$id'";
        $database->query($update);
        header("location: schedule.php");
        exit();
    }
}

$page_title = 'Edit Session';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Session - EliteCare</title>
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
            <div class="card card-form" style="max-width:520px;">
                <h2>Edit Session Details</h2>

                <?php
                if ($error == '1') {
                    echo '<div class="error-msg" style="margin-bottom: 15px;">You cannot select a past date! Please choose today or a future date.</div>';
                }
                ?>

                <form method="POST" class="form-grid" style="grid-template-columns:1fr;">
                    <div class="form-group">
                        <label>Title:</label>
                        <input type="text" name="title" value="<?php echo htmlspecialchars($row['title']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Doctor:</label>
                        <select name="docid" required>
                            <?php
                            $docs = $database->query("SELECT docid, docname FROM doctor");
                            while ($d = $docs->fetch_assoc()) {
                                $sel = ($d['docid'] == $row['docid']) ? 'selected' : '';
                                echo "<option value='" . $d['docid'] . "' $sel>" . htmlspecialchars($d['docname']) . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Date:</label>
                        <!-- min attribute disables past dates in the calendar -->
                        <input type="date" name="date" min="<?php echo $today; ?>" value="<?php echo htmlspecialchars($row['scheduledate']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Time:</label>
                        <input type="time" name="time" value="<?php echo htmlspecialchars($row['scheduletime']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Patients:</label>
                        <input type="number" name="nop" min="1" value="<?php echo htmlspecialchars($row['nop']); ?>" required>
                    </div>
                    <div class="form-actions">
                        <a href="schedule.php" class="btn-secondary" style="text-decoration:none;">Cancel</a>
                        <button type="submit" class="filter-btn">Save Changes</button>
                    </div>
                </form>
            </div>
        </section>
    </main>
</div>
</body>
</html>