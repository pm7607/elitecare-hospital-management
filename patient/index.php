<?php
session_start();
include("../connection.php");

if (!isset($_SESSION['user']) || $_SESSION['usertype'] != 'p') {
    header("Location: ../login.php");
    exit();
}

$useremail = $_SESSION['user'];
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

$doccount = $database->query("SELECT * FROM doctor")->num_rows;

$appcount_stmt = $database->prepare("SELECT * FROM appointment WHERE pid = ?");
$appcount_stmt->bind_param("i", $pid);
$appcount_stmt->execute();
$appcount = $appcount_stmt->get_result()->num_rows;

$sql = "SELECT a.appoid as apponum, a.symptom as title, d.docname, a.appodate as scheduledate 
        FROM appointment a 
        INNER JOIN doctor d ON a.docid = d.docid 
        WHERE a.pid = ?";
$stmt = $database->prepare($sql);
$stmt->bind_param("i", $pid);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard - EliteCare</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../pimage/favicon.png">
    
    <style>
        :root {
            --primary: #0d9488;
            --bg-page: #f8fafc;
            --card-bg: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
        }

        * { 
            box-sizing: border-box; 
            margin: 0; 
            padding: 0; 
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; 
        }

        body { 
            background: var(--bg-page); 
            color: var(--text-main);
            min-height: 100vh;
        }

        .dashboard-container { 
            display: flex; 
            min-height: 100vh; 
        }

        .main { 
            flex: 1; 
            width: 100%; 
            display: flex; 
            flex-direction: column; 
            min-width: 0;
        }

        /* --- STRICT OVERRIDE FOR DARK BLUE HEADER --- */
        html body .dashboard-container .main .page-header { 
            position: sticky !important; 
            top: 0 !important; 
            z-index: 100 !important; 
            background-color: #01091d !important; 
            background: #01091d !important; 
            background-image: none !important;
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

        .btn-back {
            background: rgba(255, 255, 255, 0.15) !important;
            color: #ffffff !important;
            border: 1px solid rgba(255, 255, 255, 0.25) !important;
            padding: 6px 14px !important;
            border-radius: 6px !important;
            text-decoration: none !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            transition: background 0.2s !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
        }
        .btn-back:hover { background: rgba(255, 255, 255, 0.25) !important; }

        html body .dashboard-container .main .page-header .header-left h2.page-title {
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
            color: #ffffff !important; 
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

        /* Content Body & Cards Styling */
        .content-body { 
            padding: 20px; 
            display: flex; 
            flex-direction: column; 
            gap: 20px;
            max-width: 1400px;
            width: 100%;
            margin: 0 auto;
        }

        .banner {
            position: relative;
            background-color: #ffffff;
            padding: 24px;
            border-radius: 14px;
            border: 1px solid var(--border-color);
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .banner-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('https://www.shutterstock.com/image-vector/patient-sits-on-chair-while-260nw-2702169507.jpg');
            background-size: cover;
            background-position: center;
            opacity: 0.25;
            z-index: 1;
        }

        .banner-content {
            position: relative;
            z-index: 2;
        }

        .banner h2 { font-size: 13px; font-weight: 600; margin: 0; color: #64748b; }
        .banner h1 { font-size: 22px; font-weight: 800; margin: 4px 0 16px; color: #0f172a; }

        .banner-actions { 
            display: flex; 
            gap: 10px; 
            align-items: center;
            flex-wrap: wrap;
        }

        .search-container { 
            display: flex; 
            flex: 1; 
            min-width: 240px;
            background: #ffffff; 
            border: 1px solid var(--border-color);
            border-radius: 999px; 
            padding: 4px 6px; 
            box-shadow: 0 2px 6px rgba(0,0,0,0.04);
        }
        .search-container input { 
            padding: 8px 12px; 
            border-radius: 999px; 
            border: none; 
            width: 100%; 
            outline: none; 
            font-size: 13px; 
            color: #334155; 
        }
        .search-container button { 
            padding: 0 16px; 
            background: var(--primary); 
            color: white; 
            border: none; 
            border-radius: 999px; 
            cursor: pointer; 
            font-size: 13px; 
        }

        .btn-book { 
            display: inline-flex; 
            align-items: center; 
            gap: 6px; 
            background: #0f172a; 
            color: #fff; 
            padding: 9px 18px; 
            border-radius: 999px; 
            text-decoration: none; 
            font-weight: 600; 
            font-size: 13px; 
            white-space: nowrap; 
        }

        .stats-container { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); 
            gap: 16px; 
        }
        .card { 
            background: var(--card-bg); 
            padding: 18px; 
            border-radius: 14px; 
            border: 1px solid var(--border-color); 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            box-shadow: 0 1px 3px rgba(0,0,0,0.03); 
        }
        .card h3 { font-size: 24px; font-weight: 800; color: var(--text-main); margin: 0; }
        .card p { color: var(--text-muted); font-weight: 700; font-size: 11px; margin-top: 2px; letter-spacing: 0.5px; }
        .card .card-icon { 
            width: 44px; 
            height: 44px; 
            border-radius: 12px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 16px; 
            color: #fff; 
        }

        .appointments-section { 
            display: flex; 
            flex-direction: column; 
            gap: 12px;
        }
        .section-title { 
            font-size: 15px; 
            font-weight: 700; 
            color: var(--text-main); 
            display: flex; 
            align-items: center; 
            gap: 8px; 
        }
        .section-title i { color: #2563eb; }

        .appointment-cards-list { 
            display: flex; 
            flex-direction: column; 
            gap: 10px; 
        }

        .appointment-card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 16px;
            border: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
            gap: 12px;
        }

        .app-info h4 { margin: 0 0 4px 0; font-size: 14px; color: var(--text-main); font-weight: 700; }
        .app-info p { margin: 0; font-size: 13px; color: var(--text-muted); display: flex; align-items: center; gap: 6px; }
        
        .app-meta { text-align: right; flex-shrink: 0; }
        .app-badge { 
            background: #eff6ff; 
            color: #2563eb; 
            padding: 5px 10px; 
            border-radius: 8px; 
            font-size: 12px; 
            font-weight: 700; 
            display: inline-block;
        }
        .app-id { font-size: 11px; color: #94a3b8; margin-top: 4px; }

        @media screen and (max-width: 768px) {
            html body .dashboard-container .main .page-header { padding: 12px 15px !important; }
            .header-right .date-badge { display: none !important; }
            .content-body { padding: 14px; gap: 14px; }
            .banner { padding: 18px; }
            .banner-actions { flex-direction: column; align-items: stretch; }
            .btn-book { justify-content: center; width: 100%; }
            .stats-container { grid-template-columns: 1fr; }
            .appointment-card { flex-direction: column; align-items: flex-start; }
            .app-meta { text-align: left; margin-top: 6px; width: 100%; display: flex; justify-content: space-between; align-items: center; }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <?php include('sidebar.php'); ?>
        
        <main class="main">
            <!-- Header with direct Inline Style to guarantee Dark Blue (#01091d) -->
            <div class="page-header" style="background-color: #01091d !important; background: #01091d !important; background-image: none !important;">
                <div class="header-left">
                    <a href="index.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back</a>
                    <h2 class="page-title">Overview</h2>
                </div>
                <div class="header-right">
                    <div class="date-badge"><i class="fas fa-calendar-day"></i> <?php echo date('d F Y'); ?></div>
                    <div class="header-icons">
                        <a href="profile.php" class="icon-btn" title="Profile"><i class="fas fa-user"></i></a>
                        <a href="../logout.php" class="icon-btn" title="Logout"><i class="fas fa-sign-out-alt"></i></a>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="content-body">
                <!-- Banner with Background Image -->
                <div class="banner">
                    <div class="banner-bg"></div>
                    <div class="banner-content">
                        <h2>Welcome back,</h2>
                        <h1><?php echo htmlspecialchars($username); ?></h1>

                        <div class="banner-actions">
                            <form action="doctors.php" method="POST" class="search-container">
                                <input type="text" name="search" placeholder="Search doctor...">
                                <button type="submit"><i class="fas fa-search"></i></button>
                            </form>
                            <a href="book-appointment.php" class="btn-book"><i class="fas fa-calendar-plus"></i> Book</a>
                        </div>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="stats-container">
                    <div class="card">
                        <div>
                            <h3><?php echo $doccount; ?></h3>
                            <p>DOCTORS</p>
                        </div>
                        <div class="card-icon" style="background: linear-gradient(135deg, #0d9488, #0f766e);">
                            <i class="fas fa-user-md"></i>
                        </div>
                    </div>
                    <div class="card">
                        <div>
                            <h3><?php echo $appcount; ?></h3>
                            <p>APPOINTMENTS</p>
                        </div>
                        <div class="card-icon" style="background: linear-gradient(135deg, #22c55e, #16a34a);">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Appointments List -->
                <div class="appointments-section">
                    <h3 class="section-title"><i class="fas fa-list-ul"></i> Upcoming Appointments</h3>
                    <div class="appointment-cards-list">
                        <?php
                        if($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()){
                                echo "
                                <div class='appointment-card'>
                                    <div class='app-info'>
                                        <h4>Dr. " . htmlspecialchars($row['docname']) . "</h4>
                                        <p><i class='fas fa-stethoscope' style='color:#0d9488;'></i> " . htmlspecialchars($row['title']) . "</p>
                                    </div>
                                    <div class='app-meta'>
                                        <div class='app-badge'><i class='fas fa-calendar-alt'></i> " . htmlspecialchars($row['scheduledate']) . "</div>
                                        <div class='app-id'>App ID: #" . htmlspecialchars($row['apponum']) . "</div>
                                    </div>
                                </div>";
                            }
                        } else {
                            echo "<div class='appointment-card' style='justify-content:center; color:#64748b; font-size:13px;'>No appointments found.</div>";
                        }
                        ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>