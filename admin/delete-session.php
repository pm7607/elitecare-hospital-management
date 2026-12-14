<?php
session_start();
if (!isset($_SESSION["user"]) || $_SESSION["user"] == "" || $_SESSION['usertype'] != 'a') {
    header("location: ../login.php");
    exit();
}

include("../connection.php");

if (isset($_GET["id"])) {
    $id = $database->real_escape_string($_GET["id"]);
    $database->query("delete from schedule where scheduleid='$id';");
}

header("location: schedule.php");
exit();