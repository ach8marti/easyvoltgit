<?php
session_start();

// Ensure only admin can access this page
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Charging Station</title>
    <link rel="stylesheet" href="eastation.css">
</head>
<body>
    <div class="container">
        <header class="navbar">
            <h1>Charger Station</h1>
            <nav>
                <ul>
                    <li><a href="admin_dashboard.php">Dashboard</a></li>
                    <li><a href="admin_logout.php">Logout</a></li>
                </ul>
            </nav>
        </header>

        <div class="form-container">
            <h2>Add New Charging Station</h2>
            <form action="process_add_station.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="locationName">Location Name:</label>
                    <input type="text" id="locationName" name="locationName" placeholder="Enter station name" required>
                </div>
                <div class="form-group">
                    <label for="location">Address:</label>
                    <textarea id="location" name="location" placeholder="Enter station address" required></textarea>
                </div>
                <div class="form-group">
                    <label for="chargerType">Charger Type:</label>
                    <input type="text" id="chargerType" name="chargerType" placeholder="Enter charger type" required>
                </div>
                <div class="form-group">
                    <label for="maxPower">Max Power (kW):</label>
                    <input type="number" id="maxPower" name="maxPower" placeholder="Enter max power" required>
                </div>
                <div class="form-group">
                    <label for="image">Upload Image:</label>
                    <input type="file" id="image" name="image" accept="image/*" >
                </div>
                <button type="submit" class="btn">Add Station</button>
            </form>
        </div>
    </div>
</body>
</html>