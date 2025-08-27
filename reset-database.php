<?php
require_once 'config/config.php';

echo "<h2>🗑️ Database Reset & Admin Setup</h2>\n";
echo "<style>
body { font-family: 'Inter', sans-serif; margin: 20px; background: #f5f5f5; }
.success { background: #d4edda; color: #155724; padding: 15px; border-radius: 10px; margin: 10px 0; border-left: 4px solid #28a745; }
.error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 10px; margin: 10px 0; border-left: 4px solid #dc3545; }
.info { background: #d1ecf1; color: #0c5460; padding: 15px; border-radius: 10px; margin: 10px 0; border-left: 4px solid #17a2b8; }
h2 { color: #8b0000; margin-bottom: 20px; }
.credential-box { background: #fff3cd; padding: 20px; border-radius: 10px; border-left: 4px solid #ffc107; margin: 20px 0; }
</style>";

try {
    echo "<div class='info'>🔄 Starting database reset process...</div>\n";
    
    // Get all table names first
    $tablesQuery = $db->query("SELECT name FROM sqlite_master WHERE type='table' ORDER BY name");
    $tables = $tablesQuery->fetchAll();
    
    echo "<div class='info'>📋 Found tables: " . implode(', ', array_column($tables, 'name')) . "</div>\n";
    
    // Clear all demo data from tables
    $tablesToClear = ['votes', 'students', 'candidates', 'partylists', 'admins'];
    
    foreach ($tablesToClear as $table) {
        try {
            $db->exec("DELETE FROM $table");
            echo "<div class='success'>✅ Cleared all data from '$table' table</div>\n";
        } catch (Exception $e) {
            echo "<div class='error'>❌ Error clearing '$table': " . $e->getMessage() . "</div>\n";
        }
    }
    
    // Reset auto-increment counters
    try {
        $db->exec("DELETE FROM sqlite_sequence");
        echo "<div class='success'>✅ Reset all auto-increment counters</div>\n";
    } catch (Exception $e) {
        echo "<div class='info'>ℹ️ No auto-increment counters to reset</div>\n";
    }
    
    // Create new admin account
    $username = '307901';
    $password = 'ilovejacobo';
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $db->prepare("INSERT INTO admins (username, password, created_at) VALUES (?, ?, datetime('now'))");
    $result = $stmt->execute([$username, $hashedPassword]);
    
    if ($result) {
        echo "<div class='success'>🎉 Successfully created new admin account!</div>\n";
        
        echo "<div class='credential-box'>";
        echo "<h3>🔑 New Admin Credentials</h3>";
        echo "<p><strong>Username:</strong> <code>$username</code></p>";
        echo "<p><strong>Password:</strong> <code>$password</code></p>";
        echo "<p><strong>Login URL:</strong> <a href='admin-login.php'>admin-login.php</a></p>";
        echo "</div>";
    } else {
        echo "<div class='error'>❌ Failed to create admin account</div>\n";
    }
    
    // Show final database status
    echo "<h3>📊 Final Database Status</h3>\n";
    foreach ($tables as $table) {
        $tableName = $table['name'];
        try {
            $countQuery = $db->query("SELECT COUNT(*) as count FROM $tableName");
            $count = $countQuery->fetch()['count'];
            echo "<div class='info'>📊 <strong>$tableName:</strong> $count records</div>\n";
        } catch (Exception $e) {
            echo "<div class='error'>❌ Error checking $tableName: " . $e->getMessage() . "</div>\n";
        }
    }
    
    echo "<div class='success'>🎯 Database reset complete! You now have a clean system with your new admin account.</div>\n";
    
} catch (Exception $e) {
    echo "<div class='error'>❌ Fatal Error: " . $e->getMessage() . "</div>\n";
}

echo "<br><p style='text-align: center; margin-top: 30px;'>";
echo "<a href='index.php' style='background: #8b0000; color: white; padding: 10px 20px; text-decoration: none; border-radius: 25px; margin-right: 10px;'>🏠 Back to Homepage</a>";
echo "<a href='admin-login.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 25px;'>🔐 Test Admin Login</a>";
echo "</p>";

echo "<br><div class='info'>";
echo "<h4>🚨 Security Note:</h4>";
echo "<p>Remember to delete this reset script (<code>reset-database.php</code>) after use for security!</p>";
echo "</div>";
?>
