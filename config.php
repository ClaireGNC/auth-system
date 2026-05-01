<?php
$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "auth_system";

//Creating connection with the database
$conn = new mysqli($host, $db_user, $db_pass, $db_name);

//Checking if the connection fails
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// UTF-8 for special characters
$conn->set_charset("utf8");
?>