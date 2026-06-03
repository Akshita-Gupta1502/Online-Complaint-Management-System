<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit;
}

include "connect.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_id     = $_SESSION['user_id'];
    $department  = $_POST['department'];
    $issue       = $_POST['issue'];
    $other_issue = trim($_POST['other_issue'] ?? '');
    $description = trim($_POST['description']);

    /* ---------- DESCRIPTION VALIDATION (SERVER) ---------- */
    $words = preg_split('/\s+/', $description, -1, PREG_SPLIT_NO_EMPTY);
    if (count($words) > 50) {
        $error = "Description word limit exceeded (max 50 words).";
    }

    // Use custom issue if "Other"
    if ($issue === "Other" && !empty($other_issue)) {
        $issue = $other_issue;
    }

    /* ---------- IMAGE UPLOAD ---------- */
    $imageName = null;

    if (empty($error) && !empty($_FILES['complaint_image']['name'])) {

        $allowedTypes = ['image/jpeg', 'image/png'];
        $maxSize = 2 * 1024 * 1024; // 2 MB

        if (!in_array($_FILES['complaint_image']['type'], $allowedTypes)) {
            $error = "Only JPG and PNG images are allowed.";
        } elseif ($_FILES['complaint_image']['size'] > $maxSize) {
            $error = "Image size must be less than 2 MB.";
        } else {

            $uploadDir = "uploads/";

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $imageName = time() . "_" . basename($_FILES['complaint_image']['name']);
            $targetPath = $uploadDir . $imageName;

            if (!move_uploaded_file($_FILES['complaint_image']['tmp_name'], $targetPath)) {
                $error = "Failed to upload image.";
            }
        }
    }

    /* ---------- DATABASE INSERT ---------- */
    if (empty($error)) {

        $sql = "INSERT INTO complaints
                (user_id, department, subject, description, image, status, created_at)
                VALUES
                ('$user_id', '$department', '$issue', '$description', '$imageName', 'Pending', NOW())";

        if ($conn->query($sql)) {
            $success = "Complaint filed successfully.";
        } else {
            $error = "Database error. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>File Complaint</title>
    <link rel="stylesheet" href="file_complaint_style.css">
</head>
<body>

<div class="container">
    <h2>File a Complaint</h2>

    <?php if ($success): ?><div class="success"><?= $success ?></div><?php endif; ?>
    <?php if ($error): ?><div class="error"><?= $error ?></div><?php endif; ?>

    <form method="POST" enctype="multipart/form-data" onsubmit="return validateForm();">

        <label>Department</label>
        <select name="department" id="department" required>
            <option value="">Select Department</option>
            <option value="IT">IT Support</option>
            <option value="Accounts">Accounts & Finance</option>
            <option value="Hostel">Hostel</option>
            <option value="Academics">Academics</option>
            <option value="Library">Library</option>
            <option value="Examination">Examination Cell</option>
            <option value="Transport">Transport</option>
            <option value="Maintenance">Maintenance</option>
            <option value="Security">Security</option>
            <option value="Administration">Administration</option>
        </select>

        <label>Issue</label>
        <select name="issue" id="issue" required>
            <option value="">Select Issue</option>
        </select>

        <input type="text" name="other_issue" id="other_issue"
               placeholder="Enter your issue"
               style="display:none;">

        <label>Description (Max 50 words)</label>
        <textarea name="description" id="description" required></textarea>

        <div class="word-count">
            Words: <span id="wordCount">0</span> / 50
        </div>

        <label>
            Upload Image (Optional)
            <small style="color:#666">(JPG/PNG, Max 2 MB)</small>
        </label>
        <input type="file" name="complaint_image" id="complaint_image" accept=".jpg,.png">

        <button type="submit">Submit Complaint</button>
    </form>

    <a href="dashboard.php" class="back">← Back to Dashboard</a>
</div>

<script>
const departmentIssues = {
    IT: ["WiFi Not Working","Network Issue","ERP/Login Issue","Software Issue","Other"],
    Accounts: ["Fees Issue","Refund","Scholarship","Late Fees Extension","Other"],
    Hostel: ["Room Cleanliness","Water Issue","Electricity","Mess Food","Other"],
    Academics: ["Attendance","Marks","Faculty Issue","Timetable","Other"],
    Library: ["Book Availability","Fine Issue","Digital Access","Other"],
    Examination: ["Admit Card","Result","Re-evaluation","Backlog","Other"],
    Transport: ["Bus Timing","Route Issue","Bus Pass","Other"],
    Maintenance: ["Furniture","AC/Fan","Washroom","Lift","Other"],
    Security: ["Safety Issue","Lost & Found","Parking","Other"],
    Administration: ["Certificate Issue","ID Card","Office Delay","Other"]
};

document.getElementById("department").addEventListener("change", function () {
    const issue = document.getElementById("issue");
    issue.innerHTML = '<option value="">Select Issue</option>';

    if (departmentIssues[this.value]) {
        departmentIssues[this.value].forEach(i => {
            issue.innerHTML += `<option value="${i}">${i}</option>`;
        });
    }
});

document.getElementById("issue").addEventListener("change", function () {
    document.getElementById("other_issue").style.display =
        this.value === "Other" ? "block" : "none";
});

const description = document.getElementById("description");
const wordCount = document.getElementById("wordCount");

description.addEventListener("input", () => {
    let words = description.value.trim().split(/\s+/).filter(w => w);
    if (words.length > 50) {
        alert("Description cannot exceed 50 words.");
        description.value = words.slice(0, 50).join(" ");
        words = words.slice(0, 50);
    }
    wordCount.textContent = words.length;
});

/* ---------- FINAL FORM VALIDATION ---------- */
function validateForm() {

    // Word limit check
    let words = description.value.trim().split(/\s+/).filter(w => w);
    if (words.length > 50) {
        alert("Description word limit exceeded (max 50 words).");
        return false;
    }

    // Image size check
    const fileInput = document.getElementById("complaint_image");
    if (fileInput.files.length > 0) {
        const file = fileInput.files[0];
        if (file.size > 2 * 1024 * 1024) {
            alert("Image size must be less than 2 MB.");
            return false;
        }
    }

    return true;
}
</script>

</body>
</html>