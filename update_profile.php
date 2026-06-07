<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Profile</title>
</head>
<body>
<?php
session_start();
require_once('settings.php');

if (!isset($conn)) {
    $conn = mysqli_connect('localhost', 'root', '', 'exhibition');
    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }
}

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_SESSION['username'];
    $new_email = mysqli_real_escape_string($conn, $_POST['email']);

    $query = "UPDATE user SET email = '$new_email' WHERE username = '$username'";
    
    if (mysqli_query($conn, $query)) {
        header("Location: profile.php?status=success");
        exit();
    } else {
        echo "Error updating database: " . mysqli_error($conn);
    }
}
?>
</body>
</html>