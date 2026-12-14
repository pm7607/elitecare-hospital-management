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
$user_stmt = $database->prepare("SELECT pid, pname FROM patient WHERE pemail=?");
$user_stmt->bind_param("s", $useremail);
$user_stmt->execute();
$userfetch = $user_stmt->get_result()->fetch_assoc();
$userid = $userfetch["pid"];
$username = $userfetch["pname"];

// Handle Cancel Action
if (isset($_GET['action']) && $_GET['action'] == 'cancel' && isset($_GET['appoid'])) {
    $appoid = (int)$_GET['appoid'];

    // Get appointment details to restore slots
    $chk_stmt = $database->prepare("SELECT a.docid, a.appodate FROM appointment a WHERE a.appoid = ? AND a.pid = ?");
    $chk_stmt->bind_param("ii", $appoid, $userid);
    $chk_stmt->execute();
    $app_check = $chk_stmt->get_result();
    if ($app_check->num_rows > 0) {
        $app_data = $app_check->fetch_assoc();
        $docid = $app_data['docid'];
        $appodate = $app_data['appodate'];

        // Delete appointment
        $del_stmt = $database->prepare("DELETE FROM appointment WHERE appoid = ? AND pid = ?");
        $del_stmt->bind_param("ii", $appoid, $userid);
        $del_stmt->execute();

        // Increase slot count back in schedule table
        $upd_stmt = $database->prepare("UPDATE schedule SET nop = nop + 1 WHERE docid = ? AND scheduledate = ?");
        $upd_stmt->bind_param("is", $docid, $appodate);
        $upd_stmt->execute();
    }

    header("Location: schedule.php");
    exit();
}

// Scheduled sessions query
$search = isset($_POST['search']) ? $_POST['search'] : '';
$sql = "SELECT s.scheduleid, s.title, s.scheduledate, s.scheduletime, s.nop, s.docid, d.docname
        FROM schedule s
        LEFT JOIN doctor d ON CAST(s.docid AS UNSIGNED) = d.docid
        WHERE (s.title LIKE ? OR d.docname LIKE ?) AND s.nop > 0
        ORDER BY s.scheduledate ASC";
$stmt = $database->prepare($sql);
$search_param = "%" . $search . "%";
$stmt->bind_param("ss", $search_param, $search_param);
$stmt->execute();
$result = $stmt->get_result();

// Fetch all existing active schedule bookings for this patient using doctor and date (Database ma scheduleid vagar)
$user_schedule_bookings = array();
$ub_stmt = $database->prepare("SELECT docid, appodate FROM appointment WHERE pid = ? AND (status != 'Cancelled' OR status IS NULL)");
$ub_stmt->bind_param("i", $userid);
$ub_stmt->execute();
$ub_res = $ub_stmt->get_result();
while ($ub_row = $ub_res->fetch_assoc()) {
    $booking_key = $ub_row['docid'] . '_' . $ub_row['appodate'];
    $user_schedule_bookings[$booking_key] = true;
}

// Fetching booked appointments safely grouped by appointment ID to prevent duplicate rows
$booked_sql = "SELECT a.appoid, a.apponum, a.appodate, a.status, d.docname, s.title 
               FROM appointment a
               LEFT JOIN schedule s ON a.docid = s.docid AND a.appodate = s.scheduledate
               LEFT JOIN doctor d ON CAST(a.docid AS UNSIGNED) = d.docid
               WHERE a.pid = ?
               GROUP BY a.appoid
               ORDER BY a.appodate DESC";
$booked_stmt = $database->prepare($booked_sql);
$booked_stmt->bind_param("i", $userid);
$booked_stmt->execute();
$booked_result = $booked_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Sessions - EliteCare</title>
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

        /* HEADER STYLES */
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
            padding: 36px 44px;
            width: 100%;
            box-sizing: border-box;
            flex: 1;
            max-width: 1400px;
            margin: 0 auto;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 28px;
            max-width: 560px;
            background: #ffffff;
            border-radius: 999px;
            padding: 5px 6px 5px 18px;
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .search-box input {
            padding: 8px 6px;
            flex: 1;
            border: none;
            outline: none;
            font-size: 14.5px;
            color: #334155;
            background: transparent;
            min-width: 0;
        }

        .search-box button {
            padding: 10px 24px;
            background: #2563eb !important;
            color: white !important;
            border: none !important;
            border-radius: 999px !important;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.25);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            white-space: nowrap;
        }

        .search-box button:hover {
            background: #1d4ed8 !important;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.35);
            transform: translateY(-1px);
        }

        .session-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .session-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .session-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .session-date-strip {
            background: #1e293b;
            color: #fff;
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .session-date-strip .date {
            font-weight: 700;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .session-date-strip .time {
            font-size: 13px;
            color: #cbd5e1;
        }

        .session-body {
            padding: 20px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .session-title {
            font-weight: 700;
            color: #1e293b;
            font-size: 16.5px;
            margin-bottom: 12px;
        }

        .session-meta {
            display: flex;
            flex-direction: column;
            gap: 8px;
            font-size: 14px;
            color: #64748b;
            margin-bottom: 16px;
        }

        .session-meta span {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .session-meta i {
            color: #2563eb;
            width: 14px;
            text-align: center;
        }

        .slots-badge {
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            color: #065f46;
            background: #ecfdf5;
            padding: 6px 12px;
            border-radius: 999px;
            border: 1px solid #a7f3d0;
            width: fit-content;
            margin-bottom: 20px;
        }

        .btn-book {
            margin-top: auto;
            background: #2563eb;
            color: white;
            text-align: center;
            padding: 12px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            display: block;
            transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.25);
        }

        .btn-book:hover {
            background: #1d4ed8;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.35);
            transform: translateY(-1px);
        }

        .btn-already-booked {
            margin-top: auto;
            background: #ecfdf5 !important;
            color: #047857 !important;
            border: 1px solid #a7f3d0 !important;
            text-align: center;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 13.5px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            cursor: not-allowed;
            opacity: 0.95;
            width: 100%;
            box-sizing: border-box;
            box-shadow: none !important;
        }

        .alert-warning-banner, .alert-success-banner, .alert-danger-banner {
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-weight: 600;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-warning-banner { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
        .alert-success-banner { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
        .alert-danger-banner { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }

        .no-results {
            text-align: center;
            width: 100%;
            color: #64748b;
            padding: 30px 0;
            font-size: 15px;
            grid-column: 1 / -1;
        }

        .section-title-heading {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .table-container {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
            overflow-x: auto;
            margin-bottom: 40px;
        }

        .booked-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 14px;
        }

        .booked-table th {
            background: #01091d;
            color: #ffffff;
            padding: 15px 20px;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            border-bottom: 1px solid #e2e8f0;
        }

        .booked-table td {
            padding: 15px 20px;
            color: #334155;
            font-size: 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        .booked-table tr:last-child td { border-bottom: none; }
        .booked-table tbody tr:hover td { background: #f8fafc; }

        .status-badge {
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-confirmed { background: #ecfdf5; color: #065f46; }

        .btn-cancel {
            background: #ef4444;
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
            transition: background 0.2s;
        }
        .btn-cancel:hover { background: #dc2626; }

        @media (max-width: 768px) {
            .page-header { flex-direction: row; align-items: center; gap: 12px; }
            body .dashboard-container .page-header .header-left h1.page-title { font-size: 16px !important; }
            .date-badge { display: none !important; }
            .search-box { padding: 4px 6px 4px 14px; }
            .search-box button { padding: 8px 16px; font-size: 13px; }
            .table-container { background: transparent !important; border: none !important; box-shadow: none !important; }
            .booked-table thead { display: none !important; }
            .booked-table, .booked-table tbody, .booked-table tr, .booked-table td { display: block !important; width: 100% !important; box-sizing: border-box !important; }
            .booked-table tr { margin-bottom: 16px !important; border: 1px solid #e2e8f0 !important; border-radius: 16px !important; background: #ffffff !important; padding: 16px !important; box-shadow: 0 4px 15px -2px rgba(0, 0, 0, 0.05) !important; }
            .booked-table td { text-align: right !important; padding: 10px 0 !important; border-bottom: 1px solid #f1f5f9 !important; display: flex !important; justify-content: space-between !important; align-items: center !important; font-size: 14px !important; }
            .booked-table td:last-child { border-bottom: none !important; padding-bottom: 0 !important; margin-top: 8px !important; }
            .booked-table td::before { content: attr(data-label); font-weight: 700; font-size: 12px; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; }
            .booked-table td[data-label="Action"] { justify-content: flex-end !important; }
            .btn-cancel { width: 100%; text-align: center; padding: 10px; font-size: 13px; border-radius: 8px; }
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
                    <h1 class="page-title"><i class="fas fa-calendar-days"></i> Scheduled Sessions</h1>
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
                <?php if (isset($_GET['booking']) && $_GET['booking'] == 'already_booked'): ?>
                    <div class="alert-warning-banner">
                        <i class="fas fa-exclamation-triangle"></i> You have already booked this session! Multiple bookings for the same session are not allowed.
                    </div>
                <?php elseif (isset($_GET['booking']) && $_GET['booking'] == 'success'): ?>
                    <div class="alert-success-banner">
                        <i class="fas fa-check-circle"></i> Session booked successfully!
                    </div>
                <?php elseif (isset($_GET['booking']) && $_GET['booking'] == 'full'): ?>
                    <div class="alert-danger-banner">
                        <i class="fas fa-times-circle"></i> Sorry, this session has no available slots left.
                    </div>
                <?php endif; ?>

                <form method="POST" class="search-box">
                    <input type="text" name="search" placeholder="Search by session title or doctor..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit"><i class="fas fa-search"></i> Search</button>
                </form>

                <div class="session-grid">
                    <?php
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $scheduleid = $row["scheduleid"];
                            $title = $row["title"];
                            $docname = $row["docname"];
                            $docid_val = $row["docid"] ?? '';
                            $scheduledate = $row["scheduledate"];
                            $scheduletime = $row["scheduletime"];
                            $nop = $row["nop"];

                            // Check booking status using docid and scheduledate instead of scheduleid
                            $booking_key = $docid_val . '_' . $scheduledate;
                            $already_booked = isset($user_schedule_bookings[$booking_key]);
                    ?>
                            <div class="session-card">
                                <div class="session-date-strip">
                                    <span class="date"><i class="far fa-calendar"></i> <?php echo htmlspecialchars($scheduledate); ?></span>
                                    <span class="time"><i class="far fa-clock"></i> <?php echo htmlspecialchars($scheduletime); ?></span>
                                </div>
                                <div class="session-body">
                                    <div class="session-title"><?php echo htmlspecialchars($title); ?></div>
                                    <div class="session-meta">
                                        <span><i class="fas fa-user-md"></i> Dr. <?php echo htmlspecialchars($docname); ?></span>
                                    </div>
                                    <div class="slots-badge"><i class="fas fa-chair"></i> Available Slots: <?php echo htmlspecialchars($nop); ?></div>
                                    <?php if ($already_booked): ?>
                                        <button type="button" class="btn-already-booked" disabled><i class="fas fa-check-circle"></i> Already Booked</button>
                                    <?php else: ?>
                                        <a href="book-session.php?id=<?php echo $scheduleid; ?>" class="btn-book">Book Session</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                    <?php
                        }
                    } else {
                        echo '<div class="no-results"><i class="fas fa-info-circle"></i> No scheduled sessions found or all slots are fully booked.</div>';
                    }
                    ?>
                </div>

                <div class="section-title-heading">
                    <i class="fas fa-list-alt" style="color: #2563eb;"></i> My Booked Sessions
                </div>
                <div class="table-container">
                    <div class="table-responsive">
                        <table class="booked-table sub-table">
                            <thead>
                                <tr>
                                    <th>Session Title</th>
                                    <th>Doctor Name</th>
                                    <th>Booking Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($booked_result->num_rows > 0) {
                                    while ($book = $booked_result->fetch_assoc()) {
                                        $statusClass = (strtolower($book['status']) == 'confirmed') ? 'status-confirmed' : 'status-pending';
                                        $sessionTitle = !empty($book['title']) ? $book['title'] : 'General Consultation';
                                ?>
                                        <tr>
                                            <td data-label="Session Title" style="font-weight: 600; color: #1e293b;"><?php echo htmlspecialchars($sessionTitle); ?></td>
                                            <td data-label="Doctor Name">Dr. <?php echo htmlspecialchars($book['docname']); ?></td>
                                            <td data-label="Booking Date"><?php echo htmlspecialchars($book['appodate']); ?></td>
                                            <td data-label="Status"><span class="status-badge <?php echo $statusClass; ?>"><?php echo htmlspecialchars($book['status']); ?></span></td>
                                            <td data-label="Action">
                                                <a href="schedule.php?action=cancel&appoid=<?php echo $book['appoid']; ?>" class="btn-cancel" onclick="return confirm('Are you sure you want to cancel this booking?');">Cancel</a>
                                            </td>
                                        </tr>
                                <?php
                                    }
                                } else {
                                    echo '<tr><td colspan="5" style="text-align: center; color: #64748b; padding: 25px;">You have not booked any sessions yet.</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>