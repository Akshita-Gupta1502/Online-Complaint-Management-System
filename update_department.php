<?php
include "connect.php";

$complaint_id = $_POST['complaint_id'];
$department   = $_POST['department'];

$sql = "UPDATE complaints 
        SET department = ?, verified_by_admin = 0
        WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $department, $complaint_id);
$stmt->execute();

header("Location: admin_dashboard.php");
exit;