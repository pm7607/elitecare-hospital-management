<?php
// Output buffering start karo jethi header redirect ma koi problem na aave
ob_start();
session_start();
include("connection.php");

if (!isset($_SESSION["personal"])) {
    header("Location: signup.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['newemail']);
    $password = trim($_POST['newpassword']);
    $cpassword = trim($_POST['cpassword']);

    // Session mathi personal details fetch karo jema NIC ane phone (address/etc) hase
    $personal = $_SESSION["personal"];
    $nic = $personal["nic"];
    $phone = isset($personal["phone"]) ? $personal["phone"] : "";

    // Validation for NIC (exact 12 characters) and Phone (exact 10 digits)
    if (strlen($nic) !== 12) {
        $error = "<div style='color:#dc2626; font-size:13px; margin-bottom:15px; font-weight:600;'>❌ NIC must be exactly 12 characters long!</div>";
    } elseif (!empty($phone) && strlen($phone) !== 10) {
        $error = "<div style='color:#dc2626; font-size:13px; margin-bottom:15px; font-weight:600;'>❌ Phone number must be exactly 10 digits long!</div>";
    } elseif ($password !== $cpassword) {
        $error = "<div style='color:#dc2626; font-size:13px; margin-bottom:15px; font-weight:600;'>❌ Passwords do not match!</div>";
    } else {
        // Banne table ma check karo ke email already exist to nathi kartu
        $check_email_webuser = $database->query("SELECT * FROM webuser WHERE email='$email'");
        $check_email_patient = $database->query("SELECT * FROM patient WHERE pemail='$email'");

        if (($check_email_webuser && $check_email_webuser->num_rows > 0) || ($check_email_patient && $check_email_patient->num_rows > 0)) {
            $error = "<div style='color:#dc2626; font-size:13px; margin-bottom:15px; font-weight:600;'>❌ Email already exists!</div>";
        } else {
            $fname = $personal["fname"];
            $lname = $personal["lname"];
            $name = $fname . " " . $lname;
            $address = $personal["address"];
            $dob = $personal["dob"];

            // 1. webuser table ma insert karo
            $database->query("INSERT INTO webuser (email, usertype) VALUES ('$email', 'p')");

            // 2. patient table ma insert karo
            $database->query("INSERT INTO patient (pemail, pname, ppassword, paddress, pnic, pdob) VALUES ('$email', '$name', '$password', '$address', '$nic', '$dob')");

            unset($_SESSION["personal"]);
            
            // Seedhu login page par redirect thase
            header("Location: login.php?action=signup-success");
            exit();
        }
    }
}
ob_end_flush();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - EliteCare</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/public.css">
    <link rel="icon" type="image/png" href="pimage/favicon.png">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="pimage/favicon.png">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background: #f8fafc;
            margin: 0;
        }
        .main-wrapper { 
            flex: 1; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            padding: 40px 16px; 
            width: 100%;
        }
        .account-box { 
            background: #fff;
            padding: 36px 28px; 
            border-radius: 24px; 
            box-shadow: 0 15px 35px rgba(15, 23, 42, 0.08); 
            width: 100%; 
            max-width: 440px; 
            border: 1px solid var(--line); 
        }
        @media (max-width: 480px) {
            .account-box {
                padding: 24px 18px;
            }
        }
    </style>
    <link rel="stylesheet" href="css/responsive-global.css">
</head>
<body>
    <main class="main-wrapper">
        <div class="account-box">
            <div style="text-align: center; margin-bottom: 24px;">
                <a href="index.php" style="text-decoration: none; font-size: 22px; font-weight: 800; color: #0f172a; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fas fa-heart-pulse" style="color: #0d9488;"></i> Elite<span style="color: #0d9488;">Care</span>
                </a>
            </div>
            <h2 style="margin: 0 0 5px 0; color: var(--text); font-size: 23px; text-align: center;">Security Credentials</h2>
            <p style="color: var(--muted); font-size: 14px; margin: 0 0 22px 0; text-align: center;">Set up your login details to finish registration</p>

            <form action="" method="POST">
                <?php echo $error; ?>
                <div class="form-group">
                    <label>EMAIL ADDRESS</label>
                    <input type="email" name="newemail" class="form-control" placeholder="example@mail.com" required>
                </div>
                <div class="form-group">
                    <label>CREATE PASSWORD</label>
                    <input type="password" name="newpassword" id="newPasswordField" class="form-control" placeholder="Minimum 6 characters" required>
                </div>
                <div class="form-group">
                    <label>CONFIRM PASSWORD</label>
                    <input type="password" name="cpassword" id="cPasswordField" class="form-control" placeholder="Repeat your password" required>
                </div>

                <div style="margin-bottom: 14px; font-size: 13px; display: flex; align-items: center; gap: 6px; color: var(--muted);">
                    <input type="checkbox" id="showPassword" onclick="togglePassword()" style="cursor: pointer;">
                    <label for="showPassword" style="cursor: pointer; margin-bottom: 0; font-weight: normal;">Show Password</label>
                </div>

                <button type="submit" class="submit-btn">Complete & Create Account</button>
            </form>
        </div>
    </main>

    <script>
    function togglePassword() {
        var newPwd = document.getElementById("newPasswordField");
        var cPwd = document.getElementById("cPasswordField");
        var type = (newPwd.type === "password") ? "text" : "password";
        newPwd.type = type;
        cPwd.type = type;
    }
    </script>
</body>
</html>