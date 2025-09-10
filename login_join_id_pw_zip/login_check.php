<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Database connection
    $servername = "localhost";
    $db_username = "greenwebstory02";
    $db_password = "web!2000";
    $dbname = "greenwebstory02"; // Update with your database name

    // Create connection
    $conn = new mysqli($servername, $db_username, $db_password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Prepare SQL statement
    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);

    // Execute the statement
    $stmt->execute();
    $stmt->store_result();

    // Check if username exists
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $db_username, $db_password);
        $stmt->fetch();

        // Verify the password
        if (password_verify($password, $db_password)) {
            // Password is correct, start a session and redirect to main page
            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $db_username;
            header("Location: ../index.php"); // Update with your main page
            exit;
        } else {
            // Incorrect password
            echo "<script>alert('Incorrect password!'); window.location.href = 'login.php';</script>";
        }
    } else {
        // Username does not exist
        echo "<script>alert('Username does not exist!'); window.location.href = 'login.php';</script>";
    }

    // Close connections
    $stmt->close();
    $conn->close();
}
