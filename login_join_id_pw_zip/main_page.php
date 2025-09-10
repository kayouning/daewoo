<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Main Page</title>
  <!-- 파비콘 -->
  <link rel="icon" href="./images/common/favicon.png" type="image/x-icon">
  <!-- style css-->
  <link rel="stylesheet" href="./css/import.css">
</head>

<body>
  <!-- header -->
  <header>
    <div class="inner">
      <!-- 로고 -->
      <h1><a href="#"><img src="./images/common/pc-logo.png" alt="logo"></a></h1>
      <!-- 언어/메뉴 -->
      <div class="lang_m">
        <img src="./images/common/lang.svg" alt="lang">
      </div>
      <section class="top-right">
        <div class="lang">
          <img src="./images/common/lang.svg" alt="lang">
        </div>
        <div class="menu">
          <img src="./images/common/menu.svg" alt="menu">
        </div>
      </section><!--//top-right-->
    </div><!--//div.inner-->
  </header>
