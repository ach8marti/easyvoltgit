<?php
session_start();

// Restrict access to admins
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

// Handle delete request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $chargerId = intval($_POST['charger_id']);

    // Retrieve image path before deletion
    $imgSql = "SELECT Image FROM charger WHERE ChargerID = ?";
    $imgStmt = $conn->prepare($imgSql);
    $imgStmt->bind_param('i', $chargerId);
    $imgStmt->execute();
    $imgResult = $imgStmt->get_result();
    $imgRow = $imgResult->fetch_assoc();

    if ($imgRow && file_exists($imgRow['Image'])) {
        unlink($imgRow['Image']); // Delete the image file
    }

    $deleteSql = "DELETE FROM charger WHERE ChargerID = ?";
    $deleteStmt = $conn->prepare($deleteSql);
    $deleteStmt->bind_param('i', $chargerId);
    if ($deleteStmt->execute()) {
        echo "<script>alert('Station deleted successfully.');</script>";
    } else {
        echo "<script>alert('Failed to delete the station.');</script>";
    }
    $deleteStmt->close();
    $imgStmt->close();
}

// Fetch charging stations
$sql = "SELECT * FROM charger";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Charging Stations</title>
    <link rel="stylesheet" href="adminStyle.css">
</head>
<body>
    <header class="navbar">
        <div class="logo">EasyVolt</div>
        <nav>
            <ul>
                <li><a href="admin_dashboard.php">Charger Station</a></li>
                <li><a href="check_reservation.php">Customer's Reservation</a></li>
                <li><a href="admin_logout.php">Logout</a></li>
            </ul>
        </nav>
        <div class="icons">
            <a href="#"><span>👤</span></a>
            <a href="#"><span>⋮</span></a>
        </div>
    </header>

    <main class="container">
        <div class="add-station">
            <a href="add_station.php" class="add-button">+ Add new location</a>
        </div>
        <div class="stations-grid">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="station-card">
                        <img src="<?php echo htmlspecialchars($row['Image']); ?>" alt="<?php echo htmlspecialchars($row['LocationName']); ?>" />
                        <h3><?php echo htmlspecialchars($row['LocationName']); ?></h3>
                        <p><?php echo htmlspecialchars($row['Location']); ?></p>
                        <div class="actions">
                            <a href="edit_station.php?id=<?php echo $row['ChargerID']; ?>" class="edit-button">✏️</a>
                            <form action="admin_dashboard.php" method="POST" class="delete-form" onsubmit="return confirm('Are you sure you want to delete this station?');">
                                <input type="hidden" name="charger_id" value="<?php echo $row['ChargerID']; ?>">
                                <button type="submit" name="delete" class="delete-button">🗑️</button>
                            </form>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align: center;">No stations available. Click "Add new location" to create one.</p>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>

<?php $conn->close(); ?>