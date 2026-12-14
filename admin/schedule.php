<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION["user"]) || $_SESSION['usertype'] != 'a') {
    header("location: ../login.php");
    exit();
}
include("../connection.php");
date_default_timezone_set('Asia/Kolkata');
$today = date('Y-m-d');

$selected_doctor = isset($_GET["doctor_filter"]) ? trim($_GET["doctor_filter"]) : '';

// Query build karva mate logic
$sql = "SELECT s.scheduleid, s.title, s.scheduledate, s.scheduletime, s.nop, d.docname, d.docid 
        FROM schedule s 
        INNER JOIN doctor d ON s.docid = d.docid WHERE 1=1";
$params = [];
$types = "";

if ($selected_doctor !== '' && $selected_doctor !== 'all') {
    $sql .= " AND s.docid = ?";
    $params[] = $selected_doctor;
    $types .= "s";
}

$sql .= " ORDER BY s.scheduledate DESC, s.scheduletime DESC";

$stmt = $database->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$sessions = $stmt->get_result();

$page_title = 'Schedule Manager';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Schedules - EliteCare</title>
    <link rel="stylesheet" href="../css/admin.css">
    <!-- FontAwesome CDN -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .filter-icon-btn {
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            color: #475569;
            padding: 8px 12px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
        }
        .filter-icon-btn:hover {
            background: #e2e8f0;
        }
        /* Modal background mate style */
        .filter-modal {
            display: none;
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        .filter-modal-content {
            background: #fff;
            padding: 24px;
            border-radius: 8px;
            width: 350px;
            max-width: 90%;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        /* --- RESPONSIVE FIX FOR ACTION ROW --- */
        .action-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 12px;
        }
        .action-controls {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: nowrap; /* Mobile ma button wrap na thay te mate */
        }
        @media (max-width: 576px) {
            .action-row {
                flex-direction: column;
                align-items: stretch;
            }
            .action-controls {
                justify-content: space-between;
                width: 100%;
            }
            .action-controls button {
                flex: 1;
                justify-content: center;
            }
        }
    </style>
    <link rel="icon" type="image/png" href="../pimage/favicon.png">
    <link rel="shortcut icon" href="../favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="../pimage/favicon.png">
    <link rel="stylesheet" href="../css/responsive-global.css">
</head>
<body>
<div class="app-container">
    <?php include("includes/sidebar.php"); ?>

    <main class="main-content">
        <?php include("includes/header.php"); ?>

        <section class="content-body">
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">✔️ Session added successfully!</div>
            <?php endif; ?>

            <div class="action-row">
                <h3 class="heading-main12">Manage Sessions</h3>
                <div class="action-controls" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                    <button type="button" class="filter-icon-btn" onclick="openFilterModal()">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    <button type="button" onclick="document.getElementById('sessionModal').classList.add('is-open')" class="add-btn">+ Add a Session</button>
                </div>
            </div>

            <div class="table-container">
                <div class="table-responsive">
<table class="session-table">
                    <thead>
                        <tr>
                            <th>Session Title</th>
                            <th>Doctor</th>
                            <th>Date & Time</th>
                            <th>Patients</th>
                            <th>Events</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($sessions->num_rows > 0): ?>
                            <?php while ($row = $sessions->fetch_assoc()): ?>
                            <tr>
                                <td data-label="Session Title"><strong><?php echo htmlspecialchars($row['title']); ?></strong></td>
                                <td data-label="Doctor"><?php echo htmlspecialchars($row['docname']); ?></td>
                                <td data-label="Date & Time"><?php echo $row['scheduledate'] . ' ' . $row['scheduletime']; ?></td>
                                <td data-label="Patients"><span class="badge"><?php echo $row['nop']; ?> Patients</span></td>
                                <td data-label="Actions" class="btn-actions-group-td">
                                    <a href="view-session.php?id=<?php echo $row['scheduleid']; ?>" class="act-btn-view" title="View Session Details"><i class="fas fa-eye"></i> View</a>
                                    <a href="edit-session.php?id=<?php echo $row['scheduleid']; ?>" class="act-btn-edit" title="Edit Session"><i class="fas fa-pen-to-square"></i> Edit</a>
                                    <a href="delete-session.php?id=<?php echo $row['scheduleid']; ?>" onclick="return confirm('Are you sure?')" class="act-btn-del" title="Remove Session"><i class="fas fa-trash-can"></i> Remove</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align:center; padding:30px; color:var(--text-secondary);">
                                    No sessions found. <br><br>
                                    <a href="schedule.php" class="add-btn">Show all Sessions</a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
</div>
            </div>
        </section>
    </main>
</div>

<!-- Filter Popup Modal -->
<div id="filterModal" class="filter-modal">
    <div class="filter-modal-content">
        <h3 style="margin-top: 0; margin-bottom: 15px; font-size: 18px;">Filter by Doctor</h3>
        <form action="schedule.php" method="get">
            <div style="margin-bottom: 15px;">
                <select name="doctor_filter" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #cbd5e1;">
                    <option value="all">All Doctors</option>
                    <?php
                    $doc_res = $database->query("SELECT docid, docname FROM doctor");
                    while ($doc = $doc_res->fetch_assoc()) {
                        $sel = ($selected_doctor == $doc['docid']) ? 'selected' : '';
                        echo '<option value="' . $doc['docid'] . '" ' . $sel . '>' . htmlspecialchars($doc['docname']) . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="closeFilterModal()" style="padding: 8px 14px; background: #94a3b8; color: #fff; border: none; border-radius: 4px; cursor: pointer;">Cancel</button>
                <button type="submit" style="padding: 8px 14px; background: #2563eb; color: #fff; border: none; border-radius: 4px; cursor: pointer;">Apply</button>
            </div>
        </form>
    </div>
</div>

<div id="sessionModal" class="modal-overlay">
    <div class="popup-box">
        <h3>Add New Session</h3>
        <form action="add-session.php" method="POST">
            <div class="form-group" style="margin-bottom:14px;">
                <label>Session Title</label>
                <input type="text" name="title" placeholder="Session Title" required class="form-control">
            </div>
            <div class="form-group" style="margin-bottom:14px;">
                <label>Doctor</label>
                <select name="docid" required class="form-control">
                    <option value="">Select Doctor</option>
                    <?php
                    $doc_res2 = $database->query("SELECT docid, docname FROM doctor");
                    while ($doc = $doc_res2->fetch_assoc()) {
                        echo "<option value='" . $doc['docid'] . "'>" . $doc['docname'] . "</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group" style="margin-bottom:14px;">
                <label>Date</label>
                <input type="date" name="date" required class="form-control">
            </div>
            <div class="form-group" style="margin-bottom:14px;">
                <label>Time</label>
                <input type="time" name="time" required class="form-control">
            </div>
            <div class="form-group" style="margin-bottom:18px;">
                <label>Number of Patients</label>
                <input type="number" name="nop" placeholder="Number of Patients" required class="form-control">
            </div>
            <div style="display:flex; gap:10px;">
                <button type="button" onclick="document.getElementById('sessionModal').classList.remove('is-open')" class="btn-edit" style="flex:1;">Cancel</button>
                <button type="submit" class="filter-btn" style="flex:1;">Submit</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openFilterModal() {
        document.getElementById('filterModal').style.display = 'flex';
    }
    function closeFilterModal() {
        document.getElementById('filterModal').style.display = 'none';
    }
    window.onclick = function(event) {
        var modal = document.getElementById('filterModal');
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    }
</script>
</body>
</html>