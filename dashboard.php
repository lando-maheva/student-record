<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
$student_count = $conn->query("SELECT COUNT(*) as total FROM students")->fetch_assoc()['total'];
$course_count  = $conn->query("SELECT COUNT(*) as total FROM courses")->fetch_assoc()['total'];
$result_count  = $conn->query("SELECT COUNT(*) as total FROM results")->fetch_assoc()['total'];
$user_count    = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];

$recent_students = $conn->query("SELECT * FROM students ORDER BY id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Student Record System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --success: #4cc9f0;
            --dark: #1e293b;
            --light: #f8fafc;
            --text-main: #334155;
            --sidebar-width: 240px;
        }

        body { 
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; 
            margin: 0; 
            background: var(--light); 
            color: var(--text-main);
            display: flex;
        }
        .sidebar {
            width: var(--sidebar-width);
            background: var(--dark);
            color: #fff;
            height: 100vh;
            position: fixed;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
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

        .sidebar nav { padding: 20px 0; }

        .sidebar a {
            padding: 15px 25px;
            color: #cbd5e1;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s;
        }

        .sidebar a:hover, .sidebar a.active {
            background: rgba(255,255,255,0.05);
            color: #fff;
            border-left: 4px solid var(--success);
        }
        .content-area {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            min-height: 100vh;
        }
        .topbar {
            height: 70px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .search-box {
            position: relative;
            width: 300px;
        }

        .search-box input {
            width: 100%;
            padding: 10px 15px 10px 40px;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            background: #f1f5f9;
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 600;
        }

        .profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid var(--primary);
        }
        .main-container { padding: 30px; }

        .welcome-header { margin-bottom: 30px; }
        .welcome-header h1 { margin: 0; font-size: 1.8em; color: var(--dark); }
        .welcome-header p { color: #64748b; margin-top: 5px; }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .card {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: transform 0.3s;
        }

        .card:hover { transform: translateY(-5px); }

        .card-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5em;
            color: #fff;
        }

        .card-info h3 { margin: 0; font-size: 1.8em; }
        .card-info p { margin: 0; color: #64748b; font-size: 0.9em; font-weight: 600; }

        .bg-blue { background: linear-gradient(135deg, #6366f1, #4361ee); }
        .bg-purple { background: linear-gradient(135deg, #a855f7, #7c3aed); }
        .bg-green { background: linear-gradient(135deg, #10b981, #059669); }
        .bg-orange { background: linear-gradient(135deg, #f59e0b, #d97706); }

        .table-container {
            background: #fff;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 15px;
            color: #64748b;
            font-weight: 600;
            border-bottom: 2px solid #f1f5f9;
        }

        td { padding: 15px; border-bottom: 1px solid #f1f5f9; font-size: 0.95em; }

        .btn-action {
            padding: 8px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.9em;
            margin-right: 5px;
        }
        .btn-edit { background: #e0e7ff; color: #4361ee; }
        .btn-delete { background: #fee2e2; color: #ef4444; }

    </style>
</head>
<body>

<div class="sidebar">
    <div class="logo">
        <i class="fa-solid fa-graduation-cap"></i> SRS
    </div>
    <nav>
        <a href="dashboard.php" class="active"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="students/list.php"><i class="fa-solid fa-users"></i> Students</a>
        <a href="courses/list.php"><i class="fa-solid fa-book-open"></i> Courses</a>
        <a href="results/view.php"><i class="fa-solid fa-chart-line"></i> Results</a>
        <a href="settings.php"><i class="fa-solid fa-gear"></i> Settings</a>
        <a href="logout.php" style="margin-top: 50px; color: #f87171;"><i class="fa-solid fa-power-off"></i> Logout</a>
    </nav>
</div>

<div class="content-area">
    <div class="topbar">
        <div class="search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" placeholder="Search for records...">
        </div>
        <div class="profile">
            <span>Admin</span>
            <img src="https://ui-avatars.com/api/?name=Admin&background=4361ee&color=fff" alt="Profile">
        </div>
    </div>

    <div class="main-container">
        <div class="welcome-header">
            <h1>Dashboard Overview</h1>
            <p>Welcome Here is what's happening in the system today.</p>
        </div>

        <div class="cards">
            <div class="card">
                <div class="card-icon bg-blue"><i class="fa-solid fa-user-graduate"></i></div>
                <div class="card-info">
                    <h3><?= $student_count ?></h3>
                    <p>TOTAL STUDENTS</p>
                </div>
            </div>
            <div class="card">
                <div class="card-icon bg-purple"><i class="fa-solid fa-book"></i></div>
                <div class="card-info">
                    <h3><?= $course_count ?></h3>
                    <p>COURSES OFFERED</p>
                </div>
            </div>
            <div class="card">
                <div class="card-icon bg-green"><i class="fa-solid fa-file-invoice"></i></div>
                <div class="card-info">
                    <h3><?= $result_count ?></h3>
                    <p>RESULTS POSTED</p>
                </div>
            </div>
            <div class="card">
                <div class="card-icon bg-orange"><i class="fa-solid fa-shield-halved"></i></div>
                <div class="card-info">
                    <h3><?= $user_count ?></h3>
                    <p>SYSTEM USERS</p>
                </div>
            </div>
        </div>

        <div class="table-container">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                <h2 style="margin:0; font-size:1.3em;">Recently Registered Students</h2>
                <a href="students/add.php" style="background:var(--primary); color:#fff; padding:10px 20px; border-radius:8px; text-decoration:none; font-size:0.9em;">+ Add New Student</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Registration No</th>
                        <th>Full Name</th>
                        <th>Course</th>
                        <th>Gender</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $recent_students->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?= $row['reg_no'] ?></strong></td>
                        <td><?= $row['full_name'] ?></td>
                        <td><span style="background:#f1f5f9; padding:4px 8px; border-radius:4px;"><?= $row['course_id'] ?></span></td>
                        <td><?= $row['gender'] ?></td>
                        <td>
                            <a href="students/edit.php?id=<?= $row['id'] ?>" class="btn-action btn-edit"><i class="fa-solid fa-pen"></i></a>
                            <a href="students/delete.php?id=<?= $row['id'] ?>" class="btn-action btn-delete" onclick="return confirm('Delete this record?');"><i class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>