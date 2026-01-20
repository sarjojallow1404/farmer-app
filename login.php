<?php

require_once 'session_init.php';

// rest of your page code

session_start();
include("connection.php");

// Sanitize & Validate
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$errors = [];

// Validate email
if (empty($email)) {
    $errors[] = "Email is required.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email format.";
}

// Validate password
if (empty($password)) {
    $errors[] = "Password is required.";
} elseif (strlen($password) < 8) {
    $errors[] = "Password must be at least 8 characters long.";
}

if ($errors) {
    $_SESSION['errors'] = $errors;
    header("Location: index.php");
    exit;
}

// Check user in database
$stmt = $conn->prepare("SELECT user_id, username, email, password, role, status FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $user = $result->fetch_assoc()) {
    if ($user['status'] !== 'active') {
        $_SESSION['errors'][] = "Account is disabled.";
        header("Location: index.php");
        exit;
    }

    if (password_verify($password, $user['password'])) {
        // Successful login
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'admin') {
            header("Location: admin.php");
        } elseif ($user['role'] === 'editor') {
            header("Location: editor.php");
        } else {
            $_SESSION['errors'][] = "Unauthorized role.";
            header("Location: index.php");
        }
        exit;
    } else {
        $_SESSION['errors'][] = "Incorrect password.";
        header("Location: index.php");
        exit;
    }

} else {
    $_SESSION['errors'][] = "No account found with that email.";
    header("Location: index.php");
    exit;
}
?>
