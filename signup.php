<?php
ob_start();
session_start();
$_SESSION["user"] = "";
$_SESSION["usertype"] = "";

$error = "";

// store user input in session
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nic = trim($_POST["nic"]);

    // NIC validation: exact 12 characters
    if (strlen($nic) !== 12) {
        $error = "<div style='color:#dc2626; font-size:13px; margin-bottom:15px; font-weight:600;'>❌ NIC must be exactly 12 characters long!</div>";
    } else {
        $_SESSION["personal"] = [
            "fname"   => $_POST["fname"],
            "lname"   => $_POST["lname"],
            "address" => $_POST["address"],
            "nic"     => $nic,
            "dob"     => $_POST["dob"]
        ];
        header("Location: create-account.php");
        exit();
    }
}
ob_end_flush();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - EliteCare</title>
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
        .reg-box {
            background: #fff;
            padding: 36px 28px;
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(15, 23, 42, 0.08);
            width: 100%;
            max-width: 460px;
            border: 1px solid var(--line);
        }
        @media (max-width: 480px) {
            .reg-box {
                padding: 24px 18px;
            }
            .name-fields {
                flex-direction: column !important;
                gap: 0 !important;
            }
        }
    </style>
    <link rel="stylesheet" href="css/responsive-global.css">
</head>
<body>
    <main class="main-wrapper">
        <div class="reg-box">
            <div style="text-align: center; margin-bottom: 24px;">
                <a href="index.php" style="text-decoration: none; font-size: 22px; font-weight: 800; color: #0f172a; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fas fa-heart-pulse" style="color: #0d9488;"></i> Elite<span style="color: #0d9488;">Care</span>
                </a>
            </div>
            <h2 style="margin:0 0 5px 0; color:var(--text); font-size: 23px; text-align: center;">Patient Registration</h2>
            <p style="color:var(--muted); font-size:14px; margin:0 0 22px 0; text-align: center;">Add your personal details to configure account</p>
            
            <form action="" method="POST">
                <?php echo $error; ?>
                <div style="display:flex; gap:15px;" class="form-group name-fields">
                    <div style="flex:1;">
                        <label>FIRST NAME</label>
                        <input type="text" name="fname" class="form-control" placeholder="John" required>
                    </div>
                    <div style="flex:1;">
                        <label>LAST NAME</label>
                        <input type="text" name="lname" class="form-control" placeholder="Doe" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>ADDRESS</label>
                    <input type="text" name="address" class="form-control" placeholder="Your current residence city" required>
                </div>
                <div class="form-group">
                    <label>ID NUMBER / NIC</label>
                    <input type="text" name="nic" class="form-control" placeholder="12-digit NIC No." maxlength="12" required>
                </div>
                <div class="form-group">
                    <label>DATE OF BIRTH</label>
                    <input type="date" name="dob" class="form-control" required>
                </div>
                <button type="submit" class="submit-btn">Continue Next Step</button>
            </form>
            
            <div style="text-align: center; width: 100%; margin-top: 20px; font-size: 14px; color: var(--muted);">
                Already have an account? <a href="login.php" style="color: var(--primary); text-decoration: none; font-weight: 600;">Login</a>
            </div>
        </div>
    </main>
</body>
</html>