<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Database connection settings
    $host = 'localhost';
    $dbUsername = 'root';
    $dbPassword = 'root';
    $dbName = 'easyvolt';

    // Create a connection
    $conn = new mysqli($host, $dbUsername, $dbPassword, $dbName);

    // Check connection
    if ($conn->connect_error) {
        die("Database connection failed: " . $conn->connect_error);
    }

    // Retrieve and sanitize input
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Prepare statement to fetch admin data
    $stmt = $conn->prepare("SELECT AdminID, UserName, Password FROM admin WHERE UserName = ?");
    $stmt->bind_param("s", $username); // "s" means string

    // Execute the query
    $stmt->execute();

    // Bind the result
    $stmt->bind_result($adminId, $fetchedUsername, $fetchedPassword);

    // Fetch the result
    if ($stmt->fetch()) {
        // Compare plain password (no hash used here)
        if ($password === $fetchedPassword) {
            // Start session and set login state
            $_SESSION['admin_id'] = $adminId; // Store AdminID in session
            $_SESSION['username'] = $fetchedUsername; // Store username in session

            // Redirect to the admin dashboard
            header("Location: admin_dashboard.php");
            exit;
        } else {
            echo "<p style='color:red; text-align:center;'>Invalid password. Please try again.</p>";
        }
    } else {
        echo "<p style='color:red; text-align:center;'>Admin not found. Please check your username.</p>";
    }

    // Close the statement and the connection
    $stmt->close();
    $conn->close();
}
?>