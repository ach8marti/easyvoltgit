<?php
session_start();

$username = $_SESSION['username'] ?? 'Guest';

// Redirect to login page if the user is not logged in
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
    die("Connection failed: " . $conn->connect_error);
}

// Get the logged-in user's ID
$userId = $_SESSION['user_id'];

// Query to fetch reservations for the logged-in user
$sql = "SELECT 
            c.LocationName, 
            c.Image, 
            r.ResDateTime 
        FROM 
            charger c 
        JOIN 
            reservations r 
        ON 
            c.ChargerID = r.ChargerID 
        WHERE 
            r.UserID = $userId
        ORDER BY 
            r.ResDateTime ASC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Reservations</title>
    <link rel="stylesheet" href="reservationstyle.css">
</head>
    <style>
        /* Dropdown Menu Styling */
        .icons {
            position: relative;
            display: inline-block;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            top: 30px;
            right: 0;
            background-color: black;
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
            min-width: 160px;
            z-index: 1;
            border-radius: 5px;
        }

        .dropdown-menu a {
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            color: black;
        }

        .dropdown-menu a:hover {
            background-color: #ddd;
        }

        /* Styling for the ⋮ icon */
        .menu-btn {
            font-size: 24px;
            cursor: pointer;
        }
    </style>
<body>
    <!-- Navigation Bar -->
    <header class="navbar">
        <div class="logo">EasyVolt</div>
        <nav>
            <ul>
                <li><a href="charger_station.php">Charger Station</a></li>
                <li><a href="your_reservation.php">Your Reservation</a></li>
                <li><a href="membership_page.php" class="active">Membership</a></li>
            </ul>
        </nav>
        <div class="icons">
            <a href="#"><span>👤 <?php echo htmlspecialchars($username); ?></span></a>
            <!-- Menu button -->
            <span class="menu-btn" onclick="toggleMenu()">⋮</span>
            <!-- Dropdown Menu -->
            <div class="dropdown-menu" id="menu">
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <div class="reservations-container">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="reservation-card">
                    <img src="<?php echo $row['Image']; ?>" alt="<?php echo $row['LocationName']; ?>" class="station-image">
                    <h3><?php echo $row['LocationName']; ?></h3>
                    <p><?php echo date('H:i', strtotime($row['ResDateTime'])); ?> - <?php echo date('H:i', strtotime('+1 hour', strtotime($row['ResDateTime']))); ?></p>
                    <p><?php echo date('d-m-Y', strtotime($row['ResDateTime'])); ?></p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No reservations found.</p>
        <?php endif; ?>
    </div>
    
    <script>
        // Toggle visibility of dropdown menu
        function toggleMenu() {
            var menu = document.getElementById("menu");
            // Toggle between block and none
            menu.style.display = menu.style.display === "block" ? "none" : "block";
        }

        // Close the dropdown menu if user clicks outside of it
        window.onclick = function(event) {
            var menu = document.getElementById("menu");
            var menuBtn = document.querySelector(".menu-btn");
            if (!menu.contains(event.target) && event.target !== menuBtn) {
                menu.style.display = "none";
            }
        }
    </script>
</body>
</html>

<?php
$conn->close();
?>