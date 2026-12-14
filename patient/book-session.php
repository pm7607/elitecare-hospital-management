<?php
session_start();
include("../connection.php");

if (!isset($_SESSION['user']) || $_SESSION['usertype'] != 'p') {
    header("Location: ../login.php");
    exit();
}

$useremail = $_SESSION['user'];
$user_stmt = $database->prepare("SELECT pid, pname FROM patient WHERE pemail=?");
$user_stmt->bind_param("s", $useremail);
$user_stmt->execute();
$userfetch = $user_stmt->get_result()->fetch_assoc();
$userid = $userfetch["pid"];
$username = $userfetch["pname"];

// Handle Booking Action
if (isset($_GET['id'])) {
    $scheduleid = intval($_GET['id']);

    // Fetch schedule details
    $sched_stmt = $database->prepare("SELECT * FROM schedule WHERE scheduleid = ?");
    $sched_stmt->bind_param("i", $scheduleid);
    $sched_stmt->execute();
    $schedule_query = $sched_stmt->get_result();
    if ($schedule_query->num_rows > 0) {
        $schedule = $schedule_query->fetch_assoc();
        $docid = $schedule['docid'];
        $scheduledate = $schedule['scheduledate'];
        $nop = $schedule['nop'];

        // Prevent duplicate booking for the exact same session (scheduleid) by the same patient
        $chk_dup = $database->prepare("SELECT appoid FROM appointment WHERE pid = ? AND scheduleid = ? AND (status != 'Cancelled' OR status IS NULL)");
        $chk_dup->bind_param("ii", $userid, $scheduleid);
        $chk_dup->execute();
        $res_dup = $chk_dup->get_result();

        if ($res_dup->num_rows > 0) {
            // Already booked this exact session
            header("Location: schedule.php?booking=already_booked");
            exit();
        }

        if ($nop > 0) {
            // Get appointment number (count existing appointments for this schedule + 1)
            $count_stmt = $database->prepare("SELECT COUNT(*) as total FROM appointment WHERE scheduleid = ? OR (docid = ? AND appodate = ?)");
            $count_stmt->bind_param("iis", $scheduleid, $docid, $scheduledate);
            $count_stmt->execute();
            $app_num_data = $count_stmt->get_result()->fetch_assoc();
            $apponum = $app_num_data['total'] + 1;

            // Insert appointment into database with scheduleid
            $status = 'Confirmed';
            $insert_stmt = $database->prepare("INSERT INTO appointment (pid, apponum, docid, scheduleid, appodate, status) VALUES (?, ?, ?, ?, ?, ?)");
            $insert_stmt->bind_param("iiiiss", $userid, $apponum, $docid, $scheduleid, $scheduledate, $status);
            if ($insert_stmt->execute()) {
                // Decrease slot count in schedule table
                $dec_stmt = $database->prepare("UPDATE schedule SET nop = nop - 1 WHERE scheduleid = ?");
                $dec_stmt->bind_param("i", $scheduleid);
                $dec_stmt->execute();
                
                // Redirect back to schedule page with success message or just schedule.php
                header("Location: schedule.php?booking=success");
                exit();
            }
        } else {
            // No slots available
            header("Location: schedule.php?booking=full");
            exit();
        }
    }
}

// If accessed directly without ID, redirect back
header("Location: schedule.php");
exit();
?>