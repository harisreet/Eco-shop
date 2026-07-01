<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}


if (!isset($_GET['id'])) {
    die("User ID not provided.");
}

$user_id = intval($_GET['id']);


if ($user_id == $_SESSION['user_id']) {
    die("You cannot delete your own account.");
}

$stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);

if ($stmt->execute()) {
    echo "<p style='color:green;'>User deleted successfully.</p>";
    echo "<a href='dashboard.php'>Go back to Dashboard</a>";
} else {
    echo "<p style='color:red;'>Error deleting user: " . $stmt->error . "</p>";
}

$stmt->close();
$conn->close();
?>
