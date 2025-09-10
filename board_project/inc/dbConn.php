<?php
$conn = mysqli_connect( 'localhost', 'root', 'root', 'mydb');
//한글 깨짐 해결 
mysqli_query($conn, "set session character_set_connection=utf8;");
mysqli_query($conn, "set session character_set_results=utf8;");
mysqli_query($conn, "set session character_set_client=utf8;");
?>