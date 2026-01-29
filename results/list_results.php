<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

include "../config/db.php";

// Fetch results with student names
$sql = "
    SELECT 
        r.id,
        s.full_name,
        r.subject,
        r.score,
        r.grade
    FROM student_results r
    JOIN students s ON r.student_id = s.id
    ORDER BY r.id DESC
";

$results = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Results | StudentSys</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body { font-family:'Segoe UI',sans-serif; margin:0; display:flex; background:#f8fafc; }
.sidebar { width:240px; background:#1e293b; color:#fff; height:100vh; position:fixed; padding:20px 0; }
.sidebar h2 { text-align:center; color:#4cc9f0; margin-bottom:30px; }
.sidebar a { display:flex; gap:12px; padding:15px 25px; color:#cbd5e1; text-decoration:none; }
.sidebar a:hover { background:rgba(255,255,255,0.05); color:#fff; }

.main { margin-left:240px; padding:40px; width:100%; }
.header { display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; }
.header a { background:#4361ee; color:#fff; padding:10px 16px; border-radius:8px; text-decoration:none; }

table { width:100%; border-collapse:collapse; background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 5px 15px rgba(0,0,0,0.05); }
th, td { padding:14px; border-bottom:1px solid #e2e8f0; text-align:left; }
th { background:#f1f5f9; }
tr:hover { background:#f8fafc; }

.grade-A { color:#16a34a; font-weight:bold; }
.grade-B { color:#2563eb; }
.grade-C { color:#ca8a04; }
.grade-D { color:#ea580c; }
.grade-F { color:#dc2626; font-weight:bold; }
</style>
</head>
<body>

<aside class="sidebar">
    <h2>StudentSys</h2>
    <a href="../dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
    <a href="../students/list.php"><i class="fa-solid fa-users"></i> Students</a>
    <a href="../courses/list.php"><i class="fa-solid fa-book"></i> Courses</a>
    <a href="list_results.php" style="background:rgba(255,255,255,0.1);color:#fff;">
        <i class="fa-solid fa-file"></i> Results
    </a>
    <a href="../auth/logout.php"><i class="fa-solid fa-power-off"></i> Logout</a>
</aside>

<div class="main">
    <div class="header">
        <h1>Student Results</h1>
        <a href="add.php"><i class="fa-solid fa-plus"></i> Add Result</a>
    </div>

    <?php if ($results->num_rows > 0): ?>
    <table>
        <tr>
            <th>Student</th>
            <th>Subject</th>
            <th>Score</th>
            <th>Grade</th>
        </tr>
        <?php while ($row = $results->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['full_name']) ?></td>
            <td><?= htmlspecialchars($row['subject']) ?></td>
            <td><?= $row['score'] ?></td>
            <td class="grade-<?= $row['grade'] ?>"><?= $row['grade'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <?php else: ?>
        <p>No results added yet.</p>
    <?php endif; ?>
</div>

</body>
</html>
