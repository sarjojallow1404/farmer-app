<?php
include("connection.php");

if (!isset($_GET['id'])) {
    die("User ID not provided.");
}

$user_id = (int) $_GET['id'];

// Get current status
$sql = "SELECT status FROM users WHERE user_id = $user_id LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    die("User not found.");
}

$row = $result->fetch_assoc();
$current_status = $row['status'];

// Toggle status
$new_status = ($current_status === 'active') ? 'disabled' : 'active';

$update_sql = "UPDATE users SET status = '$new_status' WHERE user_id = $user_id";

if ($conn->query($update_sql) === TRUE) {
    // Redirect back to accounts page with a success message
    header("Location: showaccounts.php?message=User status updated successfully");
    exit;
} else {
    echo "Error updating user status: " . $conn->error;
}

$conn->close();
?>
