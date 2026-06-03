<?php
session_start();
include "connect.php";

if (!isset($_GET['id'])) {
    die("Invalid complaint");
}

$complaint_id = intval($_GET['id']);

/* Fetch messages */
$sql = "SELECT * FROM complaint_chats 
        WHERE complaint_id = $complaint_id 
        ORDER BY id ASC";
$result = $conn->query($sql);

/* Detect role safely */
$role = $_SESSION['role'] ?? 'user';

/* Back URL based on role */
$backUrl = ($role === 'staff') ? 'staff_dashboard.php' : 'my_complaints.php';

/* Send message */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $msg = trim($_POST['message']);
    $sender = ($role === 'staff') ? 'staff' : 'user';

    if ($msg !== '') {
        $stmt = $conn->prepare(
            "INSERT INTO complaint_chats (complaint_id, sender, message) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("iss", $complaint_id, $sender, $msg);
        $stmt->execute();
        header("Location: complaint_chat.php?id=".$complaint_id);
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Complaint Chat</title>
    <link rel="stylesheet" href="complaint_chat.css">
</head>
<body>

<div class="chat-container">

    <!-- HEADER -->
    <div class="chat-header">
        <h3>Complaint Discussion</h3>
        <a href="<?= $backUrl ?>" class="back">← Back</a>
    </div>

    <!-- CHAT BODY -->
    <div class="chat-body">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="message <?= $row['sender'] === 'staff' ? 'staff' : 'user' ?>">
                <p><?= htmlspecialchars($row['message']) ?></p>
                <span><?= date('h:i A', strtotime($row['created_at'])) ?></span>
            </div>
        <?php endwhile; ?>
    </div>

    <!-- INPUT -->
    <form method="POST" class="chat-input">
        <textarea name="message" placeholder="Type your message..." required></textarea>
        <button type="submit">Send</button>
    </form>

</div>

</body>
</html>