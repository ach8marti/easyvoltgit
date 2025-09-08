<?php
session_start();

// Ensure only admin can access this script
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

// Database connection
$host = 'localhost';
$dbUsername = 'root';
$dbPassword = 'root';
$dbName = 'easyvolt';

$conn = new mysqli($host, $dbUsername, $dbPassword, $dbName);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the submitted data
    $chargerID = $_POST['chargerID'];
    $locationName = $conn->real_escape_string($_POST['locationName']);
    $location = $conn->real_escape_string($_POST['location']);
    $chargerType = $conn->real_escape_string($_POST['chargerType']);
    $maxPower = $conn->real_escape_string($_POST['maxPower']);

    // Handle image upload if a new file is provided
    $image = $_FILES['image']['name'];
    $targetDir = "uploads/"; // Directory to store uploaded images
    $targetFile = $targetDir . basename($image);
    $uploadOk = true;

    // Check if a new image was uploaded
    if (!empty($image)) {
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        // Allow only certain file formats
        $allowedFormats = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($imageFileType, $allowedFormats)) {
            echo "<p style='text-align: center; color: red;'>Sorry, only JPG, JPEG, PNG, and GIF files are allowed.</p>";
            $uploadOk = false;
        }

        // Move the uploaded file to the target directory
        if ($uploadOk && move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            // Update query with the new image
            $sql = "UPDATE charger SET 
                        LocationName = ?, 
                        Location = ?, 
                        ChargerType = ?, 
                        MaxPower = ?, 
                        Image = ? 
                    WHERE ChargerID = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssi", $locationName, $location, $chargerType, $maxPower, $targetFile, $chargerID);
        } else {
            echo "<p style='text-align: center; color: red;'>Failed to upload image.</p>";
            $uploadOk = false;
        }
    } else {
        // Update query without changing the image
        $sql = "UPDATE charger SET 
                    LocationName = ?, 
                    Location = ?, 
                    ChargerType = ?, 
                    MaxPower = ? 
                WHERE ChargerID = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $locationName, $location, $chargerType, $maxPower, $chargerID);
    }

    // Execute the query
    if ($stmt->execute()) {
        echo "<p style='text-align: center; color: green;'>Station updated successfully.</p>";
        header("Location: admin_dashboard.php");
        exit;
    } else {
        echo "<p style='text-align: center; color: red;'>Error updating station: " . $stmt->error . "</p>";
    }

    $stmt->close();
}

$conn->close();
?>