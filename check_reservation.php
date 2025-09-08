<?php
session_start();

// Redirect to login page if the user is not logged in as admin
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
    die("Connection failed: " . $conn->connect_error);
}

// Query to fetch all reservations with user and charger details
$sql = "SELECT 
            r.ReservationID,
            u.UserName AS CustomerName, 
            c.LocationName, 
            c.Image, 
            r.ResDateTime 
        FROM 
            reservations r
        JOIN 
            user u ON r.UserID = u.UserID
        JOIN 
            charger c ON r.ChargerID = c.ChargerID
        ORDER BY 
            r.ResDateTime ASC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Reservations</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
        }

        .navbar {
            background-color: #000;
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
        }

        .navbar .logo {
            font-size: 24px;
            font-weight: bold;
        }

        .navbar nav ul {
            list-style: none;
            display: flex;
            margin: 0;
            padding: 0;
        }

        .navbar nav ul li {
            margin: 0 15px;
        }

        .navbar nav ul li a {
            text-decoration: none;
            color: #fff;
            font-weight: 500;
        }

        .navbar .icons span {
            font-size: 20px;
            margin-left: 10px;
            cursor: pointer;
        }

        .reservations-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
            text-align: center;
        }

        .reservations-container h1 {
            font-size: 32px;
            margin-bottom: 20px;
            color: #333;
        }

        .reservation-card {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 20px;
            margin: 10px auto;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 800px;
        }

        .reservation-card img {
            width: 150px;
            height: 100px;
            border-radius: 8px;
            object-fit: cover;
        }

        .reservation-details {
            flex: 1;
            margin-left: 20px;
            text-align: left;
        }

        .reservation-details h3 {
            margin: 0 0 10px 0;
            font-size: 20px;
            color: #333;
        }

        .reservation-details p {
            margin: 5px 0;
            font-size: 14px;
            color: #666;
        }

        .no-reservations {
            font-size: 20px;
            color: #666;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <header class="navbar">
        <div class="logo">EasyVolt</div>
        <nav>
            <ul>
                <li><a href="admin_dashboard.php">Charger Station</a></li>
                <li><a href="check_reservation.php" class="active">Customer’s Reservation</a></li>
            </ul>
        </nav>
        <div class="icons">
            <span>👤</span>
            <span>⋮</span>
        </div>
    </header>

    <!-- Main Content -->
    <div class="reservations-container">
        <h1>Customer Reservations</h1>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="reservation-card">
                    <img src="<?php echo $row['Image']; ?>" alt="<?php echo $row['LocationName']; ?>" class="station-image">
                    <div class="reservation-details">
                        <h3><?php echo htmlspecialchars($row['CustomerName']); ?></h3>
                        <p><strong>Location:</strong> <?php echo htmlspecialchars($row['LocationName']); ?></p>
                        <p><strong>Reservation Time:</strong> <?php echo date('H:i', strtotime($row['ResDateTime'])); ?> - <?php echo date('H:i', strtotime('+1 hour', strtotime($row['ResDateTime']))); ?></p>
                        <p><strong>Date:</strong> <?php echo date('d-m-Y', strtotime($row['ResDateTime'])); ?></p>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="no-reservations">No reservations found.</p>
        <?php endif; ?>
    </div>
</body>
</html>

<?php
$conn->close();
?>