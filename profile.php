<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit;
}

include "connect.php";

$user_id = $_SESSION['user_id'];

/* Fetch logged-in user */
$result = $conn->query("SELECT * FROM users WHERE id='$user_id'");
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Profile</title>
<link rel="stylesheet" href="profile.css">
</head>

<body>

<div class="profile-wrapper">

    <!-- Sidebar -->
    <aside class="sidebar">
        <h2>ComplaintSys</h2>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="file_complaint.php">File Complaint</a></li>
            <li><a href="my_complaints.php">My Complaints</a></li>
            <li><a href="profile.php" class="active">Profile</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </aside>

    <!-- Profile Content -->
    <main class="profile-content">

        <h1>My Profile</h1>
        <p class="subtitle">View your account details</p>

        <div class="profile-card">

            <div class="profile-row">
                <span>Full Name</span>
                <p><?= htmlspecialchars($user['name']) ?></p>
            </div>

            <div class="profile-row">
                <span>Username</span>
                <p><?= htmlspecialchars($user['username']) ?></p>
            </div>

            <div class="profile-row">
                <span>Email</span>
                <p><?= htmlspecialchars($user['email']) ?></p>
            </div>

            <div class="profile-row">
                <span>Account Created</span>
                <p><?= date("d M Y", strtotime($user['created_at'])) ?></p>
            </div>

        </div>

    </main>

</div>

</body>
</html>