<?php
session_start();
if (!isset($_SESSION["user"]) || $_SESSION["user"] == "" || $_SESSION['usertype'] != 'a') {
    header("location: ../login.php");
    exit();
}
include("../connection.php");
date_default_timezone_set('Asia/Kolkata');
$today = date('Y-m-d');

$current_email = $_SESSION['user'];
$error = '';
$success = '';

$res = $database->query("SELECT * FROM admin WHERE aemail='" . $database->real_escape_string($current_email) . "'");
$admin = ($res && $res->num_rows > 0) ? $res->fetch_assoc() : null;

if (isset($_POST['update_profile'])) {
    $old_email = $database->real_escape_string($_POST['old_email']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } else {
        $email_safe = $database->real_escape_string($email);
        $password_safe = $database->real_escape_string($password);

        $update_admin = $database->query("UPDATE admin SET aemail='$email_safe', apassword='$password_safe' WHERE aemail='$old_email'");
        $database->query("UPDATE webuser SET email='$email_safe' WHERE email='$old_email' AND usertype='a'");

        if ($update_admin) {
            $_SESSION['user'] = $email;
            $current_email = $email;
            $success = 'Profile updated successfully.';
            $res = $database->query("SELECT * FROM admin WHERE aemail='" . $database->real_escape_string($current_email) . "'");
            $admin = ($res && $res->num_rows > 0) ? $res->fetch_assoc() : $admin;
        } else {
            $error = 'Unable to update profile.';
        }
    }
}

$page_title = 'Edit Admin Profile';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile - EliteCare</title>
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
            <div class="card card-form" style="max-width: 560px;">
                <h2 style="margin-top:0; margin-bottom:8px;">Edit Your Profile</h2>
                <p style="margin-top:0; color:var(--text-secondary);">Update the admin email and password used to log in.</p>

                <?php if ($error): ?>
                    <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>

                <form method="POST" class="form-grid" style="grid-template-columns:1fr;">
                    <input type="hidden" name="old_email" value="<?php echo htmlspecialchars($admin['aemail'] ?? $current_email); ?>">

                    <div class="form-group">
                        <label>Email Address:</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($admin['aemail'] ?? $current_email); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>New Password:</label>
                        <input type="password" name="password" required>
                    </div>

                    <div class="form-group">
                        <label>Confirm Password:</label>
                        <input type="password" name="confirm_password" required>
                    </div>

                    <div class="form-actions">
                        <a href="index.php" class="back-btn" style="text-decoration:none; display:inline-flex; align-items:center;">Cancel</a>
                        <button type="submit" name="update_profile" class="filter-btn">Save Changes</button>
                    </div>
                </form>
            </div>
        </section>
    </main>
</div>
</body>
</html>