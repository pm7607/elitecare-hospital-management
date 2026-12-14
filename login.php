<?php
session_start();
include("connection.php"); 
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['useremail']);
    $password = trim($_POST['userpassword']);

    // Admin 
    $sql_admin = "SELECT * FROM admin WHERE aemail='$email' AND apassword='$password'";
    $res_admin = $database->query($sql_admin);
    
    if ($res_admin && $res_admin->num_rows >= 1) {
        $_SESSION['user'] = $email;
        $_SESSION['usertype'] = 'a';
        header("Location: admin/index.php");
        exit();
    }

    // Doctor 
    $sql_doc = "SELECT * FROM doctor WHERE docemail='$email' AND docpassword='$password'";
    $res_doc = $database->query($sql_doc);
    if ($res_doc && $res_doc->num_rows == 1) {
        $_SESSION['user'] = $email;
        $_SESSION['usertype'] = 'd';
        header("Location: doctor/index.php");
        exit();
    }

    // Patient 
    $sql_patient = "SELECT * FROM patient WHERE pemail='$email' AND ppassword='$password'";
    $res_patient = $database->query($sql_patient);
    if ($res_patient && $res_patient->num_rows == 1) {
        $_SESSION['user'] = $email;
        $_SESSION['usertype'] = 'p';
        header("Location: patient/index.php");
        exit();
    }
    
    $error = "<div style='color:red; font-size:13px; margin-bottom:15px; font-weight:500;'>❌ Invalid Email or Password!</div>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EliteCare</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/login.css">
    <link rel="icon" type="image/png" href="pimage/favicon.png">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="pimage/favicon.png">
    <link rel="stylesheet" href="css/responsive-global.css">
</head>
<body>

    <div class="container">

    <form action="" method="POST">

        <div class="logo-box">
            <a href="index.php">
                <img src="pimage/logo.png" alt="Elite Care Logo" class="logo">
            </a>
        </div>

        <h2 class="welcome-heading">Welcome to Elite Care</h2>

        <p class="sub-text">
            Login with your details to continue
        </p>

        <div class="label-td">
            <label class="form-label">Email Address</label>
            <input type="email"
                   name="useremail"
                   class="input-text"
                   placeholder="Enter Email Address"
                   required>
        </div>

        <div class="label-td">
            <label class="form-label">Password</label>
            <input type="password"
                   name="userpassword"
                   id="passwordField"
                   class="input-text"
                   placeholder="Enter Password"
                   required>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; font-size: 13px; color: #475569;">
            <!-- Show Password Checkbox -->
            <div style="display: flex; align-items: center; gap: 6px;">
                <input type="checkbox" id="showPassword" onclick="togglePassword()" style="cursor: pointer;">
                <label for="showPassword" style="cursor: pointer; margin-bottom: 0; font-weight: normal;">Show Password</label>
            </div>
            
            <!-- Forgot Password Link
            <div>
                <a href="forgot-password.php" style="color: #007bff; text-decoration: none;">Forgot Password?</a>
            </div> -->
        </div>

        <?php echo $error; ?>

        <input type="submit"
               value="Login"
               class="login-btn">

        

        <div class="signup-text">
            Don't have an account?
            <a href="signup.php" class="hover-link1">
                Sign Up
            </a>
        </div>

    </form>

</div>

<!-- JavaScript for Show/Hide Password -->
<script>
function togglePassword() {
    var pwdField = document.getElementById("passwordField");
    if (pwdField.type === "password") {
        pwdField.type = "text";
    } else {
        pwdField.type = "password";
    }
}
</script>

</body>
</html>