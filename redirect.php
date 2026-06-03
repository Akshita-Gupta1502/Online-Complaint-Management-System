<?php
session_start();

if (!isset($_SESSION['role'])) {
    header("Location: index.html");
    exit;
}

if ($_SESSION['role'] === 'user') {
    header("Location: dashboard.php");
} 
elseif ($_SESSION['role'] === 'staff') {
    header("Location: staff_dashboard.php");
} 
elseif ($_SESSION['role'] === 'admin') {
    header("Location: admin_dashboard.php");
}
exit;