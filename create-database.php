<?php
require_once 'config/config.php';

echo "<h2>🗃️ SSLG Election System - Complete Database Setup</h2>";
echo "<style>
body { font-family: 'Inter', sans-serif; margin: 20px; background: #f5f5f5; }
.success { background: #d4edda; color: #155724; padding: 15px; border-radius: 10px; margin: 10px 0; border-left: 4px solid #28a745; }
.error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 10px; margin: 10px 0; border-left: 4px solid #dc3545; }
.info { background: #d1ecf1; color: #0c5460; padding: 15px; border-radius: 10px; margin: 10px 0; border-left: 4px solid #17a2b8; }
h2 { color: #8b0000; margin-bottom: 20px; }
h3 { color: #333; margin-top: 30px; border-bottom: 2px solid #8b0000; padding-bottom: 10px; }
.credential-box { background: #fff3cd; padding: 20px; border-radius: 10px; border-left: 4px solid #ffc107; margin: 20px 0; }
</style>";

try {
    echo "<div class='info'>🔄 Creating comprehensive database structure...</div>\n";
    
    // 1. Admin accounts table
    $db->exec("
        CREATE TABLE IF NOT EXISTS admins (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT UNIQUE NOT NULL,
            password TEXT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "<div class='success'>✅ admins table created/verified</div>\n";
    
    // 2. Partylist accounts table (standardized name)
    $db->exec("
        CREATE TABLE IF NOT EXISTS partylists (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            username TEXT UNIQUE NOT NULL,
            password TEXT NOT NULL,
            logo TEXT DEFAULT 'default.png',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "<div class='success'>✅ partylists table created/verified</div>\n";
    
    // 3. Votes table (simplified for tablet voting)
    $db->exec("
        CREATE TABLE IF NOT EXISTS votes (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            voter_id TEXT NOT NULL,
            candidate_id INTEGER NOT NULL,
            position TEXT NOT NULL,
            voted_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (candidate_id) REFERENCES candidates(id)
        )
    ");
    echo "<div class='success'>✅ votes table created/verified</div>\n";
    // 4. Candidates table
    $db->exec("
        CREATE TABLE IF NOT EXISTS candidates (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            position TEXT NOT NULL,
            achievements TEXT,
            photo TEXT DEFAULT 'default.jpg',
            partylist_id INTEGER NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (partylist_id) REFERENCES partylists(id) ON DELETE CASCADE
        )
    ");
    echo "<div class='success'>✅ candidates table created/verified</div>\n";
    
    // 5. Election settings table (for system configuration)
    $db->exec("
        CREATE TABLE IF NOT EXISTS election_settings (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            setting_name TEXT UNIQUE NOT NULL,
            setting_value TEXT NOT NULL,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");
    // 5. Election settings table (for system configuration)
    $db->exec("
        CREATE TABLE IF NOT EXISTS election_settings (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            setting_name TEXT UNIQUE NOT NULL,
            setting_value TEXT NOT NULL,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "<div class='success'>✅ election_settings table created/verified</div>\n";
    
    // Create your specified admin account
    echo "<h3>👑 Creating Admin Account</h3>\n";
    $adminUsername = '307901';
    $adminPassword = 'ilovejacobo';
    $hashedPassword = password_hash($adminPassword, PASSWORD_DEFAULT);
    
    $stmt = $db->prepare("INSERT OR REPLACE INTO admins (username, password, created_at) VALUES (?, ?, datetime('now'))");
    $result = $stmt->execute([$adminUsername, $hashedPassword]);
    
    if ($result) {
        echo "<div class='success'>🎉 Admin account created successfully!</div>\n";
        echo "<div class='credential-box'>";
        echo "<h4>🔑 Admin Login Credentials</h4>";
        echo "<p><strong>Username:</strong> <code>$adminUsername</code></p>";
        echo "<p><strong>Password:</strong> <code>$adminPassword</code></p>";
        echo "<p><strong>Login URL:</strong> <a href='admin-login.php'>admin-login.php</a></p>";
        echo "</div>";
    }
    
    // Insert default election settings
    echo "<h3>⚙️ Setting Up Default Configuration</h3>\n";
    $defaultSettings = [
        ['election_status', 'upcoming'],
        ['election_title', 'SSLG Election 2025'],
        ['voting_enabled', '1'],
        ['results_public', '1']
    ];
    
    $stmt = $db->prepare("INSERT OR REPLACE INTO election_settings (setting_name, setting_value) VALUES (?, ?)");
    foreach ($defaultSettings as $setting) {
        $stmt->execute($setting);
    }
    echo "<div class='success'>✅ Default election settings configured</div>\n";
    
    // Show final database status
    echo "<h3>📊 Database Structure Summary</h3>\n";
    $tables = ['admins', 'partylists', 'candidates', 'votes', 'election_settings'];
    
    foreach ($tables as $tableName) {
        try {
            $countQuery = $db->query("SELECT COUNT(*) as count FROM $tableName");
            $count = $countQuery->fetch()['count'];
            echo "<div class='info'>📊 <strong>$tableName:</strong> $count records</div>\n";
        } catch (Exception $e) {
            echo "<div class='error'>❌ Error checking $tableName: " . $e->getMessage() . "</div>\n";
        }
    }
    
    echo "<div class='success'>🎯 Database setup completed successfully!</div>\n";
    echo "<div class='info'>💡 You can now start using the election system with the admin account above.</div>\n";
    
} catch (Exception $e) {
    echo "<div class='error'>❌ Database setup failed: " . $e->getMessage() . "</div>\n";
}

echo "<br><h3>🚀 Next Steps</h3>";
echo "<div class='info'>";
echo "<ol>";
echo "<li>Test admin login with the credentials above</li>";
echo "<li>Create partylist accounts through admin dashboard</li>";
echo "<li>Add candidates through partylist dashboards</li>";
echo "<li>Test tablet voting interface</li>";
echo "<li>Monitor live results</li>";
echo "</ol>";
echo "</div>";

echo "<br><p style='text-align: center; margin-top: 30px;'>";
echo "<a href='index.php' style='background: #8b0000; color: white; padding: 10px 20px; text-decoration: none; border-radius: 25px; margin-right: 10px;'>🏠 Go to Homepage</a>";
echo "<a href='admin-login.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 25px; margin-right: 10px;'>🔐 Test Admin Login</a>";
echo "<a href='tablet-voting.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 25px;'>🗳️ Test Voting</a>";
echo "</p>";

echo "<br><div class='credential-box'>";
echo "<h4>📱 Tablet Voting System</h4>";
echo "<p><strong>Voting URL:</strong> <a href='tablet-voting.php'>tablet-voting.php</a></p>";
echo "<p><strong>Features:</strong></p>";
echo "<ul>";
echo "<li>✅ No login required - perfect for supervised voting</li>";
echo "<li>✅ Touch-friendly interface optimized for tablets</li>";
echo "<li>✅ Automatic vote validation and submission</li>";
echo "<li>✅ Real-time vote counting</li>";
echo "<li>✅ Reset after each vote for next student</li>";
echo "</ul>";
echo "</div>";

echo "<br><div class='info'>";
echo "<h4>🚨 Security Reminder:</h4>";
echo "<p>Delete this setup file (<code>create-database.php</code>) after use for security!</p>";
echo "</div>";
?>
