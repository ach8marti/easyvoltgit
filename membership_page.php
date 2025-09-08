<?php
session_start();

$username = $_SESSION['username'] ?? 'Guest';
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

// Get logged-in user's ID
$userId = $_SESSION['user_id'];

// Fetch user points and discount code
$sql = "SELECT Points, DiscountCode FROM membership WHERE UserID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();
$membership = $result->fetch_assoc();

$points = $membership['Points'] ?? 0;
$discountCode = $membership['DiscountCode'] ?? null;

// Check for redemption status
$redeemStatus = isset($_GET['redeem_status']) ? $_GET['redeem_status'] : null;
$redeemMessage = '';
if ($redeemStatus === 'success') {
    $redeemMessage = "Redeemed successfully! Your discount code is: {$_GET['code']}";
} elseif ($redeemStatus === 'error') {
    $redeemMessage = "Failed to redeem points. Please try again later.";
} elseif ($redeemStatus === 'insufficient') {
    $redeemMessage = "You do not have enough points to redeem.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Membership</title>
    <link rel="stylesheet" href="membership.css">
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

    <main>
        <div class="membership-container">
            <div class="points-box">
                <div class="star-icon">⭐</div>
                <div class="points-text">
                <h1><?php echo $points; ?>/5</h1>
            </div>
                <form action="redeem_points.php" method="POST">
                    <button type="submit" class="redeem-button" <?php echo $points < 5 ? 'disabled' : ''; ?>>
                        Redeem
                    </button>
                </form>
            </div>
            <p>Collect 5 points to redeem one free hour of charging.</p>
        </div>

        <?php if ($redeemStatus): ?>
        <div class="popup">
            <div class="popup-content">
                <p><?php echo htmlspecialchars($redeemMessage); ?></p>
                <button onclick="closePopup()">Close</button>
            </div>
        </div>
        <script>
            function closePopup() {
                document.querySelector('.popup').style.display = 'none';
                window.location.href = 'membership_page.php'; // Redirect after closing popup
            }
        </script>
        <?php endif; ?>
    </main>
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
<?php if ($redeemStatus): ?>
<div class="popup">
    <div class="popup-content">
        <h2><?php echo htmlspecialchars($redeemStatus === 'success' ? 'Redeemed Successfully!' : 'Error'); ?></h2>
        <p>
            <?php echo htmlspecialchars($redeemMessage); ?>
        </p>
        <button class="close-popup" onclick="closePopup()">Close</button>
    </div>
</div>
<script>
    function closePopup() {
        document.querySelector('.popup').style.display = 'none';
        window.location.href = 'membership_page.php'; // Redirect after closing popup
    }
</script>
<?php endif; ?>