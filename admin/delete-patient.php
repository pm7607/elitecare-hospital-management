<?php
session_start();
if (!isset($_SESSION["user"]) || $_SESSION["user"] == "" || $_SESSION['usertype'] != 'a') {
    header("location: ../login.php");
    exit();
}

include("../connection.php");

if (isset($_GET['id'])) {
    $id = $database->real_escape_string($_GET["id"]);
    $p_res = $database->query("SELECT pemail FROM patient WHERE pid='$id'");
    if ($p_row = $p_res->fetch_assoc()) {
        $database->query("DELETE FROM webuser WHERE email='" . $p_row['pemail'] . "'");
    }
    $database->query("DELETE FROM patient WHERE pid='$id'");
}

header("location: patient.php");
exit();