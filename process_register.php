<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Database connection settings
    $host = 'localhost';       // Database host (usually 'localhost')
    $dbUsername = 'root';      // Database username
    $dbPassword = 'root';      // Database password
    $dbName = 'easyvolt';      // Your database name

    // Create a connection
    $conn = new mysqli($host, $dbUsername, $dbPassword, $dbName);

    // Check connection
    if ($conn->connect_error) {
        die("Database connection failed: " . $conn->connect_error);
    }

    // Retrieve and sanitize form data
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $username = $conn->real_escape_string($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Securely hash the password
    $dob = $conn->real_escape_string($_POST['dob']);

    // Insert data into the `user` table
    $sql = "INSERT INTO user (`name`, email, username, `password`, dob) 
            VALUES ('$name', '$email', '$username', '$password', '$dob')";

    if ($conn->query($sql) === TRUE) {
        // Get the ID of the newly inserted user
        $userId = $conn->insert_id;

        // Insert a new membership for the user into the `membership` table
        $defaultPoints = 0; // Default points for new members
        $defaultDiscountCode = ''; // Default discount code for new members
        $membershipSql = "INSERT INTO membership (UserID, Points, DiscountCode) VALUES ('$userId', '$defaultPoints', '$defaultDiscountCode')";

        if ($conn->query($membershipSql) === TRUE) {
            // Redirect to login page after successful registration
            header("Location: login.php?success=registered");
            exit;
        } else {
            // Display error message if membership insertion fails
            echo "<p style='text-align: center; color: red;'>Error adding membership: " . $conn->error . "</p>";
        }
    } else {
        // Display error message if the user insertion fails
        echo "<p style='text-align: center; color: red;'>Error: " . $conn->error . "</p>";
    }

    // Close the database connection
    $conn->close();
}
?>