<?php
session_start();
include("../connection.php");

if (!isset($_SESSION['user']) || $_SESSION['usertype'] != 'd') {
    header("Location: ../login.php");
    exit();
}

$useremail = $_SESSION['user'];
$userfetch = $database->query("SELECT * FROM doctor WHERE docemail='$useremail'")->fetch_assoc();
$docid = $userfetch['docid'];

if (isset($_POST['book'])) {
    $pname = trim($_POST['pname']);
    $pemail = trim($_POST['pemail']);
    $paddress = trim($_POST['paddress']);
    $pdob = $_POST['pdob'];
    $pnic = trim($_POST['pnic']);
    $symptom = trim($_POST['symptom']);
    $appodate = $_POST['appodate'];
    $status = 'Confirmed';

    $patient_stmt = $database->prepare("INSERT INTO patient (pname, pemail, paddress, pdob, pnic) VALUES (?, ?, ?, ?, ?)");
    $patient_stmt->bind_param("sssss", $pname, $pemail, $paddress, $pdob, $pnic);

    if ($patient_stmt->execute()) {
        $pid = $database->insert_id;

        $appo_stmt = $database->prepare("INSERT INTO appointment (pid, symptom, pname, appodate, docid, status) VALUES (?, ?, ?, ?, ?, ?)");
        $appo_stmt->bind_param("isssis", $pid, $symptom, $pname, $appodate, $docid, $status);

        if ($appo_stmt->execute()) {
            header("Location: appointments.php");
            exit();
        } else {
            $error_message = "Database error: Unable to book appointment.";
        }
    } else {
        $error_message = "Database error: Unable to save patient details.";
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
        body {
            margin: 0;
            font-family: var(--font, sans-serif);
            background: #f8fafc;
            color: #334155;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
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
            box-sizing: border-box;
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

        .back-btn {
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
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
            padding: 36px 44px;
            max-width: 800px;
            width: 100%;
            box-sizing: border-box;
            margin: 0 auto;
        }

        .form-wrapper {
            display: flex;
            justify-content: center;
        }

        .form-container {
            background: #ffffff;
            padding: 34px;
            border-radius: 16px;
            width: 100%;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
        }

        .form-container h2 {
            color: #1e293b;
            font-size: 19px;
            margin-top: 0;
            margin-bottom: 18px;
            text-align: center;
        }

        .form-container label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #64748b;
            margin: 14px 0 4px;
            text-transform: uppercase;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px 14px;
            margin: 6px 0;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14.5px;
            color: #1e293b;
            background: #ffffff;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #2563eb;
        }

        textarea {
            resize: vertical;
        }

        .btn-confirm {
            background: #2563eb;
            color: white;
            padding: 14px;
            border: none;
            width: 100%;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 700;
            margin-top: 14px;
        }

        .btn-confirm:hover {
            background: #1d4ed8;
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
            <div class="top-bar">
                <a href="javascript:history.back()" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>
                <h3 style="margin: 0; font-size: 18px; font-weight: 700;">Book Appointment</h3>
                <div class="top-bar-right">
                    <div class="date-badge"><i class="fa fa-calendar-alt"></i> <?php echo date('d F Y'); ?></div>
                    <a href="profile.php" class="icon-btn" title="My Profile"><i class="fas fa-user"></i></a>
                    <a href="../logout.php" class="icon-btn logout" title="Logout"><i class="fas fa-sign-out-alt"></i></a>
                </div>
            </div>
            <div class="content-body">
                <div class="form-wrapper">
                    <div class="form-container">
                        <h2>Book Appointment</h2>
                        <?php if (isset($error_message)): ?>
                            <div style="background:#fee2e2;color:#991b1b;padding:12px 16px;border-radius:8px;margin-bottom:16px;font-size:14px;font-weight:600;"><?php echo htmlspecialchars($error_message); ?></div>
                        <?php endif; ?>
                        <form method="POST">
                            <input type="text" name="pname" placeholder="Patient Full Name" required>
                            <input type="email" name="pemail" placeholder="Email Address" required>
                            <input type="text" name="paddress" placeholder="Address" required>
                            <label>Date of Birth:</label>
                            <input type="date" name="pdob" required>
                            <input type="text" name="pnic" placeholder="NIC Number" required>
                            <textarea name="symptom" placeholder="Symptoms/Problem" rows="3" required></textarea>
                            <label>Appointment Date:</label>
                            <input type="date" name="appodate" required>
                            <button type="submit" name="book" class="btn-confirm">Confirm Appointment</button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>

</html>