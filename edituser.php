<?php
include("connection.php"); // DB connection

// Check if user ID is passed
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid request.");
}

$user_id = intval($_GET['id']);

// Fetch user data
$sql = "SELECT * FROM users WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("User not found.");
}

$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User Account</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3 class="mb-4 text-primary">Edit User Account</h3>
    <form action="updateuser.php" method="POST" class="card p-4 shadow-sm">
        <input type="hidden" name="user_id" value="<?= $user['user_id'] ?>">

        <div class="row g-3">
            <!-- Full Name -->
            <div class="col-md-6">
                <label class="form-label">Full Name</label>
                <input type="text" class="form-control" name="username" 
                       value="<?= htmlspecialchars($user['username']) ?>" required>
            </div>

            <!-- Email -->
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email" 
                       value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>

            <!-- Role -->
            <div class="col-md-6">
                <label class="form-label">Role</label>
                <select class="form-select" name="role">
                    <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="editor" <?= $user['role'] === 'editor' ? 'selected' : '' ?>>Editor</option>
                </select>
            </div>

            <!-- Status -->
            <div class="col-md-6">
                <label class="form-label">Status</label>
                <select class="form-select" name="status">
                    <option value="active" <?= $user['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="disabled" <?= $user['status'] === 'disabled' ? 'selected' : '' ?>>Disabled</option>
                </select>
            </div>

            <!-- Password -->
            <div class="col-md-12">
                <label class="form-label">New Password (leave blank to keep current)</label>
                <input type="password" class="form-control" name="password">
            </div>
        </div>

        <!-- Buttons -->
        <div class="mt-4 d-flex justify-content-end">
            <a href="showaccounts.php" class="btn btn-secondary me-2">Cancel</a>
            <button type="submit" class="btn btn-success">Update User</button>
        </div>
    </form>
</div>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
