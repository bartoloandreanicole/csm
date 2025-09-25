<?php
/**
 * Diagnostic script to check subjects table structure
 * Run this to see what columns exist in your subjects table
 */

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Subjects Table Diagnostic</h2>";

// Database connection
require_once 'php/config/database.php';

try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    if (!$pdo) {
        throw new Exception("Database connection failed");
    }
    
    echo "<p style='color: green;'>✅ Database connection successful</p>";
    
    // Check if subjects table exists
    echo "<h3>1. Checking if subjects table exists</h3>";
    $table_check = $pdo->query("SHOW TABLES LIKE 'subjects'");
    if ($table_check->rowCount() > 0) {
        echo "<p style='color: green;'>✅ subjects table exists</p>";
        
        // Show table structure
        echo "<h3>2. Current subjects table structure:</h3>";
        $structure = $pdo->query("DESCRIBE subjects");
        $columns = $structure->fetchAll();
        
        echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
        echo "<tr style='background: #f0f0f0;'><th>Column</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
        
        $column_names = [];
        foreach ($columns as $column) {
            echo "<tr>";
            echo "<td><strong>" . $column['Field'] . "</strong></td>";
            echo "<td>" . $column['Type'] . "</td>";
            echo "<td>" . $column['Null'] . "</td>";
            echo "<td>" . $column['Key'] . "</td>";
            echo "<td>" . $column['Default'] . "</td>";
            echo "<td>" . $column['Extra'] . "</td>";
            echo "</tr>";
            $column_names[] = $column['Field'];
        }
        echo "</table>";
        
        // Check for specific columns we need
        echo "<h3>3. Checking required columns:</h3>";
        $required_columns = ['id', 'subject_code', 'subject_title', 'units'];
        
        foreach ($required_columns as $req_col) {
            if (in_array($req_col, $column_names)) {
                echo "<p style='color: green;'>✅ Column '$req_col' exists</p>";
            } else {
                echo "<p style='color: red;'>❌ Column '$req_col' is missing</p>";
            }
        }
        
        // Show sample data
        echo "<h3>4. Sample data from subjects table:</h3>";
        try {
            $sample_query = "SELECT * FROM subjects LIMIT 5";
            $stmt = $pdo->prepare($sample_query);
            $stmt->execute();
            $sample_data = $stmt->fetchAll();
            
            if ($sample_data) {
                echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
                echo "<tr style='background: #f0f0f0;'>";
                foreach ($column_names as $col) {
                    echo "<th>$col</th>";
                }
                echo "</tr>";
                
                foreach ($sample_data as $row) {
                    echo "<tr>";
                    foreach ($column_names as $col) {
                        echo "<td>" . ($row[$col] ?? 'NULL') . "</td>";
                    }
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<p>No data found in subjects table</p>";
            }
        } catch (Exception $e) {
            echo "<p style='color: red;'>Error reading sample data: " . $e->getMessage() . "</p>";
        }
        
    } else {
        echo "<p style='color: red;'>❌ subjects table does not exist</p>";
        echo "<p><strong>Solution:</strong> Run the SQL script to create the table:</p>";
        echo "<p><code>template/sql/module_5_subject_offering_history_tables.sql</code></p>";
    }
    
    // Check other related tables
    echo "<h3>5. Checking other related tables:</h3>";
    $other_tables = ['instructors', 'rooms', 'time_slots', 'subject_offerings', 'programs'];
    
    foreach ($other_tables as $table) {
        $table_check = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($table_check->rowCount() > 0) {
            echo "<p style='color: green;'>✅ $table table exists</p>";
        } else {
            echo "<p style='color: red;'>❌ $table table missing</p>";
        }
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h3>Solutions:</h3>";
echo "<ol>";
echo "<li><strong>If subject_title column is missing:</strong> Run <code>template/sql/fix_subjects_table.sql</code></li>";
echo "<li><strong>If subjects table doesn't exist:</strong> Run <code>template/sql/module_5_subject_offering_history_tables.sql</code></li>";
echo "<li><strong>If you have different column names:</strong> Let me know what columns you have and I'll update the backend code</li>";
echo "</ol>";
?>
