<?php
// Quick admin login test
require_once '../config/database.php';
require_once '../includes/functions.php';

echo "<h2>🔐 Admin Login Test</h2>";

// Check admin user exists
try {
    $stmt = $pdo->prepare("SELECT id, name, email, role, status FROM users WHERE role IN ('admin', 'super_admin')");
    $stmt->execute();
    $admin_users = $stmt->fetchAll();
    
    if (empty($admin_users)) {
        echo "<div style='color: red;'>❌ No admin users found!</div>";
    } else {
        echo "<div style='color: green;'>✅ Admin users found:</div>";
        echo "<table border='1' style='margin: 10px 0; border-collapse: collapse;'>";
        echo "<tr><th style='padding: 8px;'>ID</th><th style='padding: 8px;'>Name</th><th style='padding: 8px;'>Email</th><th style='padding: 8px;'>Role</th><th style='padding: 8px;'>Status</th></tr>";
        
        foreach ($admin_users as $user) {
            echo "<tr>";
            echo "<td style='padding: 8px;'>" . $user['id'] . "</td>";
            echo "<td style='padding: 8px;'>" . htmlspecialchars($user['name']) . "</td>";
            echo "<td style='padding: 8px;'>" . htmlspecialchars($user['email']) . "</td>";
            echo "<td style='padding: 8px;'>" . $user['role'] . "</td>";
            echo "<td style='padding: 8px;'>" . $user['status'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "<div style='color: red;'>❌ Database error: " . $e->getMessage() . "</div>";
}

echo "<h3>📋 Admin Login Information</h3>";
echo "<div style='background: #f0f0f0; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "<strong>Admin Login URL:</strong> <a href='login.php' target='_blank'>http://localhost/HandCraft%20Woods/admin/login.php</a><br>";
echo "<strong>Default Admin Email:</strong> admin@handcraftwoods.com<br>";
echo "<strong>Default Admin Password:</strong> admin123<br>";
echo "</div>";

echo "<h3>🔗 Quick Links</h3>";
echo "<p>";
echo "<a href='login.php' style='background: #007bff; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; margin-right: 10px;'>Admin Login</a>";
echo "<a href='../'>Back to Website</a>";
echo "</p>";

echo "<p><small><em>This test file will be automatically deleted in 10 seconds...</em></small></p>";

echo "<script>";
echo "setTimeout(function() {";
echo "  fetch('delete_test_login.php').then(() => {";
echo "    document.body.innerHTML = '<h2>✅ Test completed and cleaned up!</h2><p><a href=\"login.php\">Go to Admin Login</a></p>';";
echo "  });";
echo "}, 10000);";
echo "</script>";
?>
