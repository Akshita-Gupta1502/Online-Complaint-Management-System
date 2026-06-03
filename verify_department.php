<?php
session_start();

if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.html");
    exit;
}

include "connect.php";

$id = intval($_GET['id']);

$conn->query(
    "UPDATE complaints 
     SET verified_by_admin = 1, status = 'In Progress' 
     WHERE id = $id"
);

header("Location: admin_dashboard.php");
exit;