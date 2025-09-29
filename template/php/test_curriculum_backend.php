<?php
/**
 * Test file to check curriculum backend functionality
 */

require_once 'db_connection.php';

header('Content-Type: application/json');

try {
    echo "Testing database connection...\n";
    
    $db = getDbConnection();
    echo "Database connection successful!\n";
    
    $sql = "SELECT id, program_code, program_title, degree_type, total_units, effective_year, status, description, created_at, updated_at
            FROM degree_programs 
            ORDER BY program_code";
    
    echo "Executing query: " . $sql . "\n";
    
    $programs = $db->fetchAll($sql);
    
    echo "Query executed successfully!\n";
    echo "Number of programs found: " . count($programs) . "\n";
    echo "Programs data:\n";
    
    foreach ($programs as $program) {
        echo "- ID: " . $program['id'] . ", Code: " . $program['program_code'] . ", Title: " . $program['program_title'] . "\n";
    }
    
    echo "\nFull JSON response:\n";
    echo json_encode([
        'success' => true,
        'message' => 'Programs retrieved successfully',
        'data' => $programs
    ], JSON_PRETTY_PRINT);
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ], JSON_PRETTY_PRINT);
}
?>
