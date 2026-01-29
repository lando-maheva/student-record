<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

include "config/db.php"; // Make sure this path is correct

// Get logged-in user ID
$userId = $_SESSION['user']['id'] ?? null;

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
$stmt = $conn->prepare("SELECT username, role FROM users WHERE id = ?");
if (!$stmt) {
    die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
}
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$error = "";
$success = "";

if (isset($_POST['update_profile'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!empty($password)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET username=?, password=? WHERE id=?");
        $stmt->bind_param("ssi", $username, $hashedPassword, $userId);
    } else {
        $stmt = $conn->prepare("UPDATE users SET username=? WHERE id=?");
        $stmt->bind_param("si", $username, $userId);
    }

    if ($stmt->execute()) {
        $success = "Profile updated successfully!";
        $_SESSION['user']['username'] = $username; // Update session username
    } else {
        $error = "Error updating profile: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Settings | SRS</title>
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
body { font-family: 'Segoe UI', sans-serif; margin:0; display:flex; color: var(--text); background: var(--light);}
.sidebar { width: var(--sidebar-width); background: var(--dark); color:#fff; height:100vh; position:fixed; padding:20px 0;}
.sidebar h2 { text-align:center; color:#4cc9f0; margin-bottom:30px;}
.sidebar ul { list-style:none; padding:0;}
.sidebar a { padding:15px 25px; color:#cbd5e1; text-decoration:none; display:flex; align-items:center; gap:12px; transition:0.3s;}
.sidebar a:hover { background: rgba(255,255,255,0.05); color:#fff;}
.sidebar a.active { background: rgba(255,255,255,0.1); color:#fff;}
.main-content { margin-left: var(--sidebar-width); width:calc(100% - var(--sidebar-width)); padding:40px; display:flex; flex-direction:column; align-items:center;}
.header-section { width:100%; max-width:600px; margin-bottom:20px;}
.header-section h1 { margin:0; font-size:1.8em;}
.form-card { background:#fff; width:100%; max-width:600px; padding:40px; border-radius:15px; box-shadow:0 10px 25px rgba(0,0,0,0.05);}
.form-group { margin-bottom:20px;}
.form-group label { display:block; margin-bottom:8px; font-weight:600; font-size:0.9em;}
input { width:100%; padding:12px 15px; border:1px solid var(--border); border-radius:8px; font-size:1em; box-sizing:border-box; transition:border-color 0.3s;}
input:focus { outline:none; border-color: var(--primary); box-shadow:0 0 0 3px rgba(67,97,238,0.1);}
button { width:100%; padding:14px; background: var(--primary); color:white; border:none; border-radius:8px; font-size:1em; font-weight:600; cursor:pointer; transition: background 0.3s; margin-top:10px;}
button:hover { background:#374151;}
.alert { padding:10px 15px; border-radius:8px; margin-bottom:20px; }
.alert-success { background:#d1fae5; color:#065f46; }
.alert-error { background:#fee2e2; color:#991b1b; }
</style>
</head>
<body>

<aside class="sidebar">
    <h2>SRS</h2>
    <ul>
        <li><a href="../dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
        <li><a href="../students/list.php"><i class="fa-solid fa-users"></i> Students</a></li>
        <li><a href="../courses/list.php"><i class="fa-solid fa-book"></i> Courses</a></li>
        <li><a href="settings.php" class="active"><i class="fa-solid fa-gear"></i> Settings</a></li>
        <li><a href="../auth/logout.php"><i class="fa-solid fa-power-off"></i> Logout</a></li>
    </ul>
</aside>

<main class="main-content">
    <div class="header-section">
        <h1>Settings</h1>
        <p>Update your username or change your password.</p>
        <?php if($error) echo "<div class='alert alert-error'>$error</div>"; ?>
        <?php if($success) echo "<div class='alert alert-success'>$success</div>"; ?>
    </div>

    <div class="form-card">
        <form method="POST" onsubmit="this.querySelector('button').disabled=true;">
            <div class="form-group">
                <label>Username</label>
<input type="text" name="username" value="<?= htmlspecialchars($user['username'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>New Password (leave blank to keep current)</label>
                <input type="password" name="password" placeholder="Enter new password">
            </div>
            <button type="submit" name="update_profile">Update Profile</button>
        </form>
    </div>
</main>

</body>
</html>
