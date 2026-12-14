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

// 1. Fetch patient details to get pid + username (sidebar needs $username)
$stmt = $database->prepare("SELECT pid, pname FROM patient WHERE pemail=?");
$stmt->bind_param("s", $useremail);
$stmt->execute();
$result_user = $stmt->get_result();

if ($result_user->num_rows > 0) {
    $userfetch = $result_user->fetch_assoc();
    $username = $userfetch["pname"];
    $pid = $userfetch["pid"];
} else {
    header("Location: ../logout.php");
    exit();
}

// 2. Fetch past records: prescription joined with doctor, for this patient
$sql = "SELECT pr.presid, pr.diagnosis, pr.medication_details, pr.visit_date, d.docname, d.specialties, s.sname
        FROM prescription pr
        LEFT JOIN doctor d ON pr.docid = d.docid
        LEFT JOIN specialties s ON d.specialties = s.id
        WHERE pr.pid = ?
        ORDER BY pr.visit_date DESC";
$stmt2 = $database->prepare($sql);
$stmt2->bind_param("i", $pid);
$stmt2->execute();
$records = $stmt2->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Past Medical Records - EliteCare</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        html, body {
            margin: 0; padding: 0; font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f8fafc; color: #334155; min-height: 100vh;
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

        .content-body { padding: 32px 44px; width: 100%; box-sizing: border-box; max-width: 1400px; margin: 0 auto; }

        .record-list { display: flex; flex-direction: column; gap: 14px; }

        .record-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; box-shadow: 0 4px 20px -2px rgba(0,0,0,0.04); overflow: hidden; }

        .record-summary { display: flex; align-items: center; justify-content: space-between; padding: 18px 22px; cursor: pointer; gap: 16px; }
        .record-summary:hover { background: #f8fafc; }

        .record-main { display: flex; align-items: center; gap: 16px; min-width: 0; }
        .record-icon { width: 44px; height: 44px; border-radius: 50%; background: linear-gradient(135deg, #2563eb, #1d4ed8); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 17px; flex-shrink: 0; }
        .record-text { min-width: 0; }
        .record-diagnosis { font-weight: 700; font-size: 15px; color: #1e293b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .record-meta { font-size: 12.5px; color: #64748b; margin-top: 3px; }

        .record-actions { display: flex; align-items: center; gap: 10px; flex-shrink: 0; }
        .btn-download { background: #0f766e; color: #fff; width: 38px; height: 38px; border-radius: 10px; display: flex; align-items: center; justify-content: center; text-decoration: none; font-size: 14px; transition: background 0.2s; }
        .btn-download:hover { background: #115e59; }
        .chevron { color: #94a3b8; transition: transform 0.2s; font-size: 14px; }
        .record-card.open .chevron { transform: rotate(180deg); }

        .record-details { max-height: 0; overflow: hidden; transition: max-height 0.25s ease; border-top: 1px solid #f1f5f9; }
        .record-card.open .record-details { max-height: 500px; }
        .record-details-inner { padding: 20px 22px 22px; display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .detail-block { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px 16px; }
        .detail-block.full { grid-column: span 2; }
        .detail-block label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.6px; color: #64748b; display: block; margin-bottom: 6px; }
        .detail-block p { margin: 0; font-size: 14px; color: #1e293b; white-space: pre-wrap; line-height: 1.5; }

        .no-data { text-align: center; padding: 60px 20px; color: #94a3b8; }
        .no-data i { font-size: 34px; margin-bottom: 12px; display: block; }

        @media (max-width: 992px) {
            .dashboard-container { flex-direction: column; }
            .content-body { padding: 20px 16px !important; }
            .page-header { padding: 12px 16px !important; }
            .record-details-inner { grid-template-columns: 1fr; }
            .detail-block.full { grid-column: span 1; }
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
                    <h1 class="page-title"><i class="fas fa-clock-rotate-left"></i> Past Records</h1>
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
                <div class="record-list">
                    <?php
                    if ($records->num_rows > 0) {
                        while ($r = $records->fetch_assoc()) {
                            $diagnosis = !empty($r['diagnosis']) ? $r['diagnosis'] : 'No diagnosis noted';
                            $docname = !empty($r['docname']) ? $r['docname'] : 'Unknown Doctor';
                            $sname = !empty($r['sname']) ? $r['sname'] : 'General Clinic';
                            $vdate = !empty($r['visit_date']) ? date('d M Y', strtotime($r['visit_date'])) : 'Date not available';
                            echo '<div class="record-card">
                                    <div class="record-summary" onclick="this.closest(\'.record-card\').classList.toggle(\'open\')">
                                        <div class="record-main">
                                            <div class="record-icon"><i class="fas fa-notes-medical"></i></div>
                                            <div class="record-text">
                                                <div class="record-diagnosis">' . htmlspecialchars($diagnosis) . '</div>
                                                <div class="record-meta">Dr. ' . htmlspecialchars($docname) . ' &middot; ' . htmlspecialchars($sname) . ' &middot; ' . htmlspecialchars($vdate) . '</div>
                                            </div>
                                        </div>
                                        <div class="record-actions">
                                            <a href="download-report.php?id=' . (int)$r['presid'] . '" class="btn-download" title="Download Report" onclick="event.stopPropagation();"><i class="fas fa-download"></i></a>
                                            <i class="fas fa-chevron-down chevron"></i>
                                        </div>
                                    </div>
                                    <div class="record-details">
                                        <div class="record-details-inner">
                                            <div class="detail-block full">
                                                <label>Symptoms / Diagnosis</label>
                                                <p>' . nl2br(htmlspecialchars($diagnosis)) . '</p>
                                            </div>
                                            <div class="detail-block full">
                                                <label>Medication Prescribed</label>
                                                <p>' . (!empty($r['medication_details']) ? nl2br(htmlspecialchars($r['medication_details'])) : 'No medication noted') . '</p>
                                            </div>
                                        </div>
                                    </div>
                                  </div>';
                        }
                    } else {
                        echo '<div class="no-data"><i class="fas fa-folder-open"></i>No past medical records found yet.</div>';
                    }
                    ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>