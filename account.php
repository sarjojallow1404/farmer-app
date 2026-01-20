<?php

require_once 'session_init.php';

// rest of your page code

session_start();
include("connection.php");

$fullname = trim($_POST['fullname'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$role     = $_POST['role'] ?? ''; // From updated form dropdown

$errors = [];

/* ========= VALIDATIONS ========= */
if ($fullname === '' || $email === '' || $password === '' || $role === '') {
    $errors[] = 'All fields are required.';
}

if (strlen($fullname) < 2 || strlen($fullname) > 75) {
    $errors[] = 'Full name must be 2-75 characters long.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Invalid email format.';
}

if (strlen($password) < 8) { 
    $errors[] = 'Password should not be less than 8 characters.';
}

if (!in_array($role, ['admin', 'editor'])) {
    $errors[] = 'Invalid role selected.';
}

/* ========= UNIQUE USERNAME / EMAIL ========= */
if (empty($errors)) {
    $chk = $conn->prepare('SELECT user_id FROM users WHERE username = ? OR email = ? LIMIT 1');
    $chk->bind_param('ss', $fullname, $email);
    $chk->execute();
    $chk->store_result();

    if ($chk->num_rows > 0) {
        $errors[] = 'Username or Email already exists.';
    }
    $chk->close();
}

/* ========= RETURN ERRORS ========= */
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header('Location: createaccount.php');
    exit;
}

/* ========= INSERT USER ========= */
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$status     = 'active';
$created_at = time();

$ins = $conn->prepare(
    'INSERT INTO users (username, email, password, role, status, created_at)
     VALUES (?, ?, ?, ?, ?, ?)'
);
$ins->bind_param('sssssi', $fullname, $email, $hashedPassword, $role, $status, $created_at);

if ($ins->execute()) {
    $_SESSION['success'] = 'User registered successfully!';
} else {
    $_SESSION['errors'] = ['Database error: ' . $conn->error];
}

$ins->close();
$conn->close();

/* ========= REDIRECT ========= */
header('Location: createaccount.php');
exit;
?>
