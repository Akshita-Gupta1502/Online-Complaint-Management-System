<?php
include "connect.php";

$name     = $_POST['fullname'];   // form field remains same
$email    = $_POST['email'];
$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

/* Check duplicate username or email */
$check = "SELECT id FROM users WHERE username='$username' OR email='$email'";
$result = $conn->query($check);

if ($result->num_rows > 0) {
    echo "exists";
    exit;
}

/* Insert user */
$sql = "INSERT INTO users (name, email, username, password)
        VALUES ('$name', '$email', '$username', '$password')";

if ($conn->query($sql) === TRUE) {
    echo "success";
} else {
    echo $conn->error; // keep for safety while testing
}

$conn->close();
?>