<?php
session_start(); // Start the session

// Fetch user information from session
$username = $_SESSION['username'] ?? 'Guest';

// Database connection
$host = 'localhost';
$usernameDB = 'root'; // Replace with your database username
$passwordDB = 'root'; // Replace with your database password
$database = 'easyvolt'; // Replace with your database name

$conn = new mysqli($host, $usernameDB, $passwordDB, $database);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Fetch stations from the database
$sql = "SELECT ChargerID, Location, LocationName, ChargerType AS type, Image FROM charger";
$result = $conn->query($sql);

// Store stations in an array
$stations = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $stations[] = $row;
    }
}

$conn->close(); // Close the database connection
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Charger Stations</title>
    <link rel="stylesheet" href="chargerstyle.css">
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
</head>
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

    <!-- Station List -->
    <div class="station-container">
    <?php
    if (!empty($stations)) {
        foreach ($stations as $station) {
            echo '
            <div class="station-card">
                <img src="uploads/' . htmlspecialchars($station['Image']) . '" 
                     alt="' . htmlspecialchars($station['LocationName']) . '" 
                     class="station-image">
                <h3>' . htmlspecialchars($station['LocationName']) . '</h3>
                <a href="station_detail.php?station=' . htmlspecialchars($station['ChargerID']) . '">
                    <button class="details-button">MORE DETAILS</button>
                </a>
            </div>
            ';
        }
    } else {
        echo '<p>No stations available.</p>';
    }
    ?>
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
