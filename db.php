<?php
$conn = mysqli_connect("localhost", "root", "", "hospital_db");

if (!$conn) {
    die("Database connection failed");
}
session_start();
?>
