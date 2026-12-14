<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION["user"]) || $_SESSION["user"] == "" || $_SESSION['usertype'] != 'a') {
    header("location: ../login.php");
    exit();
}

include("../connection.php");
date_default_timezone_set('Asia/Kolkata');
$today = date('Y-m-d');

$keyword = isset($_GET["doctor_search"]) ? trim($_GET["doctor_search"]) : '';
$selected_specialty = isset($_GET["specialty_filter"]) ? trim($_GET["specialty_filter"]) : '';

// Query build karva mate logic
$sql = "SELECT * FROM doctor WHERE 1=1";
$params = [];
$types = "";

if ($keyword !== '') {
    $sql .= " AND (docname LIKE ? OR docemail LIKE ?)";
    $searchTerm = "%" . $keyword . "%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= "ss";
}

if ($selected_specialty !== '' && $selected_specialty !== 'all') {
    $sql .= " AND specialties = ?";
    $params[] = $selected_specialty;
    $types .= "s";
}

$sql .= " ORDER BY docid DESC";

$stmt =$database->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$page_title = 'Doctors';
// Top bar ma khali search bar rakhyo chhe
$header_extra = '
    <div class="search-form-container">
        <form action="doctors.php" method="get" class="search-form" style="display: flex; gap: 10px; align-items: center;">
            <input type="search" name="doctor_search" class="search-bar" placeholder="Search Doctor" value="' . htmlspecialchars($keyword) . '">
            <button type="submit" class="search-submit">Search</button>
        </form>
    </div>';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Doctors - EliteCare</title>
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
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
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

            <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
                <div class="alert alert-success">✔️ Doctor details updated successfully!</div>
            <?php endif; ?>

            <div class="action-row">
                <h3 class="heading-main12">All Doctors</h3>
                <div class="action-controls" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                    <form action="doctors.php" method="get" class="search-form" style="display: flex; gap: 8px; flex: 1; min-width: 200px;">
                        <input type="search" name="doctor_search" class="search-bar" placeholder="Search Doctor..." value="<?php echo htmlspecialchars($keyword); ?>" style="padding: 8px 12px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 14px; width: 100%;">
                        <button type="submit" class="search-submit" style="padding: 8px 14px; background: #2563eb; color: #fff; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;">Search</button>
                    </form>
                    <div style="display: flex; gap: 8px; align-items: center;">
                        <button type="button" class="filter-icon-btn" onclick="openFilterModal()">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        <a href="add-new.php" class="add-btn">+ Add New</a>
                    </div>
                </div>
            </div>

            <p class="session-count">Total: <?php echo $result->num_rows; ?></p>

            <div class="table-container">
                <div class="table-responsive">
<table class="session-table">
                    <thead>
                        <tr>
                            <th>Doctor Name</th>
                            <th>Email</th>
                            <th>Specialties</th>
                            <th>Events</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php
                            while ($row = $result->fetch_assoc()):
                                $docid = $row["docid"];
                                $spe = $row["specialties"];

                                $spcil_res = $database->query("SELECT sname FROM specialties WHERE id='$spe'");
                                $spcil_array = $spcil_res->fetch_assoc();
                                $spcil_name = $spcil_array ? $spcil_array["sname"] : "None";
                            ?>
                                <tr>
                                    <td data-label="Doctor Name"><strong><?php echo htmlspecialchars($row["docname"]); ?></strong></td>
                                    <td data-label="Email"><?php echo htmlspecialchars($row["docemail"]); ?></td>
                                    <td data-label="Specialty"><span class="badge"><?php echo htmlspecialchars($spcil_name); ?></span></td>
                                    <td data-label="Actions" class="btn-actions-group-td">
                                        <a href="view-doctor.php?id=<?php echo $row['docid']; ?>" class="act-btn-view" title="View Doctor Details"><i class="fas fa-eye"></i> View</a>
                                        <a href="edit-doctor.php?id=<?php echo $row['docid']; ?>" class="act-btn-edit" title="Edit Doctor"><i class="fas fa-pen-to-square"></i> Edit</a>
                                        <a href="delete-doctor.php?id=<?php echo $row['docid']; ?>" onclick="return confirm('Are you sure you want to remove this doctor account?')" class="act-btn-del" title="Remove Doctor"><i class="fas fa-trash-can"></i> Remove</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" style="text-align:center; padding:30px; color:var(--text-secondary);">
                                    We couldn't find anything related to your keywords! <br><br>
                                    <a href="doctors.php" class="add-btn">Show all Doctors</a>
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
        <h3 style="margin-top: 0; margin-bottom: 15px; font-size: 18px;">Filter by Specialty</h3>
        <form action="doctors.php" method="get">
            <div style="margin-bottom: 15px;">
                <select name="specialty_filter" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #cbd5e1;">
                    <option value="all">All Specialties</option>
                    <?php
                    $spec_res = $database->query("SELECT id, sname FROM specialties");
                    while ($spec_row = $spec_res->fetch_assoc()) {
                        $sel = ($selected_specialty == $spec_row['id']) ? 'selected' : '';
                        echo '<option value="' . $spec_row['id'] . '" ' . $sel . '>' . htmlspecialchars($spec_row['sname']) . '</option>';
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

<script>
    function openFilterModal() {
        document.getElementById('filterModal').style.display = 'flex';
    }
    function closeFilterModal() {
        document.getElementById('filterModal').style.display = 'none';
    }
    // Baahar click karvathi modal close thai jai te mate
    window.onclick = function(event) {
        var modal = document.getElementById('filterModal');
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    }
</script>

</body>
</html>