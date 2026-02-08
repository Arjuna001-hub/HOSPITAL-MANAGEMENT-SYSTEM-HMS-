<?php
include "db.php";

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn,
    "SELECT * FROM users WHERE username='$username' AND password='$password'");

if (mysqli_num_rows($query) == 1) {
    $user = mysqli_fetch_assoc($query);
    $_SESSION['user'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    header("Location: dashboard.php");
} else {
    echo "Invalid Login";
}
?>
