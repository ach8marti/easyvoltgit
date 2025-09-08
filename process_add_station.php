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
    // Retrieve and sanitize form data
    $locationName = $conn->real_escape_string($_POST['locationName']);
    $location = $conn->real_escape_string($_POST['location']);
    $chargerType = $conn->real_escape_string($_POST['chargerType']);
    $maxPower = $conn->real_escape_string($_POST['maxPower']);

    // Handle image upload
    $image = $_FILES['image']['name'];
    $targetDir = "uploads/"; // Directory to store uploaded images
    $targetFile = $targetDir . basename($image);
    $uploadOk = true;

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
            // Insert query with the uploaded image
            $sql = "INSERT INTO charger (LocationName, `Location` , ChargerType, MaxPower, `Image`) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssis", $locationName, $location, $chargerType, $maxPower, $targetFile);
        } else {
            echo "<p style='text-align: center; color: red;'>Failed to upload image.</p>";
            $uploadOk = false;
        }
    } else {
        // Insert query without an image
        $sql = "INSERT INTO charger (LocationName, Location, ChargerType, MaxPower) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $locationName, $location, $chargerType, $maxPower);
    }

    // Execute the query if $stmt is set
    if (isset($stmt) && $stmt->execute()) {
        echo "<p style='text-align: center; color: green;'>New station added successfully.</p>";
        header("Location: admin_dashboard.php");
        exit;
    } else {
        echo "<p style='text-align: center; color: red;'>Error adding station: " . $stmt->error . "</p>";
    }

    if (isset($stmt)) {
        $stmt->close();
    }
}

$conn->close();
?>