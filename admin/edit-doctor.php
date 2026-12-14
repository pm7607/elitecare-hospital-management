<?php
session_start();
if (!isset($_SESSION["user"]) || $_SESSION["user"] == "" || $_SESSION['usertype'] != 'a') {
    header("location: ../login.php");
    exit();
}
include("../connection.php");
date_default_timezone_set('Asia/Kolkata');
$today = date('Y-m-d');

// Update Logic
$error = '';
if (isset($_POST['update_doctor'])) {
    $id = (int)$_POST['id00'];
    $name = $database->real_escape_string($_POST['name']);
    $email = $database->real_escape_string($_POST['email']);
    $oldemail = $database->real_escape_string($_POST['oldemail']);
    $nic = $database->real_escape_string($_POST['nic']);
    $tele = $database->real_escape_string($_POST['Tele']);
    $address = $database->real_escape_string($_POST['address']);
    $spec = (int)$_POST['spec'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    if (strlen($nic) != 12) {
        $error = "NIC must be exactly 12 characters long!";
    } elseif (strlen($tele) != 10) {
        $error = "Telephone number must be exactly 10 digits long!";
    } elseif ($password !== $cpassword) {
        $error = "Passwords do not match!";
    } else {
        $sql1 = "UPDATE doctor SET docemail='$email', docname='$name', docnic='$nic', doctel='$tele', specialties=$spec, docaddress='$address'";
        // Password field is optional on edit - only change it if a new one was entered
        if ($password !== '') {
            $password_safe = $database->real_escape_string($password);
            $sql1 .= ", docpassword='$password_safe'";
        }
        $sql1 .= " WHERE docid=$id";
        $database->query($sql1);
        $sql2 = "UPDATE webuser SET email='$email' WHERE email='$oldemail'";
        $database->query($sql2);
        header("location: doctors.php?status=success");
        exit();
    }
}

// Fetch Data
$row = null;
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $res = $database->query("SELECT * FROM doctor WHERE docid='$id'");
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
    }
}

$page_title = 'Edit Doctor Details';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Doctor - EliteCare</title>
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
            <div class="card card-form">
                <?php if ($error) echo '<div class="error-msg">' . htmlspecialchars($error) . '</div>'; ?>

                <form action="edit-doctor.php?id=<?php echo $_GET['id'] ?? ''; ?>" method="POST" class="form-grid">
                    <input type="hidden" name="id00" value="<?php echo $row['docid'] ?? ''; ?>">
                    <input type="hidden" name="oldemail" value="<?php echo $row['docemail'] ?? ''; ?>">

                    <div class="form-group">
                        <label>Full Name:</label>
                        <input type="text" name="name" value="<?php echo htmlspecialchars($row['docname'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email Address:</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($row['docemail'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>NIC / ID Card:</label>
                        <input type="text" name="nic" maxlength="12" value="<?php echo htmlspecialchars($row['docnic'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Telephone:</label>
                        <input type="text" name="Tele" maxlength="10" value="<?php echo htmlspecialchars($row['doctel'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group span-2">
                        <label>Clinic / Home Address:</label>
                        <input type="text" name="address" value="<?php echo htmlspecialchars($row['docaddress'] ?? ''); ?>" placeholder="Street, Area, City">
                    </div>
                    <div class="form-group span-2">
                        <label>Specialty:</label>
                        <select name="spec" required>
                            <?php
                            $list = $database->query("SELECT * FROM specialties");
                            while ($s = $list->fetch_assoc()) {
                                $sel = ($s['id'] == $row['specialties']) ? 'selected' : '';
                                echo "<option value='" . $s['id'] . "' $sel>" . $s['sname'] . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>New Password: <span style="font-weight:normal; color:var(--text-secondary);">(leave blank to keep current)</span></label>
                        <input type="password" name="password" id="passwordField" placeholder="Leave blank to keep current password">
                    </div>
                    <div class="form-group">
                        <label>Confirm Password:</label>
                        <input type="password" name="cpassword" id="cpasswordField" placeholder="Re-type new password">
                    </div>
                    <div class="form-group span-2" style="display: flex; align-items: center; gap: 8px; margin-top: -5px;">
                        <input type="checkbox" id="showPassword" onclick="togglePassword()" style="cursor: pointer; width: 18px; height: 18px;">
                        <label for="showPassword" style="cursor: pointer; font-weight: normal; margin-bottom: 0;">Show Passwords</label>
                    </div>
                    <div class="form-actions">
                        <a href="doctors.php" class="btn-secondary" style="text-decoration:none;">Cancel</a>
                        <button type="submit" name="update_doctor" class="filter-btn">Save Changes</button>
                    </div>
                </form>
            </div>
        </section>
    </main>
</div>

<?php include('includes/show-password.php'); ?>

</body>
</html>