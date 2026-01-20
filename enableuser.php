<?php
include("connection.php"); // Database connection

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $user_id = intval($_GET['id']);

    // Update user status to active
    $sql = "UPDATE users SET status = 'active' WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);

    if ($stmt->execute()) {
        header("Location: showaccounts.php?enabled=1");
        exit;
    } else {
        echo "Error enabling account: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Invalid user ID.";
}

$conn->close();
?>
