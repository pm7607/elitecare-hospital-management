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

// Database mathi data fetch karo
$user_stmt = $database->prepare("SELECT * FROM patient WHERE pemail=?");
$user_stmt->bind_param("s", $useremail);
$user_stmt->execute();
$result_user = $user_stmt->get_result();

if ($result_user->num_rows > 0) {
    $user = $result_user->fetch_assoc();
    $userid = $user["pid"] ?? '';
    $username = $user["pname"] ?? '';
} else {
    header("Location: ../logout.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - EliteCare</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        html, body {
            margin: 0; padding: 0; font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f8fafc; color: #334155; min-height: 100vh;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
            position: relative;
        }

        .main-content {
            flex: 1;
            width: 100%;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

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

        .content-body {
            padding: 32px 44px;
            width: 100%;
            box-sizing: border-box;
            max-width: 1400px;
            margin: 0 auto;
        }

        .profile-details {
            background: #ffffff;
            padding: 36px;
            border-radius: 16px;
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
            max-width: 900px;
            margin: 0 auto;
            box-sizing: border-box;
        }

        .section-label {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
            margin-top: 0;
            margin-bottom: 24px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .section-label i { color: #2563eb; }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px 24px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 14px 18px;
            border-radius: 10px;
            box-sizing: border-box;
        }

        .info-item.full {
            grid-column: span 2;
        }

        .info-item label {
            font-weight: 700;
            color: #64748b;
            font-size: 11px;
            display: block;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .info-item p {
            font-size: 14.5px;
            color: #1e293b;
            font-weight: 500;
            margin: 0;
            word-break: break-word;
        }

        .action-row {
            margin-top: 32px;
            display: flex;
            gap: 12px;
        }

        .btn-edit {
            background: #2563eb;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 14px;
            transition: background 0.2s, box-shadow 0.2s;
        }

        .btn-edit:hover {
            background: #1d4ed8;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
        }

        .alert-success {
            background: #ecfdf5;
            color: #065f46;
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 24px;
            font-weight: 500;
            border: 1px solid #a7f3d0;
            max-width: 900px;
            margin-left: auto;
            margin-right: auto;
        }

        @media (max-width: 992px) {
            .dashboard-container { flex-direction: column; }
            .content-body { padding: 20px 16px !important; }
            .page-header { padding: 12px 16px !important; }
            .info-grid { grid-template-columns: 1fr; }
            .info-item.full { grid-column: span 1; }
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
            <div class="page-header" style="background-color: #01091d !important; background: #01091d !important;">
                <div class="header-left">
                    <h1 class="page-title"><i class="fas fa-user-circle"></i> My Profile</h1>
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
                <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
                    <div class='alert-success'>Profile updated successfully!</div>
                <?php endif; ?>

                <div class="profile-details">
                    <div class="section-label"><i class="fas fa-id-card"></i> Personal Details</div>
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Name</label>
                            <p><?php echo htmlspecialchars($user['pname'] ?? ''); ?></p>
                        </div>
                        <div class="info-item">
                            <label>Email</label>
                            <p><?php echo htmlspecialchars($user['pemail'] ?? ''); ?></p>
                        </div>
                        <div class="info-item">
                            <label>Password</label>
                            <p>••••••••</p>
                        </div>
                        <div class="info-item">
                            <label>Contact</label>
                            <p><?php echo !empty($user['ptel']) ? htmlspecialchars($user['ptel']) : '<span style="color: #94a3b8; font-style: italic;">Not provided</span>'; ?></p>
                        </div>
                        <div class="info-item">
                            <label>NIC / Adhaar No</label>
                            <p><?php echo !empty($user['pnic']) ? htmlspecialchars($user['pnic']) : '<span style="color: #94a3b8; font-style: italic;">Not provided</span>'; ?></p>
                        </div>
                        <div class="info-item">
                            <label>Date of Birth</label>
                            <p><?php echo !empty($user['pdob']) ? htmlspecialchars($user['pdob']) : '<span style="color: #94a3b8; font-style: italic;">Not provided</span>'; ?></p>
                        </div>
                        <div class="info-item">
                            <label>Occupation</label>
                            <p><?php echo !empty($user['poccupation']) ? htmlspecialchars($user['poccupation']) : '<span style="color: #94a3b8; font-style: italic;">Not provided</span>'; ?></p>
                        </div>
                        <div class="info-item">
                            <label>Marital Status</label>
                            <p><?php echo !empty($user['pmaritalstatus']) ? htmlspecialchars($user['pmaritalstatus']) : '<span style="color: #94a3b8; font-style: italic;">Not provided</span>'; ?></p>
                        </div>
                        <div class="info-item full">
                            <label>Address</label>
                            <p><?php echo !empty($user['paddress']) ? htmlspecialchars($user['paddress']) : '<span style="color: #94a3b8; font-style: italic;">Not provided</span>'; ?></p>
                        </div>
                    </div>

                    <div class="action-row">
                        <a href="edit-profile.php" class="btn-edit"><i class="fas fa-pen"></i> Edit Profile</a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>

</html>