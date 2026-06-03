<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit;
}

include "connect.php";
$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM complaints 
        WHERE user_id = $user_id 
        ORDER BY created_at DESC";

$result = $conn->query($sql);

/* Group complaints by status */
$complaints = [
    'Pending' => [],
    'In Progress' => [],
    'Resolved' => [],
    'Rejected' => []
];

while ($row = $result->fetch_assoc()) {
    $complaints[$row['status']][] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>My Complaints</title>
<link rel="stylesheet" href="my_complaints_style.css">
</head>

<body>

<div class="page-header">
    <h1>My Complaints</h1>
    <p>Track complaints by status & communicate with staff</p>
</div>

<?php foreach ($complaints as $status => $rows) { ?>

<h2 class="section-title"><?= $status ?></h2>

<?php if (count($rows) > 0) { ?>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Department</th>
            <th>Issue</th>
            <th>Description</th>
            <th>Image</th>
            <th>Feedback</th>
            <th>Chat</th>
            <th>Date</th>
        </tr>
    </thead>

    <tbody>
    <?php foreach ($rows as $row) { ?>

        <tr>
            <td><?= $row['id'] ?></td>

            <td><?= htmlspecialchars($row['department']) ?></td>

            <td><?= htmlspecialchars($row['subject']) ?></td>

            <td>
                <?= htmlspecialchars(substr($row['description'], 0, 60)) ?>...
            </td>

            <td>
                <?php if (!empty($row['image'])) { ?>
                    <img src="uploads/<?= htmlspecialchars($row['image']) ?>"
                         class="complaint-img"
                         onclick="openImage(this.src)">
                <?php } else { ?>
                    <span class="no-image">N/A</span>
                <?php } ?>
            </td>

            <td>
                <?php if (!empty($row['feedback'])) { ?>
                    <span class="feedback">
                        <?= htmlspecialchars($row['feedback']) ?>
                    </span>
                <?php } else { ?>
                    <em>Not provided</em>
                <?php } ?>
            </td>

            <td>
                <a href="complaint_chat.php?id=<?= $row['id'] ?>"
                   class="chat-btn">
                    Open Chat
                </a>
            </td>

            <td><?= date("d M Y", strtotime($row['created_at'])) ?></td>
        </tr>

    <?php } ?>
    </tbody>
</table>

<?php } else { ?>

<p class="empty">No <?= strtolower($status) ?> complaints.</p>

<?php } ?>

<?php } ?>

<div class="back">
    <a href="dashboard.php">← Back to Dashboard</a>
</div>

<!-- IMAGE PREVIEW MODAL -->
<div id="imgModal" class="img-modal" onclick="closeImage()">
    <span class="close">&times;</span>
    <img class="modal-img" id="modalImg">
</div>

<script>
function openImage(src) {
    document.getElementById("imgModal").style.display = "flex";
    document.getElementById("modalImg").src = src;
}
function closeImage() {
    document.getElementById("imgModal").style.display = "none";
}
</script>

</body>
</html>