<?php
include "config/db.php";

$new = password_hash("admin123", PASSWORD_DEFAULT);
$conn->query("UPDATE users SET password='$new' WHERE username='admin'");

echo "Admin password reset successfully";
