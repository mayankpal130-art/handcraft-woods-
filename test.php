<?php
// Quick diagnostic test
echo "<h2>HandCraft Woods - System Check</h2>";

// Check PHP
echo "<h3>✅ PHP Status</h3>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Server: " . $_SERVER['SERVER_SOFTWARE'] . "<br><br>";

// Check database connection
echo "<h3>🔍 Database Connection</h3>";
try {
    require_once 'config/database.php';
    echo "✅ Database config loaded successfully<br>";
    echo "Database: " . DB_NAME . "<br>";
    echo "Host: " . DB_HOST . "<br>";
    
    // Test connection
    $test_pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    echo "✅ Database connection successful<br><br>";
    
    // Check if users table exists
    $stmt = $test_pdo->query("SHOW TABLES LIKE 'users'");
    if ($stmt->rowCount() > 0) {
        echo "✅ Users table exists<br>";
        
        // Check admin user
        $stmt = $test_pdo->prepare("SELECT id, name, email, role FROM users WHERE email = 'admin@handcraftwoods.com'");
        $stmt->execute();
        $admin = $stmt->fetch();
        
        if ($admin) {
            echo "✅ Admin user found:<br>";
            echo "&nbsp;&nbsp;ID: " . $admin['id'] . "<br>";
            echo "&nbsp;&nbsp;Name: " . $admin['name'] . "<br>";
            echo "&nbsp;&nbsp;Email: " . $admin['email'] . "<br>";
            echo "&nbsp;&nbsp;Role: " . $admin['role'] . "<br>";
        } else {
            echo "❌ Admin user NOT found<br>";
        }
    } else {
        echo "❌ Users table does not exist<br>";
    }
    
} catch (Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
}

echo "<br><h3>📁 File System Check</h3>";

// Check important files
$files_to_check = [
    'index.php',
    'pages/auth/login.php',
    'includes/functions.php',
    'includes/header.php',
    'includes/footer.php'
];

foreach ($files_to_check as $file) {
    if (file_exists($file)) {
        echo "✅ " . $file . " exists<br>";
    } else {
        echo "❌ " . $file . " missing<br>";
    }
}

echo "<br><h3>🔗 Navigation Links</h3>";
echo '<a href="?page=home" style="margin-right: 10px; padding: 5px 10px; background: #8B4513; color: white; text-decoration: none;">Home</a>';
echo '<a href="?page=login" style="margin-right: 10px; padding: 5px 10px; background: #8B4513; color: white; text-decoration: none;">Login</a>';
echo '<a href="?page=signup" style="margin-right: 10px; padding: 5px 10px; background: #8B4513; color: white; text-decoration: none;">Signup</a>';
echo '<a href="?page=products" style="margin-right: 10px; padding: 5px 10px; background: #8B4513; color: white; text-decoration: none;">Products</a>';

echo "<br><br><h3>🛠️ Quick Fixes</h3>";
echo '<a href="fix-admin-password.php" style="padding: 10px 15px; background: #28a745; color: white; text-decoration: none; border-radius: 5px;">Fix Admin Password</a>';

echo "<br><br><p><em>If everything shows ✅ above, the login page should work at: <strong>?page=login</strong></em></p>";
?>

<style>
body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
h2 { color: #8B4513; }
h3 { color: #333; border-bottom: 1px solid #ddd; padding-bottom: 5px; }
</style>
