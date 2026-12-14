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

if ($_POST) {
    $name = $database->real_escape_string($_POST['name']);
    $nic = $database->real_escape_string(trim($_POST['nic']));
    $spec = $database->real_escape_string($_POST['spec']);
    $email = $database->real_escape_string($_POST['email']);
    $tele = $database->real_escape_string(trim($_POST['tele']));
    $address = $database->real_escape_string(trim($_POST['address']));
    $password = $database->real_escape_string($_POST['password']);
    $cpassword = $_POST['cpassword'];

    // Validation for exact length
    if (strlen($nic) != 12) {
        $error = '3'; // NIC length error
    } elseif (strlen($tele) != 10) {
        $error = '4'; // Phone number length error
    } elseif ($_POST['password'] == $cpassword) {
        $result = $database->query("select * from webuser where email='$email';");
        if ($result->num_rows == 1) {
            $error = '1';
        } else {
            $database->query("insert into doctor(docemail,docname,docpassword,docnic,doctel,specialties,docaddress) values('$email','$name','$password','$nic','$tele',$spec,'$address');");
            $database->query("insert into webuser values('$email','d')");
            header("location: doctors.php?action=add&error=" . $error);
            exit();
        }
    } else {
        $error = '2';
    }
}

$page_title = 'Add New Doctor';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Doctor - EliteCare</title>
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
            <div class="card form-container-box">
                <h2>Add New Doctor Details</h2>

                <?php
                if ($error == '1') echo '<div class="error-msg">Already have an account for this Email address!</div>';
                if ($error == '2') echo '<div class="error-msg">Password confirmation error! Please re-type passwords.</div>';
                if ($error == '3') echo '<div class="error-msg">NIC must be exactly 12 characters long!</div>';
                if ($error == '4') echo '<div class="error-msg">Telephone number must be exactly 10 digits long!</div>';
                ?>

                <form action="" method="POST" class="form-grid">
                    <div class="form-group">
                        <label>Doctor Name:</label>
                        <input type="text" name="name" required placeholder="Dr. First Last">
                    </div>

                    <div class="form-group">
                        <label>Email Address:</label>
                        <input type="email" name="email" required placeholder="doctor@elite.com">
                    </div>

                    <div class="form-group">
                        <label>NIC / National ID Card (12 Digits):</label>
                        <input type="text" name="nic" minlength="12" maxlength="12" required placeholder="Enter 12-digit ID number">
                    </div>

                    <div class="form-group">
                        <label>Telephone Number (10 Digits):</label>
                        <input type="tel" name="tele" minlength="10" maxlength="10" required placeholder="Enter 10-digit number">
                    </div>

                    <div class="form-group span-2">
                        <label>Clinic / Home Address:</label>
                        <input type="text" name="address" placeholder="Street, Area, City">
                    </div>

                    <div class="form-group span-2">
                        <label>Select Doctor Specialty:</label>
                        <select name="spec" required>
                            <option value="" disabled selected hidden>-- Choose Specialty --</option>
                            <?php
                            $list_spec = $database->query("select id, sname from specialties order by sname asc;");
                            while ($row = $list_spec->fetch_assoc()) {
                                echo "<option value='" . $row["id"] . "'>" . $row["sname"] . "</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Create Login Password:</label>
                        <input type="password" name="password" id="passwordField" required placeholder="Min 6 characters">
                    </div>

                    <div class="form-group">
                        <label>Confirm Password:</label>
                        <input type="password" name="cpassword" id="cpasswordField" required placeholder="Repeat password">
                    </div>

                    <!-- Show Password Checkbox -->
                    <div class="form-group span-2" style="display: flex; align-items: center; gap: 8px; margin-top: -5px;">
                        <input type="checkbox" id="showPassword" onclick="togglePassword()" style="cursor: pointer; width: 16px; height: 16px;">
                        <label for="showPassword" style="cursor: pointer; font-weight: normal; margin-bottom: 0;">Show Passwords</label>
                    </div>

                    <div class="form-actions">
                        <a href="doctors.php" class="btn-secondary" style="text-decoration:none;">Cancel</a>
                        <button type="reset" class="btn-edit">Reset Form</button>
                        <button type="submit" class="filter-btn">Save Doctor</button>
                    </div>
                </form>
            </div>
        </section>
    </main>
</div>

<!-- Included Show Password Function -->
<?php include('includes/show-password.php'); ?>

</body>
</html>