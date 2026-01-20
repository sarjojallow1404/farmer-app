<?php

/* ========= 1. DB CONNECTION ========= */
$host = 'localhost';
$dbUser = 'root';                       // change as needed
$dbPass = 'guide@me';                           // change as needed
$dbName = 'farmers_portal';              // change as needed

$conn = new mysqli($host, $dbUser, $dbPass, $dbName);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

?>