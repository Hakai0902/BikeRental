<?php
session_start();
include 'db_connect.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_username'])) {
    header("Location: admin_login.php");
    exit();
}

// Check if username is provided
if (!isset($_GET['username'])) {
    echo "Invalid request.";
    exit();
}

$username = $_GET['username'];

// Delete user from database
$sql = "DELETE FROM users WHERE username=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);

if ($stmt->execute()) {
    echo "<p style='color: green;'>User deleted successfully!</p>";
} else {
    echo "<p style='color: red;'>Error deleting user.</p>";
}

// Redirect to dashboard after deletion
header("Location: admin_dashboard.php");
exit();
?>
