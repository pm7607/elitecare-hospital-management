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

// 1. Fetch patient details safely once
$user_stmt = $database->prepare("SELECT pid, pname FROM patient WHERE pemail=?");
$user_stmt->bind_param("s", $useremail);
$user_stmt->execute();
$userfetch = $user_stmt->get_result()->fetch_assoc();
$userid = $userfetch["pid"];
$username = $userfetch["pname"];

// 2. Handle search input safely
$search = isset($_POST['search']) ? trim($_POST['search']) : (isset($_GET['search']) ? trim($_GET['search']) : '');
$search_param = "%" . $search . "%";

// 3. Prepare doctor search query
$sql = "SELECT d.docid, d.docname, d.docemail, s.sname 
        FROM doctor d 
        LEFT JOIN specialties s ON d.specialties = s.id 
        WHERE d.docname LIKE ? OR d.docemail LIKE ? OR s.sname LIKE ?
        ORDER BY d.docname ASC";

$stmt_doc = $database->prepare($sql);
$stmt_doc->bind_param("sss", $search_param, $search_param, $search_param);
$stmt_doc->execute();
$result = $stmt_doc->get_result();

function getDocInitials($name) {
    $clean = preg_replace('/^(Dr\.|Doctor)\s+/i', '', trim($name));
    $words = preg_split('/\s+/', $clean);
    $in = strtoupper(substr($words[0], 0, 1));
    if (isset($words[1]) && !empty($words[1])) {
        $in .= strtoupper(substr($words[1], 0, 1));
    }
    return $in ?: 'DR';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Doctors - EliteCare</title>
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
        
        .content-body { padding: 32px 44px; width: 100%; box-sizing: border-box; max-width: 1400px; margin: 0 auto; }

        /* Banner Intro Section */
        .search-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            border-radius: 20px;
            padding: 32px;
            margin-bottom: 32px;
            color: #ffffff;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.12);
            position: relative;
            overflow: hidden;
        }

        .search-hero::after {
            content: '';
            position: absolute;
            right: -40px;
            bottom: -40px;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(13, 148, 136, 0.25) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .hero-title {
            font-size: 22px;
            font-weight: 800;
            margin: 0 0 8px 0;
            display: flex;
            align-items: center;
            gap: 10px;
            letter-spacing: -0.3px;
        }

        .hero-title i { color: #0d9488; }

        .hero-subtitle {
            color: #94a3b8;
            font-size: 14px;
            margin: 0 0 24px 0;
            max-width: 600px;
            line-height: 1.5;
        }
        
        .search-box-wrap {
            max-width: 580px;
            width: 100%;
        }

        .search-box { 
            display: flex; 
            align-items: center; 
            gap: 6px; 
            background: #ffffff; 
            border-radius: 999px; 
            padding: 6px 6px 6px 20px; 
            border: 1px solid #e2e8f0; 
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08); 
            transition: all 0.2s ease;
        }
        .search-box:focus-within { 
            border-color: #0d9488; 
            box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.2); 
        }
        .search-box input { 
            padding: 8px 6px; 
            flex: 1; 
            border: none; 
            outline: none; 
            background: transparent; 
            font-size: 14.5px; 
            color: #0f172a; 
            min-width: 0; 
            font-weight: 500;
        }
        .search-box button { 
            padding: 10px 24px; 
            background: #0d9488 !important; 
            color: white !important; 
            border: none !important; 
            border-radius: 999px !important; 
            cursor: pointer; 
            font-weight: 700; 
            font-size: 14px; 
            transition: all 0.2s ease; 
            box-shadow: 0 4px 12px rgba(13, 148, 136, 0.3); 
            display: inline-flex; 
            align-items: center; 
            justify-content: center; 
            gap: 8px; 
            white-space: nowrap; 
        }
        .search-box button:hover { 
            background: #0f766e !important; 
            box-shadow: 0 6px 16px rgba(13, 148, 136, 0.4); 
            transform: translateY(-1px); 
        }

        /* Doctor Cards Grid */
        .doctor-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); 
            gap: 24px; 
        }
        
        .doctor-card { 
            background: #ffffff; 
            border-radius: 20px; 
            border: 1px solid #e2e8f0; 
            display: flex; 
            flex-direction: column; 
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03); 
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1); 
            position: relative;
            overflow: hidden;
        }

        .doctor-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #0d9488, #2dd4bf);
        }

        .doctor-card:hover { 
            transform: translateY(-4px); 
            box-shadow: 0 16px 32px -4px rgba(15, 23, 42, 0.08); 
            border-color: #cbd5e1; 
        }

        .card-header-main {
            padding: 24px 24px 16px 24px;
            display: flex;
            gap: 18px;
            align-items: flex-start;
        }
        
        .doc-avatar-wrap {
            position: relative;
            flex-shrink: 0;
        }

        .doc-avatar { 
            width: 68px; 
            height: 68px; 
            background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%); 
            border-radius: 50%; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 24px; 
            font-weight: 800;
            color: #ffffff; 
            box-shadow: 0 6px 16px rgba(13, 148, 136, 0.25); 
            border: 3px solid #f0fdf4;
            letter-spacing: 0.5px;
        }

        .status-dot {
            position: absolute;
            bottom: 2px;
            right: 2px;
            width: 14px;
            height: 14px;
            background: #22c55e;
            border: 2.5px solid #ffffff;
            border-radius: 50%;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .doc-details {
            flex: 1;
            min-width: 0;
        }
        
        .doc-name {
            font-weight: 800; 
            font-size: 18px; 
            margin: 0 0 6px 0; 
            color: #0f172a;
            line-height: 1.3;
            letter-spacing: -0.2px;
            word-break: break-word;
        }

        .specialty-pill {
            font-size: 12.5px; 
            color: #0d9488; 
            font-weight: 700; 
            background: #f0fdf4; 
            border: 1px solid #ccfbf1;
            padding: 4px 12px; 
            border-radius: 999px; 
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 10px;
        }

        .card-body-info {
            padding: 0 24px 20px 24px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .info-row {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13.5px;
            color: #64748b;
            font-weight: 500;
        }

        .info-row i {
            color: #94a3b8;
            width: 16px;
            text-align: center;
            font-size: 14px;
        }

        .info-row.email {
            color: #475569;
            word-break: break-all;
        }

        .info-row.hospital {
            color: #334155;
            font-weight: 600;
        }

        .info-row i.fa-hospital { color: #0d9488; }
        .info-row i.fa-circle-check { color: #22c55e; }

        .card-footer-action {
            margin-top: auto;
            padding: 16px 24px 22px 24px;
            background: #fafafa;
            border-top: 1px solid #f1f5f9;
        }

        .btn-book-doctor { 
            background: #0d9488 !important; 
            color: white !important; 
            border: none !important; 
            padding: 13px 20px !important; 
            border-radius: 12px !important; 
            cursor: pointer; 
            font-weight: 700 !important; 
            text-decoration: none; 
            display: flex !important; 
            align-items: center !important;
            justify-content: center !important;
            gap: 10px !important;
            font-size: 14.5px !important; 
            width: 100% !important;
            box-sizing: border-box;
            transition: all 0.2s ease !important; 
            box-shadow: 0 4px 12px rgba(13, 148, 136, 0.25) !important; 
        }

        .btn-book-doctor:hover { 
            background: #0f766e !important; 
            box-shadow: 0 6px 18px rgba(13, 148, 136, 0.35) !important; 
            transform: translateY(-1px) !important; 
        }

        /* Mobile Specific Overhauls */
        @media (max-width: 992px) {
            .content-body {
                padding: 20px 16px !important;
            }

            .search-hero {
                padding: 22px 18px !important;
                margin-bottom: 20px !important;
                border-radius: 16px !important;
            }

            .hero-title {
                font-size: 19px !important;
            }

            .hero-subtitle {
                font-size: 13px !important;
                margin-bottom: 18px !important;
            }

            .search-box {
                padding: 4px 4px 4px 16px !important;
            }

            .search-box button {
                padding: 9px 18px !important;
                font-size: 13.5px !important;
            }

            .doctor-grid {
                grid-template-columns: 1fr !important;
                gap: 16px !important;
            }

            .doctor-card {
                border-radius: 16px !important;
            }

            .card-header-main {
                padding: 18px 18px 12px 18px !important;
                gap: 14px !important;
            }

            .doc-avatar {
                width: 60px !important;
                height: 60px !important;
                font-size: 22px !important;
            }

            .doc-name {
                font-size: 17px !important;
            }

            .card-body-info {
                padding: 0 18px 16px 18px !important;
                gap: 6px !important;
            }

            .info-row {
                font-size: 13px !important;
            }

            .card-footer-action {
                padding: 14px 18px 18px 18px !important;
            }

            .btn-book-doctor {
                padding: 12px 18px !important;
                font-size: 14px !important;
            }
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
            <!-- Header with dark blue background and bold white title -->
            <div class="page-header" style="background-color: #01091d !important; background: #01091d !important;">
                <div class="header-left">
                    <h1 class="page-title"><i class="fas fa-user-doctor"></i> All Available Doctors</h1>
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
                <div class="search-hero">
                    <h2 class="hero-title"><i class="fas fa-stethoscope"></i> Find Expert Medical Specialists</h2>
                    <p class="hero-subtitle">Discover qualified doctors, view specialties, and book instant appointment consultations.</p>
                    <div class="search-box-wrap">
                        <form method="POST" class="search-box">
                            <input type="text" name="search" placeholder="Search doctor by name, email or specialty..." value="<?php echo htmlspecialchars($search); ?>">
                            <button type="submit"><i class="fas fa-search"></i> Search</button>
                        </form>
                    </div>
                </div>
                
                <div class="doctor-grid">
                    <?php
                    if($result && $result->num_rows > 0) {
                        while($row = $result->fetch_assoc()){
                            $spec = !empty($row['sname']) ? $row['sname'] : 'General Medicine';
                            $initials = getDocInitials($row['docname']);
                            echo '<div class="doctor-card">
                                <div class="card-header-main">
                                    <div class="doc-avatar-wrap">
                                        <div class="doc-avatar">'.htmlspecialchars($initials).'</div>
                                        <span class="status-dot" title="Available"></span>
                                    </div>
                                    <div class="doc-details">
                                        <h3 class="doc-name">Dr. '.htmlspecialchars($row['docname']).'</h3>
                                        <div class="specialty-pill"><i class="fas fa-user-md"></i> '.htmlspecialchars($spec).'</div>
                                    </div>
                                </div>
                                <div class="card-body-info">
                                    <div class="info-row hospital"><i class="fas fa-hospital"></i> EliteCare Medical Center</div>
                                    <div class="info-row email"><i class="far fa-envelope"></i> '.htmlspecialchars($row['docemail']).'</div>
                                    <div class="info-row"><i class="fas fa-circle-check"></i> Available for Consultations</div>
                                </div>
                                <div class="card-footer-action">
                                    <a href="book-appointment.php?docid='.$row['docid'].'" class="btn-book-doctor">
                                        <span>Book Appointment</span> <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>';
                        }
                    } else {
                        echo "<div style='grid-column: 1/-1; text-align: center; background: #fff; padding: 48px 24px; border-radius: 16px; border: 1px solid #e2e8f0;'>
                            <i class='fas fa-user-slash' style='font-size: 42px; color: #94a3b8; margin-bottom: 14px;'></i>
                            <h3 style='margin: 0 0 6px 0; color: #1e293b; font-size: 18px;'>No Doctors Found</h3>
                            <p style='margin: 0; color: #64748b; font-size: 14px;'>Try searching with a different doctor name or medical specialty.</p>
                        </div>";
                    }
                    ?>
                </div>
            </div>
        </main>
    </div>
    <script src="show-password.js"></script>
</body>
</html>