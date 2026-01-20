<?php
require("connection.php");

if(isset($_GET['region_id'])){
    $region_id = intval($_GET['region_id']);
    echo '<select name="district_id" onchange="loadVillages(this.value)" required>';
    echo '<option value="">Select District</option>';

    $stmt = $conn->prepare("SELECT district_id, district_name FROM districts WHERE region_id=? ORDER BY district_name");
    $stmt->bind_param("i", $region_id);
    $stmt->execute();
    $stmt->bind_result($id, $name);
    while($stmt->fetch()){
        echo "<option value='$id'>$name</option>";
    }
    echo "</select>";

    $stmt->close();
}

?>
