<?php
session_start();

if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'staff') {
    header("Location: index.html");
    exit;
}

include "connect.php";

$department = $_SESSION['department'];
$status = $_GET['status'] ?? 'all';

$sql = "
SELECT complaints.*, users.name AS user_name
FROM complaints
JOIN users ON complaints.user_id = users.id
WHERE complaints.department = '$department'
";

if ($status !== 'all') {
    $sql .= " AND complaints.status = '$status'";
}

$sql .= " ORDER BY complaints.id DESC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Staff Dashboard</title>
    <link rel="stylesheet" href="staff_dashboard.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2><?= htmlspecialchars($department) ?></h2>

    <a href="?status=all" class="<?= $status=='all'?'active':'' ?>">All</a>
    <a href="?status=Pending" class="<?= $status=='Pending'?'active':'' ?>">Pending</a>
    <a href="?status=In Progress" class="<?= $status=='In Progress'?'active':'' ?>">In Progress</a>
    <a href="?status=Resolved" class="<?= $status=='Resolved'?'active':'' ?>">Resolved</a>
    <a href="?status=Rejected" class="<?= $status=='Rejected'?'active':'' ?>">Rejected</a>

    <a href="logout.php" class="logout">Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main">
    <h1>Department Complaints</h1>
    <!-- 📊 MONTHLY REPORT PREVIEW (STAFF) -->
<div class="report-box">
    <h2>📊 Monthly Complaint Report</h2>

    <form action="report_preview.php" method="GET">
        <label>Select Month</label>
        <input type="month" name="month" required>

        <button type="submit">Preview Report</button>
    </form>
</div>

<?php if ($result->num_rows == 0): ?>
    <p class="empty">No complaints found.</p>
<?php endif; ?>

<?php while ($row = $result->fetch_assoc()): ?>
<div class="complaint-card">

    <div class="card-header">
        <h3><?= htmlspecialchars($row['subject']) ?></h3>
        <span class="badge <?= strtolower(str_replace(' ','-',$row['status'])) ?>">
            <?= $row['status'] ?>
        </span>
    </div>

    <p class="user"><strong>User:</strong> <?= htmlspecialchars($row['user_name']) ?></p>
    <p class="desc"><?= htmlspecialchars($row['description']) ?></p>

    <!-- SMALL IMAGE -->
    <?php if ($row['image']): ?>
        <img 
            src="uploads/<?= $row['image'] ?>" 
            class="complaint-thumb"
            onclick="openImage(this.src)"
        >
    <?php endif; ?>

    <!-- FEEDBACK -->
    <?php if ($row['feedback']): ?>
        <div class="feedback">
            <strong>Previous Feedback:</strong>
            <?= htmlspecialchars($row['feedback']) ?>
        </div>
    <?php endif; ?>

    <!-- ACTIONS -->
    <div class="actions">
        <a class="btn chat" href="complaint_chat.php?id=<?= $row['id'] ?>">Open Chat</a>
    </div>

    <?php if ($row['status'] == 'Pending' || $row['status'] == 'In Progress'): ?>
        <form method="POST" action="update_status.php" class="status-form">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">

            <textarea name="feedback" required placeholder="Enter feedback for user..."></textarea>

            <button name="status" value="Resolved" class="btn resolve">Resolve</button>
            <button name="status" value="Rejected" class="btn reject">Reject</button>
        </form>
    <?php endif; ?>

</div>
<?php endwhile; ?>
</div>

<!-- IMAGE MODAL -->
<div id="imageModal" class="image-modal" onclick="closeImage()">
    <span class="close" onclick="closeImage()">×</span>
    <img id="modalImage">
</div>

<script>
function openImage(src) {
    event.stopPropagation();
    document.getElementById("modalImage").src = src;
    document.getElementById("imageModal").style.display = "block";
}

function closeImage() {
    document.getElementById("imageModal").style.display = "none";
}
</script>

</body>
</html>