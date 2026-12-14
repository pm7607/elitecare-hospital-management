<?php
session_start();
include("../connection.php");

if (!isset($_SESSION["user"]) || $_SESSION["usertype"] != "d") {
    header("Location: ../login.php");
    exit();
}

$useremail = $_SESSION['user'];
$userfetch = $database->query("SELECT * FROM doctor WHERE docemail='$useremail'")->fetch_assoc();
$docid = $userfetch['docid'];
$username = $userfetch['docname'];

if (isset($_GET["action"]) && isset($_GET["id"])) {
    $id = (int)$_GET["id"];
    if ($_GET["action"] == "confirm") {
        $status = "Confirmed";
    } elseif ($_GET["action"] == "cancel") {
        $status = "Cancelled";
    } else {
        $status = "";
    }

    if ($status != "") {
        $update = $database->prepare("UPDATE appointment SET status=? WHERE appoid=? AND docid=?");
        $update->bind_param("sii", $status, $id, $docid);
        $update->execute();
    }
    header("Location: appointments.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Doctor Appointments - EliteCare</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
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

        .main {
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
            max-width: 100%;
            width: 100%;
            margin: 0;
            box-sizing: border-box;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            background: transparent;
            padding: 0;
        }

        .page-header h1 {
            font-size: 26px;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .table-container {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .table-responsive {
            width: 100%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th, td {
            padding: 15px 20px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
            vertical-align: middle;
        }

        th {
            background: #0f172a;
            color: #ffffff;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12.5px;
            letter-spacing: 0.5px;
        }

        td {
            color: #334155;
        }

        tbody tr:hover td {
            background: #f8fafc;
        }

        .status-pill {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 40px;
            font-size: 12px;
            font-weight: 700;
        }

        .status-Pending {
            background: #FEF3C7;
            color: #92400E;
        }

        .status-Confirmed {
            background: #DCFCE7;
            color: #166534;
        }

        .status-Cancelled {
            background: #FEE2E2;
            color: #B91C1C;
        }

        .btn-action-group {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
            cursor: pointer;
            border: none;
        }

        .btn-accept {
            background: #10b981;
            color: #ffffff !important;
            box-shadow: 0 2px 4px rgba(16, 185, 129, 0.2);
        }

        .btn-accept:hover {
            background: #059669;
            transform: translateY(-1px);
        }

        .btn-reject {
            background: #ef4444;
            color: #ffffff !important;
            box-shadow: 0 2px 4px rgba(239, 68, 68, 0.2);
        }

        .btn-reject:hover {
            background: #dc2626;
            transform: translateY(-1px);
        }

        .btn-record {
            background: #2563eb;
            color: #ffffff !important;
            box-shadow: 0 2px 4px rgba(37, 99, 235, 0.2);
        }

        .btn-record:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .btn-cancel {
            background: #fee2e2;
            color: #dc2626 !important;
        }

        .btn-cancel:hover {
            background: #ef4444;
            color: #ffffff !important;
        }

        .badge-status-done {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f1f5f9;
            color: #64748b;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 600;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #64748b;
            font-weight: 600;
        }

        /* Mobile Responsive Card Styling */
        @media (max-width: 768px) {
            .top-bar {
                padding: 12px 16px;
            }

            .top-bar h3 {
                font-size: 16px !important;
            }

            .date-badge {
                display: none;
            }

            .content-body {
                padding: 16px 12px;
            }

            .page-header h1 {
                font-size: 20px !important;
            }

            .table-container {
                background: transparent;
                border: none;
                box-shadow: none;
            }

            table, thead, tbody, th, td, tr {
                display: block;
            }

            thead {
                display: none;
            }

            tr {
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 12px;
                margin-bottom: 14px;
                padding: 12px 16px;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.04);
            }

            td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 10px 0;
                border-bottom: 1px solid #f1f5f9;
                text-align: right;
            }

            td:last-child {
                border-bottom: none;
                padding-bottom: 0;
                margin-top: 6px;
            }

            td::before {
                content: attr(data-label);
                font-weight: 700;
                color: #64748b;
                font-size: 13px;
                text-transform: uppercase;
                text-align: left;
                padding-right: 10px;
            }

            .btn-action-group {
                justify-content: flex-end;
                width: 100%;
            }

            .btn-btn {
                padding: 8px 12px;
                font-size: 12.5px;
            }
        }
    </style>
    <link rel="icon" type="image/png" href="../pimage/favicon.png">
    <link rel="shortcut icon" href="../favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="../pimage/favicon.png">
</head>

<body>
    <div class="dashboard-container">
        <?php include("sidebar.php"); ?>
        <div class="main">
            <div class="top-bar">
                <h3 style="margin: 0; font-size: 18px; font-weight: 700;">Doctor Appointments</h3>
                <div class="top-bar-right">
                    <div class="date-badge"><i class="fas fa-calendar-alt"></i> <?php echo date("d F Y"); ?></div>
                    <a href="profile.php" class="icon-btn" title="My Profile"><i class="fas fa-user"></i></a>
                    <a href="../logout.php" class="icon-btn logout" title="Logout"><i class="fas fa-sign-out-alt"></i></a>
                </div>
            </div>
            <div class="content-body">
                
                
                <div class="table-container">
                    <div class="table-responsive">
                        <table class="session-table">
                            <thead>
                                <tr>
                                    <th>Patient</th>
                                    <th>Date</th>
                                    <th>Appointment No.</th>
                                    <th>Symptom</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "
                                SELECT appointment.appoid, appointment.apponum, appointment.appodate, appointment.symptom, appointment.status, patient.pname, patient.pid
                                FROM appointment
                                INNER JOIN patient ON appointment.pid = patient.pid
                                WHERE appointment.docid = ?
                                ORDER BY appointment.appodate DESC, appointment.apponum DESC
                                ";
                                $stmt = $database->prepare($sql);
                                $stmt->bind_param("i", $docid);
                                $stmt->execute();
                                $result = $stmt->get_result();

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $patient = htmlspecialchars($row['pname']);
                                        $date = date("d M Y", strtotime($row['appodate']));
                                        $number = htmlspecialchars($row['apponum']);
                                        $symptom = !empty($row['symptom']) ? htmlspecialchars($row['symptom']) : "-";
                                        $status = !empty($row['status']) ? htmlspecialchars($row['status']) : "Pending";
                                        $pid = $row['pid'];

                                        echo "<tr>";
                                        echo "<td data-label='Patient'><strong>{$patient}</strong></td>";
                                        echo "<td data-label='Date'>{$date}</td>";
                                        echo "<td data-label='Appo. No'>#{$number}</td>";
                                        echo "<td data-label='Symptom' class='symptom-cell'>{$symptom}</td>";
                                        echo "<td data-label='Status'><span class='status-pill status-{$status}'>{$status}</span></td>";
                                        echo "<td data-label='Action' class='btn-actions-group-td'>";
                                        echo "<div class='btn-action-group'>";
                                        
                                        if ($status == "Pending") {
                                            echo "<a href='appointments.php?action=confirm&id={$row['appoid']}' class='btn-btn btn-accept' title='Accept Appointment' onclick=\"return confirm('Accept this appointment?')\"><i class='fas fa-check'></i> Accept</a>";
                                            echo "<a href='appointments.php?action=cancel&id={$row['appoid']}' class='btn-btn btn-reject' title='Reject Appointment' onclick=\"return confirm('Reject this appointment?')\"><i class='fas fa-times'></i> Reject</a>";
                                        } else if ($status == "Confirmed") {
                                            echo "<a href='add_record.php?id={$pid}' class='btn-btn btn-record' title='Add Medical Record'><i class='fas fa-notes-medical'></i> Record</a>";
                                            echo "<a href='appointments.php?action=cancel&id={$row['appoid']}' class='btn-btn btn-cancel' title='Cancel Appointment' onclick=\"return confirm('Cancel this appointment?')\"><i class='fas fa-trash-alt'></i> Cancel</a>";
                                        } else {
                                            echo "<span class='badge-status-done'><i class='fas fa-info-circle'></i> " . htmlspecialchars($status) . "</span>";
                                        }
                                        
                                        echo "</div>";
                                        echo "</td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='6' class='no-data'>No appointments found.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>