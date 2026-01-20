<?php

require_once 'session_init.php';

// rest of your page code

session_start();

// Destroy all session data
$_SESSION = [];
session_unset();
session_destroy();

// Redirect to login page
header("Location: index.php");
exit();
?>
