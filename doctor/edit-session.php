<?php
session_start();
include("../connection.php");
if (!isset($_SESSION['user']) || $_SESSION['usertype'] != 'd') {
    header("Location: ../login.php");
    exit();
}

$useremail = $_SESSION['user'];
$userfetch = $database->query("SELECT * FROM doctor WHERE docemail='$useremail'")->fetch_assoc();
$username = $userfetch['docname'];

$sid = $_GET['id'];
$fetch_stmt = $database->prepare("SELECT * FROM schedule WHERE scheduleid=?");
$fetch_stmt->bind_param("i", $sid);
$fetch_stmt->execute();
$row = $fetch_stmt->get_result()->fetch_assoc();

if (isset($_POST['update'])) {
    $title = trim($_POST['title']);
    $date = $_POST['date'];
    $time = $_POST['time'];
    $nop = $_POST['nop'];

    $update_stmt = $database->prepare("UPDATE schedule SET title=?, scheduledate=?, scheduletime=?, nop=? WHERE scheduleid=?");
    $update_stmt->bind_param("sssii", $title, $date, $time, $nop, $sid);
    $update_stmt->execute();

    header("Location: scheduled.php");
    exit();
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Session - EliteCare</title>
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
            padding: 30px 44px;
            width: 100%;
            box-sizing: border-box;
        }

        .form-wrapper {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            margin-top: 20px;
        }

        .form-container {
            background: #ffffff;
            padding: 32px;
            width: 450px;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
        }

        .form-container h2 {
            color: #1e293b;
            font-size: 19px;
            margin-top: 0;
            margin-bottom: 16px;
            text-align: left;
        }

        .form-group {
            margin-bottom: 16px;
            text-align: left;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14.5px;
            color: #1e293b;
            background: #ffffff;
        }

        input:focus {
            outline: none;
            border-color: #2563eb;
        }

        button {
            background: #2563eb;
            color: white;
            padding: 13px;
            border: none;
            width: 100%;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 700;
            font-size: 15px;
            margin-top: 8px;
        }

        button:hover {
            background: #1d4ed8;
        }

        .form-container a {
            color: #2563eb;
            font-weight: 600;
            font-size: 13.5px;
            text-decoration: none;
        }

        .form-container a:hover {
            text-decoration: underline;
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
                <a href="scheduled.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>
                <h3 style="margin: 0; font-size: 18px; font-weight: 700;">Edit Session</h3>
                <div class="top-bar-right">
                    <div class="date-badge"><i class="fa fa-calendar-alt"></i> <?php echo date('d F Y'); ?></div>
                    <a href="profile.php" class="icon-btn" title="My Profile"><i class="fas fa-user"></i></a>
                    <a href="../logout.php" class="icon-btn logout" title="Logout"><i class="fas fa-sign-out-alt"></i></a>
                </div>
            </div>
            <div class="content-body">
                <div class="form-wrapper">
                    <div class="form-container">
                        <h2>Edit Session Details</h2>
                        <form method="POST">
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" name="title" value="<?php echo htmlspecialchars($row['title']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Date</label>
                                <input type="date" name="date" value="<?php echo htmlspecialchars($row['scheduledate']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Time</label>
                                <input type="time" name="time" value="<?php echo htmlspecialchars($row['scheduletime']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Max Patients</label>
                                <input type="number" name="nop" value="<?php echo htmlspecialchars($row['nop']); ?>" required>
                            </div>
                            <button type="submit" name="update">Update Session</button>
                        </form>
                        <div style="text-align:center; margin-top:15px;">
                            <a href="scheduled.php">Cancel / Back to Sessions</a>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>

</html>