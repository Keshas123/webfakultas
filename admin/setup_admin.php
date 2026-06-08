<?php
// Run this once to insert a default admin user. Delete or protect after use.
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth.php';

// If any admin exists, refuse to run from web and instruct to delete
$check = $conn->query('SELECT COUNT(*) as c FROM admins')->fetch_assoc();
if ((int)$check['c'] > 0) {
    echo "Admin user(s) already exist. For security, remove or protect this script.\n";
    exit;
}

// If GET: show simple confirmation form (to avoid accidental runs). If POST: create admin.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $token = generate_csrf_token();
    echo "<h3>Setup Admin</h3>";
    echo "<p>This will create a default admin account. Fill the form then delete this script.</p>";
    echo "<form method=\"post\">";
    echo csrf_input();
    echo "<div><label>Username<br><input name=\"username\" required></label></div>";
    echo "<div><label>Password<br><input name=\"password\" required></label></div>";
    echo "<div><button type=\"submit\">Create Admin</button></div>";
    echo "</form>";
    exit;
}

// POST: verify CSRF and create admin
require_csrf_or_die($_POST['csrf_token'] ?? '');
$username = $_POST['username'] ?? 'admin';
$password = $_POST['password'] ?? 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)');
$stmt->bind_param('ss', $username, $hash);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "Admin created. Username: {$username}\n";
    echo "Delete or secure this script after use.\n";
} else {
    echo "Gagal membuat admin.\n";
}
