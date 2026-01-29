<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

include "../config/db.php";

$id = $_GET['id'];
$error = "";

$result = $conn->query("SELECT * FROM students WHERE id='$id'");
$student = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $reg = $_POST['reg_no'];
    $name = $_POST['full_name']; 
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $course_id = $_POST['course_id'];

    $sql = "UPDATE students SET 
            reg_no='$reg', 
            full_name='$name', 
            gender='$gender', 
            dob='$dob', 
            course_id='$course_id' 
            WHERE id='$id'";

    if ($conn->query($sql)) {
        header("Location: list.php?msg=updated");
        exit();
    } else {
        $error = "Error updating student: " . $conn->error;
    }
}
$courses = $conn->query("SELECT * FROM courses");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student | StudentSys</title>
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
        .main-content {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            padding: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .header-section { width: 100%; max-width: 600px; margin-bottom: 20px; }
        .header-section h1 { margin: 0; font-size: 1.8em; color: var(--dark); }
        .form-card {
            background: #fff;
            width: 100%;
            max-width: 600px;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        .error-msg {
            background: #fee2e2;
            color: #dc2626;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9em;
            border: 1px solid #fecaca;
        }

        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9em; }

        input, select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 1em;
            box-sizing: border-box; 
            transition: 0.3s;
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        .btn-group { display: flex; gap: 10px; margin-top: 20px; }

        button {
            flex: 2;
            padding: 14px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-cancel {
            flex: 1;
            background: #e2e8f0;
            color: #475569;
            text-align: center;
            text-decoration: none;
            padding: 14px;
            border-radius: 8px;
            font-weight: 600;
        }

        button:hover { background: #3341c1; }
        .btn-cancel:hover { background: #cbd5e1; }

    </style>
</head>
<body>

<aside class="sidebar">
    <h2>SRS</h2>
    <ul>
        <li><a href="../dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
        <li><a href="list.php"><i class="fa-solid fa-users"></i> Students</a></li>
        <li><a href="../courses/list.php"><i class="fa-solid fa-book"></i> Courses</a></li>
        <li><a href="../auth/logout.php"><i class="fa-solid fa-power-off"></i> Logout</a></li>
    </ul>
</aside>

<main class="main-content">
    <div class="header-section">
        <h1>Edit Student Details</h1>
        <p>Update information for <strong><?= htmlspecialchars($student['full_name']) ?></strong></p>
    </div>

    <div class="form-card">
        <?php if ($error): ?>
            <div class="error-msg"><i class="fa-solid fa-circle-exclamation"></i> <?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Registration Number</label>
                <input type="text" name="reg_no" value="<?= htmlspecialchars($student['reg_no']) ?>" required>
            </div>

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" value="<?= htmlspecialchars($student['full_name']) ?>" required>
            </div>

            <div style="display: flex; gap: 20px;">
                <div class="form-group" style="flex: 1;">
                    <label>Gender</label>
                    <select name="gender" required>
                        <option value="Male" <?= $student['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= $student['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
                    </select>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Date of Birth</label>
                    <input type="date" name="dob" value="<?= $student['dob'] ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label>Assigned Course</label>
                <select name="course_id" required>
                    <?php while ($course = $courses->fetch_assoc()): ?>
                        <option value="<?= $course['id'] ?>" <?= $student['course_id'] == $course['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($course['course_name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="btn-group">
                <button type="submit" name="update">Save Changes</button>
                <a href="list.php" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</main>

</body>
</html>