<?php

$servername = "localhost";
$username = "Akshita";
$password = "Akshu@1502";
$database = "online_complaints";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>