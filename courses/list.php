<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}
include "../config/db.php";
$courses = $conn->query("SELECT * FROM courses ORDER BY course_name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Courses | StudentSys</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --dark: #1e293b;
            --light: #f8fafc;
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
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar h2 { text-align: center; color: #4cc9f0; margin-bottom: 30px; letter-spacing: 1px; }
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
        }

        .header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header-flex h1 { margin: 0; font-size: 1.8em; color: var(--dark); }

        .btn-add {
            background: var(--primary);
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
        }
        .btn-add:hover { background: #374151; transform: translateY(-2px); }

        .table-container {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            padding: 15px;
            background: #f1f5f9;
            color: #64748b;
            font-size: 0.85em;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 2px solid #e2e8f0;
        }

        td {
            padding: 18px 15px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.95em;
        }

        .course-code {
            background: #eef2ff;
            color: var(--primary);
            padding: 4px 8px;
            border-radius: 5px;
            font-weight: 700;
            font-family: 'Courier New', Courier, monospace;
        }

        .dept-label {
            color: #64748b;
            font-style: italic;
            font-size: 0.9em;
        }

        .actions a {
            color: #94a3b8;
            text-decoration: none;
            margin-left: 10px;
            transition: 0.3s;
        }
        .actions a:hover { color: #ef4444; }

    </style>
</head>
<body>

<aside class="sidebar">
    <h2>SRS</h2>
    <ul>
        <li><a href="../dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
        <li><a href="../students/list.php"><i class="fa-solid fa-users"></i> Students</a></li>
        <li><a href="list.php" style="background: rgba(255,255,255,0.1); color: #fff;"><i class="fa-solid fa-book"></i> Courses</a></li>
        <li><a href="../auth/logout.php" style="margin-top: 50px;"><i class="fa-solid fa-power-off"></i> Logout</a></li>
    </ul>
</aside>

<main class="main-content">
    <div class="header-flex">
        <div>
            <h1>Academic Courses</h1>
            <p style="color: #64748b; margin-top: 5px;">Manage the list of available departments and programs.</p>
        </div>
        <a href="add.php" class="btn-add"><i class="fa-solid fa-plus"></i> Create New Course</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th width="10%">Code</th>
                    <th width="40%">Course Name</th>
                    <th width="30%">Department</th>
                    <th width="10%" style="text-align: center;">Students</th>
                    <th width="10%" style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($courses->num_rows > 0): ?>
                    <?php while ($row = $courses->fetch_assoc()): ?>
                    <tr>
                        <td><span class="course-code"><?= $row['course_code'] ?? 'C-'.$row['id'] ?></span></td>
                        <td><strong><?= $row['course_name'] ?></strong></td>
                        <td class="dept-label"><?= $row['department'] ?? 'General Academics' ?></td>
                        <td style="text-align: center;">
                            <i class="fa-solid fa-user-check" style="color: #cbd5e1;"></i>
                        </td>
                        <td class="actions" style="text-align: right;">
                            <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this course?')">
                                <i class="fa-solid fa-trash-can"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 40px; color: #94a3b8;">
                            No courses available. Start by adding one!
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

</body>
</html>