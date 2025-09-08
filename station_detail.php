<?php
session_start();

$username = $_SESSION['username'] ?? 'Guest';
// Mock user ID for testing
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = $userId; // Replace with your logged-in user logic
}

// Database connection
$host = 'localhost';
$dbUsername = 'root';
$dbPassword = 'root';
$dbName = 'easyvolt';

$conn = new mysqli($host, $dbUsername, $dbPassword, $dbName);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Get station ID from the URL
$stationId = $_GET['station'] ?? null;


// Fetch station details
$station = null;
if ($stationId) {
    $stmt = $conn->prepare("SELECT * FROM charger WHERE ChargerID = ?");
    $stmt->bind_param("i", $stationId);
    $stmt->execute();
    $result = $stmt->get_result();
    $station = $result->fetch_assoc();
    $stmt->close();
}




// Check if the station exists
if (!$station) {
    echo "<p>Station not found.</p>";
    exit;
}

// Initialize all time slots as available
$timeSlots = [
    "08:00" => true,
    "09:00" => true,
    "10:00" => true,
    "11:00" => true,
    "12:00" => true,
    "13:00" => true,
];

// Fetch reserved slots
$reservationDate = isset($_POST['reservation-date']) ? $_POST['reservation-date'] : date('Y-m-d');
$stmt = $conn->prepare("SELECT TIME(ResDateTime) AS reservedTime FROM reservations WHERE ChargerID = ? AND DATE(ResDateTime) = ?");
$stmt->bind_param("is", $stationId, $reservationDate);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $reservedTime = $row['reservedTime'];
    if (isset($timeSlots[$reservedTime])) {
        $timeSlots[$reservedTime] = false;
    }
}

$stmt->close();

// Handle reservation submission
$reservationDetails = null; // Store details for popup
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['timeSlot'], $_POST['reservation-date'])) {
    $reservedDate = $_POST['reservation-date'];
    $reservedTime = $_POST['timeSlot'];
    $userId = $_SESSION['user_id'];
    $reservedDateTime = $reservedDate . ' ' . $reservedTime;

    // Check if the time slot is already reserved
    $stmt = $conn->prepare("SELECT COUNT(*) FROM reservations WHERE ChargerID = ? AND ResDateTime = ?");
    $stmt->bind_param("is", $stationId, $reservedDateTime);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();

    if ($count > 0) {
        echo "<script>alert('Time slot already reserved. Please choose another.');</script>";
    } else {
        // Insert the reservation into the database
        $stmt = $conn->prepare("INSERT INTO reservations (ChargerID, UserID, ResDateTime) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $stationId, $userId, $reservedDateTime);
        if ($stmt->execute()) {
            // Store reservation details for popup
            $reservationDetails = [
                'locationName' => $station['LocationName'],
                'timeSlot' => $reservedTime,
                'price' => '120 baht/hr',
            ];
            $updatePointsSql = "UPDATE membership 
                        SET Points = Points + 1 
                        WHERE UserID = '$userId'";

            if ($conn->query($updatePointsSql) === TRUE) {
                echo "<p style='text-align: center; color: green;'>Reservation successful! +1 Point.</p>";
            } else {
                echo "<p style='text-align: center; color: red;'>Reservation successful, but failed to update points: " . $conn->error . "</p>";
            }
        } else {
            echo "<script>alert('Failed to reserve the time slot.');</script>";
        }

        $q = "SELECT DiscountCode FROM membership WHERE UserID = $userId";
        $result = $conn->query($q);
        if ($result) {
            $row = $result->fetch_assoc();
            $redeem_code = $row['DiscountCode'];
        } 
        $stmt->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($station['LocationName']); ?></title>
    <link rel="stylesheet" href="stationstyle.css">
    <style>
        /* General Styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f8f8;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            display: flex;
            gap: 20px;
        }

        /* Station Details Section (Left) */
        .station-details {
            flex: 2;
            background-color: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .station-details img {
            width: 100%;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .station-details h1 {
            font-size: 2rem;
            margin-bottom: 10px;
            color: #000;
        }

        .station-details p {
            font-size: 1rem;
            margin: 5px 0;
        }

        /* Reservation Box (Right) */
        .reservation-box {
            flex: 1;
            background-color: #f3e9ff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .reservation-header {
            font-size: 1.5rem;
            font-weight: bold;
            color: #fff;
            background-color: #000;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .date-picker {
            margin-bottom: 20px;
        }

        .date-picker label {
            font-weight: bold;
            margin-right: 10px;
        }

        .date-picker input {
            padding: 5px 10px;
            font-size: 1rem;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .time-slots {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
        }

        .time-slot {
            padding: 10px 20px;
            font-size: 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .time-slot.available {
            background-color: #4caf50;
            color: #fff;
        }

        .time-slot.unavailable {
            background-color: #f44336;
            color: #fff;
            cursor: not-allowed;
        }

        .legend {
            margin-top: 15px;
            font-size: 0.9rem;
        }

        .available-dot,
        .unavailable-dot {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 5px;
        }

        .available-dot {
            background-color: #4caf50;
        }

        .unavailable-dot {
            background-color: #f44336;
        }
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


    <script>
        function reserveTimeSlot(timeSlot) {
            const selectedDate = document.getElementById('reservation-date').value;

            if (!selectedDate) {
                alert('Please select a date before reserving a time slot.');
                return;
            }

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '';

            const dateInput = document.createElement('input');
            dateInput.type = 'hidden';
            dateInput.name = 'reservation-date';
            dateInput.value = selectedDate;

            const timeInput = document.createElement('input');
            timeInput.type = 'hidden';
            timeInput.name = 'timeSlot';
            timeInput.value = timeSlot;

            form.appendChild(dateInput);
            form.appendChild(timeInput);
            document.body.appendChild(form);

            form.submit();
        }

        // Close the popup
        function closePopup() {
            const popup = document.querySelector('.popup');
            if (popup) {
                popup.style.display = 'none';
            }
        }
        function create_alert() {
            alert("Your have redeemed the code!");
            closePopup();
        }
    </script>
</head>

<body>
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
    <div class="container">
        <!-- Station Details -->
        <div class="station-details">
            <img src="uploads/<?php echo htmlspecialchars($station['Image']); ?>" alt="<?php echo htmlspecialchars($station['LocationName']); ?>" class="station-image">
            <h1><?php echo htmlspecialchars($station['LocationName']); ?></h1>
            <p><strong>Address:</strong> <?php echo htmlspecialchars($station['Location']); ?></p>
            <p><strong>Max Power:</strong> <?php echo htmlspecialchars($station['MaxPower']); ?> kW</p>
            <p><strong>Charger Type:</strong> <?php echo htmlspecialchars($station['ChargerType']); ?></p>
        </div>

        <!-- Reservation Box -->
        <div class="reservation-box">
            <div class="reservation-header">RESERVATION</div>
            <div class="date-picker">
                <label for="reservation-date">Select a date:</label>
                <input type="date" id="reservation-date" name="reservation-date" required onchange="this.form.submit()">
            </div>
            <div class="time-slots">
                <?php foreach ($timeSlots as $time => $available): ?>
                    <button
                        type="button"
                        class="time-slot <?php echo $available ? 'available' : 'unavailable'; ?>"
                        <?php echo $available ? "onclick=\"reserveTimeSlot('$time')\"" : 'disabled'; ?>>
                        <?php echo $time; ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Popup for Reservation Details -->

        <?php if ($reservationDetails):
        ?>
            <div class="popup">
                <div class="popup-content">
                    <button class="close-popup" onclick="closePopup()">×</button>
                    <h2>Reservation Details</h2>
                    <p><strong><?php echo htmlspecialchars($reservationDetails['locationName']); ?></strong></p>
                    <p><strong><?php echo htmlspecialchars($reservationDetails['timeSlot']); ?> - <?php echo date('H:i', strtotime($reservationDetails['timeSlot'] . '+1 hour')); ?></strong></p>
                    <img src="QR.jpg" alt="QR Code" class="qr-code">
                    <p><?php echo htmlspecialchars($reservationDetails['price']); ?></p>
                    <?php
                    if ($redeem_code) {
                        echo '<input type="text" placeholder="' . $redeem_code . '" value="' . $redeem_code . '">';
                        echo '<button onclick="create_alert()">Redeem</button>';
                    }
                    ?>
                
                    
                    <p class="note">Please check your details before payment</p>
                </div>
            </div>
            <script>
                document.querySelector('.popup').style.display = 'block';
            </script>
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