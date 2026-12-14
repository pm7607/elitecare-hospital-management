<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("../connection.php");
date_default_timezone_set('Asia/Kolkata');
$today = date('Y-m-d');

if (!isset($_SESSION['user']) || ($_SESSION['usertype'] != 'd' && $_SESSION['usertype'] != 'p')) { 
    header("Location: ../login.php"); 
    exit(); 
}

$useremail = $_SESSION['user'];
$usertype = $_SESSION['usertype'];

$pname = ""; $paddress = ""; $pdob = ""; $pnic = ""; $pemail = ""; $docid = "";

if ($usertype == 'p') {
    $stmt_pat = $database->prepare("SELECT pid, pname, pemail, paddress, pdob, pnic FROM patient WHERE pemail = ?");
    $stmt_pat->bind_param("s", $useremail);
    $stmt_pat->execute();
    $res_pat = $stmt_pat->get_result();
    if($res_pat->num_rows > 0) {
        $row_p = $res_pat->fetch_assoc();
        $pid = $row_p['pid'];
        $pname = $row_p['pname'];
        $pemail = $row_p['pemail'];
        $paddress = $row_p['paddress'];
        $pdob = $row_p['pdob'];
        $pnic = $row_p['pnic'];
    }
}

if(isset($_POST['book'])) {
    $symptom = $_POST['symptom'] ?? '';
    $appodate = $_POST['appodate'] ?? '';
    $docid = $_POST['docid'] ?? null; 
    
    // Restrict past dates
    if ($appodate < $today) {
        echo "<script>alert('Past dates are not allowed for booking!'); window.history.back();</script>";
        exit();
    }

    // Prevent duplicate booking for same doctor on same date
    $check_dup = $database->prepare("SELECT appoid FROM appointment WHERE pid = ? AND docid = ? AND appodate = ? AND status != 'Cancelled'");
    $check_dup->bind_param("iis", $pid, $docid, $appodate);
    $check_dup->execute();
    $res_dup = $check_dup->get_result();
    
    if($res_dup->num_rows > 0) {
        echo "<script>alert('You already have an appointment booked with this doctor on the same date!'); window.history.back();</script>";
        exit();
    }
    
    $apponum = rand(1, 999);
    
    $sql = "INSERT INTO appointment (pid, apponum, symptom, appodate, docid, status) VALUES (?, ?, ?, ?, ?, 'Pending')";
    $stmt_app = $database->prepare($sql);
    $stmt_app->bind_param("iissi", $pid, $apponum, $symptom, $appodate, $docid);
    
    if($stmt_app->execute()) {
        header("Location: appointment.php");
        exit(); 
    } else {
        echo "Database Error: " . $database->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - EliteCare</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        html, body { 
            margin: 0; padding: 0; font-family: var(--font, 'Inter', sans-serif); 
            background: var(--bg-page, #f8fafc); color: var(--text-body, #334155); height: 100%;
        }
        .dashboard-container { display: flex; min-height: 100vh; position: relative; }
        .main-content { flex: 1; width: 100%; display: flex; flex-direction: column; min-width: 0; }
        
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

        /* Highly Specific Selector to defeat global overrides for title */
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
        .icon-btn:hover {
            background: rgba(255, 255, 255, 0.25) !important;
        }

        .content-body { padding: 36px 44px; }
        .form-wrapper { display: flex; justify-content: center; }
        .form-container { background: #ffffff; padding: 34px; border-radius: 12px; width: 100%; max-width: 520px; box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05); border: 1px solid #e2e8f0; }
        .form-container h2 { color: #1e293b; font-size: 19px; margin-top: 0; margin-bottom: 18px; text-align: center; }
        .form-container label { display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin: 14px 0 4px; text-transform: uppercase; }
        input, textarea, select { width: 100%; padding: 12px 14px; margin: 6px 0; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; font-family: inherit; font-size: 14.5px; background: #f8fafc; color: #334155; }
        .btn-confirm { background: #0d9488; color: white; padding: 14px; border: none; width: 100%; border-radius: 8px; cursor: pointer; font-size: 15px; font-weight: 700; margin-top: 14px; transition: all 0.2s ease; box-shadow: 0 2px 6px rgba(13, 148, 136, 0.25); }
        .btn-confirm:hover { background: #0f766e; box-shadow: 0 4px 10px rgba(13, 148, 136, 0.35); }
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
                    <h1 class="page-title"><i class="fas fa-calendar-plus"></i> Book Appointment</h1>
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
                <div class="form-wrapper">
                    <div class="form-container">
                        <h2>Appointment Details</h2>
                        <form method="POST">
                            <label>Email Address:</label>
                            <input type="email" name="pemail" value="<?php echo htmlspecialchars($pemail ?? ''); ?>" readonly>

                            <label>Patient Full Name:</label>
                            <input type="text" name="pname" value="<?php echo htmlspecialchars($pname ?? ''); ?>" readonly>

                            <label>Select Doctor:</label>
                            <select name="docid" required>
                                <option value="" disabled selected>-- Choose Doctor --</option>
                                <?php
                                $doc_result = $database->query("SELECT docid, docname FROM doctor");
                                while($doc_row = $doc_result->fetch_assoc()) {
                                    $pre_doc = $_GET['docid'] ?? '';
                                    $selected = ($pre_doc == $doc_row['docid']) ? "selected" : "";
                                    echo "<option value='" . $doc_row['docid'] . "' " . $selected . ">Dr. " . htmlspecialchars($doc_row['docname']) . "</option>";
                                }
                                ?>
                            </select>

                            <label>Symptoms / Problem:</label>
                            <textarea name="symptom" placeholder="Symptoms/Problem" rows="3" required></textarea>

                            <label>Appointment Date:</label>
                            <input type="date" name="appodate" min="<?php echo $today; ?>" required>

                            <button type="submit" name="book" class="btn-confirm">Confirm Appointment</button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="show-password.js"></script>
</body>
</html>