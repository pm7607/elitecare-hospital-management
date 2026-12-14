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

$search_result = null;
if(isset($_POST['search']) && !empty($_POST['search'])){
    $search = trim($_POST['search']);
    $like = "%" . $search . "%";
    $search_stmt = $database->prepare("SELECT * FROM patient WHERE pname LIKE ? OR pemail LIKE ?");
    $search_stmt->bind_param("ss", $like, $like);
    $search_stmt->execute();
    $search_result = $search_stmt->get_result();
}

// Counts
$count_stmt = $database->prepare("SELECT * FROM appointment WHERE docid=?");
$count_stmt->bind_param("i", $docid);
$count_stmt->execute();
$appt_count = $count_stmt->get_result()->num_rows;

$pending_status = 'Pending';
$pending_stmt = $database->prepare("SELECT * FROM appointment WHERE docid=? AND status=?");
$pending_stmt->bind_param("is", $docid, $pending_status);
$pending_stmt->execute();
$pending_count = $pending_stmt->get_result()->num_rows;

$patient_stmt = $database->prepare("SELECT DISTINCT pid FROM appointment WHERE docid=?");
$patient_stmt->bind_param("i", $docid);
$patient_stmt->execute();
$patient_count = $patient_stmt->get_result()->num_rows;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard - EliteCare</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Base body layout style */
        body {
            margin: 0;
            font-family: var(--font, sans-serif);
            background: var(--bg-page, #f8fafc);
            color: var(--text-body, #334155);
            -webkit-font-smoothing: antialiased;
        }

        /* Dashboard container style: sidebar + main content side by side */
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 260px;
            background: #0f172a;
            color: #ffffff;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
        }

        .sidebar a, .sidebar span, .sidebar i {
            color: #ffffff !important;
        }

        /* Brand Logo Text Style */
        .brand-title {
            font-size: 22px;
            font-weight: 800;
            color: #ffffff;
            text-decoration: none;
            letter-spacing: 0.5px;
        }

        .brand-title .care-text {
            color: #2563eb !important; /* Care શબ્દ માટે સુંદર બ્લુ કલર */
        }

        /* Main content area style */
        .main-content {
            flex: 1;
            background: var(--bg-page, #f8fafc);
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        /* Top Bar / Header Styling */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #0f172a !important;
            color: #ffffff !important;
            padding: 16px 32px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.22);
            width: 100%;
            box-sizing: border-box;
            border-bottom: 1px solid #1e293b;
            border-radius: 0 !important;
        }

        .top-bar h1, .top-bar h2, .top-bar h3, .top-bar span, .top-bar a, .top-bar div {
            color: #ffffff !important;
        }

        .top-bar i {
            color: #38bdf8 !important;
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

        /* Content body wrapper */
        .content-body {
            padding: 36px 44px;
            max-width: 100%;
            width: 100%;
            margin: 0;
            box-sizing: border-box;
        }

        /* Stat cards grid style */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .card {
            padding: 22px 24px;
            border-radius: 12px;
            color: white;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
        }

        .card h3 {
            font-size: 30px;
            font-weight: 800;
            margin: 0 0 4px;
            letter-spacing: -0.5px;
        }

        .card p {
            margin: 0;
            font-size: 13px;
            font-weight: 600;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        /* Banner section style */
        .banner {
            background-image: linear-gradient(120deg, rgba(15, 23, 42, 0.88), rgba(15, 23, 42, 0.55)),
                url('https://media.post.rvohealth.io/wp-content/uploads/2020/08/Doctors_For_Men-732x549-thumbnail.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            padding: 60px 56px;
            border-radius: 12px;
            margin-bottom: 30px;
            color: #fff;
            min-height: 420px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .banner h1 {
            font-size: 38px;
            font-weight: 800;
            margin: 0 0 6px;
            letter-spacing: -0.5px;
        }

        .banner p {
            color: rgba(255,255,255,0.85);
            font-size: 15.5px;
            max-width: 480px;
        }

        /* Rounded Search bar Container */
        .search-container {
            display: flex;
            align-items: center;
            max-width: 480px;
            width: 100%;
            margin: 22px 0 4px;
            background: #ffffff;
            border-radius: 12px; /* Container corners */
            padding: 6px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        .search-container input {
            flex: 1;
            border: none;
            padding: 10px 16px;
            outline: none;
            font-size: 14.5px;
            color: #334155;
            background: transparent;
        }

        /* Rounded Search Button with Icon */
        .search-container button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 10px; /* Rounded corners for search icon button */
            cursor: pointer;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease-in-out;
        }

        .search-container button:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        /* Search results table style */
        .search-results {
            background: #ffffff;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-top: 18px;
            color: #334155;
        }

        .search-results h3 {
            margin: 0 0 4px;
            color: #0f172a;
            font-size: 15px;
        }

        .search-results table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 14px;
        }

        .search-results th {
            background: #0f172a;
            color: #ffffff;
            padding: 12px 15px;
            text-align: left;
            font-size: 12.5px;
            text-transform: uppercase;
        }

        .search-results td {
            padding: 14px 15px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
            color: #334155;
        }

        /* Responsive Design Adjustments */
        @media (max-width: 1024px) {
            .stat-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .dashboard-container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .content-body {
                padding: 20px 16px;
            }

            .banner {
                padding: 30px 20px;
                min-height: auto;
            }

            .stat-grid {
                grid-template-columns: 1fr;
            }

            .top-bar {
                padding: 12px 16px;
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
        <!-- Sidebar -->
        <?php include('sidebar.php'); ?>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Sticky Top Bar -->
            <div class="top-bar">
                <h3 style="margin: 0; font-size: 18px; font-weight: 700;">Doctor Dashboard</h3>
                <div class="top-bar-right">
                    <div class="date-badge"><i class="fa fa-calendar-alt"></i> <?php echo date('d F Y'); ?></div>
                    <a href="profile.php" class="icon-btn" title="My Profile"><i class="fas fa-user"></i></a>
                    <a href="../logout.php" class="icon-btn logout" title="Logout"><i class="fas fa-sign-out-alt"></i></a>
                </div>
            </div>

            <div class="content-body">
                <!-- Banner Section with Search -->
                <div class="banner">
                    <h1>Welcome!</h1>
                    <h1>Dr. <?php echo htmlspecialchars($username); ?></h1>
                    <p>Manage appointments, connect with patients, and provide better care.</p>

                    <!-- Search bar -->
                    <form method="POST" class="search-container">
                        <input type="text" name="search" placeholder="Search by name, email..." value="<?php echo isset($_POST['search']) ? htmlspecialchars($_POST['search']) : ''; ?>">
                        <button type="submit"><i class="fas fa-search"></i></button>
                    </form>

                    <!-- Table to display search results -->
                    <?php if(isset($search_result)): ?>
                        <div class="search-results">
                            <h3>Search Results:</h3>
                            <?php if($search_result->num_rows > 0): ?>
                                <div class="table-responsive">
                                    <table class="session-table">
                                        <thead>
                                            <tr><th>Name</th><th>Email</th><th>Phone</th></tr>
                                        </thead>
                                        <tbody>
                                            <?php while($row = $search_result->fetch_assoc()): ?>
                                                <tr>
                                                    <td data-label="Name"><strong><?php echo htmlspecialchars($row['pname']); ?></strong></td>
                                                    <td data-label="Email"><?php echo htmlspecialchars($row['pemail']); ?></td>
                                                    <td data-label="Phone"><?php echo htmlspecialchars($row['ptel']); ?></td>
                                                </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <p style="color: #64748b; margin-top: 10px;">No patient found.</p>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Stat Cards Grid -->
                <div class="stat-grid">
                    <div class="card" style="background:linear-gradient(135deg,#3b82f6,#2563eb);">
                        <h3><?php echo $appt_count; ?></h3>
                        <p>Appointments</p>
                    </div>
                    <div class="card" style="background:linear-gradient(135deg,#22c55e,#16a34a);">
                        <h3><?php echo $database->query("SELECT * FROM patient")->num_rows; ?></h3>
                        <p>Patients</p>
                    </div>
                    <div class="card" style="background:linear-gradient(135deg,#6366f1,#4f46e5);">
                        <?php
                        $session_stmt = $database->prepare("SELECT * FROM schedule WHERE docid=?");
                        $session_stmt->bind_param("i", $docid);
                        $session_stmt->execute();
                        $session_count = $session_stmt->get_result()->num_rows;
                        ?>
                        <h3><?php echo $session_count; ?></h3>
                        <p>Sessions</p>
                    </div>
                    <div class="card" style="background:linear-gradient(135deg,#f59e0b,#d97706);">
                        <h3><?php echo $pending_count; ?></h3>
                        <p>Requests</p>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>

</html>