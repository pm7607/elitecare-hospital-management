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
$username = $userfetch['docname'];

if (isset($_POST['save_record'])) {
    $pid = $_POST['pid'];
    $meds = trim($_POST['medication']);
    $diag = trim($_POST['diagnosis']);
    $date = date('Y-m-d');

    if (!empty($pid) && !empty($meds) && !empty($diag)) {
        $insert_stmt = $database->prepare("INSERT INTO prescription (pid, docid, medication_details, diagnosis, visit_date) VALUES (?, ?, ?, ?, ?)");
        $insert_stmt->bind_param("iisss", $pid, $docid, $meds, $diag, $date);

        if ($insert_stmt->execute()) {
            $success_message = "Record added successfully!";
        } else {
            $error_message = "Database error: Unable to save record.";
        }
    } else {
        $error_message = "Please fill in all required fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Add Visit Record - EliteCare</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: var(--font, sans-serif);
            background: var(--bg-page, #f8fafc);
            color: var(--text-body, #334155);
            -webkit-font-smoothing: antialiased;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            background: var(--bg-page, #f8fafc);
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
            box-sizing: border-box;
            border-radius: 0 !important;
        }

        .top-bar a, .top-bar i, .top-bar span, .top-bar h3 {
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
            padding: 10px 12px;
            border-radius: 50%;
            text-decoration: none;
            transition: background 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .icon-btn:hover {
            background: rgba(255, 255, 255, 0.2);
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
            max-width: 100%;
            width: 100%;
            box-sizing: border-box;
            margin: 0;
        }

        .container {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .container-body {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 18px;
            text-align: left;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        select,
        textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14.5px;
            color: #1e293b;
            background: #ffffff;
            outline: none;
            box-sizing: border-box;
        }

        textarea {
            resize: vertical;
        }

        .btn-submit {
            background: #2563eb;
            color: white;
            padding: 12px 22px;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.25);
        }

        .btn-submit:hover {
            background: #1d4ed8;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.35);
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .content-body {
                padding: 16px 12px !important;
            }
            .container-body {
                padding: 18px 14px !important;
            }
            .btn-submit {
                width: 100% !important;
                justify-content: center !important;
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
            <div class="top-bar">
                <a href="javascript:history.back()" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>
                <h3 style="margin: 0; font-size: 18px; font-weight: 700;">Add Visit Record</h3>
                <div class="top-bar-right">
                    <div class="date-badge"><i class="far fa-calendar-alt"></i> <?php echo date('d F Y'); ?></div>
                    <a href="profile.php" class="icon-btn" title="My Profile"><i class="fas fa-user"></i></a>
                    <a href="../logout.php" class="icon-btn logout" title="Logout"><i class="fas fa-sign-out-alt"></i></a>
                </div>
            </div>
            <div class="content-body">
                <div class="container">
                    <div class="container-body">
                        <?php if (isset($success_message)) {
                            echo "<div class='alert-success'>{$success_message}</div>";
                        } ?>
                        <?php if (isset($error_message)) {
                            echo "<div class='alert-error'>{$error_message}</div>";
                        } ?>
                        <form method="POST">
                            <h3 style="margin-bottom: 20px; color: #1e293b; font-size: 18px; font-weight: 700;">
                                <i class="fas fa-notes-medical" style="color: #2563eb; margin-right: 6px;"></i> New Visit Details
                            </h3>
                            <div class="form-group">
                                <label>Select Patient</label>
                                <select name="pid" required>
                                    <option value="">-- Choose Patient --</option>
                                    <?php
                                    $patient_query = "
                                        SELECT DISTINCT patient.pid, patient.pname 
                                        FROM patient 
                                        INNER JOIN appointment ON patient.pid = appointment.pid 
                                        WHERE appointment.docid = ? 
                                        ORDER BY patient.pname ASC
                                    ";
                                    $stmt_pat = $database->prepare($patient_query);
                                    $stmt_pat->bind_param("i", $docid);
                                    $stmt_pat->execute();
                                    $patients = $stmt_pat->get_result();

                                    while ($pat = $patients->fetch_assoc()) {
                                        $selected = (isset($_GET['id']) && $_GET['id'] == $pat['pid']) ? 'selected' : '';
                                        echo "<option value='{$pat['pid']}' {$selected}>{$pat['pname']} (ID: {$pat['pid']})</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Diagnosis</label>
                                <textarea name="diagnosis" placeholder="Enter patient diagnosis here..." required rows="3"></textarea>
                            </div>
                            <div class="form-group">
                                <label>Medication Details</label>
                                <textarea name="medication" placeholder="Enter prescribed medications and instructions..." required rows="3"></textarea>
                            </div>
                            <button type="submit" name="save_record" class="btn-submit">
                                <i class="fas fa-check"></i> Save Visit Record
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>

</html>