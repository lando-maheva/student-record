<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

include "../config/db.php";
$students = $conn->query("SELECT id, full_name FROM students");
if (isset($_POST['add_result'])) {
    $student_id = $_POST['student_id'];
    $subject    = $_POST['subject'];
    $score      = $_POST['score'];
    if ($score >= 70) $grade = 'A';
    elseif ($score >= 60) $grade = 'B';
    elseif ($score >= 50) $grade = 'C';
    elseif ($score >= 40) $grade = 'D';
    else $grade = 'F';
    $stmt = $conn->prepare("INSERT INTO student_results (student_id, subject, score, grade) VALUES (?, ?, ?, ?)");
    if (!$stmt) {
        die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
    }
    $stmt->bind_param("isds", $student_id, $subject, $score, $grade);

    if ($stmt->execute()) {
        header("Location: list_results.php");
        exit();
    } else {
        $error = "Error adding result: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Student Result | StudentSys</title>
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
body { font-family: 'Segoe UI', sans-serif; margin: 0; background: var(--light); display: flex; color: var(--text); }
.sidebar { width: var(--sidebar-width); background: var(--dark); color: #fff; height: 100vh; position: fixed; padding: 20px 0; }
.sidebar h2 { text-align: center; color: #4cc9f0; margin-bottom: 30px; }
.sidebar ul { list-style: none; padding: 0; }
.sidebar a { padding: 15px 25px; color: #cbd5e1; text-decoration: none; display: flex; align-items: center; gap: 12px; transition: 0.3s; }
.sidebar a:hover { background: rgba(255,255,255,0.05); color: #fff; }
.main-content { margin-left: var(--sidebar-width); width: calc(100% - var(--sidebar-width)); padding: 40px; display: flex; flex-direction: column; align-items: center; }
.header-section { width: 100%; max-width: 600px; margin-bottom: 20px; }
.header-section h1 { margin: 0; font-size: 1.8em; }
.form-card { background: #fff; width: 100%; max-width: 600px; padding: 40px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
.form-group { margin-bottom: 20px; }
.form-group label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9em; }
input, select { width: 100%; padding: 12px 15px; border: 1px solid var(--border); border-radius: 8px; font-size: 1em; box-sizing: border-box; transition: border-color 0.3s; }
input:focus, select:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(67,97,238,0.1); }
button { width: 100%; padding: 14px; background: var(--primary); color: white; border: none; border-radius: 8px; font-size: 1em; font-weight: 600; cursor: pointer; transition: background 0.3s; margin-top: 10px; }
button:hover { background: #374151; }
.back-link { display: inline-block; margin-top: 20px; color: #64748b; text-decoration: none; font-size: 0.9em; }
.alert { padding:10px 15px; border-radius:8px; margin-bottom:20px; }
.alert-error { background:#fee2e2; color:#991b1b; }
</style>
</head>
<body>

<aside class="sidebar">
    <h2>StudentSys</h2>
    <ul>
        <li><a href="../dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
        <li><a href="../students/list.php"><i class="fa-solid fa-users"></i> Students</a></li>
        <li><a href="../courses/list.php"><i class="fa-solid fa-book"></i> Courses</a></li>
        <li><a href="list_results.php" style="background: rgba(255,255,255,0.1); color:#fff;"><i class="fa-solid fa-file"></i> Results</a></li>
        <li><a href="../auth/logout.php"><i class="fa-solid fa-power-off"></i> Logout</a></li>
    </ul>
</aside>

<main class="main-content">
    <div class="header-section">
        <h1>Add Student Result</h1>
        <p>Enter a new result for a student.</p>
        <?php if(isset($error)) echo "<div class='alert alert-error'>$error</div>"; ?>
    </div>

    <div class="form-card">
        <form method="POST">
            <div class="form-group">
                <label>Student</label>
                <select name="student_id" required>
                    <option value="">Select Student</option>
                    <?php while($row = $students->fetch_assoc()): ?>
                        <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['full_name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Subject</label>
                <input type="text" name="subject" placeholder="e.g. Mathematics" required>
            </div>

            <div class="form-group">
                <label>Score</label>
                <input type="number" name="score" min="0" max="100" required>
            </div>

            <button type="submit" name="add_result">Add Result</button>
        </form>
    </div>

    <a href="list_results.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> View All Results</a>
</main>

</body>
</html>
