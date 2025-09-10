<?php
session_start();

// Include the database connection file
include 'db_connection.php';

// Get form data
$username = $_POST['username'];
$password = $_POST['password'];

// Connect to the database
$conn = openConnection();

$sql = "SELECT * FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    // Verify the password
    if (password_verify($password, $user['password'])) {
        // Password is correct, start a session
        $_SESSION['username'] = $user['username'];
        header("Location: welcome.php");
    } else {
        echo "<script>alert('아이디 또는 비밀번호가 올바르지 않습니다.');
        window.location.href = 'login.php';</script>";
    }
} else {
    echo "<script>alert('아이디 또는 비밀번호가 올바르지 않습니다.');
    window.location.href = 'login.php';</script>";
}

closeConnection($conn);
?>
