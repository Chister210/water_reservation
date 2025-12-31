<?php
// Generate password hash for admin account
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Password: $password<br>";
echo "Hash: $hash<br><br>";

echo "SQL Command:<br>";
echo "<textarea rows='5' cols='100' style='font-family: monospace;'>";
echo "INSERT INTO `admin_users` (`username`, `name`, `email`, `password`, `role`, `created_at`) ";
echo "VALUES ('admin', 'Admin User', 'admin@aquapure.com', '$hash', 'administrator', NOW());";
echo "</textarea>";
?>
