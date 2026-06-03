<?php
session_start();
include "connect.php";

/* ================= AUTH ================= */
if (!isset($_SESSION['admin_id']) && !isset($_SESSION['staff_id'])) {
    header("Location: index.html");
    exit;
}

/* ================= MONTH ================= */
if (empty($_GET['month'])) {
    die("Month not selected");
}

$month = $_GET['month'];
$start = $month . "-01";
$end   = date("Y-m-t", strtotime($start));

/* ================= ROLE CHECK ================= */
$isAdmin = isset($_SESSION['admin_id']) && $_SESSION['role'] === 'admin';
$isStaff = isset($_SESSION['admin_id']) && $_SESSION['role'] === 'staff';

/* ================= DEPARTMENT LOGIC (FIXED) ================= */
if ($isStaff) {
    // STAFF → ONLY SESSION DEPARTMENT
    if (empty($_SESSION['department'])) {
        die("Staff department not found. Please re-login.");
    }
    $department = $_SESSION['department'];
} else {
    // ADMIN → dropdown or all
    $department = $_GET['department'] ?? 'all';
}

/* ================= MAIN QUERY ================= */
$sql = "
SELECT *,
TIMESTAMPDIFF(HOUR, created_at, resolved_at) AS handling_time
FROM complaints
WHERE created_at BETWEEN '$start' AND '$end'
";

if ($department !== 'all') {
    $sql .= " AND department='$department'";
}

$result = $conn->query($sql);

/* ================= STATUS PIE ================= */
$statusSql = "
SELECT status, COUNT(*) AS total
FROM complaints
WHERE created_at BETWEEN '$start' AND '$end'
";

if ($department !== 'all') {
    $statusSql .= " AND department='$department'";
}

$statusSql .= " GROUP BY status";
$statusRes = $conn->query($statusSql);

$labels = [];
$counts = [];

while ($r = $statusRes->fetch_assoc()) {
    $labels[] = $r['status'];
    $counts[] = $r['total'];
}

/* ================= ADMIN ALL → BAR ================= */
$deptData = [];

if ($isAdmin && $department === 'all') {
    $deptRes = $conn->query("
        SELECT department,
               COUNT(*) AS total,
               SUM(status='Resolved') AS resolved
        FROM complaints
        WHERE created_at BETWEEN '$start' AND '$end'
        GROUP BY department
    ");

    while ($d = $deptRes->fetch_assoc()) {
        $deptData[] = $d;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Monthly Report</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body { font-family:Segoe UI; background:#f4f7fb; padding:30px }
table { width:100%; border-collapse:collapse; background:white }
th,td { padding:10px; border:1px solid #ddd; text-align:center }
th { background:#1c2b3a; color:white }
.chart-box { width:450px; margin:30px auto }
</style>
</head>

<body>

<h2>📅 Monthly Report: <?= htmlspecialchars($month) ?></h2>
<h3>Department: <?= htmlspecialchars($department) ?></h3>

<table>
<tr>
<th>ID</th><th>Subject</th><th>Status</th>
<th>Created</th><th>Resolved</th><th>Handling Time (hrs)</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['subject']) ?></td>
<td><?= $row['status'] ?></td>
<td><?= $row['created_at'] ?></td>
<td><?= $row['resolved_at'] ?? '-' ?></td>
<td><?= $row['handling_time'] ?? '-' ?></td>
</tr>
<?php endwhile; ?>
</table>

<h3>📊 Complaint Status Distribution</h3>
<div class="chart-box">
<canvas id="statusChart"></canvas>
</div>

<?php if ($isAdmin && $department === 'all'): ?>
<h3>🏢 Department-wise Comparison</h3>
<div class="chart-box">
<canvas id="deptChart"></canvas>
</div>
<?php endif; ?>

<script>
new Chart(document.getElementById('statusChart'), {
    type: 'pie',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
            data: <?= json_encode($counts) ?>,
            backgroundColor: ["#f39c12","#3498db","#2ecc71","#e74c3c","#95a5a6"]
        }]
    }
});
</script>

<?php if ($isAdmin && $department === 'all'): ?>
<script>
const deptData = <?= json_encode($deptData) ?>;
new Chart(document.getElementById('deptChart'), {
    type: 'bar',
    data: {
        labels: deptData.map(d => d.department),
        datasets: [
            { label:'Total', data:deptData.map(d=>d.total), backgroundColor:'#34495e' },
            { label:'Resolved', data:deptData.map(d=>d.resolved), backgroundColor:'#2ecc71' }
        ]
    }
});
</script>
<?php endif; ?>

</body>
</html>