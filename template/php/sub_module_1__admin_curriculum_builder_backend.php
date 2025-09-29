<?php
/**
 * Backend for Curriculum Builder (sub_module_1__admin_curriculum_builder.php)
 * Handles degree program management
 */

require_once 'db_connection.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

try {
    $db = getDbConnection();
    $method = $_SERVER['REQUEST_METHOD'];
    $action = $_GET['action'] ?? '';

    switch ($method) {
        case 'GET':
            handleGetRequest($db, $action);
            break;
        case 'POST':
            handlePostRequest($db, $action);
            break;
        case 'PUT':
            handlePutRequest($db, $action);
            break;
        case 'DELETE':
            handleDeleteRequest($db, $action);
            break;
        default:
            sendErrorResponse('Method not allowed', 405);
    }
} catch (Exception $e) {
    error_log("Error in sub_module_1__admin_curriculum_builder_backend.php: " . $e->getMessage());
    sendErrorResponse('Internal server error: ' . $e->getMessage(), 500);
}

function handleGetRequest($db, $action) {
    switch ($action) {
        case 'list':
            getAllPrograms($db);
            break;
        case 'program':
            getProgram($db);
            break;
        default:
            getAllPrograms($db);
    }
}

function handlePostRequest($db, $action) {
    switch ($action) {
        case 'create':
            createProgram($db);
            break;
        default:
            sendErrorResponse('Invalid action for POST request');
    }
}

function handlePutRequest($db, $action) {
    switch ($action) {
        case 'update':
            updateProgram($db);
            break;
        default:
            sendErrorResponse('Invalid action for PUT request');
    }
}

function handleDeleteRequest($db, $action) {
    switch ($action) {
        case 'delete':
            deleteProgram($db);
            break;
        default:
            sendErrorResponse('Invalid action for DELETE request');
    }
}

function getAllPrograms($db) {
    try {
        error_log("getAllPrograms called");
        
        $sql = "SELECT id, program_code, program_title, degree_type, total_units, effective_year, status, description, created_at, updated_at
                FROM degree_programs 
                ORDER BY program_code";
        
        error_log("SQL Query: " . $sql);
        
        $programs = $db->fetchAll($sql);
        
        error_log("Programs fetched: " . json_encode($programs));
        
        sendSuccessResponse('Programs retrieved successfully', $programs);
    } catch (Exception $e) {
        error_log("Error in getAllPrograms: " . $e->getMessage());
        sendErrorResponse('Failed to retrieve programs: ' . $e->getMessage());
    }
}

function getProgram($db) {
    $id = $_GET['id'] ?? null;
    
    if (!$id) {
        sendErrorResponse('Program ID is required');
    }
    
    try {
        $sql = "SELECT * FROM degree_programs WHERE id = ?";
        $program = $db->fetchOne($sql, [$id]);
        
        if (!$program) {
            sendErrorResponse('Program not found', 404);
        }
        
        sendSuccessResponse('Program retrieved successfully', $program);
    } catch (Exception $e) {
        sendErrorResponse('Failed to retrieve program: ' . $e->getMessage());
    }
}

function createProgram($db) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        sendErrorResponse('Invalid JSON input');
    }
    
    $required = ['program_code', 'program_title', 'degree_type', 'total_units', 'effective_year'];
    $missing = validateRequired($required, $input);
    
    if (!empty($missing)) {
        sendErrorResponse('Missing required fields: ' . implode(', ', $missing));
    }
    
    // Sanitize inputs
    $program_code = sanitizeInput($input['program_code']);
    $program_title = sanitizeInput($input['program_title']);
    $degree_type = sanitizeInput($input['degree_type']);
    $total_units = intval($input['total_units']);
    $effective_year = intval($input['effective_year']);
    $status = sanitizeInput($input['status'] ?? 'Draft');
    $description = sanitizeInput($input['description'] ?? '');
    
    // Validate degree type
    $validDegreeTypes = ['Bachelor', 'Master', 'Doctorate'];
    if (!in_array($degree_type, $validDegreeTypes)) {
        sendErrorResponse('Invalid degree type. Must be: ' . implode(', ', $validDegreeTypes));
    }
    
    // Validate status
    $validStatuses = ['Active', 'Inactive', 'Draft'];
    if (!in_array($status, $validStatuses)) {
        sendErrorResponse('Invalid status. Must be: ' . implode(', ', $validStatuses));
    }
    
    try {
        // Check if program code already exists
        $existing = $db->fetchOne("SELECT id FROM degree_programs WHERE program_code = ?", [$program_code]);
        if ($existing) {
            sendErrorResponse('Program code already exists');
        }
        
        $sql = "INSERT INTO degree_programs 
                (program_code, program_title, degree_type, total_units, effective_year, status, description) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $db->executeQuery($sql, [
            $program_code, $program_title, $degree_type, $total_units, $effective_year, $status, $description
        ]);
        
        $newId = $db->getLastInsertId();
        
        // Get the created program
        $createdProgram = $db->fetchOne("SELECT * FROM degree_programs WHERE id = ?", [$newId]);
        
        sendSuccessResponse('Program created successfully', $createdProgram);
    } catch (Exception $e) {
        sendErrorResponse('Failed to create program: ' . $e->getMessage());
    }
}

function updateProgram($db) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['id'])) {
        sendErrorResponse('Invalid input or missing program ID');
    }
    
    $id = intval($input['id']);
    
    // Check if program exists
    $existing = $db->fetchOne("SELECT * FROM degree_programs WHERE id = ?", [$id]);
    if (!$existing) {
        sendErrorResponse('Program not found', 404);
    }
    
    // Build update query dynamically
    $updateFields = [];
    $params = [];
    
    $allowedFields = ['program_code', 'program_title', 'degree_type', 'total_units', 'effective_year', 'status', 'description'];
    
    foreach ($allowedFields as $field) {
        if (isset($input[$field])) {
            if (in_array($field, ['total_units', 'effective_year'])) {
                $updateFields[] = "{$field} = ?";
                $params[] = intval($input[$field]);
            } else {
                $updateFields[] = "{$field} = ?";
                $params[] = sanitizeInput($input[$field]);
            }
        }
    }
    
    if (empty($updateFields)) {
        sendErrorResponse('No valid fields to update');
    }
    
    try {
        $params[] = $id; // Add ID for WHERE clause
        
        $sql = "UPDATE degree_programs SET " . implode(', ', $updateFields) . " WHERE id = ?";
        $db->executeQuery($sql, $params);
        
        // Get updated program
        $updatedProgram = $db->fetchOne("SELECT * FROM degree_programs WHERE id = ?", [$id]);
        
        sendSuccessResponse('Program updated successfully', $updatedProgram);
    } catch (Exception $e) {
        sendErrorResponse('Failed to update program: ' . $e->getMessage());
    }
}

function deleteProgram($db) {
    $id = $_GET['id'] ?? null;
    
    if (!$id) {
        sendErrorResponse('Program ID is required');
    }
    
    try {
        // Check if program exists
        $existing = $db->fetchOne("SELECT * FROM degree_programs WHERE id = ?", [$id]);
        if (!$existing) {
            sendErrorResponse('Program not found', 404);
        }
        
        // Check if program has associated courses
        $courseCount = $db->count("SELECT COUNT(*) FROM courses WHERE program_id = ?", [$id]);
        if ($courseCount > 0) {
            sendErrorResponse('Cannot delete program with associated courses. Please remove courses first.');
        }
        
        $sql = "DELETE FROM degree_programs WHERE id = ?";
        $db->executeQuery($sql, [$id]);
        
        sendSuccessResponse('Program deleted successfully');
    } catch (Exception $e) {
        sendErrorResponse('Failed to delete program: ' . $e->getMessage());
    }
}
?>