<?php
require_once 'config/database.php';

$conn = getDBConnection();

echo "<h2>Fixing All Passwords...</h2>";

// Generate fresh hashes
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "New password for all accounts: <strong>admin123</strong><br>";
echo "Generated hash: <code>$hash</code><br><br>";

// Update admin
$stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = 'admin@kln.ac.lk'");
$stmt->bind_param("s", $hash);
if ($stmt->execute()) {
    echo "✅ Admin password updated<br>";
} else {
    echo "❌ Admin update failed<br>";
}

// Update staff accounts
$staff_emails = ['staff0974@kln.ac.lk', 'staff001@kln.ac.lk', 'staff002@kln.ac.lk', 'teststaff@kln.ac.lk'];
foreach ($staff_emails as $email) {
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
    $stmt->bind_param("ss", $hash, $email);
    if ($stmt->execute() && $stmt->affected_rows > 0) {
        echo "✅ Updated: $email<br>";
    }
}

// Update student account
$stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = 'kavinda-ct21016@stu.kln.ac.lk'");
$stmt->bind_param("s", $hash);
if ($stmt->execute()) {
    echo "✅ Student password updated<br>";
}

echo "<br><h3>✅ All passwords fixed!</h3>";
echo "<p>Now try logging in with:</p>";
echo "<ul>";
echo "<li><strong>Admin:</strong> admin@kln.ac.lk / admin123</li>";
echo "<li><strong>Staff:</strong> staff001@kln.ac.lk / admin123</li>";
echo "<li><strong>Student:</strong> kavinda-ct21016@stu.kln.ac.lk / admin123</li>";
echo "</ul>";

echo "<br><a href='login.php'>Go to Login Page</a>";

$conn->close();
?>