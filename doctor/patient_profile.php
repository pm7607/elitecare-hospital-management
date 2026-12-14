<?php
session_start();
include("../connection.php");

if (!isset($_SESSION['user']) || $_SESSION['usertype'] != 'd') {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: patients.php");
    exit();
}

$pid = (int)$_GET['id'];
$patient_stmt = $database->prepare("SELECT * FROM patient WHERE pid=?");
$patient_stmt->bind_param("i", $pid);
$patient_stmt->execute();
$patient_result = $patient_stmt->get_result();
if ($patient_result->num_rows == 0) {
    header("Location: patients.php");
    exit();
}
$patient = $patient_result->fetch_assoc();

$useremail = $_SESSION['user'];
$userfetch = $database->query("SELECT * FROM doctor WHERE docemail='$useremail'")->fetch_assoc();
$docid = $userfetch['docid'];
$username = $userfetch['docname'];

if (isset($_POST['save_record'])) {
    $meds = trim($_POST['medication']);
    $diag = trim($_POST['diagnosis']);
    $date = date('Y-m-d');

    $insert_stmt = $database->prepare("INSERT INTO prescription (pid, docid, medication_details, diagnosis, visit_date) VALUES (?, ?, ?, ?, ?)");
    $insert_stmt->bind_param("iisss", $pid, $docid, $meds, $diag, $date);
    $insert_stmt->execute();

    header("Location: patient_profile.php?id=$pid");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Patient Profile - EliteCare</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #f8fafc;
            color: #334155;
            -webkit-font-smoothing: antialiased;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            background: #f8fafc;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #0f172a;
            color: #ffffff;
            padding: 18px 36px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            width: 100%;
        }

        .top-bar a,
        .top-bar i,
        .top-bar span,
        .top-bar h3 {
            color: #ffffff !important;
        }

        .top-bar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .icon-btn {
            background: rgba(255, 255, 255, 0.1);
            width: 38px;
            height: 38px;
            border-radius: 50%;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
        }

        .icon-btn:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .icon-btn.logout:hover {
            background: #ef4444 !important;
        }

        .date-badge {
            background: rgba(255, 255, 255, 0.1);
            padding: 8px 16px;
            border-radius: 999px;
            font-weight: 600;
            font-size: 13.5px;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .content-body {
            padding: 30px 44px;
            max-width: 980px;
            width: 100%;
            margin: 0 auto;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13.5px;
            color: #64748b;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .breadcrumb a {
            color: #64748b;
            text-decoration: none;
        }

        .breadcrumb a:hover {
            color: #2563eb;
        }

        .breadcrumb .current {
            color: #2563eb;
            font-weight: 600;
        }

        .container {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
            overflow: hidden;
            margin-bottom: 24px;
        }

        .container-body {
            padding: 30px;
            text-align: left;
        }

        .container h3 {
            color: #1e293b;
            font-size: 16.5px;
            margin: 0 0 18px;
            font-weight: 700;
        }

        .patient-header {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 26px 30px;
            border-bottom: 1px solid #f1f5f9;
            text-align: left;
        }

        .patient-avatar {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2563eb, #6366f1);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .patient-header h2 {
            margin: 0 0 6px;
            font-size: 20px;
            font-weight: 700;
            color: #1e293b;
        }

        .patient-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 16px;
            font-size: 13.5px;
            color: #64748b;
        }

        .patient-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px 30px;
        }

        .info-item label {
            display: block;
            font-size: 11.5px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 5px;
            letter-spacing: 0.5px;
        }

        .info-item p {
            margin: 0;
            font-size: 15px;
            color: #1e293b;
            font-weight: 500;
            padding-bottom: 10px;
            border-bottom: 1px solid #f1f5f9;
            word-break: break-word;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        /* Mobile & Tablet Responsive */
        @media (max-width: 768px) {
            .top-bar {
                padding: 14px 18px;
            }

            .top-bar h3 {
                font-size: 16px !important;
            }

            .date-badge {
                display: none;
            }

            .content-body {
                padding: 16px 14px;
            }

            .patient-header {
                flex-direction: column;
                text-align: center;
                padding: 20px 16px;
                gap: 12px;
            }

            .patient-meta {
                justify-content: center;
                gap: 6px 12px;
            }

            .container-body {
                padding: 20px 16px;
            }

            .info-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .full-width {
                grid-column: auto;
            }
        }
    </style>
    <link rel="icon" type="image/png" href="../pimage/favicon.png">
    <link rel="shortcut icon" href="../favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="../pimage/favicon.png">
</head>

<body>
    <div class="dashboard-container">
        <?php include('sidebar.php'); ?>
        <main class="main-content">
            <div class="top-bar">
                <h3 style="margin: 0; font-size: 18px; font-weight: 700;">Patient Profile</h3>
                <div class="top-bar-right">
                    <div class="date-badge"><i class="fa fa-calendar-alt"></i> <?php echo date('d F Y'); ?></div>
                    <a href="profile.php" class="icon-btn" title="My Profile"><i class="fas fa-user"></i></a>
                    <a href="../logout.php" class="icon-btn logout" title="Logout"><i class="fas fa-sign-out-alt"></i></a>
                </div>
            </div>
            <div class="content-body">
                <div class="breadcrumb">
                    <a href="patients.php">Patients</a>
                    <i class="fas fa-chevron-right"></i>
                    <span class="current">Patient Profile</span>
                </div>
                <?php
                $profile_initials = 'P';
                if (!empty($patient['pname']) && trim($patient['pname']) !== '') {
                    $pn = preg_split('/\s+/', trim($patient['pname']));
                    $profile_initials = strtoupper(substr($pn[0], 0, 1) . (isset($pn[1]) ? substr($pn[1], 0, 1) : ''));
                }
                $patient_age = '';
                if (!empty($patient['pdob'])) {
                    $dob = date_create($patient['pdob']);
                    $today = date_create('today');
                    if ($dob) {
                        $patient_age = date_diff($dob, $today)->y;
                    }
                }
                ?>
                <div class="container">
                    <div class="patient-header">
                        <div class="patient-avatar"><?php echo htmlspecialchars($profile_initials); ?></div>
                        <div>
                            <h2><?php echo htmlspecialchars($patient['pname']); ?></h2>
                            <div class="patient-meta">
                                <?php if ($patient_age !== ''): ?><span><i class="fas fa-birthday-cake"></i> Age <?php echo htmlspecialchars($patient_age); ?></span><?php endif; ?>
                                <span><i class="fas fa-id-badge"></i> ID <?php echo htmlspecialchars($pid); ?></span>
                                <?php if (!empty($patient['paddress'])): ?><span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($patient['paddress']); ?></span><?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="container-body">
                        <h3>Patient Information</h3>
                        <div class="info-grid">
                            <div class="info-item">
                                <label>Date of Birth</label>
                                <p><?php echo htmlspecialchars($patient['pdob']); ?></p>
                            </div>
                            <div class="info-item">
                                <label>Age</label>
                                <p><?php echo $patient_age !== '' ? htmlspecialchars($patient_age) : '—'; ?></p>
                            </div>
                            <div class="info-item">
                                <label>NIC Number</label>
                                <p><?php echo htmlspecialchars($patient['pnic']); ?></p>
                            </div>
                            <div class="info-item">
                                <label>Email</label>
                                <p><?php echo htmlspecialchars($patient['pemail']); ?></p>
                            </div>
                            <div class="info-item full-width">
                                <label>Address</label>
                                <p><?php echo htmlspecialchars($patient['paddress']); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>

</html>