<?php
session_start();
include "connect.php";

$email = $_POST['email'];
$password = $_POST['password'];

/* ---------- 1. CHECK NORMAL USER ---------- */
$sqlUser = "SELECT * FROM users WHERE email='$email'";
$resultUser = $conn->query($sqlUser);

if ($resultUser && $resultUser->num_rows === 1) {

    $user = $resultUser->fetch_assoc();

    if (password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['name'] = $user['name'];

        // User has no role/department
        $_SESSION['role'] = 'user';
        $_SESSION['department'] = null;

        echo "success";
        exit;
    } else {
        echo "invalid";
        exit;
    }
}

/* ---------- 2. CHECK STAFF / ADMIN ---------- */
$sqlAdmin = "SELECT * FROM admin WHERE email='$email'";
$resultAdmin = $conn->query($sqlAdmin);

if ($resultAdmin && $resultAdmin->num_rows === 1) {

    $admin = $resultAdmin->fetch_assoc();

    if (password_verify($password, $admin['password'])) {

        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['name'] = $admin['name'];
        $_SESSION['role'] = $admin['role'];          // staff / admin
        $_SESSION['department'] = $admin['department'];

        echo "success";
        exit;
    } else {
        echo "invalid";
        exit;
    }
}

/* ---------- NO MATCH ---------- */
echo "invalid";

$conn->close();
?>