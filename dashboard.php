<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit;
}

include "connect.php";

$user_id = $_SESSION['user_id'];
$name = $_SESSION['name'] ?? 'User';

/* Complaint counts */
$total = $conn->query(
    "SELECT COUNT(*) AS c FROM complaints WHERE user_id = $user_id"
)->fetch_assoc()['c'];

$pending = $conn->query(
    "SELECT COUNT(*) AS c FROM complaints 
     WHERE user_id = $user_id AND status = 'Pending'"
)->fetch_assoc()['c'];

$in_progress = $conn->query(
    "SELECT COUNT(*) AS c FROM complaints 
     WHERE user_id = $user_id AND status = 'In Progress'"
)->fetch_assoc()['c'];

$resolved = $conn->query(
    "SELECT COUNT(*) AS c FROM complaints 
     WHERE user_id = $user_id AND status = 'Resolved'"
)->fetch_assoc()['c'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard</title>
<link rel="stylesheet" href="dashboard.css">
</head>

<body>

<div class="dashboard">

    <!-- Sidebar -->
    <aside class="sidebar">
        <h2>ComplaintSys</h2>
        <ul>
            <li><a href="dashboard.php" class="active">Dashboard</a></li>
            <li><a href="file_complaint.php">File Complaint</a></li>
            <li><a href="my_complaints.php">My Complaints</a></li>
            <li><a href="profile.php">Profile</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </aside>

    <!-- Main -->
    <main class="main">

        <header class="topbar">
            <h1>Hello, <?= htmlspecialchars($name) ?> 👋</h1>
            <p>Welcome to your complaint management dashboard</p>
        </header>

        <section class="cards">

            <div class="card">
                <h3>Total Complaints</h3>
                <p><?= $total ?></p>
            </div>

            <div class="card">
                <h3>Pending</h3>
                <p><?= $pending ?></p>
            </div>

            <div class="card">
                <h3>In Progress</h3>
                <p><?= $in_progress ?></p>
            </div>

            <div class="card">
                <h3>Resolved</h3>
                <p><?= $resolved ?></p>
            </div>

        </section>

    </main>

</div>

</body>
</html>