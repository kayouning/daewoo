<?php
session_start();

// Check if the user is logged in, if not then redirect to login page
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit();
}

// Regenerate session ID to prevent session fixation attacks
session_regenerate_id(true);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Welcome</title>
  <link rel="icon" href="./images/common/favicon.png" type="image/x-icon">
  <link rel="stylesheet" href="./css/import.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      margin: 0;
      padding: 0;
    }

    .welcome-container {
      text-align: center;
      padding: 50px;
      background-color: white;
      max-width: 600px;
      margin: 50px auto;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      border-radius: 10px;
    }

    .welcome-container h2 {
      font-size: 28px;
      margin-bottom: 20px;
      color: #333;
    }

    .welcome-container p {
      font-size: 18px;
      margin-bottom: 30px;
      color: #666;
    }

    .welcome-container a {
      display: inline-block;
      padding: 10px 20px;
      font-size: 16px;
      color: white;
      background-color: #214a76;
      border-radius: 5px;
      text-decoration: none;
      transition: background-color 0.3s;
    }

    .welcome-container a:hover {
      background-color: #214a76;
    }
  </style>
  <script>
    // Redirect to index.php after 5 seconds
    setTimeout(function() {
      window.location.href = '../index.php';
    }, 5000);
  </script>
</head>

<body>
  <section id="welcome">
    <div class="welcome-container">
      <h2>Welcome! <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
      <p>로그인에 성공했습니다.</p>
      <a href="logout.php">Logout</a>
    </div>
  </section>
</body>

</html>