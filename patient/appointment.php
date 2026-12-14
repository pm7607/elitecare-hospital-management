<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("../connection.php");
date_default_timezone_set('Asia/Kolkata');
$today = date('Y-m-d');

if (!isset($_SESSION['user']) || $_SESSION['usertype'] != 'p') {
    header("Location: ../login.php");
    exit();
}

$useremail = $_SESSION['user'];

// 1. Fetch patient details first to get $pid
$stmt_user = $database->prepare("SELECT pid, pname FROM patient WHERE pemail=?");
$stmt_user->bind_param("s", $useremail);
$stmt_user->execute();
$result_user = $stmt_user->get_result();

if ($result_user->num_rows > 0) {
    $userfetch = $result_user->fetch_assoc();
    $username = $userfetch["pname"];
    $pid = $userfetch["pid"];
} else {
    header("Location: ../logout.php");
    exit();
}

// 2. Handle Cancel Appointment Request with 2-day rule validation
if (isset($_GET['action']) && $_GET['action'] == 'cancel' && isset($_GET['id'])) {
    $appoid = $_GET['id'];
    
    $chk_date = $database->prepare("SELECT appodate FROM appointment WHERE appoid=? AND pid=?");
    $chk_date->bind_param("ii", $appoid, $pid);
    $chk_date->execute();
    $res_d = $chk_date->get_result();
    if($res_d->num_rows > 0) {
        $row_d = $res_d->fetch_assoc();
        $app_date = $row_d['appodate'];
        
        $diff = strtotime($app_date) - strtotime($today);
        $days_left = floor($diff / (60 * 60 * 24));
        
        if ($days_left >= 2) {
            $cancel_stmt = $database->prepare("UPDATE appointment SET status='Cancelled' WHERE appoid=? AND pid=?");
            $cancel_stmt->bind_param("ii", $appoid, $pid);
            $cancel_stmt->execute();
        }
    }
    
    header("Location: appointment.php");
    exit();
}

// 3. Fetch user appointments safely with optional search parameter
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
if (!empty($search)) {
    $search_param = "%$search%";
    $sql = "SELECT a.appoid, a.apponum as apponum, a.appodate, a.status, a.symptom, d.docname 
            FROM appointment a 
            LEFT JOIN doctor d ON a.docid = d.docid 
            WHERE a.pid = ? AND (d.docname LIKE ? OR a.symptom LIKE ? OR a.appodate LIKE ? OR a.status LIKE ?)
            ORDER BY a.appodate DESC";
    $stmt = $database->prepare($sql);
    $stmt->bind_param("issss", $pid, $search_param, $search_param, $search_param, $search_param);
} else {
    $sql = "SELECT a.appoid, a.apponum as apponum, a.appodate, a.status, a.symptom, d.docname 
            FROM appointment a 
            LEFT JOIN doctor d ON a.docid = d.docid 
            WHERE a.pid = ?
            ORDER BY a.appodate DESC";
    $stmt = $database->prepare($sql);
    $stmt->bind_param("i", $pid);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments - EliteCare</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        html, body { 
            margin: 0; padding: 0; font-family: var(--font, 'Inter', sans-serif); 
            background: var(--bg-page, #f8fafc); color: var(--text-body, #334155); height: 100%;
        }
        .dashboard-container { display: flex; min-height: 100vh; position: relative; }
        .main { flex: 1; width: 100%; display: flex; flex-direction: column; min-width: 0; }
        
        /* EXTRA DARK BLUE Header Background & Layout matching dashboard */
        .page-header { 
            position: sticky !important; 
            top: 0 !important; 
            z-index: 100 !important; 
            background-color: #01091d !important; 
            background: #01091d !important; 
            display: flex !important; 
            justify-content: space-between !important; 
            align-items: center !important; 
            padding: 15px 35px !important; 
            border-radius: 0 !important; 
            border-bottom: 1px solid rgba(255, 255, 255, 0.15) !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1) !important; 
            width: 100% !important; 
            box-sizing: border-box !important;
        }
        
        .header-left { 
            display: flex !important; 
            align-items: center !important; 
            gap: 15px !important; 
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
            gap: 8px !important;
            visibility: visible !important;
            opacity: 1 !important;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5) !important;
        }
        .page-title i { color: #2563eb !important; }

        .header-right { 
            display: flex !important; 
            align-items: center !important; 
            gap: 12px !important; 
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
            gap: 8px !important; 
        }
        
        .icon-btn { 
            background: rgba(255, 255, 255, 0.15) !important; 
            color: #fff !important; 
            width: 35px !important; 
            height: 35px !important; 
            border-radius: 50% !important; 
            display: flex !important; 
            align-items: center !important; 
            justify-content: center !important; 
            text-decoration: none !important; 
            border: 1px solid rgba(255, 255, 255, 0.25) !important; 
            font-size: 13px !important; 
            box-sizing: border-box !important; 
        }
        .icon-btn:hover { background: rgba(255, 255, 255, 0.25) !important; }

        .content-body { padding: 36px 44px; }

        .action-bar { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 24px; flex-wrap: wrap; }
        .btn-book { background: #0d9488; color: #fff; padding: 11px 22px; border-radius: 10px; text-decoration: none; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s ease; box-shadow: 0 2px 6px rgba(13, 148, 136, 0.25); }
        .btn-book:hover { background: #0f766e; box-shadow: 0 4px 10px rgba(13, 148, 136, 0.35); transform: translateY(-1px); }
        
        .search-box { display: flex; gap: 6px; align-items: center; background: #ffffff; border-radius: 999px; padding: 4px 6px 4px 16px; border: 1px solid #cbd5e1; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02); transition: border-color 0.2s, box-shadow 0.2s; width: 100%; max-width: 440px; overflow: hidden; box-sizing: border-box; }
        .search-box:focus-within { border-color: #0d9488; box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.15); }
        .search-box input { padding: 8px 6px; flex: 1; border: none; outline: none; background: transparent; font-size: 14px; color: #1e293b; min-width: 0; }
        .search-box button { padding: 9px 20px; background: #0d9488 !important; color: white !important; border: none !important; border-radius: 999px !important; cursor: pointer; font-weight: 600; font-size: 13.5px; display: inline-flex; align-items: center; justify-content: center; gap: 6px; transition: all 0.2s ease; box-shadow: 0 2px 6px rgba(13, 148, 136, 0.25); white-space: nowrap; }
        .search-box button:hover { background: #0f766e !important; box-shadow: 0 4px 10px rgba(13, 148, 136, 0.35); transform: translateY(-1px); }
        
        .table-box { background: #ffffff; border-radius: 16px; box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05); border: 1px solid #e2e8f0; overflow: hidden; }
        .table-responsive { width: 100%; }
        table { width: 100%; border-collapse: collapse; white-space: nowrap; margin-top: 0; }
        th { text-align: left; padding: 15px 20px; background: #0f172a; color: #ffffff; font-size: 12px; text-transform: uppercase; letter-spacing: 0.8px; font-weight: 700; }
        td { padding: 15px 20px; border-bottom: 1px solid #e2e8f0; color: #334155; font-size: 14px; }
        tbody tr:hover td { background: #f8fafc; }
        
        .status-pill { display: inline-block; padding: 6px 12px; border-radius: 999px; font-size: 12px; font-weight: 600; text-transform: capitalize; }
        .status-Confirmed { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .status-Cancelled { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
        .status-Pending { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        
        .btn-cancel { background: #ef4444; color: #fff; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px; }
        .btn-cancel.disabled { background: #cbd5e1; pointer-events: none; cursor: not-allowed; }

        /* --- MOBILE NO-SCROLL CARD VIEW FIX --- */
        @media screen and (max-width: 768px) {
            .content-body { padding: 16px 12px; }
            .page-header { padding: 12px 15px !important; }
            .header-right .date-badge { display: none !important; }
            
            .action-bar { flex-direction: column; align-items: stretch; gap: 12px; }
            .btn-book { width: 100%; justify-content: center; box-sizing: border-box; }
            .search-box { max-width: 100%; }

            .table-box { border: none !important; background: transparent !important; box-shadow: none !important; }
            .table-responsive { overflow: visible !important; }
            table, thead, tbody, th, td, tr { display: block !important; width: 100% !important; box-sizing: border-box !important; }
            thead { display: none !important; }
            
            tbody tr {
                background: #ffffff !important;
                border: 1px solid #e2e8f0 !important;
                border-radius: 12px !important;
                margin-bottom: 15px !important;
                padding: 10px 16px !important;
                box-shadow: 0 2px 8px rgba(0,0,0,0.04) !important;
            }
            
            td {
                border: none !important;
                border-bottom: 1px dashed #f1f5f9 !important;
                display: flex !important;
                justify-content: space-between !important;
                align-items: center !important;
                padding: 10px 0 !important;
                text-align: right !important;
                font-size: 13.5px !important;
                white-space: normal !important;
            }
            
            td:last-child { border-bottom: none !important; }
            
            td::before {
                content: attr(data-label);
                font-weight: 700 !important;
                font-size: 11px !important;
                color: #64748b !important;
                text-transform: uppercase !important;
                text-align: left !important;
                padding-right: 15px !important;
                flex-shrink: 0 !important;
            }

            td.no-data {
                display: block !important;
                text-align: center !important;
            }
            td.no-data::before { display: none !important; }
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
        <main class="main">
            <!-- Header with dark blue background and bold white title -->
            <div class="page-header" style="background-color: #01091d !important; background: #01091d !important;">
                <div class="header-left">
                    <h1 class="page-title"><i class="fas fa-book-medical"></i> My Bookings</h1>
                </div>
                <div class="header-right">
                    <div class="date-badge"><i class="fas fa-calendar-day"></i> <?php echo date('d F Y'); ?></div>
                    <div class="header-icons">
                        <a href="profile.php" class="icon-btn" title="Profile"><i class="fas fa-user"></i></a>
                        <a href="../logout.php" class="icon-btn" title="Logout"><i class="fas fa-sign-out-alt"></i></a>
                    </div>
                </div>
            </div>

            <div class="content-body">
                <div class="action-bar">
                    <a href="book-appointment.php" class="btn-book"><i class="fas fa-plus-circle"></i> Book Appointment</a>
                    <form action="appointment.php" method="GET" class="search-box">
                        <input type="text" name="search" placeholder="Search doctor, date or symptom..." value="<?php echo htmlspecialchars($search); ?>">
                        <button type="submit"><i class="fas fa-search"></i> Search</button>
                    </form>
                </div>

                <div class="table-box">
                    <div class="table-responsive">
                        <table class="session-table">
                            <thead>
                                <tr>
                                    <th>Appointment No</th>
                                    <th>Doctor</th>
                                    <th>Date</th>
                                    <th>Symptom</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if($result->num_rows > 0) {
                                    while($row = $result->fetch_assoc()){
                                        $status = $row['status'] ?? '';
                                        $app_date = $row['appodate'];
                                        
                                        $diff = strtotime($app_date) - strtotime($today);
                                        $days_left = floor($diff / (60 * 60 * 24));
                                        
                                        echo "<tr>
                                            <td data-label='Appointment No'>#" . htmlspecialchars($row['apponum'] ?? '00') . "</td>
                                            <td data-label='Doctor'>" . htmlspecialchars($row['docname'] ?? '') . "</td>
                                            <td data-label='Date'>" . htmlspecialchars($app_date) . "</td>
                                            <td data-label='Symptom' class='symptom-cell'>" . htmlspecialchars($row['symptom'] ?? '') . "</td>
                                            <td data-label='Status'><span class='status-pill status-" . htmlspecialchars($status) . "'>" . htmlspecialchars($status) . "</span></td>
                                            <td data-label='Action' class='btn-actions-group-td'>";
                                        
                                        if ($status != 'Cancelled') {
                                            if ($days_left >= 2) {
                                                echo "<a href='appointment.php?action=cancel&id=" . htmlspecialchars($row['appoid'] ?? '') . "' class='btn-cancel' onclick=\"return confirm('Are you sure you want to cancel this appointment?');\"><i class='fas fa-times-circle'></i> Cancel</a>";
                                            } else {
                                                echo "<a href='#' class='btn-cancel disabled' title='Can only be cancelled 2 days prior'><i class='fas fa-ban'></i> Cancel</a>";
                                            }
                                        } else {
                                            echo "<span style='color: #94a3b8; font-size: 13px; font-style: italic;'>N/A</span>";
                                        }

                                        echo "</td></tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='6' class='no-data' style='text-align:center; padding:30px;'>You have no bookings yet.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="show-password.js"></script>
</body>
</html>