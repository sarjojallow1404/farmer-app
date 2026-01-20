<?php

require_once 'session_init.php';

// rest of your page code

session_start();
require("connection.php");

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $first     = trim($_POST['first_name']);
    $last      = trim($_POST['last_name']);
    $phone     = trim($_POST['phone']);
    $age       = $_POST['age'];
    $region    = $_POST['region_id'];
    $district  = $_POST['district_id'];
    $village   = $_POST['village_id'];
    $language  = $_POST['language_id'];
    $crops     = $_POST['crop_ids'] ?? []; // multiple crops
    $created_by= $_POST['created_by'];
    $created_at= time();

    $_SESSION['errors'] = []; // clear old errors

    // ✅ Phone validation
    if (!preg_match('/^[0-9]{7}$/', $phone)) {
        $_SESSION['errors']['phone'] = "Phone number must be exactly 7 digits and numeric only.";
    }

    // ✅ If no validation error, check for duplicate phone
    if (empty($_SESSION['errors'])) {
        $check_stmt = $conn->prepare("SELECT farmer_id FROM farmers WHERE phone = ?");
        $check_stmt->bind_param("s", $phone);
        $check_stmt->execute();
        $check_stmt->store_result();

        if($check_stmt->num_rows > 0){
            $_SESSION['errors']['phone'] = "Phone number already exists!";
        }
        $check_stmt->close();
    }

    // ✅ Insert only if no errors
    if (empty($_SESSION['errors'])) {
        $stmt = $conn->prepare("INSERT INTO farmers 
            (first_name, last_name, created_by, phone, age, region_id, district_id, village_id, language_id, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssisiiiiis", 
            $first, $last, $created_by, $phone, $age, $region, $district, $village, $language, $created_at);

        if($stmt->execute()){
            $farmer_id = $stmt->insert_id;

            // Insert crops into pivot table
            if(!empty($crops)){
                $crop_stmt = $conn->prepare("INSERT INTO farmer_crops (farmer_id, crop_id) VALUES (?, ?)");
                foreach($crops as $crop_id){
                    $crop_stmt->bind_param("ii", $farmer_id, $crop_id);
                    $crop_stmt->execute();
                }
                $crop_stmt->close();
            }

            $_SESSION['success'] = "Farmer saved successfully!";
        } else {
            $_SESSION['errors']['general'] = "Error: ".$stmt->error;
        }

        $stmt->close();
    }

    $conn->close();
    header("Location: addfarmer.php");
    exit();
}
?>
