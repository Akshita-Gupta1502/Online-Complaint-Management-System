<?php
include "connect.php";

$username = $_POST['username'];

$sql = "SELECT id FROM users WHERE username='$username'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "exists";
}

$conn->close();
?>