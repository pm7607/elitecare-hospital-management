<?php
session_start();
if (!isset($_SESSION["user"]) || $_SESSION["user"] == "" || $_SESSION['usertype'] != 'a') {
    header("location: ../login.php");
    exit();
}
include("../connection.php");
date_default_timezone_set('Asia/Kolkata');
$today = date('Y-m-d');
$error_msg = isset($_GET['error']) ? urldecode($_GET['error']) : '';
$success_msg = isset($_GET['status']) && $_GET['status'] == 'success' ? '✔️ Patient Registered Successfully!' : '';

// --- HANDLE ADD ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_patient_submit"])) {
    $pname = $database->real_escape_string($_POST["pname"]);
    $pemail = $database->real_escape_string($_POST["pemail"]);
    $ppassword = $database->real_escape_string($_POST["ppassword"]);
    $paddress = $database->real_escape_string($_POST["paddress"]);
    $pnic = $database->real_escape_string($_POST["pnic"]);
    $pdob = $database->real_escape_string($_POST["pdob"]);
    $ptel = $database->real_escape_string($_POST["ptel"]);
    $poccupation = $database->real_escape_string(trim($_POST["poccupation"] ?? ''));
    $pmaritalstatus = $database->real_escape_string(trim($_POST["pmaritalstatus"] ?? ''));
    $pmedicalhistory = $database->real_escape_string(trim($_POST["pmedicalhistory"] ?? ''));
    $pbloodgroup = $database->real_escape_string(trim($_POST["pbloodgroup"] ?? ''));

    if (strlen($pnic) != 12 || !ctype_digit($pnic)) {
        $error_msg = "NIC must be exactly 12 digits.";
    } elseif (strlen($ptel) != 10 || !ctype_digit($ptel)) {
        $error_msg = "Mobile number must be exactly 10 digits.";
    } else {
        $sql1 = "INSERT INTO patient (pemail, pname, ppassword, paddress, pnic, pdob, ptel, poccupation, pmaritalstatus, pmedicalhistory, pbloodgroup) VALUES ('$pemail', '$pname', '$ppassword', '$paddress', '$pnic', '$pdob', '$ptel', '$poccupation', '$pmaritalstatus', '$pmedicalhistory', '$pbloodgroup')";
        if ($database->query($sql1)) {
            $database->query("INSERT INTO webuser (email, usertype) VALUES ('$pemail', 'p')");
            header("location: patient.php?status=success");
            exit();
        }
    }
}

// --- HANDLE DELETE ---
if (isset($_GET['action']) && $_GET['action'] == 'drop') {
    $id = $database->real_escape_string($_GET["id"]);

    // Check if patient has any appointments/bookings
    $app_check = $database->query("SELECT * FROM appointment WHERE pid='$id'");
    if ($app_check->num_rows > 0) {
        $err = urlencode("Cannot delete this patient because they have active appointments!");
        header("location: patient.php?error=$err");
        exit();
    }

    $p_res = $database->query("SELECT pemail FROM patient WHERE pid='$id'");
    if ($p_row = $p_res->fetch_assoc()) {
        $database->query("DELETE FROM webuser WHERE email='" . $p_row['pemail'] . "'");
    }
    $database->query("DELETE FROM patient WHERE pid='$id'");
    header("location: patient.php");
    exit();
}

// --- HANDLE EDIT ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["edit_patient_submit"])) {
    $pid = $database->real_escape_string($_POST["pid"]);
    $pname = $database->real_escape_string($_POST["pname"]);
    $pemail = $database->real_escape_string($_POST["pemail"]);
    $pnic = $database->real_escape_string($_POST["pnic"]);
    $ptel = $database->real_escape_string($_POST["ptel"]);
    $pdob = $database->real_escape_string($_POST["pdob"]);
    $paddress = $database->real_escape_string($_POST["paddress"]);
    $poccupation = $database->real_escape_string(trim($_POST["poccupation"] ?? ''));
    $pmaritalstatus = $database->real_escape_string(trim($_POST["pmaritalstatus"] ?? ''));
    $pmedicalhistory = $database->real_escape_string(trim($_POST["pmedicalhistory"] ?? ''));
    $pbloodgroup = $database->real_escape_string(trim($_POST["pbloodgroup"] ?? ''));

    if (strlen($pnic) != 12 || !ctype_digit($pnic)) {
        $error_msg = "NIC must be exactly 12 digits.";
    } elseif (strlen($ptel) != 10 || !ctype_digit($ptel)) {
        $error_msg = "Mobile number must be exactly 10 digits.";
    } else {
        $database->query("UPDATE patient SET pname='$pname', pemail='$pemail', pnic='$pnic', ptel='$ptel', pdob='$pdob', paddress='$paddress', poccupation='$poccupation', pmaritalstatus='$pmaritalstatus', pmedicalhistory='$pmedicalhistory', pbloodgroup='$pbloodgroup' WHERE pid='$pid'");
        header("location: patient.php");
        exit();
    }
}

// --- SEARCH ---
$keyword = '';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["patient_search"])) {
    $keyword = $database->real_escape_string($_POST["patient_search"]);
    $result = $database->query("SELECT * FROM patient WHERE pname LIKE '%$keyword%' OR pemail LIKE '%$keyword%' ORDER BY pid DESC");
} else {
    $result = $database->query("SELECT * FROM patient ORDER BY pid DESC");
}

$page_title = 'Patients';
$header_extra = '
    <div class="search-form-container">
        <form action="patient.php" method="post" class="search-form">
            <input type="search" name="patient_search" class="search-bar" placeholder="Search Patient" value="' . htmlspecialchars($keyword) . '">
            <button type="submit" class="search-submit">Search</button>
        </form>
    </div>';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Patients - EliteCare</title>
    <link rel="stylesheet" href="../css/admin.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
            <div class="action-row">
                <h3 class="heading-main12">All Patients (<?php echo $result->num_rows; ?>)</h3>
                <a href="?action=add-patient" class="add-btn">+ Add New Patient</a>
            </div>

            <?php if (!empty($success_msg)): ?>
                <div class="alert alert-success"><?php echo $success_msg; ?></div>
            <?php endif; ?>

            <?php if (!empty($error_msg)): ?>
                <div class="alert alert-danger" style="color: red; margin-bottom: 15px; font-weight: bold; background: #ffe6e6; padding: 10px; border-radius: 5px;"><?php echo $error_msg; ?></div>
            <?php endif; ?>

            <div class="table-container">
                <div class="table-responsive">
<table class="session-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>NIC / ID</th>
                            <th>Telephone</th>
                            <th>Email</th>
                            <th>Date of Birth</th>
                            <th>Health Info</th>
                            <th>Events</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows == 0): ?>
                            <tr><td colspan="7" style="text-align:center; padding:30px; color:var(--text-secondary);">No patients found.</td></tr>
                        <?php else:
                            while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td data-label="Patient Name"><strong><?php echo htmlspecialchars($row["pname"]); ?></strong></td>
                                <td data-label="NIC / ID"><?php echo htmlspecialchars($row["pnic"]); ?></td>
                                <td data-label="Telephone"><?php echo htmlspecialchars($row["ptel"]); ?></td>
                                <td data-label="Email"><?php echo htmlspecialchars($row["pemail"]); ?></td>
                                <td data-label="Date of Birth"><?php echo htmlspecialchars($row["pdob"]); ?></td>
                                <td data-label="Health Info">
                                    <?php if (!empty($row["pmedicalhistory"])): ?>
                                        <span class="badge" title="<?php echo htmlspecialchars($row["pmedicalhistory"]); ?>">On file</span>
                                    <?php else: ?>
                                        <span style="color:var(--text-secondary);">&mdash;</span>
                                    <?php endif; ?>
                                </td>
                               <td data-label="Actions" class="btn-actions-group-td">
                                    <a href="?action=view&id=<?php echo $row['pid']; ?>" class="act-btn-view" title="View Patient Details"><i class="fas fa-eye"></i> View</a>
                                    <a href="?action=edit&id=<?php echo $row['pid']; ?>" class="act-btn-edit" title="Edit Patient"><i class="fas fa-pen-to-square"></i> Edit</a>
                                    <a href="?action=drop&id=<?php echo $row['pid']; ?>" onclick="return confirm('Are you sure you want to remove this patient?')" class="act-btn-del" title="Remove Patient"><i class="fas fa-trash-can"></i> Remove</a>
                                </td>
                            </tr>
                        <?php endwhile; endif; ?>
                    </tbody>
                </table>
</div>
            </div>
        </section>
    </main>
</div>

<?php if (isset($_GET['action']) && $_GET['action'] == 'add-patient'): ?>
<div class="modal-overlay is-open">
    <div class="modal-content-box">
        <h3>Add New Patient Account</h3>
        <form action="patient.php" method="POST">
            <div class="form-grid">
                <div class="form-field full-width">
                    <label>Full Name:</label>
                    <input type="text" name="pname" required placeholder="John Doe">
                </div>
                <div class="form-field">
                    <label>Email Address:</label>
                    <input type="email" name="pemail" required placeholder="john@example.com">
                </div>
                <div class="form-field">
                    <label>Password:</label>
                    <div style="position: relative; display: flex; align-items: center;">
                        <input type="password" name="ppassword" id="passwordField" required placeholder="******" style="width: 100%; padding-right: 50px;">
                        <button type="button" onclick="togglePassword()" style="position: absolute; right: 10px; background: none; border: none; cursor: pointer; font-size: 12px; color: #0066cc;" id="toggle-btn">Show</button>
                    </div>
                </div>
                <div class="form-field">
                    <label>NIC / ID Card (12 Digits):</label>
                    <input type="text" name="pnic" maxlength="12" minlength="12" pattern="\d{12}" title="Must be exactly 12 digits" required placeholder="123456789012">
                </div>
                <div class="form-field">
                    <label>Phone/Tel (10 Digits):</label>
                    <input type="tel" name="ptel" maxlength="10" minlength="10" pattern="\d{10}" title="Must be exactly 10 digits" required placeholder="0987654321">
                </div>
                <div class="form-field full-width">
                    <label>Date of Birth:</label>
                    <input type="date" name="pdob" required>
                </div>
                <div class="form-field full-width">
                    <label>Address:</label>
                    <input type="text" name="paddress" required placeholder="Street address, City">
                </div>
                <div class="form-field">
                    <label>Occupation:</label>
                    <input type="text" name="poccupation" placeholder="e.g. Engineer, Student">
                </div>
                <div class="form-field">
                    <label>BloodGroup:</label>
                    <input type="text" name="pbloodgroup" required placeholder="A+, AB+, ...">
                </div>
                <div class="form-field full-width">
                    <label>Marital Status:</label>
                    <select name="pmaritalstatus">
                        <option value="" disabled selected hidden>-- Select --</option>
                        <option value="Single">Single</option>
                        <option value="Married">Married</option>
                        <option value="Divorced">Divorced</option>
                        <option value="Widowed">Widowed</option>
                    </select>
                </div>
                <div class="form-field full-width">
                    <label>Sytomes/ Medical History:</label>
                    <textarea name="pmedicalhistory" rows="3" placeholder="Known allergies, past illnesses, ongoing medication..."></textarea>
                </div>
            </div>
            <div style="display:flex; gap:10px; justify-content: flex-end; margin-top: 18px;">
                <a href="patient.php" class="btn-edit">Cancel</a>
                <button type="submit" name="add_patient_submit" class="filter-btn">Save Patient</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php
if (isset($_GET['action']) && $_GET['action'] == 'view'):
    $id = $database->real_escape_string($_GET["id"]);
    $v_res = $database->query("SELECT * FROM patient WHERE pid='$id'");
    if ($v_row = $v_res->fetch_assoc()):
?>
<div class="modal-overlay is-open">
    <div class="modal-content-box">
        <h3>Patient Details</h3>
        <div class="view-details"><strong>Full Name:</strong> <?php echo htmlspecialchars($v_row['pname']); ?></div>
        <div class="view-details"><strong>Email:</strong> <?php echo htmlspecialchars($v_row['pemail']); ?></div>
        <div class="view-details"><strong>NIC / ID:</strong> <?php echo htmlspecialchars($v_row['pnic']); ?></div>
        <div class="view-details"><strong>Telephone:</strong> <?php echo htmlspecialchars($v_row['ptel']); ?></div>
        <div class="view-details"><strong>Date of Birth:</strong> <?php echo htmlspecialchars($v_row['pdob']); ?></div>
        <div class="view-details"><strong>Address:</strong> <?php echo htmlspecialchars($v_row['paddress']); ?></div>
        <div class="view-details"><strong>Occupation:</strong> <?php echo !empty($v_row['poccupation']) ? htmlspecialchars($v_row['poccupation']) : '<span style="color:var(--text-secondary);">Not provided</span>'; ?></div>
        <div class="view-details"><strong>Marital Status:</strong> <?php echo !empty($v_row['pmaritalstatus']) ? htmlspecialchars($v_row['pmaritalstatus']) : '<span style="color:var(--text-secondary);">Not provided</span>'; ?></div>
        <div class="view-details"><strong>Sytomes/Medical History:</strong> <?php echo !empty($v_row['pmedicalhistory']) ? nl2br(htmlspecialchars($v_row['pmedicalhistory'])) : '<span style="color:var(--text-secondary);">Not provided</span>'; ?></div>
        <div class="view-details"><strong>BloodGroup:</strong> <?php echo !empty($v_row['pbloodgroup']) ? htmlspecialchars($v_row['pbloodgroup']) : '<span style="color:var(--text-secondary);">Not provided</span>'; ?></div>

        <div style="display:flex; justify-content: flex-end; margin-top: 18px;">
            <a href="patient.php" class="btn-edit">Close</a>
        </div>
    </div>
</div>
<?php endif; endif; ?>

<?php
if (isset($_GET['action']) && $_GET['action'] == 'edit'):
    $id = $database->real_escape_string($_GET["id"]);
    $e_res = $database->query("SELECT * FROM patient WHERE pid='$id'");
    if ($e_row = $e_res->fetch_assoc()):
?>
<div class="modal-overlay is-open">
    <div class="modal-content-box">
        <h3 style="color: var(--primary);">Edit Patient Details</h3>
        <form action="patient.php" method="POST">
            <input type="hidden" name="pid" value="<?php echo $e_row['pid']; ?>">
            <div class="form-grid">
                <div class="form-field full-width">
                    <label>Full Name:</label>
                    <input type="text" name="pname" value="<?php echo htmlspecialchars($e_row['pname']); ?>" required>
                </div>
                <div class="form-field">
                    <label>Email Address:</label>
                    <input type="email" name="pemail" value="<?php echo htmlspecialchars($e_row['pemail']); ?>" required>
                </div>
                <div class="form-field">
                    <label>NIC / ID Card (12 Digits):</label>
                    <input type="text" name="pnic" maxlength="12" minlength="12" pattern="\d{12}" title="Must be exactly 12 digits" value="<?php echo htmlspecialchars($e_row['pnic']); ?>" required>
                </div>
                <div class="form-field">
                    <label>Phone/Tel (10 Digits):</label>
                    <input type="tel" name="ptel" maxlength="10" minlength="10" pattern="\d{10}" title="Must be exactly 10 digits" value="<?php echo htmlspecialchars($e_row['ptel']); ?>" required>
                </div>
                <div class="form-field">
                    <label>Date of Birth:</label>
                    <input type="date" name="pdob" value="<?php echo htmlspecialchars($e_row['pdob']); ?>" required>
                </div>
                <div class="form-field full-width">
                    <label>Address:</label>
                    <input type="text" name="paddress" value="<?php echo htmlspecialchars($e_row['paddress']); ?>" required>
                </div>
                <div class="form-field">
                    <label>Occupation:</label>
                    <input type="text" name="poccupation" value="<?php echo htmlspecialchars($e_row['poccupation'] ?? ''); ?>" placeholder="e.g. Engineer, Student">
                </div>
                <div class="form-field">
                    <label>BloodGroup:</label>
                    <input type="text" name="pbloodgroup" value="<?php echo htmlspecialchars($e_row['pbloodgroup'] ?? ''); ?>" required>
                </div>
                <div class="form-field">
                    <label>Marital Status:</label>
                    <select name="pmaritalstatus">
                        <option value="" disabled <?php echo empty($e_row['pmaritalstatus']) ? 'selected' : ''; ?> hidden>-- Select --</option>
                        <?php foreach (['Single', 'Married', 'Divorced', 'Widowed'] as $ms): ?>
                            <option value="<?php echo $ms; ?>" <?php echo ($e_row['pmaritalstatus'] ?? '') == $ms ? 'selected' : ''; ?>><?php echo $ms; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-field full-width">
                    <label>Sytomes/Medical History:</label>
                    <textarea name="pmedicalhistory" rows="3" placeholder="Known allergies, past illnesses, ongoing medication..."><?php echo htmlspecialchars($e_row['pmedicalhistory'] ?? ''); ?></textarea>
                </div>
            </div>
            <div style="display:flex; gap:10px; justify-content: flex-end; margin-top: 18px;">
                <a href="patient.php" class="btn-edit">Cancel</a>
                <button type="submit" name="edit_patient_submit" class="filter-btn">Update Details</button>
            </div>
        </form>
    </div>
</div>
<?php endif; endif; ?>

<?php include("includes/show-password.php"); ?>

</body>
</html>