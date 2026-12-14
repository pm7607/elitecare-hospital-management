<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("../connection.php");
date_default_timezone_set('Asia/Kolkata');

if (!isset($_SESSION['user']) || $_SESSION['usertype'] != 'p') {
    header("Location: ../login.php");
    exit();
}

$useremail = $_SESSION['user'];
$user_stmt = $database->prepare("SELECT * FROM patient WHERE pemail=?");
$user_stmt->bind_param("s", $useremail);
$user_stmt->execute();
$user = $user_stmt->get_result()->fetch_assoc();
if (!$user) {
    header("Location: ../logout.php");
    exit();
}
$userid = $user["pid"];
$username = $user["pname"];

$message = "";

// Handle Update Profile
if (isset($_POST['update'])) {
    $pname = $_POST['pname'];
    $pemail = $_POST['pemail'];
    $ppassword = $_POST['ppassword'];
    $paddress = $_POST['paddress'];
    $pnic = trim($_POST['pnic']);
    $pdob = $_POST['pdob'];
    $ptel = trim($_POST['ptel']);
    $poccupation = $_POST['poccupation'];
    $pmaritalstatus = $_POST['pmaritalstatus'];

    // NIC validation: exact 12 characters
    if (!empty($pnic) && strlen($pnic) !== 12) {
        $message = "NIC / Adhaar No must be exactly 12 characters long!";
    } 
    // Phone validation: exact 10 digits
    elseif (!empty($ptel) && (strlen($ptel) !== 10 || !ctype_digit($ptel))) {
        $message = "Phone number must be exactly 10 digits long!";
    } else {
        $stmt = $database->prepare("UPDATE patient SET pname=?, pemail=?, ppassword=?, paddress=?, pnic=?, pdob=?, ptel=?, poccupation=?, pmaritalstatus=? WHERE pid=?");
        $stmt->bind_param("sssssssssi", $pname, $pemail, $ppassword, $paddress, $pnic, $pdob, $ptel, $poccupation, $pmaritalstatus, $userid);
        
        if ($stmt->execute()) {
            $_SESSION['user'] = $pemail;
            header("Location: profile.php?status=success");
            exit();
        } else {
            $message = "Error updating profile.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - EliteCare</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        html, body { 
            margin: 0; 
            padding: 0; 
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; 
            background: #f8fafc; 
            color: #334155; 
            min-height: 100vh;
        }
        
        .dashboard-container { display: flex; min-height: 100vh; position: relative; }
        .main-content { flex: 1; width: 100%; display: flex; flex-direction: column; min-width: 0; }
        
        /* EXACT DARK BLUE Header Background & Layout matching other pages */
        .page-header { 
            position: sticky !important; 
            top: 0 !important; 
            z-index: 100 !important; 
            background-color: #01091d !important; 
            background: #01091d !important; 
            display: flex !important; 
            justify-content: space-between !important; 
            align-items: center !important; 
            padding: 16px 44px !important; 
            border-radius: 0 !important; 
            border-bottom: 1px solid rgba(255, 255, 255, 0.15) !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1) !important; 
            width: 100% !important; 
            box-sizing: border-box !important;
        }
        
        .header-left { 
            display: flex !important; 
            align-items: center !important; 
            gap: 16px !important; 
            visibility: visible !important;
        }

        body .dashboard-container .page-header .header-left h1.page-title {
            color: #ffffff !important;
            font-size: 20px !important;
            font-weight: 800 !important;
            letter-spacing: 0.5px !important;
            margin: 0 !important;
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            visibility: visible !important;
            opacity: 1 !important;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5) !important;
        }
        .page-title i { color: #2563eb !important; }
        
        .header-right { 
            display: flex !important; 
            align-items: center !important; 
            gap: 16px !important; 
        }
        
        .date-badge { 
            background: #ffffff !important; 
            padding: 6px 14px !important; 
            border-radius: 999px !important; 
            box-shadow: 0 1px 3px rgba(0,0,0,0.1); 
            border: 1px solid #e2e8f0; 
            font-weight: 600; 
            font-size: 12px; 
            color: #334155 !important; 
            display: flex !important; 
            align-items: center !important; 
        }
        .date-badge i { color: #2563eb !important; margin-right: 5px; }

        .header-icons { 
            display: flex !important; 
            align-items: center !important; 
            gap: 10px !important; 
        }
        
        .icon-btn { 
            background: rgba(255, 255, 255, 0.15) !important; 
            color: #fff !important; 
            width: 38px !important; 
            height: 38px !important; 
            border-radius: 50% !important; 
            display: flex !important; 
            align-items: center !important; 
            justify-content: center !important; 
            text-decoration: none !important; 
            border: 1px solid rgba(255, 255, 255, 0.25) !important; 
            font-size: 14px !important; 
            box-sizing: border-box !important; 
        }
        .icon-btn:hover { 
            background: rgba(255, 255, 255, 0.25) !important; 
        }
        
        .content-body { padding: 32px 44px; width: 100%; box-sizing: border-box; max-width: 1200px; margin: 0 auto; }

        .profile-details { 
            background: #ffffff; 
            padding: 36px; 
            border-radius: 20px; 
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04); 
            border: 1px solid #e2e8f0; 
            width: 100%; 
            box-sizing: border-box; 
        }
        
        .profile-details h2 { 
            margin-top: 0; 
            color: #0f172a; 
            font-size: 20px; 
            font-weight: 800;
            margin-bottom: 24px; 
            border-bottom: 1px solid #f1f5f9; 
            padding-bottom: 16px; 
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .profile-details h2 i { color: #0d9488; }

        .profile-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px 24px; }
        .profile-info-group { display: flex; flex-direction: column; }
        .profile-info-group.full-width { grid-column: span 2; }
        
        .profile-info-group label { 
            font-weight: 700; 
            color: #475569; 
            font-size: 12.5px; 
            display: block; 
            margin-bottom: 8px; 
            text-transform: uppercase; 
            letter-spacing: 0.5px; 
        }
        
        .form-container input, .form-container select { 
            width: 100%; 
            padding: 12px 16px; 
            border: 1px solid #cbd5e1; 
            border-radius: 12px; 
            box-sizing: border-box; 
            font-size: 14.5px; 
            background: #f8fafc; 
            color: #1e293b; 
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .form-container input:focus, .form-container select:focus {
            outline: none;
            border-color: #0d9488;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.15);
        }

        .password-wrap { position: relative; display: flex; align-items: center; }
        .password-wrap input { padding-right: 44px; }
        .password-wrap .toggle-password { position: absolute; right: 16px; color: #94a3b8; cursor: pointer; font-size: 15px; }
        .password-wrap .toggle-password:hover { color: #0d9488; }
        
        .btn-group { display: flex; gap: 12px; margin-top: 12px; grid-column: span 2; }
        
        .btn { 
            background: #0d9488; 
            color: white; 
            padding: 12px 24px; 
            border: none; 
            border-radius: 12px; 
            cursor: pointer; 
            font-weight: 700; 
            text-decoration: none; 
            display: inline-flex; 
            align-items: center; 
            justify-content: center; 
            gap: 8px; 
            font-size: 14.5px; 
            transition: all 0.2s ease; 
            box-shadow: 0 4px 12px rgba(13, 148, 136, 0.25); 
        }
        .btn:hover { 
            background: #0f766e; 
            box-shadow: 0 6px 16px rgba(13, 148, 136, 0.35); 
            transform: translateY(-1px);
        }
        
        .btn-secondary { 
            background: #e2e8f0; 
            color: #334155; 
            box-shadow: none;
        }
        .btn-secondary:hover {
            background: #cbd5e1;
            box-shadow: none;
        }
        
        .alert-error { 
            background: #fef2f2; 
            color: #991b1b; 
            padding: 14px 18px; 
            border-radius: 12px; 
            margin-bottom: 24px; 
            font-weight: 600; 
            border: 1px solid #fecaca; 
            width: 100%; 
            box-sizing: border-box; 
            display: flex;
            align-items: center;
            gap: 10px;
        }

        @media (max-width: 768px) {
            .content-body { padding: 20px 16px !important; }
            .profile-grid { grid-template-columns: 1fr !important; gap: 16px !important; }
            .profile-info-group.full-width { grid-column: span 1 !important; }
            .btn-group { grid-column: span 1 !important; flex-direction: column; }
            .profile-details { padding: 20px 16px !important; border-radius: 16px; }
        }
    </style>
    <link rel="icon" type="image/png" href="../pimage/favicon.png">
    <link rel="shortcut icon" href="../favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="../pimage/favicon.png">
    <link rel="stylesheet" href="../css/responsive-global.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include('sidebar.php'); ?>
        <main class="main-content">
            <!-- Exact header style matching other pages -->
            <div class="page-header" style="background-color: #01091d !important; background: #01091d !important;">
                <div class="header-left">
                    <h1 class="page-title"><i class="fas fa-user-edit"></i> Edit Profile</h1>
                </div>
                <div class="header-right">
                    <div class="date-badge"><i class="fa fa-calendar-alt"></i> <?php echo date('d F Y'); ?></div>
                    <div class="header-icons">
                        <a href="profile.php" class="icon-btn" title="Profile"><i class="fas fa-user"></i></a>
                        <a href="../logout.php" class="icon-btn" title="Logout"><i class="fas fa-sign-out-alt"></i></a>
                    </div>
                </div>
            </div>

            <div class="content-body">
                <?php if(!empty($message)) echo "<div class='alert-error'><i class='fas fa-circle-exclamation'></i> $message</div>"; ?>

                <div class="profile-details">
                    <h2><i class="fas id-card"></i> Update Personal Information</h2>
                    <div class="form-container">
                        <form method="POST">
                            <div class="profile-grid">
                                <div class="profile-info-group">
                                    <label>Full Name</label>
                                    <input type="text" name="pname" value="<?php echo htmlspecialchars($user['pname'] ?? ''); ?>" required>
                                </div>

                                <div class="profile-info-group">
                                    <label>Email Address</label>
                                    <input type="email" name="pemail" value="<?php echo htmlspecialchars($user['pemail'] ?? ''); ?>" required>
                                </div>

                                <div class="profile-info-group">
                                    <label>Password</label>
                                    <div class="password-wrap">
                                        <input type="password" name="ppassword" id="ppassword" value="<?php echo htmlspecialchars($user['ppassword'] ?? ''); ?>" required>
                                        <i class="fas fa-eye toggle-password" data-target="ppassword"></i>
                                    </div>
                                </div>

                                <div class="profile-info-group">
                                    <label>Phone Number (Tel)</label>
                                    <input type="text" name="ptel" value="<?php echo htmlspecialchars($user['ptel'] ?? ''); ?>" maxlength="10" placeholder="10-digit mobile no">
                                </div>

                                <div class="profile-info-group">
                                    <label>NIC / Adhaar No</label>
                                    <input type="text" name="pnic" value="<?php echo htmlspecialchars($user['pnic'] ?? ''); ?>" maxlength="12" placeholder="12-digit number">
                                </div>

                                <div class="profile-info-group">
                                    <label>Date of Birth</label>
                                    <input type="date" name="pdob" value="<?php echo htmlspecialchars($user['pdob'] ?? ''); ?>" max="<?php echo date('Y-m-d'); ?>">
                                </div>

                                <div class="profile-info-group full-width">
                                    <label>Occupation</label>
                                    <input type="text" name="poccupation" value="<?php echo htmlspecialchars($user['poccupation'] ?? ''); ?>">
                                </div>

                                <div class="profile-info-group full-width">
                                    <label>Marital Status</label>
                                    <select name="pmaritalstatus">
                                        <option value="">Select Marital Status</option>
                                        <option value="Single" <?php if(isset($user['pmaritalstatus']) && $user['pmaritalstatus'] == 'Single') echo 'selected'; ?>>Single</option>
                                        <option value="Married" <?php if(isset($user['pmaritalstatus']) && $user['pmaritalstatus'] == 'Married') echo 'selected'; ?>>Married</option>
                                        <option value="Divorced" <?php if(isset($user['pmaritalstatus']) && $user['pmaritalstatus'] == 'Divorced') echo 'selected'; ?>>Divorced</option>
                                        <option value="Widowed" <?php if(isset($user['pmaritalstatus']) && $user['pmaritalstatus'] == 'Widowed') echo 'selected'; ?>>Widowed</option>
                                    </select>
                                </div>

                                <div class="profile-info-group full-width">
                                    <label>Residential Address</label>
                                    <input type="text" name="paddress" value="<?php echo htmlspecialchars($user['paddress'] ?? ''); ?>">
                                </div>

                                <div class="btn-group">
                                    <button type="submit" name="update" class="btn"><i class="fas fa-save"></i> Save Changes</button>
                                    <a href="profile.php" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="show-password.js"></script>
</body>
</html>