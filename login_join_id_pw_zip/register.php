<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $name = $_POST['name'];
    $postal_code = $_POST['postal_code'];
    $address = $_POST['address'];
    $address_detail = $_POST['address_detail'];
    $tell_prefix = $_POST['tell_prefix'];
    $tell1 = $_POST['tell1'];
    $tell2 = $_POST['tell2'];
    $phone_prefix = $_POST['phone_prefix'];
    $phone1 = $_POST['phone1'];
    $phone2 = $_POST['phone2'];
    $email = $_POST['email'];

    // Validate form data
    if ($password != $confirm_password) {
        die("Passwords do not match!");
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Database connection
    $servername = "localhost";
    $db_username = "greenwebstory02";
    $db_password = "green!2000";
    $dbname = "greenwebstory02"; // Update with your database name

    // Create connection
    $conn = new mysqli($servername, $db_username, $db_password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Prepare SQL statement
    $stmt = $conn->prepare("INSERT INTO users (username, password, name, postal_code, address, address_detail, tell_prefix, tell1, tell2, phone_prefix, phone1, phone2, email) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssssssss", $username, $hashed_password, $name, $postal_code, $address, $address_detail, $tell_prefix, $tell1, $tell2, $phone_prefix, $phone1, $phone2, $email);

    // Execute the statement
    if ($stmt->execute()) {
        echo "<script>alert('Sign-up completed successfully! Redirecting to login page...');
        window.location.href = '../index.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close connections
    $stmt->close();
    $conn->close();
}
