<?php
session_start();

if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.html");
    exit;
}

include "connect.php";

/* Filters */
$status = $_GET['status'] ?? 'all';
$department = $_GET['department'] ?? 'all';

/* Base query */
$sql = "SELECT complaints.*, users.name AS user_name 
        FROM complaints 
        JOIN users ON complaints.user_id = users.id";

$conditions = [];

/* Status filter */
if ($status !== 'all') {
    $conditions[] = "complaints.status = '$status'";
}

/* Department filter */
if ($department !== 'all') {
    $conditions[] = "complaints.department = '$department'";
}

/* Apply filters */
if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY complaints.id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin_dashboard.css">
</head>
<body>

<div class="topbar">
    <h2>Admin Dashboard</h2>
    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<div class="filters">
    <form method="GET">
        <select name="status">
            <option value="all">All Status</option>
            <?php foreach (['Pending','In Progress','Resolved','Rejected'] as $s): ?>
                <option value="<?= $s ?>" <?= $status==$s?'selected':'' ?>>
                    <?= $s ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="department">
            <option value="all">All Departments</option>
            <?php
            $deps = $conn->query("SELECT DISTINCT department FROM complaints");
            while ($d = $deps->fetch_assoc()):
            ?>
                <option value="<?= $d['department'] ?>" <?= $department==$d['department']?'selected':'' ?>>
                    <?= $d['department'] ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button type="submit">Filter</button>
    </form>
</div>

<div class="container">

<?php if ($result->num_rows == 0): ?>
    <p class="empty">No complaints found.</p>
<?php else: ?>

<table>
<thead>
<tr>
    <th>ID</th>
    <th>User</th>
    <th>Subject</th>
    <th>Department</th>
    <th>Status</th>
    <th>Verification</th>
    <th>Actions</th>
</tr>
</thead>

<tbody>
<?php while ($row = $result->fetch_assoc()): ?>
<tr>

<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['user_name']) ?></td>
<td><?= htmlspecialchars($row['subject']) ?></td>

<td>
<?php if ($row['verified_by_admin'] == 0): ?>
<form action="update_department.php" method="POST">
    <input type="hidden" name="complaint_id" value="<?= $row['id'] ?>">

    <select name="department" onchange="this.form.submit()" required>
        <?php
        $staffDeps = $conn->query(
            "SELECT DISTINCT department FROM admin WHERE role='staff'"
        );
        while ($dep = $staffDeps->fetch_assoc()):
            $selected = ($row['department'] === $dep['department']) ? 'selected' : '';
        ?>
            <option value="<?= $dep['department'] ?>" <?= $selected ?>>
                <?= $dep['department'] ?>
            </option>
        <?php endwhile; ?>
    </select>
</form>
<?php else: ?>
    <?= htmlspecialchars($row['department']) ?>
<?php endif; ?>
</td>

<td>
<span class="badge <?= strtolower(str_replace(' ','-',$row['status'])) ?>">
    <?= $row['status'] ?>
</span>
</td>

<td>
<?php if ($row['verified_by_admin'] == 0): ?>
    <a href="verify_department.php?id=<?= $row['id'] ?>" class="verify-btn">
        Verify
    </a>
<?php else: ?>
    <span class="verified">Verified</span>
<?php endif; ?>
</td>

<td class="actions">
<?php if (!empty($row['feedback'])): ?>
<button onclick="alert('<?= htmlspecialchars($row['feedback']) ?>')" class="feedback-btn">
    View Feedback
</button>
<?php else: ?>
<span class="no-feedback">No Feedback</span>
<?php endif; ?>
</td>

</tr>
<?php endwhile; ?>
</tbody>
</table>

<?php endif; ?>
</div>

<div class="reports">
<h3>📊 Monthly Complaint Report</h3>

<form action="report_preview.php" method="GET">
    <label>Select Month</label>
    <input type="month" name="month" required>

    <label>Select Department</label>
    <select name="department">
        <option value="all">All Departments</option>
        <?php
        $deps = $conn->query(
            "SELECT DISTINCT department FROM admin WHERE role='staff'"
        );
        while ($d = $deps->fetch_assoc()):
        ?>
            <option value="<?= $d['department'] ?>">
                <?= $d['department'] ?>
            </option>
        <?php endwhile; ?>
    </select>

    <button type="submit">Preview Report</button>
</form>
</div>

</body>
</html>