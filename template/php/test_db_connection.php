<?php
/**
 * Test Database Connection
 */

require_once 'db_connection.php';

try {
    $db = getDbConnection();
    echo "Database connection successful!\n";
    
    // Test if tables exist
    $tables = ['degree_programs', 'courses', 'course_mapping', 'course_prerequisites', 'elective_groups'];
    
    foreach ($tables as $table) {
        try {
            $result = $db->executeQuery("SELECT COUNT(*) as count FROM $table");
            $count = $result->fetchColumn();
            echo "Table '$table' exists with $count records\n";
        } catch (Exception $e) {
            echo "Table '$table' does not exist or has an error: " . $e->getMessage() . "\n";
        }
    }
    
    // Show table structure
    echo "\nChecking degree_programs table structure...\n";
    try {
        $result = $db->executeQuery("DESCRIBE degree_programs");
        while ($row = $result->fetch()) {
            echo "- {$row['Field']}: {$row['Type']} ({$row['Null']}, {$row['Key']}, {$row['Default']})\n";
        }
    } catch (Exception $e) {
        echo "Error describing table: " . $e->getMessage() . "\n";
    }

    // Test creating a simple program
    echo "\nTesting program creation...\n";
    
    $testData = [
        'program_code' => 'TEST123',
        'program_title' => 'Test Program',
        'degree_type' => 'Bachelor',
        'total_units' => 120,
        'effective_year' => 2024,
        'status' => 'Draft',
        'description' => 'Test program for debugging'
    ];
    
    // Check if test program already exists
    $existing = $db->fetchOne("SELECT id FROM degree_programs WHERE program_code = ?", [$testData['program_code']]);
    
    if ($existing) {
        echo "Test program already exists, deleting it first...\n";
        $db->executeQuery("DELETE FROM degree_programs WHERE program_code = ?", [$testData['program_code']]);
    }
    
    $sql = "INSERT INTO degree_programs 
            (program_code, program_title, degree_type, total_units, effective_year, status, description) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $db->executeQuery($sql, [
        $testData['program_code'], 
        $testData['program_title'], 
        $testData['degree_type'], 
        $testData['total_units'], 
        $testData['effective_year'], 
        $testData['status'], 
        $testData['description']
    ]);
    
    $newId = $db->getLastInsertId();
    echo "Test program created successfully with ID: $newId\n";
    
    // Verify the program was created
    $created = $db->fetchOne("SELECT * FROM degree_programs WHERE id = ?", [$newId]);
    if ($created) {
        echo "Program verification successful:\n";
        echo "- Code: " . $created['program_code'] . "\n";
        echo "- Title: " . $created['program_title'] . "\n";
        echo "- Type: " . $created['degree_type'] . "\n";
        echo "- Units: " . $created['total_units'] . "\n";
    } else {
        echo "ERROR: Program was not found after creation!\n";
    }
    
    // Clean up test data
    $db->executeQuery("DELETE FROM degree_programs WHERE program_code = ?", [$testData['program_code']]);
    echo "Test program cleaned up.\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}
?>
