<?php
require_once 'config/config.php';

echo "<h2>🔍 Demo Accounts in Database</h2>\n";
echo "<style>
body { font-family: 'Inter', sans-serif; margin: 20px; background: #f5f5f5; }
table { border-collapse: collapse; width: 100%; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
th { background: #8b0000; color: white; font-weight: 600; }
tr:hover { background: #f9f9f9; }
.account-type { padding: 4px 8px; border-radius: 15px; font-size: 0.8em; font-weight: bold; }
.admin { background: #dc3545; color: white; }
.partylist { background: #007bff; color: white; }
.student { background: #28a745; color: white; }
h2 { color: #8b0000; margin-bottom: 20px; }
h3 { color: #333; margin-top: 30px; border-bottom: 2px solid #8b0000; padding-bottom: 10px; }
</style>";

try {
    // Check Admin accounts
    echo "<h3>👑 Admin Accounts</h3>\n";
    $adminQuery = $db->query("SELECT * FROM admins");
    $admins = $adminQuery->fetchAll();
    
    if ($admins) {
        echo "<table>\n";
        echo "<tr><th>ID</th><th>Username</th><th>Password (Plain)</th><th>Created At</th></tr>\n";
        foreach ($admins as $admin) {
            echo "<tr>";
            echo "<td>{$admin['id']}</td>";
            echo "<td><strong>{$admin['username']}</strong></td>";
            echo "<td><span style='background: #ffe6e6; padding: 4px 8px; border-radius: 5px; font-family: monospace;'>";
            echo "Check database - passwords are hashed</span></td>";
            echo "<td>{$admin['created_at']}</td>";
            echo "</tr>\n";
        }
        echo "</table>\n";
    } else {
        echo "<p>❌ No admin accounts found!</p>\n";
    }

    // Check Partylist accounts
    echo "<h3>🏛️ Partylist Accounts</h3>\n";
    $partylistQuery = $db->query("SELECT * FROM partylists");
    $partylists = $partylistQuery->fetchAll();
    
    if ($partylists) {
        echo "<table>\n";
        echo "<tr><th>ID</th><th>Name</th><th>Username</th><th>Password (Plain)</th><th>Logo</th></tr>\n";
        foreach ($partylists as $partylist) {
            echo "<tr>";
            echo "<td>{$partylist['id']}</td>";
            echo "<td><strong>{$partylist['name']}</strong></td>";
            echo "<td>{$partylist['username']}</td>";
            echo "<td><span style='background: #ffe6e6; padding: 4px 8px; border-radius: 5px; font-family: monospace;'>";
            echo "Check database - passwords are hashed</span></td>";
            echo "<td>{$partylist['logo']}</td>";
            echo "</tr>\n";
        }
        echo "</table>\n";
    } else {
        echo "<p>❌ No partylist accounts found!</p>\n";
    }

    // Check Student accounts
    echo "<h3>🎓 Student Accounts</h3>\n";
    $studentQuery = $db->query("SELECT * FROM students LIMIT 10");
    $students = $studentQuery->fetchAll();
    
    if ($students) {
        echo "<table>\n";
        echo "<tr><th>ID</th><th>Student ID</th><th>Name</th><th>Grade</th><th>Section</th><th>Has Voted</th></tr>\n";
        foreach ($students as $student) {
            $votedStatus = $student['has_voted'] ? '✅ Yes' : '❌ No';
            echo "<tr>";
            echo "<td>{$student['id']}</td>";
            echo "<td><strong>{$student['student_id']}</strong></td>";
            echo "<td>{$student['first_name']} {$student['last_name']}</td>";
            echo "<td>{$student['grade_level']}</td>";
            echo "<td>{$student['section']}</td>";
            echo "<td>{$votedStatus}</td>";
            echo "</tr>\n";
        }
        echo "</table>\n";
        
        $totalStudents = $db->query("SELECT COUNT(*) as count FROM students")->fetch()['count'];
        echo "<p><em>Showing first 10 students. Total: {$totalStudents} students</em></p>\n";
    } else {
        echo "<p>❌ No student accounts found!</p>\n";
    }

    // Show all tables in database
    echo "<h3>📋 All Database Tables</h3>\n";
    $tablesQuery = $db->query("SELECT name FROM sqlite_master WHERE type='table' ORDER BY name");
    $tables = $tablesQuery->fetchAll();
    
    echo "<ul style='list-style: none; padding: 0;'>\n";
    foreach ($tables as $table) {
        $countQuery = $db->query("SELECT COUNT(*) as count FROM " . $table['name']);
        $count = $countQuery->fetch()['count'];
        echo "<li style='background: white; margin: 5px 0; padding: 10px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);'>";
        echo "📊 <strong>{$table['name']}</strong> - {$count} records";
        echo "</li>\n";
    }
    echo "</ul>\n";

} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>\n";
}

echo "<br><p style='text-align: center; margin-top: 30px;'>";
echo "<a href='index.php' style='background: #8b0000; color: white; padding: 10px 20px; text-decoration: none; border-radius: 25px;'>🏠 Back to Homepage</a>";
echo "</p>";

echo "<br><h3>💡 Common Demo Credentials to Try:</h3>";
echo "<div style='background: #fff3cd; padding: 15px; border-radius: 10px; border-left: 4px solid #ffc107;'>";
echo "<p><strong>Admin:</strong></p>";
echo "<ul>";
echo "<li>Username: <code>admin</code> | Password: <code>admin123</code></li>";
echo "<li>Username: <code>administrator</code> | Password: <code>password</code></li>";
echo "<li>Username: <code>admin</code> | Password: <code>123456</code></li>";
echo "</ul>";
echo "<p><strong>Partylist:</strong></p>";
echo "<ul>";
echo "<li>Username: <code>bayan</code> | Password: <code>bayan123</code></li>";
echo "<li>Username: <code>kilusang</code> | Password: <code>km123</code></li>";
echo "<li>Username: <code>partylist1</code> | Password: <code>party123</code></li>";
echo "</ul>";
echo "</div>";
?>
