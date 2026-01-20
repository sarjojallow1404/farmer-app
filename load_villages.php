<?php
require("connection.php");

if(isset($_GET['district_id'])){
    $district_id = intval($_GET['district_id']);

    echo '<select name="village_id" required>';
    echo '<option value="">Select Village</option>';

    $stmt = $conn->prepare("SELECT village_id, village_name FROM villages WHERE district_id=? ORDER BY village_name");
    $stmt->bind_param("i", $district_id);
    $stmt->execute();
    $stmt->bind_result($id, $name);
    while($stmt->fetch()){
        echo "<option value='$id'>$name</option>";
    }
    echo "</select>";

    $stmt->close();
}
?>
