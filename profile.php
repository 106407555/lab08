<?php
session_start();
require_once('settings.php');

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

if (!isset($conn) || !$conn) {
    if (defined('DB_HOST') && defined('DB_USER') && defined('DB_PASS') && defined('DB_NAME')) {
        $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    } else {
        $conn = mysqli_connect('localhost', 'root', '', 'exhibition');
    }
    if (!$conn) {
        die('Database connection failed: ' . mysqli_connect_error());
    }
}

$query = "SELECT username, email FROM user WHERE username = '" . mysqli_real_escape_string($conn, $username) . "'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile Page</title>
</head>
<body>
    <h2>User Profile</h2>
    <?php 
    if (isset($_GET['status']) && $_GET['status'] == 'success') {
        echo "<p style='color:green;'>Profile updated successfully!</p>";
    }
    ?>
    <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>

    <hr>

    <h3>Edit Profile Info</h3>
    <form action="update_profile.php" method="POST">
        <label for="email">Update Email:</label><br>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required><br><br>
        
        <input type="submit" value="Update Profile">
    </form>
</body>
</html>

