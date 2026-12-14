<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['usertype'] != 'a') {
    header("Location: ../login.php");
    exit();
}
include("../connection.php");

date_default_timezone_set('Asia/Kolkata');
$today = date('Y-m-d');

$patientrow = $database->query("SELECT * FROM patient");
$doctorrow = $database->query("SELECT * FROM doctor");

$appointmentrow = $database->query(
    "SELECT * FROM appointment WHERE appodate >= '$today'"
);

$schedulerow = $database->query(
    "SELECT * FROM schedule WHERE scheduledate = '$today'"
);

$page_title = 'Dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/admin.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <title>Admin Dashboard - EliteCare</title>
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
            <h2 class="status-section-title">Status</h2>

            <section class="metrics-grid">
                <div class="metric-card">
                    <div class="metric-content">
                        <div class="metric-value"><?php echo $doctorrow ? $doctorrow->num_rows : 0; ?></div>
                        <div class="metric-label">Doctors</div>
                    </div>
                    <div class="metric-icon">🩺</div>
                </div>

                <div class="metric-card">
                    <div class="metric-content">
                        <div class="metric-value"><?php echo $patientrow ? $patientrow->num_rows : 0; ?></div>
                        <div class="metric-label">Patients</div>
                    </div>
                    <div class="metric-icon">🧑‍🤝‍🧑</div>
                </div>

                <div class="metric-card">
                    <div class="metric-content">
                        <div class="metric-value"><?php echo $appointmentrow ? $appointmentrow->num_rows : 0; ?></div>
                        <div class="metric-label">New Bookings</div>
                    </div>
                    <div class="metric-icon">📅</div>
                </div>

                <div class="metric-card">
                    <div class="metric-content">
                        <div class="metric-value"><?php echo $schedulerow ? $schedulerow->num_rows : 0; ?></div>
                        <div class="metric-label">Today's Sessions</div>
                    </div>
                    <div class="metric-icon">🗓️</div>
                </div>
            </section>

            <div class="dashboard-tables-container">
                <div class="table-card">
                    <h3>Upcoming Appointments</h3>
                    <p>Quick access to upcoming appointments.</p>
                    <div class="table-responsive">
<table>
                        <thead>
                            <tr>
                                <th>Number</th>
                                <th>Patient</th>
                                <th>Doctor</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $upcoming_app_sql = "SELECT appointment.apponum, patient.pname, doctor.docname 
                                                FROM appointment 
                                                LEFT JOIN patient ON appointment.pid = patient.pid 
                                                LEFT JOIN doctor ON appointment.docid = doctor.docid 
                                                WHERE appointment.appodate >= '$today' 
                                                ORDER BY appointment.appodate ASC LIMIT 5";
                            $upcoming_app_res = $database->query($upcoming_app_sql);
                            if ($upcoming_app_res && $upcoming_app_res->num_rows > 0) {
                                while ($app_row = $upcoming_app_res->fetch_assoc()) {
                                    echo "<tr>
                                        <td>#" . htmlspecialchars($app_row['apponum']) . "</td>
                                        <td>" . htmlspecialchars($app_row['pname'] ?? 'Guest Patient') . "</td>
                                        <td>Dr. " . htmlspecialchars($app_row['docname'] ?? 'Unassigned') . "</td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='3' style='text-align:center; color:#64748b; padding:15px;'>No upcoming appointments</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
</div>
                    <a href="appointment.php" class="card-link">Show all Appointments</a>
                </div>

                <div class="table-card">
                    <h3>Upcoming Sessions</h3>
                    <p>Quick access to sessions scheduled soon.</p>
                    <div class="table-responsive">
<table>
                        <thead>
                            <tr>
                                <th>Session Title</th>
                                <th>Doctor</th>
                                <th>Date & Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $upcoming_sess_sql = "SELECT schedule.title, doctor.docname, schedule.scheduledate, schedule.scheduletime 
                                                 FROM schedule 
                                                 LEFT JOIN doctor ON schedule.docid = doctor.docid 
                                                 WHERE schedule.scheduledate >= '$today' 
                                                 ORDER BY schedule.scheduledate ASC LIMIT 5";
                            $upcoming_sess_res = $database->query($upcoming_sess_sql);
                            if ($upcoming_sess_res && $upcoming_sess_res->num_rows > 0) {
                                while ($sess_row = $upcoming_sess_res->fetch_assoc()) {
                                    echo "<tr>
                                        <td>" . htmlspecialchars($sess_row['title']) . "</td>
                                        <td>Dr. " . htmlspecialchars($sess_row['docname'] ?? 'Unassigned') . "</td>
                                        <td>" . htmlspecialchars($sess_row['scheduledate']) . " (" . htmlspecialchars(substr($sess_row['scheduletime'], 0, 5)) . ")</td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='3' style='text-align:center; color:#64748b; padding:15px;'>No upcoming sessions</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
</div>
                    <a href="schedule.php" class="card-link">Show all Sessions</a>
                </div>
            </div>
        </section>
    </main>
</div>

</body>
</html>