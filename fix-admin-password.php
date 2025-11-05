<?php
// Fix Admin Password Script
// Run this once to set the correct admin password

require_once 'config/database.php';
require_once 'includes/functions.php';

// Generate correct password hash for "admin123"
$password = 'admin123';
$hashed_password = hashPassword($password);

echo "<h2>HandCraft Woods - Admin Password Fix</h2>";
echo "<p>Updating admin password...</p>";

try {
    // Update the admin user password
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = 'admin@handcraftwoods.com'");
    $result = $stmt->execute([$hashed_password]);
    
    if ($result) {
        echo "<div style='color: green; padding: 10px; border: 1px solid green; background: #f0fff0; margin: 10px 0;'>";
        echo "<strong>✅ SUCCESS!</strong><br>";
        echo "Admin password has been updated successfully.<br><br>";
        echo "<strong>Login Details:</strong><br>";
        echo "Email: admin@handcraftwoods.com<br>";
        echo "Password: admin123<br><br>";
        echo "<a href='?page=login' style='background: #8B4513; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Login Page</a>";
        echo "</div>";
        
        // Also create a test user if needed
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = 'test@example.com'");
        $stmt->execute();
        $testUserExists = $stmt->fetchColumn();
        
        if (!$testUserExists) {
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->execute(['Test User', 'test@example.com', hashPassword('password123'), 'user']);
            echo "<p style='color: blue;'>Also created test user: test@example.com / password123</p>";
        }
        
    } else {
        echo "<div style='color: red; padding: 10px; border: 1px solid red; background: #fff0f0;'>";
        echo "❌ Failed to update password. Please check your database connection.";
        echo "</div>";
    }
    
} catch (Exception $e) {
    echo "<div style='color: red; padding: 10px; border: 1px solid red; background: #fff0f0;'>";
    echo "❌ Error: " . $e->getMessage();
    echo "</div>";
}

echo "<hr>";
echo "<h3>Troubleshooting Steps:</h3>";
echo "<ol>";
echo "<li><strong>Database Setup:</strong> Make sure you've imported the database.sql file into phpMyAdmin</li>";
echo "<li><strong>XAMPP Services:</strong> Ensure Apache and MySQL are running</li>";
echo "<li><strong>Database Name:</strong> Verify the database name is 'handcraft_woods'</li>";
echo "<li><strong>Clear Browser Cache:</strong> Clear your browser cache and cookies</li>";
echo "</ol>";

echo "<h3>Alternative Login Methods:</h3>";
echo "<p>If the admin login still doesn't work, you can:</p>";
echo "<ul>";
echo "<li>Create a new admin account through the signup page, then manually change the role in the database</li>";
echo "<li>Check the database directly in phpMyAdmin to verify the user exists</li>";
echo "</ul>";

// Display current admin user info
try {
    $stmt = $pdo->prepare("SELECT id, name, email, role, status, created_at FROM users WHERE email = 'admin@handcraftwoods.com'");
    $stmt->execute();
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "<h3>Current Admin User Info:</h3>";
        echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
        echo "<tr><td><strong>ID:</strong></td><td>" . $admin['id'] . "</td></tr>";
        echo "<tr><td><strong>Name:</strong></td><td>" . $admin['name'] . "</td></tr>";
        echo "<tr><td><strong>Email:</strong></td><td>" . $admin['email'] . "</td></tr>";
        echo "<tr><td><strong>Role:</strong></td><td>" . $admin['role'] . "</td></tr>";
        echo "<tr><td><strong>Status:</strong></td><td>" . $admin['status'] . "</td></tr>";
        echo "<tr><td><strong>Created:</strong></td><td>" . $admin['created_at'] . "</td></tr>";
        echo "</table>";
    } else {
        echo "<p style='color: red;'>❌ Admin user not found in database!</p>";
        
        // Create admin user if it doesn't exist
        echo "<p>Creating admin user...</p>";
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, ?, ?)");
        $result = $stmt->execute(['Super Admin', 'admin@handcraftwoods.com', $hashed_password, 'super_admin', 'active']);
        
        if ($result) {
            echo "<p style='color: green;'>✅ Admin user created successfully!</p>";
        } else {
            echo "<p style='color: red;'>❌ Failed to create admin user.</p>";
        }
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>Error checking admin user: " . $e->getMessage() . "</p>";
}

echo "<br><p><em>You can delete this file (fix-admin-password.php) after the admin login is working.</em></p>";
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
    background-color: #f5f5f5;
}

h2 {
    color: #8B4513;
    border-bottom: 2px solid #8B4513;
    padding-bottom: 10px;
}

table {
    background: white;
    margin: 10px 0;
}

ol, ul {
    background: white;
    padding: 20px;
    border-radius: 5px;
}
</style>
