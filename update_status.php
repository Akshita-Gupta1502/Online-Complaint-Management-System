<?php
session_start();

if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'staff') {
    header("Location: index.html");
    exit;
}

include "connect.php";

$id = $_POST['id'];
$status = $_POST['status'];        // Resolved or Rejected
$feedback = $_POST['feedback'];

// If resolved or rejected, store resolved time
$resolved_at = date("Y-m-d H:i:s");

$sql = "
UPDATE complaints 
SET 
    status = '$status',
    feedback = '$feedback',
    resolved_at = '$resolved_at'
WHERE id = '$id'
";

if ($conn->query($sql)) {
    header("Location: staff_dashboard.php");
} else {
    echo "Error updating complaint.";
}
?>