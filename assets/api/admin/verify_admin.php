<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

echo "<h2>🔐 Admin Credentials Verification</h2>";

// Get admin user
$stmt = $pdo->prepare("SELECT id, name, email, password, role, status FROM users WHERE email = 'admin@handcraftwoods.com'");
$stmt->execute();
$admin = $stmt->fetch();

if (!$admin) {
    echo "<div style='color: red;'>❌ Admin user not found!</div>";
    exit;
}

echo "<div style='background: #f0f0f0; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "<strong>Admin User Found:</strong><br>";
echo "ID: " . $admin['id'] . "<br>";
echo "Name: " . htmlspecialchars($admin['name']) . "<br>";
echo "Email: " . htmlspecialchars($admin['email']) . "<br>";
echo "Role: " . $admin['role'] . "<br>";
echo "Status: " . $admin['status'] . "<br>";
echo "</div>";

// Test password verification
$test_passwords = ['admin123', 'Admin123', 'admin', 'handcraft123'];
$correct_password = null;

echo "<h3>🔍 Testing Common Passwords:</h3>";
foreach ($test_passwords as $test_pass) {
    if (verifyPassword($test_pass, $admin['password'])) {
        echo "<div style='color: green;'>✅ Password '$test_pass' works!</div>";
        $correct_password = $test_pass;
        break;
    } else {
        echo "<div style='color: red;'>❌ Password '$test_pass' doesn't work</div>";
    }
}

if (!$correct_password) {
    echo "<h3>🔧 Resetting Admin Password</h3>";
    $new_password = 'admin123';
    $hashed_password = hashPassword($new_password);
    
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = 'admin@handcraftwoods.com'");
    if ($stmt->execute([$hashed_password])) {
        echo "<div style='color: green;'>✅ Password reset successfully!</div>";
        $correct_password = $new_password;
    } else {
        echo "<div style='color: red;'>❌ Failed to reset password</div>";
    }
}

echo "<h3>📋 Correct Login Credentials</h3>";
echo "<div style='background: #d4edda; border: 1px solid #c3e6cb; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "<strong>Email:</strong> admin@handcraftwoods.com<br>";
echo "<strong>Password:</strong> " . ($correct_password ?: 'Unknown - please reset') . "<br>";
echo "<strong>Login URL:</strong> <a href='login.php'>http://localhost/HandCraft%20Woods/admin/login.php</a>";
echo "</div>";

echo "<h3>🧪 Test Login</h3>";
echo "<form method='POST' action='login.php' style='background: #f8f9fa; padding: 15px; border-radius: 5px;'>";
echo "<div style='margin-bottom: 10px;'>";
echo "<label>Email:</label><br>";
echo "<input type='email' name='email' value='admin@handcraftwoods.com' style='width: 100%; padding: 8px; margin-top: 5px;' readonly>";
echo "</div>";
echo "<div style='margin-bottom: 10px;'>";
echo "<label>Password:</label><br>";
echo "<input type='password' name='password' value='" . ($correct_password ?: '') . "' style='width: 100%; padding: 8px; margin-top: 5px;'>";
echo "</div>";
echo "<button type='submit' style='background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;'>Login to Admin</button>";
echo "</form>";

echo "<p><small><em>This verification page will auto-delete in 15 seconds...</em></small></p>";

echo "<script>";
echo "setTimeout(function() {";
echo "  fetch('delete_verify.php').then(() => {";
echo "    document.body.innerHTML = '<h2>✅ Verification completed!</h2><p><a href=\"login.php\">Go to Admin Login</a></p>';";
echo "  });";
echo "}, 15000);";
echo "</script>";
?>
