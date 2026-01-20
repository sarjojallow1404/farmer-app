
<?php
// Database configuration
include("connection.php");

// Initialize variables
$errors = [];
$success = false;

// Process form when submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate and sanitize input
    $firstName = trim($_POST['firstName'] ?? '');
    $lastName = trim($_POST['lastName'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $age = intval($_POST['age'] ?? 0);
    $region = trim($_POST['region'] ?? '');
    $district = trim($_POST['district'] ?? '');
    $villageName = trim($_POST['village'] ?? '');
    $languageName = trim($_POST['language'] ?? '');
    
    // For demonstration - in real app, this would come from session
    $createdBy = 1; // Assuming user_id 1 is creating this record
    
    // Basic validation
    if (empty($firstName)) $errors[] = "First name is required";
    if (empty($lastName)) $errors[] = "Last name is required";
    if (empty($phone)) $errors[] = "Phone number is required";
    if ($age < 18 || $age > 120) $errors[] = "Age must be between 18 and 120";
    if (empty($region)) $errors[] = "Region is required";
    if (empty($district)) $errors[] = "District is required";
    if (empty($villageName)) $errors[] = "Village is required";
    if (empty($languageName)) $errors[] = "Language is required";
    
    if (empty($errors)) {
        // Start transaction
        $conn->begin_transaction();
        
        try {
            // 1. Check if village exists, if not insert it
            $villageId = null;
            $stmt = $conn->prepare("SELECT village_id FROM villages WHERE village_name = ?");
            $stmt->bind_param("s", $villageName);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $villageId = $row['village_id'];
            } else {
                $stmt = $conn->prepare("INSERT INTO villages (village_name, district, region) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $villageName, $district, $region);
                $stmt->execute();
                $villageId = $stmt->insert_id;
            }
            
            // 2. Check if language exists, if not insert it
            $languageId = null;
            $stmt = $conn->prepare("SELECT language_id FROM languages WHERE language_name = ?");
            $stmt->bind_param("s", $languageName);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $languageId = $row['language_id'];
            } else {
                $stmt = $conn->prepare("INSERT INTO languages (language_name) VALUES (?)");
                $stmt->bind_param("s", $languageName);
                $stmt->execute();
                $languageId = $stmt->insert_id;
            }
            
            // 3. Insert farmer data
            $createdAt = time();
            $stmt = $conn->prepare("INSERT INTO farmers (created_by, phone, age, village_id, language_id, created_at) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("isiisi", $createdBy, $phone, $age, $villageId, $languageId, $createdAt);
            $stmt->execute();
            
            // Commit transaction
            $conn->commit();
            $success = true;
            
            // Redirect to prevent form resubmission
            header("Location: myprofile.php?success=1");
            exit();
            
        } catch (Exception $e) {
            // Rollback transaction on error
            $conn->rollback();
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
}

// Close connection
$conn->close();
?>