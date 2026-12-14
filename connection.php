<?php
$database = new mysqli("localhost", "root", "", "elite");

if ($database->connect_error) {
    die("Connection failed: " . $database->connect_error);
}

$conn = $database;
?>