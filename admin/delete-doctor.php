<?php
session_start();
if (!isset($_SESSION["user"]) || $_SESSION["user"] == "" || $_SESSION['usertype'] != 'a') {
    header("location: ../login.php");
    exit();
}

include("../connection.php");

if (isset($_GET['id'])) {
    $id = $database->real_escape_string($_GET["id"]);
    $doc_res = $database->query("SELECT docemail FROM doctor WHERE docid='$id'");
    if ($doc_row = $doc_res->fetch_assoc()) {
        $docemail = $doc_row['docemail'];
        $database->query("DELETE FROM webuser WHERE email='$docemail'");
    }

    $database->query("DELETE FROM doctor WHERE docid='$id'");
}

header("location: doctors.php");
exit();