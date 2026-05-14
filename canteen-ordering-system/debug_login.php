<?php
require_once 'config/database.php';

echo "<h2>Database Connection Test</h2>";

$conn = getDBConnection();
echo "✅ Database connected successfully<br><br>";

echo "<h2>Users in Database:</h2>";
$result = $conn->query("SELECT id, email, role, is_verified, LEFT(password, 20) as pwd_start, LENGTH(password) as pwd_len FROM users");

echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>Email</th><th>Role</th><th>Verified</th><th>Password Start</th><th>Password Length</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['email'] . "</td>";
    echo "<td>" . $row['role'] . "</td>";
    echo "<td>" . ($row['is_verified'] ? '✅' : '❌') . "</td>";
    echo "<td>" . $row['pwd_start'] . "...</td>";
    echo "<td>" . $row['pwd_len'] . "</td>";
    echo "</tr>";
}
echo "</table><br>";

echo "<h2>Password Verification Test:</h2>";

// Test admin password
$stmt = $conn->prepare("SELECT password FROM users WHERE email = ?");
$email = 'admin@kln.ac.lk';
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $stored_hash = $user['password'];
    $test_password = 'admin123';
    
    echo "Email: <strong>admin@kln.ac.lk</strong><br>";
    echo "Test Password: <strong>admin123</strong><br>";
    echo "Stored Hash: <code>" . $stored_hash . "</code><br>";
    echo "Hash Length: " . strlen($stored_hash) . "<br>";
    
    $verify_result = password_verify($test_password, $stored_hash);
    
    if ($verify_result) {
        echo "<strong style='color: green;'>✅ PASSWORD VERIFICATION SUCCESS!</strong><br>";
    } else {
        echo "<strong style='color: red;'>❌ PASSWORD VERIFICATION FAILED!</strong><br>";
        
        // Try to generate a new hash
        $new_hash = password_hash($test_password, PASSWORD_DEFAULT);
        echo "<br>Generated new hash for 'admin123':<br>";
        echo "<textarea style='width:100%;height:80px;'>$new_hash</textarea><br>";
        echo "<br>Run this SQL to fix:<br>";
        echo "<textarea style='width:100%;height:60px;'>UPDATE users SET password = '$new_hash' WHERE email = 'admin@kln.ac.lk';</textarea>";
    }
} else {
    echo "<strong style='color: red;'>❌ Admin user not found!</strong>";
}

$conn->close();
?>