<?php
// Test database connection and RSVP functionality
header('Content-Type: text/html; charset=utf-8');
echo "<h1>Database Connection Test</h1>";

try {
    // Test connection
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=guada;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color:green'>✓ Database connection: OK</p>";
    
    // Show tables
    $stmt = $pdo->query('SHOW TABLES');
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "<p>Tables: " . implode(', ', $tables) . "</p>";
    
    // Check confirmations table structure
    $stmt = $pdo->query('DESCRIBE confirmations');
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<h2>Confirmations Table Structure:</h2><ul>";
    foreach ($columns as $col) {
        echo "<li>{$col['Field']} - {$col['Type']}</li>";
    }
    echo "</ul>";
    
    // Count records
    $stmt = $pdo->query('SELECT COUNT(*) as count FROM confirmations');
    $count = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p>Total confirmations: {$count['count']}</p>";
    
    // Show recent confirmations
    if ($count['count'] > 0) {
        $stmt = $pdo->query('SELECT * FROM confirmations ORDER BY created_at DESC LIMIT 5');
        $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "<h2>Recent Confirmations:</h2><table border='1' cellpadding='5'>";
        echo "<tr><th>ID</th><th>Name</th><th>Guests</th><th>Details</th><th>Created</th></tr>";
        foreach ($records as $r) {
            echo "<tr>";
            echo "<td>{$r['id']}</td>";
            echo "<td>{$r['name']}</td>";
            echo "<td>{$r['guests']}</td>";
            echo "<td>" . htmlspecialchars($r['details'] ?? '') . "</td>";
            echo "<td>{$r['created_at']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Check for rsvp_attendees table
    if (in_array('rsvp_attendees', $tables)) {
        echo "<h2>RSVP Attendees Table: EXISTS</h2>";
        $stmt = $pdo->query('SELECT COUNT(*) as count FROM rsvp_attendees');
        $count = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "<p>Total attendees recorded: {$count['count']}</p>";
    } else {
        echo "<p style='color:orange'>⚠ rsvp_attendees table does not exist</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color:red'>✗ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>
