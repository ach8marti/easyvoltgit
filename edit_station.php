<?php
session_start();

// Ensure only admin can access this page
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

// Get station details
$stationId = $_GET['id'] ?? null;
if ($stationId) {
    $stmt = $conn->prepare("SELECT * FROM charger WHERE ChargerID = ?");
    $stmt->bind_param("i", $stationId);
    $stmt->execute();
    $result = $stmt->get_result();
    $station = $result->fetch_assoc();
    $stmt->close();
} else {
    die("Station ID not provided.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Charging Station</title>
    <link rel="stylesheet" href="eastation.css">
</head>
<body>
    <div class="container">
        <header class="navbar">
            <h1>EasyVolt</h1>
            <nav>
                <ul>
                    <li><a href="admin_dashboard.php">Dashboard</a></li>
                    <li><a href="admin_logout.php">Logout</a></li>
                </ul>
            </nav>
        </header>

        <div class="form-container">
            <h2>Edit Charging Station</h2>
            <form action="process_edit_station.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="chargerID" value="<?php echo $station['ChargerID']; ?>">
                <div class="form-group">
                    <label for="locationName">Location Name:</label>
                    <input type="text" id="locationName" name="locationName" value="<?php echo $station['LocationName']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="location">Address:</label>
                    <textarea id="location" name="location" required><?php echo $station['Location']; ?></textarea>
                </div>
                <div class="form-group">
                    <label for="chargerType">Charger Type:</label>
                    <input type="text" id="chargerType" name="chargerType" value="<?php echo $station['ChargerType']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="maxPower">Max Power (kW):</label>
                    <input type="number" id="maxPower" name="maxPower" value="<?php echo $station['MaxPower']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="image">Upload Image:</label>
                    <input type="file" id="image" name="image" accept="image/*">
                    <p>Current Image: <?php echo $station['Image']; ?></p>
                </div>
                <button type="submit" class="btn">Update Station</button>
            </form>
        </div>
    </div>
</body>
</html>