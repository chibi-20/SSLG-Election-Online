<?php
require_once 'config/config.php';

echo "<h2>SSLG Election System - Database Setup</h2>";

try {
    // Create tables if they don't exist
    
    // Partylist accounts table
    $db->exec("
        CREATE TABLE IF NOT EXISTS partylist_accounts (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            username TEXT UNIQUE NOT NULL,
            password TEXT NOT NULL,
            logo TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "✅ partylist_accounts table created/verified<br>";
    
    // Candidates table
    $db->exec("
        CREATE TABLE IF NOT EXISTS candidates (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            position TEXT NOT NULL,
            achievements TEXT,
            photo TEXT,
            partylist_id INTEGER NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (partylist_id) REFERENCES partylist_accounts(id) ON DELETE CASCADE
        )
    ");
    echo "✅ candidates table created/verified<br>";
    
    // Students table
    $db->exec("
        CREATE TABLE IF NOT EXISTS students (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            lrn TEXT UNIQUE NOT NULL,
            name TEXT NOT NULL,
            grade_level TEXT,
            section TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "✅ students table created/verified<br>";
    
    // Votes table
    $db->exec("
        CREATE TABLE IF NOT EXISTS votes (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            student_lrn TEXT NOT NULL,
            candidate_id INTEGER NOT NULL,
            position TEXT NOT NULL,
            voted_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (student_lrn) REFERENCES students(lrn),
            FOREIGN KEY (candidate_id) REFERENCES candidates(id)
        )
    ");
    echo "✅ votes table created/verified<br>";
    
    // Insert some sample students for testing
    $sampleStudents = [
        ['123456789', 'Juan Dela Cruz', 'Grade 11', 'A'],
        ['987654321', 'Maria Santos', 'Grade 12', 'B'],
        ['555666777', 'Carlos Mendoza', 'Grade 11', 'C'],
        ['111222333', 'Ana Rodriguez', 'Grade 12', 'A'],
        ['444555666', 'Luis Garcia', 'Grade 11', 'B']
    ];
    
    $stmt = $db->prepare("INSERT OR IGNORE INTO students (lrn, name, grade_level, section) VALUES (?, ?, ?, ?)");
    
    foreach ($sampleStudents as $student) {
        $stmt->execute($student);
    }
    
    echo "✅ Sample students inserted<br>";
    
    echo "<h3>Database setup completed successfully!</h3>";
    echo "<p><a href='index.php'>Go to Home Page</a></p>";
    echo "<p><a href='admin-login.php'>Admin Login</a> (Username: admin, Password: admin123)</p>";
    echo "<p>Sample student LRNs for testing: 123456789, 987654321, 555666777, 111222333, 444555666</p>";
    
} catch (PDOException $e) {
    echo "❌ Database setup failed: " . $e->getMessage();
}
?>
