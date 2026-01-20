<?php
include("connection.php");
session_start();

$farmer_id = (int)$_POST['farmer_id'];
$first_name = $conn->real_escape_string($_POST['first_name']);
$last_name = $conn->real_escape_string($_POST['last_name']);
$phone = $conn->real_escape_string($_POST['phone']);
$age = (int)$_POST['age'];
$region_id = (int)$_POST['region_id']; // Already matches hardcoded IDs
$district_name = $conn->real_escape_string($_POST['district_name']);
$village_name = $conn->real_escape_string($_POST['village_name']);
$language_id = (int)$_POST['language_id'];
$status = $conn->real_escape_string($_POST['status']);

// ✅ Ensure region exists (map hardcoded IDs to region names)
$gambian_regions = [
    1 => "Banjul",
    2 => "Kanifing",
    3 => "Brikama (West Coast Region)",
    4 => "Mansakonko (Lower River Region)",
    5 => "Kerewan (North Bank Region)",
    6 => "Kuntaur (Central River Region)",
    7 => "Janjanbureh (Central River Region)",
    8 => "Basse (Upper River Region)"
];

$region_name = $conn->real_escape_string($gambian_regions[$region_id]);

// Check if region exists, else insert
$region_sql = "SELECT region_id FROM regions WHERE region_name='$region_name'";
$res = $conn->query($region_sql);
if ($res->num_rows > 0) {
    $region_db_id = $res->fetch_assoc()['region_id'];
} else {
    $conn->query("INSERT INTO regions(region_name) VALUES('$region_name')");
    $region_db_id = $conn->insert_id;
}

// ✅ Find or create district
$district_sql = "SELECT district_id FROM districts WHERE district_name='$district_name' AND region_id=$region_db_id";
$res = $conn->query($district_sql);
if ($res->num_rows > 0) {
    $district_id = $res->fetch_assoc()['district_id'];
} else {
    $conn->query("INSERT INTO districts(district_name, region_id) VALUES('$district_name', $region_db_id)");
    $district_id = $conn->insert_id;
}

// ✅ Find or create village
$village_sql = "SELECT village_id FROM villages WHERE village_name='$village_name' AND district_id=$district_id";
$res = $conn->query($village_sql);
if ($res->num_rows > 0) {
    $village_id = $res->fetch_assoc()['village_id'];
} else {
    $conn->query("INSERT INTO villages(village_name, district_id) VALUES('$village_name', $district_id)");
    $village_id = $conn->insert_id;
}

// ✅ Update farmer record
$update = "UPDATE farmers SET
    first_name='$first_name',
    last_name='$last_name',
    phone='$phone',
    age=$age,
    region_id=$region_db_id,
    district_id=$district_id,
    village_id=$village_id,
    language_id=$language_id,
    status='$status'
    WHERE farmer_id=$farmer_id";

if ($conn->query($update)) {
    $_SESSION['success'] = "Farmer updated successfully.";
    header("Location: editorfarmerslist.php");
exit;
} else {
    $_SESSION['error'] = "Update failed: " . $conn->error;
}


?>
