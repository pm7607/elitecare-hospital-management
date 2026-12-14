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

if (isset($_GET['action']) && $_GET['action'] == 'remove' && isset($_GET['id'])) {
    $remove_id = (int)$_GET['id'];
    $delete_stmt = $database->prepare("DELETE FROM schedule WHERE scheduleid=? AND docid=?");
    $delete_stmt->bind_param("ii", $remove_id, $docid);
    $delete_stmt->execute();
    header("Location: scheduled.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>My Sessions - EliteCare</title>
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
            background: #f8fafc;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        /* Top Bar Layout */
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

        /* Content Area */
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
            font-size: 24px;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .btn-add {
            background: #2563eb;
            color: #ffffff !important;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.25);
        }

        .btn-add:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        /* Desktop Table Styling */
        .desktop-table-container {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
            overflow: hidden;
            display: block;
        }

        .sessions-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .sessions-table th, .sessions-table td {
            padding: 16px 20px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
            vertical-align: middle;
        }

        .sessions-table th {
            background: #0f172a;
            font-weight: 600;
            color: #ffffff;
            text-transform: uppercase;
            font-size: 12.5px;
            letter-spacing: 0.5px;
        }

        .sessions-table tr:last-child td {
            border-bottom: none;
        }

        .sessions-table tr:hover td {
            background: #f8fafc;
        }

        .patient-badge {
            background: #e0f2fe;
            color: #0369a1;
            padding: 4px 10px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 13px;
            display: inline-block;
        }

        /* Action Buttons */
        .btn-actions-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .act-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px; /* આઇકોન અને લખાણ વચ્ચે જગ્યા માટે */
    padding: 6px 12px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
}

        .act-btn-edit {
            background: #2563eb;
        }

        .act-btn-edit:hover {
            background: #1d4ed8;
        }

        .act-btn-del {
            background: #ef4444;
        }

        .act-btn-del:hover {
            background: #dc2626;
        }

        /* Mobile View (Cards Layout) */
        .mobile-cards-container {
            display: none;
            flex-direction: column;
            gap: 16px;
        }

        .session-card {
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
        }

        .card-value.session-title {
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

        /* Mobile Responsive Breakpoints */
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

            .page-header {
                flex-direction: row;
                align-items: center;
                gap: 10px;
            }

            .page-header h1 {
                font-size: 18px !important;
            }

            .btn-add {
                padding: 8px 12px;
                font-size: 13px;
            }

            /* Desktop Table હાઇડ કરી મોબાઇલ કાર્ડ્સ શો કરવું */
            .desktop-table-container {
                display: none;
            }

            .mobile-cards-container {
                display: flex;
            }

            .btn-actions-group {
                justify-content: flex-start;
                margin-top: 4px;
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
                <h3 style="margin: 0; font-size: 18px; font-weight: 700;">Manage Sessions</h3>
                <div class="top-bar-right">
                    <div class="date-badge"><i class="fa fa-calendar-alt"></i> <?php echo date('d F Y'); ?></div>
                    <a href="profile.php" class="icon-btn" title="My Profile"><i class="fas fa-user"></i></a>
                    <a href="../logout.php" class="icon-btn logout" title="Logout"><i class="fas fa-sign-out-alt"></i></a>
                </div>
            </div>

            <div class="content-body">
                
                    <a href="add-session.php" class="btn-add"><i class="fas fa-plus"></i> Add Session</a><br><br>
                

                <?php
                $list_stmt = $database->prepare("SELECT * FROM schedule WHERE docid=? ORDER BY scheduledate DESC, scheduletime ASC");
                $list_stmt->bind_param("i", $docid);
                $list_stmt->execute();
                $res = $list_stmt->get_result();

                if ($res->num_rows == 0) {
                    echo '<div class="no-data"><i class="fas fa-info-circle"></i> No sessions scheduled yet.</div>';
                } else {
                    $sessions = $res->fetch_all(MYSQLI_ASSOC);
                    ?>

                    <!-- Desktop View (Table) -->
                    <div class="desktop-table-container">
                        <table class="sessions-table">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Max Patients</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($sessions as $row): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($row['title']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($row['scheduledate']); ?></td>
                                        <td><?php echo htmlspecialchars($row['scheduletime']); ?></td>
                                        <td><span class="patient-badge"><?php echo htmlspecialchars($row['nop']); ?> Patients</span></td>
                                        <td>
                                            <div class="card-row">
    
    <div class="btn-actions-group">
        <a href="edit-session.php?id=<?php echo (int)$row['scheduleid']; ?>" class="act-btn act-btn-edit" title="Edit Session">
            <i class="fas fa-pen-to-square"></i> <span>Edit</span>
        </a>
        <a href="?action=remove&id=<?php echo (int)$row['scheduleid']; ?>" class="act-btn act-btn-del" title="Remove Session" onclick="return confirm('Are you sure you want to delete this session?')">
            <i class="fas fa-trash-can"></i> <span>Delete</span>
        </a>
    </div>
</div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile View (Cards) -->
                    <div class="mobile-cards-container">
                        <?php foreach ($sessions as $row): ?>
                            <div class="session-card">
                                <div class="card-row">
                                    <span class="card-label">Session Title</span>
                                    <span class="card-value session-title"><?php echo htmlspecialchars($row['title']); ?></span>
                                </div>
                                <div class="card-row">
                                    <span class="card-label">Date</span>
                                    <span class="card-value"><?php echo htmlspecialchars($row['scheduledate']); ?></span>
                                </div>
                                <div class="card-row">
                                    <span class="card-label">Time</span>
                                    <span class="card-value"><?php echo htmlspecialchars($row['scheduletime']); ?></span>
                                </div>
                                <div class="card-row">
                                    <span class="card-label">Max Patients</span>
                                    <span class="card-value"><span class="patient-badge"><?php echo htmlspecialchars($row['nop']); ?> Patients</span></span>
                                </div>
                                <div class="card-row">
                                            <div class="btn-actions-group">
                                                <a href="edit-session.php?id=<?php echo (int)$row['scheduleid']; ?>" class="act-btn act-btn-edit" title="Edit Session"><i class="fas fa-pen-to-square"></i></a>
                                                <a href="?action=remove&id=<?php echo (int)$row['scheduleid']; ?>" class="act-btn act-btn-del" title="Remove Session" onclick="return confirm('Are you sure you want to delete this session?')"><i class="fas fa-trash-can"></i></a>
                                            </div>
                                    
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