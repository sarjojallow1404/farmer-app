<?php
include("connection.php"); // Database connection

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = intval($_POST['user_id']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    $status = $_POST['status'];
    $password = $_POST['password'];

    // Validate inputs
    if (empty($username) || empty($email) || empty($role) || empty($status)) {
        die("All fields except password are required.");
    }

    // Base SQL
    $sql = "UPDATE users SET username = ?, email = ?, role = ?, status = ?";
    $params = [$username, $email, $role, $status];
    $types = "ssss";

    // If password is provided, hash and update it
    if (!empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $sql .= ", password = ?";
        $params[] = $hashed_password;
        $types .= "s";
    }

    // Finalize SQL
    $sql .= " WHERE user_id = ?";
    $params[] = $user_id;
    $types .= "i";

    // Prepare and execute
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);

    if ($stmt->execute()) {
        header("Location: showaccounts.php?success=1");
        exit;
    } else {
        echo "Error updating user: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    die("Invalid request method.");
}
?>
