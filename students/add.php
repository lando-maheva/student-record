<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

include "../config/db.php";
$courses = $conn->query("SELECT * FROM courses");
if (isset($_POST['add'])) {
    $reg = $_POST['reg_no'];
    $name = $_POST['full_name'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $course_id = $_POST['course_id'];

    $department = "General";
    $level = "100";
    $stmt = $conn->prepare("INSERT INTO students (reg_no, full_name, gender, dob, department, level, course_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssis", $reg, $name, $gender, $dob, $department, $level, $course_id);

    if ($stmt->execute()) {
        header("Location: list.php");
        exit();
    } else {
        $error = "Error adding student: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Student | StudentSys</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
/* --- Your existing styles --- */
:root { --primary: #4361ee; --dark: #1e293b; --light: #f8fafc; --border: #e2e8f0; --text: #334155; --sidebar-width: 240px; }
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
</style>
</head>
<body>

<aside class="sidebar">
    <h2>StudentSys</h2>
    <ul>
        <li><a href="../dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
        <li><a href="list.php"><i class="fa-solid fa-users"></i> Students</a></li>
        <li><a href="../courses/list.php"><i class="fa-solid fa-book"></i> Courses</a></li>
        <li><a href="../auth/logout.php"><i class="fa-solid fa-power-off"></i> Logout</a></li>
    </ul>
</aside>

<main class="main-content">
    <div class="header-section">
        <h1>Add New Student</h1>
        <p>Enter the details below to register a new student into the system.</p>
        <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    </div>

    <div class="form-card">
        <form method="POST" onsubmit="this.querySelector('button').disabled=true;">
            <div class="form-group">
                <label>Registration Number</label>
                <input type="text" name="reg_no" placeholder="e.g. NF-2026-001" required>
            </div>

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" placeholder="Enter student's full name" required>
            </div>

            <div style="display:flex; gap:20px;">
                <div class="form-group" style="flex:1;">
                    <label>Gender</label>
                    <select name="gender" required>
                        <option value="">Select</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>

                <div class="form-group" style="flex:1;">
                    <label>Date of Birth</label>
                    <input type="date" name="dob" required>
                </div>
            </div>

            <div class="form-group">
                <label>Assigned Course</label>
                <select name="course_id" required>
                    <option value="">Select Course</option>
                    <?php
                    $courses->data_seek(0);
                    while ($course = $courses->fetch_assoc()): ?>
                        <option value="<?= $course['id'] ?>"><?= $course['course_name'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <button type="submit" name="add">Save Student Record</button>
        </form>
    </div>

    <a href="list.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Back to Student List</a>
</main>

</body>
</html>
