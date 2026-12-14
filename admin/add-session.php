<?php
session_start();
if (!isset($_SESSION["user"]) || $_SESSION["user"] == "" || $_SESSION['usertype'] != 'a') {
    header("location: ../login.php");
    exit();
}
include("../connection.php");
date_default_timezone_set('Asia/Kolkata');
$today = date('Y-m-d');
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $database->real_escape_string($_POST["title"]);
    $docid = $database->real_escape_string($_POST["docid"]);
    $nop = $database->real_escape_string($_POST["nop"]);
    $date = $database->real_escape_string($_POST["date"]);
    $time = $database->real_escape_string($_POST["time"]);

    // Backend validation for past dates
    if ($date < $today) {
        $error = '1'; // Past date error message flag
    } else {
        $sql = "INSERT INTO schedule (docid, title, scheduledate, scheduletime, nop) 
                VALUES ('$docid', '$title', '$date', '$time', '$nop')";

        if ($database->query($sql)) {
            header("location: schedule.php?success=1");
            exit();
        } else {
            die("Error: " . $database->error);
        }
    }
}

$page_title = 'Add New Schedule';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Session - EliteCare</title>
    <link rel="stylesheet" href="../css/admin.css">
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
            <div class="card form-container-box">
                <h2>Add New Session</h2>

                <?php
                // Error message print thase jo past date select thase to
                if ($error == '1') {
                    echo '<div class="error-msg">You cannot select a past date! Please choose today or a future date.</div>';
                }
                ?>

                <form action="" method="POST" class="form-grid">
                    <div class="form-group span-2">
                        <label>Session Title:</label>
                        <input type="text" name="title" required placeholder="Session Name">
                    </div>

                    <div class="form-group">
                        <label>Select Doctor:</label>
                        <select name="docid" required>
                            <option value="" disabled selected hidden>-- Choose Doctor --</option>
                            <?php
                            $list_doc = $database->query("select docid, docname from doctor order by docname asc;");
                            while ($row = $list_doc->fetch_assoc()) {
                                echo "<option value='" . $row["docid"] . "'>" . $row["docname"] . "</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Scheduled Date:</label>
                        <!-- min attribute calendar ma aagal ni badhi dates disable kari dese -->
                        <input type="date" name="date" min="<?php echo $today; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Scheduled Time:</label>
                        <input type="time" name="time" required>
                    </div>

                    <div class="form-group">
                        <label>Patient Count (NOP):</label>
                        <input type="number" name="nop" min="1" required placeholder="Max patients allowed">
                    </div>

                    <div class="form-actions span-2">
                        <button type="reset" class="btn-edit">Reset Form</button>
                        <button type="submit" class="filter-btn">Add Session</button>
                    </div>
                </form>
            </div>
        </section>
    </main>
</div>

</body>
</html>