<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

include "../config/db.php";

if (isset($_POST['add_course'])) {
    $id = $_POST['id'];
    $course_name = $_POST['course_name'];
    $course_code = $_POST['course_code'];
    $department  = $_POST['department'];
    $stmt = $conn->prepare("INSERT INTO courses (id, course_name, course_code, department) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $id, $course_name, $course_code, $department);

    if ($stmt->execute()) {
        header("Location: list.php");
        exit();
    } else {
        $error = "Error adding course: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Course | StudentSys</title>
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
input { width: 100%; padding: 12px 15px; border: 1px solid var(--border); border-radius: 8px; font-size: 1em; box-sizing: border-box; transition: border-color 0.3s; }
input:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1); }
button { width: 100%; padding: 14px; background: var(--primary); color: white; border: none; border-radius: 8px; font-size: 1em; font-weight: 600; cursor: pointer; transition: background 0.3s; margin-top: 10px; }
button:hover { background: #374151; }
.back-link { display: inline-block; margin-top: 20px; color: #64748b; text-decoration: none; font-size: 0.9em; }
</style>
</head>
<body>

<aside class="sidebar">
    <h2>SRS</h2>
    <ul>
        <li><a href="../dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
        <li><a href="list.php" style="background: rgba(255,255,255,0.1); color: #fff;"><i class="fa-solid fa-book"></i> Courses</a></li>
        <li><a href="../students/list.php"><i class="fa-solid fa-users"></i> Students</a></li>
        <li><a href="../auth/logout.php"><i class="fa-solid fa-power-off"></i> Logout</a></li>
    </ul>
</aside>

<main class="main-content">
    <div class="header-section">
        <h1>Add New Course</h1>
        <p>Register a new course in the NFONAP record system.</p>
    </div>

    <div class="form-card">
        <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
        <form method="POST">
            <div class="form-group">
                <label>ID</label>
                <input type="number" name="id" placeholder="e.g. 1" required>
            </div>

            <div class="form-group">
                <label>Course Name</label>
                <input type="text" name="course_name" placeholder="e.g. Software Engineering" required>
            </div>

            <div class="form-group">
                <label>Course Code</label>
                <input type="text" name="course_code" placeholder="e.g. SWE201" required>
            </div>

            <div class="form-group">
                <label>Department</label>
                <input type="text" name="department" placeholder="e.g. Information Technology" required>
            </div>

            <button type="submit" name="add_course">Add Course</button>
        </form>
    </div>

    <a href="list.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> View All Courses</a>
</main>

</body>
</html>
