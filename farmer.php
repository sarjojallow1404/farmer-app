<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'session_init.php';


include("connection.php");
session_start();

// ✅ Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['errors'][] = "You must be logged in to register a farmer.";
    header("Location: login.php");
    exit;
}

$created_by = (int)$_SESSION['user_id'];

// ✅ Retrieve and sanitize form inputs
$first_name = trim($_POST['firstName']);
$last_name = trim($_POST['lastName']);
$phone = trim($_POST['phone']);
$age = (int)$_POST['age'];
$region_name = trim($_POST['region']);
$district_name = trim($_POST['district']);
$village_name = trim($_POST['village']);
$language_name = trim($_POST['language']);
$created_at = time();

$conn->begin_transaction();

try {
    /* -------------------------
       1. REGION
    ------------------------- */
    $stmt = $conn->prepare("SELECT region_id FROM regions WHERE region_name = ?");
    $stmt->bind_param("s", $region_name);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($region_id);
        $stmt->fetch();
    } else {
        $insert = $conn->prepare("INSERT INTO regions (region_name) VALUES (?)");
        $insert->bind_param("s", $region_name);
        $insert->execute();
        $region_id = $insert->insert_id;
        $insert->close();
    }
    $stmt->close();

    /* -------------------------
       2. DISTRICT
    ------------------------- */
    $stmt = $conn->prepare("SELECT district_id FROM districts WHERE district_name = ? AND region_id = ?");
    $stmt->bind_param("si", $district_name, $region_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($district_id);
        $stmt->fetch();
    } else {
        $insert = $conn->prepare("INSERT INTO districts (district_name, region_id) VALUES (?, ?)");
        $insert->bind_param("si", $district_name, $region_id);
        $insert->execute();
        $district_id = $insert->insert_id;
        $insert->close();
    }
    $stmt->close();

    /* -------------------------
       3. VILLAGE
    ------------------------- */
    $stmt = $conn->prepare("SELECT village_id FROM villages WHERE village_name = ? AND district_id = ?");
    $stmt->bind_param("si", $village_name, $district_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($village_id);
        $stmt->fetch();
    } else {
        $insert = $conn->prepare("INSERT INTO villages (village_name, district_id) VALUES (?, ?)");
        $insert->bind_param("si", $village_name, $district_id);
        $insert->execute();
        $village_id = $insert->insert_id;
        $insert->close();
    }
    $stmt->close();

    /* -------------------------
       4. LANGUAGE
    ------------------------- */
    $stmt = $conn->prepare("SELECT language_id FROM languages WHERE language_name = ?");
    $stmt->bind_param("s", $language_name);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($language_id);
        $stmt->fetch();
    } else {
        $insert = $conn->prepare("INSERT INTO languages (language_name) VALUES (?)");
        $insert->bind_param("s", $language_name);
        $insert->execute();
        $language_id = $insert->insert_id;
        $insert->close();
    }
    $stmt->close();

    /* -------------------------
       5. INSERT FARMER
    ------------------------- */
    $stmt = $conn->prepare("INSERT INTO farmers (
        first_name, last_name, created_by, phone, age,
        region_id, district_id, village_id, language_id,
        status, created_at
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'active', ?)");

    $stmt->bind_param(
        "sssisiiiii",
        $first_name, $last_name, $created_by, $phone, $age,
        $region_id, $district_id, $village_id, $language_id,
        $created_at
    );

    if (!$stmt->execute()) {
        throw new Exception("Failed to insert farmer: " . $stmt->error);
    }

    $stmt->close();
    $conn->commit();

    $_SESSION['success_message'] = "Farmer registered successfully!";
} catch (Exception $e) {
    $conn->rollback();
    $_SESSION['errors'][] = $e->getMessage();
}

$conn->close();

// Redirect back to form
header("Location: addfarmer.php");
exit;
?>
