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
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Patient History - EliteCare</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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

        .top-bar a, .top-bar i, .top-bar span, .top-bar h3 {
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

        /* Desktop Table View */
        .desktop-table-container {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
            overflow: hidden;
            display: block;
        }

        .history-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .history-table th,
        .history-table td {
            padding: 16px 20px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
            line-height: 1.5;
        }

        .history-table th {
            background: #0f172a;
            color: #ffffff;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12.5px;
            letter-spacing: 0.5px;
        }

        .history-table tr:last-child td {
            border-bottom: none;
        }

        .history-table tr:hover {
            background: #f8fafc;
        }

        /* Mobile Card View (Initially Hidden on Desktop) */
        .mobile-cards-container {
            display: none;
            flex-direction: column;
            gap: 16px;
        }

        .patient-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .card-row {
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding-bottom: 8px;
            border-bottom: 1px dashed #e2e8f0;
        }

        .card-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .card-label {
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .card-value {
            font-size: 14px;
            color: #1e293b;
            word-break: break-word;
            line-height: 1.4;
        }

        .card-value.patient-name {
            font-size: 16px;
            font-weight: 700;
            color: #2563eb;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #64748b;
            font-weight: 600;
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }

        /* Responsive Breakpoints */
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
                padding: 16px 12px !important;
            }

            /* Hide Table and Show Mobile Cards */
            .desktop-table-container {
                display: none;
            }

            .mobile-cards-container {
                display: flex;
            }
        }
    </style>
    <link rel="icon" type="image/png" href="../pimage/favicon.png">
    <link rel="shortcut icon" href="../favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="../pimage/favicon.png">
</head>

<body>
    <div class="dashboard-container">
        <?php include('sidebar.php'); ?>
        <main class="main-content">
            <div class="top-bar">
                <h3 style="margin: 0; font-size: 18px; font-weight: 700;">Patient Past History & Records</h3>
                <div class="top-bar-right">
                    <div class="date-badge"><i class="far fa-calendar-alt"></i> <?php echo date('d F Y'); ?></div>
                    <a href="profile.php" class="icon-btn" title="My Profile"><i class="fas fa-user"></i></a>
                    <a href="../logout.php" class="icon-btn logout" title="Logout"><i class="fas fa-sign-out-alt"></i></a>
                </div>
            </div>
            
            <div class="content-body">
                <?php
                $history_query = "
                    SELECT prescription.*, patient.pname 
                    FROM prescription 
                    INNER JOIN patient ON prescription.pid = patient.pid 
                    WHERE prescription.docid = ? 
                    ORDER BY prescription.visit_date DESC
                ";
                $stmt = $database->prepare($history_query);
                $stmt->bind_param("i", $docid);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows == 0) {
                    echo '<div class="no-data"><i class="fas fa-info-circle"></i> No past history records found for your patients.</div>';
                } else {
                    // Collect rows to iterate twice (once for desktop table, once for mobile cards)
                    $rows = $result->fetch_all(MYSQLI_ASSOC);
                    ?>

                    <!-- Desktop View (Table) -->
                    <div class="desktop-table-container">
                        <table class="history-table">
                            <thead>
                                <tr>
                                    <th>Patient Name</th>
                                    <th>Visit Date</th>
                                    <th>Diagnosis</th>
                                    <th>Medication Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rows as $row): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($row['pname']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($row['visit_date']); ?></td>
                                        <td><?php echo htmlspecialchars($row['diagnosis']); ?></td>
                                        <td><?php echo htmlspecialchars($row['medication_details']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile View (Cards) -->
                    <div class="mobile-cards-container">
                        <?php foreach ($rows as $row): ?>
                            <div class="patient-card">
                                <div class="card-row">
                                    <span class="card-label">Patient Name</span>
                                    <span class="card-value patient-name"><?php echo htmlspecialchars($row['pname']); ?></span>
                                </div>
                                <div class="card-row">
                                    <span class="card-label">Visit Date</span>
                                    <span class="card-value"><?php echo htmlspecialchars($row['visit_date']); ?></span>
                                </div>
                                <div class="card-row">
                                    <span class="card-label">Diagnosis</span>
                                    <span class="card-value"><?php echo htmlspecialchars($row['diagnosis']); ?></span>
                                </div>
                                <div class="card-row">
                                    <span class="card-label">Medication Details</span>
                                    <span class="card-value"><?php echo htmlspecialchars($row['medication_details']); ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                <?php } ?>
            </div>
        </main>
    </div>
</body>

</html>