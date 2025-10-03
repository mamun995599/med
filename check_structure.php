<?php
// Enable error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

$db_file = 'drug_database.db';

echo "<h1>Database Structure Check</h1>";

try {
    // Check if database file exists
    if (!file_exists($db_file)) {
        echo "<p class='error'>Database file not found: $db_file</p>";
        exit;
    }
    
    // Create SQLite connection
    $db = new PDO('sqlite:' . $db_file);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Enable foreign keys
    $db->exec("PRAGMA foreign_keys = ON");
    
    echo "<p>Database connection successful!</p>";
    
    // List tables
    $tables = $db->query("SELECT name FROM sqlite_master WHERE type='table'")->fetchAll(PDO::FETCH_COLUMN);
    echo "<h2>Tables in database:</h2>";
    echo "<ul>";
    foreach ($tables as $table) {
        echo "<li>$table</li>";
    }
    echo "</ul>";
    
    // Show structure of each table
    foreach ($tables as $table) {
        echo "<h3>Structure of $table table:</h3>";
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>Column Name</th><th>Data Type</th></tr>";
        
        $columns = $db->query("PRAGMA table_info($table)")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($columns as $column) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($column['name']) . "</td>";
            echo "<td>" . htmlspecialchars($column['type']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // Show first few rows
        echo "<h4>Sample data from $table table:</h4>";
        $stmt = $db->query("SELECT * FROM $table LIMIT 3");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (count($rows) > 0) {
            echo "<table border='1' cellpadding='5'>";
            echo "<tr>";
            foreach (array_keys($rows[0]) as $column) {
                echo "<th>" . htmlspecialchars($column) . "</th>";
            }
            echo "</tr>";
            
            foreach ($rows as $row) {
                echo "<tr>";
                foreach ($row as $value) {
                    echo "<td>" . htmlspecialchars($value) . "</td>";
                }
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No data in table</p>";
        }
    }
    
} catch (PDOException $e) {
    echo "<p class='error'>Database error: " . $e->getMessage() . "</p>";
}
?>