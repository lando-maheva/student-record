<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

include "../config/db.php";

$sql = "SELECT students.id AS student_id, students.full_name,
       GROUP_CONCAT(student_results.subject SEPARATOR '|') AS subjects,
       GROUP_CONCAT(student_results.score SEPARATOR '|') AS scores,
       GROUP_CONCAT(student_results.grade SEPARATOR '|') AS grades
FROM student_results
JOIN students ON student_results.student_id = students.id
GROUP BY students.id, students.full_name
ORDER BY students.full_name ASC";


$results = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Results  SRS</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root {
    --primary: #4361ee;
    --dark: #1e293b;
    --light: #f8fafc;
    --border: #e2e8f0;
    --text: #334155;
    --sidebar-width: 240px;
}

body { 
    font-family: 'Segoe UI', sans-serif; 
    margin: 0; 
    background: var(--light); 
    display: flex;
    color: var(--text);
}

.sidebar {
    width: var(--sidebar-width);
    background: var(--dark);
    color: #fff;
    height: 100vh;
    position: fixed;
    padding: 20px 0;
}
.sidebar h2 { text-align: center; color: #4cc9f0; margin-bottom: 30px; }
.sidebar ul { list-style: none; padding: 0; }
.sidebar a {
    padding: 15px 25px;
    color: #cbd5e1;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 12px;
    transition: 0.3s;
}
.sidebar a:hover { background: rgba(255,255,255,0.05); color: #fff; }
.sidebar a.active { background: var(--primary); color: #fff; }

.main-content {
    margin-left: var(--sidebar-width);
    width: calc(100% - var(--sidebar-width));
    padding: 40px;
}

.header-section { 
    display: flex; 
    justify-content: space-between; 
    align-items: center; 
    margin-bottom: 30px; 
}

.header-text h1 { margin: 0; font-size: 1.8em; }
.header-text p { margin: 5px 0 0; color: #64748b; }

.btn-add {
    background: var(--primary);
    color: white;
    padding: 10px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9em;
    transition: 0.3s;
}
.btn-add:hover { background: #374151; }

.table-card {
    background: #fff;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    overflow: hidden;
}

table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}

th {
    background: #f8fafc;
    padding: 15px;
    font-size: 0.85em;
    text-transform: uppercase;
    letter-spacing: 1px;
    border-bottom: 2px solid var(--border);
}

td {
    padding: 15px;
    border-bottom: 1px solid var(--border);
    font-size: 0.95em;
}

tr:hover { background: #fcfcfc; }
.grade-badge {
    padding: 4px 10px;
    border-radius: 6px;
    font-weight: bold;
    font-size: 0.85em;
    background: #e2e8f0;
}

.score-high { color: #10b981; font-weight: 600; }


.btn-print {
    color: var(--primary);
    text-decoration: none;
    font-weight: 600;
}

.tooltip {
    position: relative;
    display: inline-block;
    cursor: pointer;
}

.tooltip .tooltiptext {
    visibility: hidden;
    width: 160px;
    background-color: #333;
    color: #fff;
    text-align: center;
    padding: 5px 8px;
    border-radius: 6px;
    position: absolute;
    z-index: 1;
    bottom: 125%; 
    left: 50%;
    transform: translateX(-50%);
    opacity: 0;
    transition: opacity 0.3s;
    font-size: 0.8em;
}

.tooltip:hover .tooltiptext {
    visibility: visible;
    opacity: 1;
}
.sidebar .logo {
            padding: 25px;
            font-size: 1.5em;
            font-weight: 800;
            letter-spacing: 1px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--success);
        }
.btn-print:hover { text-decoration: underline; }
</style>
</head>
<body>

<aside class="sidebar">
    <div class="logo">
        <i class="fa-solid fa-graduation-cap"></i> SRS
    </div>
    <ul>
        <li><a href="../dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
        <li><a href="../students/list.php"><i class="fa-solid fa-users"></i> Students</a></li>
        <li><a href="view.php" class="active"><i class="fa-solid fa-file-invoice"></i> Results</a></li>
        <li><a href="../courses/list.php"><i class="fa-solid fa-book"></i> Courses</a></li>
        <li><a href="../auth/logout.php"><i class="fa-solid fa-power-off"></i> Logout</a></li>
    </ul>
</aside>

<main class="main-content">
    <div class="header-section">
        <div class="header-text">
            <h1>Student Results</h1>
            <p>Viewing all academic records and performance scores.</p>
        </div>
        <a href="add.php" class="btn-add"><i class="fa-solid fa-plus"></i> Add New Result</a>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Student Name</th>
                    <th>Subjects</th>
                    <th>Scores</th>
                    <th>Grades</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($results->num_rows > 0): ?>
                    <?php while ($row = $results->fetch_assoc()): ?>
                        <?php
                        $subjects = explode('|', $row['subjects']);
                        $scores = explode('|', $row['scores']);
                        $grades = explode('|', $row['grades']);
                        ?>
                        <tr>
                            <td>#<?= $row['student_id'] ?></td>
                            <td><strong><?= htmlspecialchars($row['full_name']) ?></strong></td>
                            <td><?= implode(', ', $subjects) ?></td>
                            <td><?= implode(', ', $scores) ?>%</td>
                            <td>
                                <?php foreach ($grades as $g): ?>
                                    <span class="grade-badge"><?= $g ?></span>
                                <?php endforeach; ?>
                            </td>
                            <td>
                                <div class="tooltip">
    <a href="print.php?id=<?= $row['student_id'] ?>" target="_blank" class="btn-print">
        <i class="fa-solid fa-print"></i> Print
    </a>
    <span class="tooltiptext">Click to print full result slip</span>
</div>

                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: #94a3b8;">
                            No results recorded yet.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

</body>
</html>
