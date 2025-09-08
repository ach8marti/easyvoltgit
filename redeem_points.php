<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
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

// Settings for redemption
$pointsRequired = 5; // Points required for redemption

// Get logged-in user's ID
$userId = $_SESSION['user_id'];

// Fetch current points
$sql = "SELECT Points FROM membership WHERE UserID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if ($row && $row['Points'] >= $pointsRequired) {
    // Deduct points and generate a unique discount code
    $newPoints = $row['Points'] - $pointsRequired;
    $discountCode = strtoupper(substr(uniqid("FREE"), 0, 10)); // Short code to fit database

    $updateSql = "UPDATE membership SET Points = ?, DiscountCode = ? WHERE UserID = ?";
    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->bind_param('isi', $newPoints, $discountCode, $userId);

    if ($updateStmt->execute()) {
        header("Location: membership_page.php?redeem_status=success&code=$discountCode");
        exit;
    } else {
        header("Location: membership_page.php?redeem_status=error");
        exit;
    }

    $updateStmt->close();
} else {
    header("Location: membership_page.php?redeem_status=insufficient");
    exit;
}

$stmt->close();
$conn->close();
?>