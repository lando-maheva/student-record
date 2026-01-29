<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

include "../config/db.php";
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid student ID.");
}

$student_id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT full_name, reg_no FROM students WHERE id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Student not found.");
}

$student = $result->fetch_assoc();

$stmt = $conn->prepare("SELECT subject, score, grade FROM results WHERE student_id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$results = $stmt->get_result();

$total = 0;
$count = 0;
$scores = [];
while ($row = $results->fetch_assoc()) {
    $total += $row['score'];
    $count++;
    $scores[] = $row;
}
$average = $count > 0 ? round($total / $count, 2) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Result Slip | <?= htmlspecialchars($student['full_name']) ?></title>
<style>
    body { font-family: 'Arial', sans-serif; background: #f8fafc; padding: 40px; }
    .slip { max-width: 700px; margin: auto; background: #fff; padding: 30px; border: 2px solid #000; border-radius: 10px; }
    .header { text-align: center; margin-bottom: 30px; }
    .header img { max-height: 80px; margin-bottom: 10px; }
    .header h2 { margin: 0; font-size: 1.8em; }
    .header p { margin: 5px 0; font-size: 1em; color: #555; }

    .student-info { margin-bottom: 20px; }
    .student-info p { margin: 5px 0; font-size: 1em; }

    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #000; padding: 10px; text-align: center; }
    th { background: #f0f0f0; }
    .grade-badge { padding: 4px 8px; border-radius: 5px; font-weight: bold; background: #e2e8f0; }
    .totals { margin-top: 20px; text-align: right; font-weight: bold; font-size: 1em; }

    @media print {
        body { padding: 0; }
        .slip { border: none; border-radius: 0; }
    }
</style>
</head>
<body onload="window.print()">

<div class="slip">
    <div class="header">
        <img src="../assets/images/school-logo.png" alt="School Logo">
        <h2>NFONAP</h2>
        <p>Academic Result Slip</p>
        <p>Term: 1 | Academic Year: 2025/2026</p>
    </div>

    <div class="student-info">
        <p><strong>Student Name:</strong> <?= htmlspecialchars($student['full_name']) ?></p>
        <p><strong>Reg No:</strong> <?= htmlspecialchars($student['reg_no']) ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Subject</th>
                <th>Score (%)</th>
                <th>Grade</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($count > 0): ?>
                <?php foreach ($scores as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['subject']) ?></td>
                        <td><?= htmlspecialchars($row['score']) ?></td>
                        <td><span class="grade-badge"><?= htmlspecialchars($row['grade']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" style="padding:20px;">No results recorded for this student.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php if ($count > 0): ?>
    <div class="totals">
        <p>Total Score: <?= $total ?>%</p>
        <p>Average Score: <?= $average ?>%</p>
    </div>
    <?php endif; ?>
</div>

</body>
</html>
