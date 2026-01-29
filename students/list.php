<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

include "../config/db.php";
$sql = "SELECT students.*, courses.course_name
        FROM students
        LEFT JOIN courses ON students.course_id = courses.id
        ORDER BY students.id DESC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Records | StudentSys</title>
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
            transition: 0.3s;
            box-shadow: 0 4px 6px rgba(67, 97, 238, 0.2);
        }
        .btn-add:hover { background: #374151; transform: translateY(-2px); }

        /* --- Table Styling --- */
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

        tr:hover { background: #f8fafc; }
        .badge {
            background: #e0e7ff;
            color: #4361ee;
            padding: 4px 10px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.85em;
        }

        .reg-no { color: var(--dark); font-weight: 700; font-family: monospace; }
        .actions a {
            text-decoration: none;
            padding: 8px;
            border-radius: 5px;
            font-size: 0.9em;
            margin-right: 5px;
            transition: 0.2s;
        }
        .edit { color: var(--primary); background: #eef2ff; }
        .delete { color: #ef4444; background: #fef2f2; }
        
        .actions a:hover { opacity: 0.7; }

    </style>
</head>
<body>

<aside class="sidebar">
    <h2>StudentSys</h2>
    <ul>
        <li><a href="../dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
        <li><a href="list.php" style="color: #fff; background: rgba(255,255,255,0.1);"><i class="fa-solid fa-users"></i> Students</a></li>
        <li><a href="../courses/list.php"><i class="fa-solid fa-book"></i> Courses</a></li>
        <li><a href="../auth/logout.php" style="margin-top: 50px;"><i class="fa-solid fa-power-off"></i> Logout</a></li>
    </ul>
</aside>

<main class="main-content">
    <div class="header-flex">
        <div>
            <h1>Student Records</h1>
            <p style="color: #64748b; margin-top: 5px;">Manage and view all registered students below.</p>
        </div>
        <a href="add.php" class="btn-add"><i class="fa-solid fa-plus"></i> Add New Student</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Reg No</th>
                    <th>Full_Name</th>
                    <th>Gender</th>
                    <th>Date of Birth</th>
                    <th>Course</th>
                    <th style="text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
    <td class="reg-no"><?= $row['reg_no'] ?></td>
    <td><strong><?= $row['full_name'] ?></strong></td>
    <td><?= $row['gender'] ?></td>
    <td><?= date('M d, Y', strtotime($row['dob'])) ?></td>
    <td><?= $row['department'] ?></td>
    <td><span class="badge"><?= $row['level'] ?></span></td>
    <td><span class="badge"><?= $row['course_name'] ?? 'Unassigned' ?></span></td>
    <td class="actions" style="text-align:center;">
        <a href="edit.php?id=<?= $row['id'] ?>" class="edit">
            <i class="fa-solid fa-pen-to-square"></i>
        </a>
        <a href="delete.php?id=<?= $row['id'] ?>" class="delete"
           onclick="return confirm('Delete this student?')">
            <i class="fa-solid fa-trash"></i>
        </a>
    </td>
</tr>

                        <td><span class="reg-no"><?= $row['reg_no'] ?></span></td>
                        <td><strong><?= $row['full_name'] ?></strong></td>
                       <td><?= $row['gender'] ?></td>
<td><i class="fa-regular fa-calendar-days" style="color:#94a3b8;"></i>
    <?= date('M d, Y', strtotime($row['dob'])) ?>
</td>
<td><?= $row['department'] ?></td>
<td><span class="badge"><?= $row['level'] ?></span></td>
<td><span class="badge"><?= $row['course_name'] ?? 'Unassigned' ?></span></td>

                        <td class="actions" style="text-align: center;">
                            <a href="edit.php?id=<?= $row['id'] ?>" class="edit" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                            <a href="delete.php?id=<?= $row['id'] ?>" class="delete" title="Delete" onclick="return confirm('Permanently delete this student?')">
                               <i class="fa-solid fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: #94a3b8;">
                            <i class="fa-solid fa-folder-open" style="font-size: 2em; display: block; margin-bottom: 10px;"></i>
                            No student records found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

</body>
</html>