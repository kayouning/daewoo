<?php
// Include the database connection file
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_email = $_POST['user_email'];

    // Connect to the database
    $conn = openConnection();

    // Prepare the SQL statement
    $sql = "SELECT username FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user_email);
    $stmt->execute();
    $stmt->bind_result($username);

    if ($stmt->fetch()) {
        echo "아이디 : " . htmlspecialchars($username);
    } else {
        echo "해당 이메일 주소로 등록된 사용자가 없습니다.";
    }

    // Close connections
    $stmt->close();
    closeConnection($conn);
} else {
    echo "유효하지 않은 요청 방법입니다.";
}
?>
