<?php
function openConnection()
{

    $servername = "localhost";
    $username = "greenwebstory02";
    $password = "green!2000";
    $dbname = "greenwebstory02"; // Update with your database name

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);


    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    return $conn;
}

function closeConnection($conn)
{
    $conn->close();
}
