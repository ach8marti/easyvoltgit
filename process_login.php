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

    // Check if the username exists in the admin table first
    $adminStmt = $conn->prepare("SELECT AdminID, Password FROM admin WHERE UserName = ?");
    $adminStmt->bind_param("s", $username);
    $adminStmt->execute();
    $adminResult = $adminStmt->get_result();

    if ($adminResult->num_rows > 0) {
        $admin = $adminResult->fetch_assoc();
        // Verify the admin password
        if (password_verify($password, $admin['Password'])) {
            $_SESSION['admin_id'] = $admin['AdminID'];
            $_SESSION['username'] = $username;
            header("Location: admin_dashboard.php"); // Redirect to admin dashboard
            exit;
        } else {
            echo "<p style='color:red; text-align:center;'>Invalid admin password. Please try again.</p>";
        }
    } else {
        // If not an admin, check the user table
        $userStmt = $conn->prepare("SELECT UserID, Password FROM user WHERE UserName = ?");
        $userStmt->bind_param("s", $username);
        $userStmt->execute();
        $userResult = $userStmt->get_result();

        if ($userResult->num_rows > 0) {
            $user = $userResult->fetch_assoc();
            // Verify the user password
            if (password_verify($password, $user['Password'])) {
                $_SESSION['user_id'] = $user['UserID'];
                $_SESSION['username'] = $username;
                header("Location: charger_station.php"); // Redirect to user dashboard
                exit;
            } else {
                echo "<p style='color:red; text-align:center;'>Invalid user password. Please try again.</p>";
            }
        } else {
            echo "<p style='color:red; text-align:center;'>User not found. Please check your username.</p>";
        }

        $userStmt->close();
    }

    $adminStmt->close();
    $conn->close();
}
?>