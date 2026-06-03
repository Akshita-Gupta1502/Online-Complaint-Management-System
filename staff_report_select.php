<?php
session_start();

if (!isset($_SESSION['staff_id'])) {
    header("Location: index.html");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Select Month</title>
<style>
body { font-family: Segoe UI; background:#f4f7fb; padding:40px }
form { background:white; padding:20px; width:300px; margin:auto }
button { padding:10px; width:100%; margin-top:10px }
</style>
</head>
<body>

<h3>Select Month for Report</h3>

<form method="GET" action="report_preview.php">
    <label>Select Month</label>
    <input type="month" name="month" required>
    <button type="submit">View Report</button>
</form>

</body>
</html>