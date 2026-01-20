<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    $_SESSION['errors'][] = "Please log in to access this page.";
    header("Location: index.php");
    exit;
}
?>
