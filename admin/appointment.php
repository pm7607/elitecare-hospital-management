<?php
session_start();
if (!isset($_SESSION["user"]) || $_SESSION["user"] == "" || $_SESSION['usertype'] != 'a') {
    header("location: ../login.php");
    exit();
}
include("../connection.php");
date_default_timezone_set('Asia/Kolkata');
$today = date('Y-m-d');
$error_msg = '';

// --- HANDLE ADD APPOINTMENT ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_appointment'])) {
    $pid = $database->real_escape_string($_POST['pid']);
    $docid = $database->real_escape_string($_POST['docid']);
    $appodate = $database->real_escape_string($_POST['appodate']);
    $status = $database->real_escape_string($_POST['status'] ?? 'Pending');
    $symptom = $database->real_escape_string(trim($_POST['symptom'] ?? ''));

    if ($appodate < $today) {
        $error_msg = "You cannot book an appointment for a past date!";
    } else {
        $next_apponum_result = $database->query("SELECT COALESCE(MAX(apponum), 0) + 1 AS next_apponum FROM appointment");
        $next_apponum_row = $next_apponum_result ? $next_apponum_result->fetch_assoc() : ['next_apponum' => 1];
        $apponum = (int)$next_apponum_row['next_apponum'];

        $insert_sql = "INSERT INTO appointment (pid, docid, apponum, appodate, status, symptom) VALUES ('$pid', '$docid', '$apponum', '$appodate', '$status', '$symptom')";
        $database->query($insert_sql);

        header("location: appointment.php?status=success");
        exit();
    }
}

// --- HANDLE EDIT APPOINTMENT ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['edit_appointment'])) {
    $appoid = $database->real_escape_string($_POST['appoid']);
    $docid = $database->real_escape_string($_POST['docid']);
    $appodate = $database->real_escape_string($_POST['appodate']);
    $status = $database->real_escape_string($_POST['status'] ?? 'Pending');
    $symptom = $database->real_escape_string(trim($_POST['symptom'] ?? ''));

    if ($appodate < $today) {
        $error_msg = "You cannot update an appointment to a past date!";
    } else {
        $update_sql = "UPDATE appointment SET docid='$docid', appodate='$appodate', status='$status', symptom='$symptom' WHERE appoid='$appoid'";
        $database->query($update_sql);

        header("location: appointment.php?status=updated");
        exit();
    }
}

// --- HANDLE DELETE ---
if (isset($_GET['action']) && $_GET['action'] == 'drop') {
    $id = $database->real_escape_string($_GET["id"]);
    $database->query("DELETE FROM appointment WHERE appoid='$id'");
    header("location: appointment.php");
    exit();
}

// --- FILTER LOGIC ---
$selected_doctor = isset($_GET["doctor_filter"]) ? trim($_GET["doctor_filter"]) : '';
$sql_where = "";
if ($selected_doctor !== '' && $selected_doctor !== 'all') {
    $sql_where = " WHERE appointment.docid = '" . $database->real_escape_string($selected_doctor) . "'";
}

$sqlmain = "SELECT appointment.appoid, patient.pname, appointment.apponum, appointment.appodate, appointment.status, 
            appointment.symptom, doctor.docname, specialties.sname 
            FROM appointment 
            LEFT JOIN patient ON appointment.pid = patient.pid 
            LEFT JOIN doctor ON appointment.docid = doctor.docid 
            LEFT JOIN specialties ON doctor.specialties = specialties.id 
            $sql_where ORDER BY appointment.appoid DESC";

$result = $database->query($sqlmain);
$page_title = 'Appointment Manager';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Appointments - EliteCare</title>
    <link rel="stylesheet" href="../css/admin.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .status-pending { background: #fff3cd; color: #8a6100; }
        .status-confirmed { background: #d4edda; color: #155724; }
        .status-cancelled { background: #f8d7da; color: #842029; }
        .status-completed { background: #d1ecf1; color: #0c5460; }
        .symptom-cell { max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        
        .filter-modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center; }
        .filter-modal-content { background: #fff; padding: 24px; border-radius: 8px; width: 350px; max-width: 90%; box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
        .filter-btn-style { display: inline-flex; align-items: center; justify-content: center; background: #ffffff; border: 1px solid #cbd5e1; color: #334155; padding: 8px 14px; border-radius: 6px; cursor: pointer; font-size: 14px; gap: 6px; text-decoration: none; font-weight: 600; }
        .filter-btn-style:hover { background: #f8fafc; }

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
            .action-controls button, 
            .action-controls a {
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
                <?php if (isset($_GET['status'])): ?>
                    <?php if ($_GET['status'] == 'success'): ?>
                        <div class="alert alert-success">✔️ Appointment added successfully!</div>
                    <?php elseif ($_GET['status'] == 'updated'): ?>
                        <div class="alert alert-success">✔️ Appointment updated successfully!</div>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if (!empty($error_msg)): ?>
                    <div class="alert alert-danger" style="color: red; margin-bottom: 15px; font-weight: bold; background: #ffe6e6; padding: 10px; border-radius: 5px;"><?php echo $error_msg; ?></div>
                <?php endif; ?>

                <div class="action-row">
                    <p class="session-count" style="margin:0;">All Appointments (<?php echo $result->num_rows; ?>)</p>

                    <div class="action-controls">
                        <button type="button" onclick="document.getElementById('filterModal').style.display='flex'" class="filter-btn-style">
                            <i class="fas fa-filter"></i> Filter
                        </button>

                        <button type="button" onclick="document.getElementById('add-modal').classList.add('is-open')" class="add-new-btn">+ Add New</button>
                    </div>
                </div>

                <div class="table-container">
                    <div class="table-responsive">
                        <table class="session-table">
                            <thead>
                                <tr>
                                    <th>Patient Name</th>
                                    <th>Appo. No</th>
                                    <th>Doctor</th>
                                    <th>Specialist</th>
                                    <th>Appo. Date</th>
                                    <th>Status</th>
                                    <th>Symptom</th>
                                    <th>Events</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()):
                                        $status = !empty($row["status"]) ? $row["status"] : 'Pending';
                                        $status_class = 'status-pending';
                                        if ($status == 'Confirmed') $status_class = 'status-confirmed';
                                        elseif ($status == 'Cancelled') $status_class = 'status-cancelled';
                                        elseif ($status == 'Completed') $status_class = 'status-completed';
                                ?>
                                    <tr>
                                        <td data-label="Patient Name"><strong><?php echo htmlspecialchars($row["pname"]); ?></strong></td>
                                        <td data-label="Appo. No">#<?php echo htmlspecialchars($row["apponum"]); ?></td>
                                        <td data-label="Doctor"><?php echo !empty($row["docname"]) ? htmlspecialchars($row["docname"]) : 'Unassigned'; ?></td>
                                        <td data-label="Specialist"><span class="badge"><?php echo !empty($row["sname"]) ? htmlspecialchars($row["sname"]) : 'Unassigned'; ?></span></td>
                                        <td data-label="Appo. Date"><?php echo htmlspecialchars($row["appodate"]); ?></td>
                                        <td data-label="Status"><span class="badge <?php echo $status_class; ?>"><?php echo htmlspecialchars($status); ?></span></td>
                                        <td data-label="Symptom" class="symptom-cell" title="<?php echo htmlspecialchars($row["symptom"] ?? ''); ?>">
                                            <?php
                                            $symptom_text = $row["symptom"] ?? '';
                                            echo !empty($symptom_text) ? htmlspecialchars(mb_strimwidth($symptom_text, 0, 28, '...')) : '<span style="color:var(--text-secondary);">&mdash;</span>';
                                            ?>
                                        </td>
                                        <td data-label="Actions" class="btn-actions-group-td">
                                            <a href="?action=edit&id=<?php echo $row["appoid"]; ?>" class="act-btn-edit" title="Edit Appointment"><i class="fas fa-pen-to-square"></i> Edit</a>
                                            <a href="?action=drop&id=<?php echo $row["appoid"]; ?>" class="act-btn-del" title="Delete Appointment" onclick="return confirm('Delete this appointment?')"><i class="fas fa-trash-can"></i> Delete</a>
                                        </td>
                                    </tr>
                                <?php endwhile;
                                } else {
                                    echo "<tr><td colspan='8' style='text-align:center; padding:30px; color:var(--text-secondary);'>No records found.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- Filter Modal -->
    <div id="filterModal" class="filter-modal">
        <div class="filter-modal-content">
            <h3 style="margin-top:0; margin-bottom:15px;">Filter by Doctor</h3>
            <form action="appointment.php" method="get">
                <select name="doctor_filter" class="form-control" style="margin-bottom:15px; width:100%; padding:10px; border-radius:6px; border:1px solid #cbd5e1;">
                    <option value="all">All Doctors</option>
                    <?php
                    $docs = $database->query("SELECT docid, docname FROM doctor");
                    while ($d = $docs->fetch_assoc()) {
                        $sel = ($selected_doctor == $d['docid']) ? 'selected' : '';
                        echo "<option value='".$d['docid']."' $sel>".htmlspecialchars($d['docname'])."</option>";
                    }
                    ?>
                </select>
                <div style="display:flex; justify-content: flex-end; gap:10px;">
                    <button type="button" onclick="document.getElementById('filterModal').style.display='none'" style="padding: 8px 14px; background: #94a3b8; color: #fff; border: none; border-radius: 4px; cursor: pointer;">Cancel</button>
                    <button type="submit" style="padding: 8px 14px; background: #2563eb; color: #fff; border: none; border-radius: 4px; cursor: pointer;">Apply</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ADD MODAL -->
    <div id="add-modal" class="modal-overlay <?php echo (!empty($error_msg) && isset($_POST['add_appointment'])) ? 'is-open' : ''; ?>">
        <div class="popup-box">
            <h3>Add New Appointment</h3>
            <form action="" method="POST">
                <div class="form-group" style="margin-bottom:14px;">
                    <label>Patient:</label>
                    <select name="pid" class="form-control" required>
                        <?php
                        $pats = $database->query("SELECT pid, pname FROM patient");
                        while ($p = $pats->fetch_assoc()) {
                            echo "<option value='" . $p['pid'] . "'>" . htmlspecialchars($p['pname']) . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:14px;">
                    <label>Doctor:</label>
                    <select name="docid" class="form-control" required>
                        <option value="">-- Select Doctor --</option>
                        <?php
                        $sess = $database->query("SELECT doctor.docid, doctor.docname, specialties.sname 
                                                 FROM doctor 
                                                 LEFT JOIN specialties ON doctor.specialties = specialties.id 
                                                 ORDER BY doctor.docname ASC");
                        while ($row = $sess->fetch_assoc()) {
                            $specialty_text = !empty($row['sname']) ? ' (' . htmlspecialchars($row['sname']) . ')' : '';
                            echo "<option value='" . $row['docid'] . "'>" . htmlspecialchars($row['docname']) . $specialty_text . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:14px;">
                    <label>Appo. Date:</label>
                    <input type="date" name="appodate" class="form-control" min="<?php echo $today; ?>" value="<?php echo $today; ?>" required>
                </div>
                <div class="form-group" style="margin-bottom:14px;">
                    <label>Status:</label>
                    <select name="status" class="form-control">
                        <option value="Pending" selected>Pending</option>
                        <option value="Confirmed">Confirmed</option>
                        <option value="Completed">Completed</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:18px;">
                    <label>Symptom / Reason:</label>
                    <textarea name="symptom" class="form-control" rows="2" placeholder="e.g. Fever with cold"></textarea>
                </div>
                <div style="display:flex; gap:10px;">
                    <button type="button" onclick="document.getElementById('add-modal').classList.remove('is-open')" class="btn-edit" style="flex:1;">Cancel</button>
                    <button type="submit" name="add_appointment" class="filter-btn" style="flex:1;">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT MODAL -->
    <?php
    if (isset($_GET['action']) && $_GET['action'] == 'edit') {
        $appoid = $database->real_escape_string($_GET["id"]);
        $edit_res = $database->query("SELECT * FROM appointment WHERE appoid='$appoid'");
        if ($edit_row = $edit_res->fetch_assoc()) {
            $current_docid = $edit_row['docid'];
            $current_date = $edit_row['appodate'];
            $current_status = !empty($edit_row['status']) ? $edit_row['status'] : 'Pending';
            $current_symptom = $edit_row['symptom'] ?? '';
    ?>
            <div class="modal-overlay is-open">
                <div class="popup-box">
                    <h3>Edit Appointment Date & Doctor</h3>
                    <form action="appointment.php" method="POST">
                        <input type="hidden" name="appoid" value="<?php echo $appoid; ?>">

                        <div class="form-group" style="margin-bottom:14px;">
                            <label>Change Doctor:</label>
                            <select name="docid" class="form-control" required>
                                <option value="">-- Select Doctor --</option>
                                <?php
                                $sess = $database->query("SELECT doctor.docid, doctor.docname, specialties.sname 
                                                         FROM doctor 
                                                         LEFT JOIN specialties ON doctor.specialties = specialties.id 
                                                         ORDER BY doctor.docname ASC");
                                while ($row = $sess->fetch_assoc()) {
                                    $specialty_text = !empty($row['sname']) ? ' (' . htmlspecialchars($row['sname']) . ')' : '';
                                    $selected = ($row['docid'] == $current_docid) ? 'selected' : '';
                                    echo "<option value='" . $row['docid'] . "' $selected>" . htmlspecialchars($row['docname']) . $specialty_text . "</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group" style="margin-bottom:14px;">
                            <label>Change Appo. Date:</label>
                            <input type="date" name="appodate" class="form-control" min="<?php echo $today; ?>" value="<?php echo htmlspecialchars($current_date); ?>" required>
                        </div>

                        <div class="form-group" style="margin-bottom:14px;">
                            <label>Status:</label>
                            <select name="status" class="form-control">
                                <?php foreach (['Pending', 'Confirmed', 'Completed', 'Cancelled'] as $st): ?>
                                    <option value="<?php echo $st; ?>" <?php echo $current_status == $st ? 'selected' : ''; ?>><?php echo $st; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group" style="margin-bottom:18px;">
                            <label>Symptom / Reason:</label>
                            <textarea name="symptom" class="form-control" rows="2"><?php echo htmlspecialchars($current_symptom); ?></textarea>
                        </div>

                        <div style="display:flex; gap:10px;">
                            <a href="appointment.php" class="btn-edit" style="flex:1; text-align:center; padding:10px; box-sizing:border-box; text-decoration:none;">Cancel</a>
                            <button type="submit" name="edit_appointment" class="filter-btn" style="flex:1;">Update</button>
                        </div>
                    </form>
                </div>
            </div>
    <?php
        }
    }
    ?>
</body>

</html>