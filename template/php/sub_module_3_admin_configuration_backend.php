<?php
/**
 * Backend for Degree Program Management (sub_module_3_admin_configuration.php)
 * Handles CRUD operations for degree programs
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
    error_log("Error in sub_module_3_admin_configuration_backend.php: " . $e->getMessage());
    sendErrorResponse('Internal server error: ' . $e->getMessage(), 500);
}

function handleGetRequest($db, $action) {
    switch ($action) {
        case 'list':
            getAllPrerequisites($db);
            break;
        case 'programs':
            getActivePrograms($db);
            break;
        case 'courses':
            getAllCourses($db);
            break;
        case 'get':
            getDegreeProgram($db);
            break;
        case 'search':
            searchDegreePrograms($db);
            break;
        default:
            getAllPrerequisites($db);
    }
}

function handlePostRequest($db, $action) {
    switch ($action) {
        case 'create':
            createDegreeProgram($db);
            break;
        case 'create_prerequisite':
            createPrerequisite($db);
            break;
        default:
            sendErrorResponse('Invalid action for POST request');
    }
}

function handlePutRequest($db, $action) {
    switch ($action) {
        case 'update':
            updateDegreeProgram($db);
            break;
        default:
            sendErrorResponse('Invalid action for PUT request');
    }
}

function handleDeleteRequest($db, $action) {
    switch ($action) {
        case 'delete':
            deleteDegreeProgram($db);
            break;
        default:
            sendErrorResponse('Invalid action for DELETE request');
    }
}

function getAllDegreePrograms($db) {
    try {
        $sql = "SELECT dp.*, 
                       COUNT(c.id) as course_count,
                       SUM(c.units) as total_assigned_units
                FROM degree_programs dp 
                LEFT JOIN courses c ON dp.id = c.program_id AND c.status = 'Active'
                GROUP BY dp.id 
                ORDER BY dp.created_at DESC";
        
        $programs = $db->fetchAll($sql);
        
        sendSuccessResponse('Degree programs retrieved successfully', $programs);
    } catch (Exception $e) {
        sendErrorResponse('Failed to retrieve degree programs: ' . $e->getMessage());
    }
}

function getDegreeProgram($db) {
    $id = $_GET['id'] ?? null;
    
    if (!$id) {
        sendErrorResponse('Program ID is required');
    }
    
    try {
        $sql = "SELECT dp.*, 
                       COUNT(c.id) as course_count,
                       SUM(c.units) as total_assigned_units
                FROM degree_programs dp 
                LEFT JOIN courses c ON dp.id = c.program_id AND c.status = 'Active'
                WHERE dp.id = ? 
                GROUP BY dp.id";
        
        $program = $db->fetchOne($sql, [$id]);
        
        if (!$program) {
            sendErrorResponse('Degree program not found', 404);
        }
        
        // Get associated courses
        $coursesSql = "SELECT c.*, cm.year_level, cm.semester 
                       FROM courses c 
                       LEFT JOIN course_mapping cm ON c.id = cm.course_id 
                       WHERE c.program_id = ? AND c.status = 'Active'
                       ORDER BY cm.year_level, cm.semester, c.course_code";
        
        $courses = $db->fetchAll($coursesSql, [$id]);
        $program['courses'] = $courses;
        
        sendSuccessResponse('Degree program retrieved successfully', $program);
    } catch (Exception $e) {
        sendErrorResponse('Failed to retrieve degree program: ' . $e->getMessage());
    }
}

function searchDegreePrograms($db) {
    $query = $_GET['query'] ?? '';
    
    if (empty($query)) {
        getAllDegreePrograms($db);
        return;
    }
    
    try {
        $sql = "SELECT dp.*, 
                       COUNT(c.id) as course_count,
                       SUM(c.units) as total_assigned_units
                FROM degree_programs dp 
                LEFT JOIN courses c ON dp.id = c.program_id AND c.status = 'Active'
                WHERE dp.program_code LIKE ? 
                   OR dp.program_title LIKE ? 
                   OR dp.degree_type LIKE ?
                GROUP BY dp.id 
                ORDER BY dp.created_at DESC";
        
        $searchTerm = "%{$query}%";
        $programs = $db->fetchAll($sql, [$searchTerm, $searchTerm, $searchTerm]);
        
        sendSuccessResponse('Search results retrieved successfully', $programs);
    } catch (Exception $e) {
        sendErrorResponse('Failed to search degree programs: ' . $e->getMessage());
    }
}

function createDegreeProgram($db) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        sendErrorResponse('Invalid JSON input');
    }
    
    $required = ['program_code', 'program_title', 'degree_type', 'effective_year'];
    $missing = validateRequired($required, $input);
    
    if (!empty($missing)) {
        sendErrorResponse('Missing required fields: ' . implode(', ', $missing));
    }
    
    // Sanitize inputs
    $program_code = sanitizeInput($input['program_code']);
    $program_title = sanitizeInput($input['program_title']);
    $degree_type = sanitizeInput($input['degree_type']);
    $total_units = intval($input['total_units'] ?? 120);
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
        $checkSql = "SELECT id FROM degree_programs WHERE program_code = ?";
        $existing = $db->fetchOne($checkSql, [$program_code]);
        
        if ($existing) {
            sendErrorResponse('Program code already exists');
        }
        
        $sql = "INSERT INTO degree_programs 
                (program_code, program_title, degree_type, total_units, effective_year, status, description) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $db->executeQuery($sql, [
            $program_code, $program_title, $degree_type, $total_units, 
            $effective_year, $status, $description
        ]);
        
        $newId = $db->getLastInsertId();
        
        // Get the created program
        $createdProgram = $db->fetchOne("SELECT * FROM degree_programs WHERE id = ?", [$newId]);
        
        sendSuccessResponse('Degree program created successfully', $createdProgram);
    } catch (Exception $e) {
        sendErrorResponse('Failed to create degree program: ' . $e->getMessage());
    }
}

function updateDegreeProgram($db) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['id'])) {
        sendErrorResponse('Invalid input or missing program ID');
    }
    
    $id = intval($input['id']);
    
    // Check if program exists
    $existing = $db->fetchOne("SELECT * FROM degree_programs WHERE id = ?", [$id]);
    if (!$existing) {
        sendErrorResponse('Degree program not found', 404);
    }
    
    // Build update query dynamically
    $updateFields = [];
    $params = [];
    
    $allowedFields = [
        'program_code', 'program_title', 'degree_type', 'total_units', 
        'effective_year', 'status', 'description'
    ];
    
    foreach ($allowedFields as $field) {
        if (isset($input[$field])) {
            $updateFields[] = "{$field} = ?";
            
            if ($field === 'total_units' || $field === 'effective_year') {
                $params[] = intval($input[$field]);
            } else {
                $params[] = sanitizeInput($input[$field]);
            }
        }
    }
    
    if (empty($updateFields)) {
        sendErrorResponse('No valid fields to update');
    }
    
    // Validate degree type if provided
    if (isset($input['degree_type'])) {
        $validDegreeTypes = ['Bachelor', 'Master', 'Doctorate'];
        if (!in_array($input['degree_type'], $validDegreeTypes)) {
            sendErrorResponse('Invalid degree type. Must be: ' . implode(', ', $validDegreeTypes));
        }
    }
    
    // Validate status if provided
    if (isset($input['status'])) {
        $validStatuses = ['Active', 'Inactive', 'Draft'];
        if (!in_array($input['status'], $validStatuses)) {
            sendErrorResponse('Invalid status. Must be: ' . implode(', ', $validStatuses));
        }
    }
    
    try {
        // Check for duplicate program code if it's being updated
        if (isset($input['program_code'])) {
            $checkSql = "SELECT id FROM degree_programs WHERE program_code = ? AND id != ?";
            $duplicate = $db->fetchOne($checkSql, [$input['program_code'], $id]);
            
            if ($duplicate) {
                sendErrorResponse('Program code already exists');
            }
        }
        
        $params[] = $id; // Add ID for WHERE clause
        
        $sql = "UPDATE degree_programs SET " . implode(', ', $updateFields) . " WHERE id = ?";
        $db->executeQuery($sql, $params);
        
        // Get updated program
        $updatedProgram = $db->fetchOne("SELECT * FROM degree_programs WHERE id = ?", [$id]);
        
        sendSuccessResponse('Degree program updated successfully', $updatedProgram);
    } catch (Exception $e) {
        sendErrorResponse('Failed to update degree program: ' . $e->getMessage());
    }
}

function deleteDegreeProgram($db) {
    $id = $_GET['id'] ?? null;
    
    if (!$id) {
        sendErrorResponse('Program ID is required');
    }
    
    try {
        // Check if program exists
        $existing = $db->fetchOne("SELECT * FROM degree_programs WHERE id = ?", [$id]);
        if (!$existing) {
            sendErrorResponse('Degree program not found', 404);
        }
        
        // Check if program has associated courses
        $courseCount = $db->count("SELECT COUNT(*) FROM courses WHERE program_id = ?", [$id]);
        
        if ($courseCount > 0) {
            sendErrorResponse('Cannot delete program with associated courses. Please remove all courses first.');
        }
        
        $sql = "DELETE FROM degree_programs WHERE id = ?";
        $db->executeQuery($sql, [$id]);
        
        sendSuccessResponse('Degree program deleted successfully');
    } catch (Exception $e) {
        sendErrorResponse('Failed to delete degree program: ' . $e->getMessage());
    }
}

// New functions for prerequisite management
function getAllPrerequisites($db) {
    try {
        $sql = "SELECT c.id, c.course_code, c.course_title, c.units, c.course_type,
                       dp.program_code, dp.program_title,
                       cm.year_level, cm.semester,
                       GROUP_CONCAT(CONCAT(pc.course_code, ' - ', pc.course_title) SEPARATOR ', ') as prerequisite_code
                FROM courses c
                INNER JOIN degree_programs dp ON c.program_id = dp.id
                LEFT JOIN course_mapping cm ON c.id = cm.course_id
                LEFT JOIN course_prerequisites cp ON c.id = cp.course_id
                LEFT JOIN courses pc ON cp.prerequisite_course_id = pc.id
                WHERE c.status = 'Active'
                GROUP BY c.id, c.course_code, c.course_title, c.units, c.course_type, 
                         dp.program_code, dp.program_title, cm.year_level, cm.semester
                ORDER BY dp.program_code, c.course_code";
        
        $prerequisites = $db->fetchAll($sql);
        
        sendSuccessResponse('Prerequisites retrieved successfully', $prerequisites);
    } catch (Exception $e) {
        sendErrorResponse('Failed to retrieve prerequisites: ' . $e->getMessage());
    }
}

function getActivePrograms($db) {
    try {
        $sql = "SELECT id, program_code, program_title, degree_type, status 
                FROM degree_programs 
                WHERE status IN ('Active', 'Draft')
                ORDER BY program_code";
        
        $programs = $db->fetchAll($sql);
        
        sendSuccessResponse('Active programs retrieved successfully', $programs);
    } catch (Exception $e) {
        sendErrorResponse('Failed to retrieve active programs: ' . $e->getMessage());
    }
}

function getAllCourses($db) {
    try {
        $sql = "SELECT c.id, c.course_code, c.course_title, c.units, c.course_type,
                       dp.program_code, dp.program_title
                FROM courses c
                INNER JOIN degree_programs dp ON c.program_id = dp.id
                WHERE c.status = 'Active'
                ORDER BY dp.program_code, c.course_code";
        
        $courses = $db->fetchAll($sql);
        
        sendSuccessResponse('Courses retrieved successfully', $courses);
    } catch (Exception $e) {
        sendErrorResponse('Failed to retrieve courses: ' . $e->getMessage());
    }
}

function createPrerequisite($db) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        sendErrorResponse('Invalid JSON input');
    }
    
    $required = ['course_id', 'prerequisite_course_id', 'program_id'];
    $missing = validateRequired($required, $input);
    
    if (!empty($missing)) {
        sendErrorResponse('Missing required fields: ' . implode(', ', $missing));
    }
    
    // Sanitize inputs
    $course_id = intval($input['course_id']);
    $prerequisite_course_id = intval($input['prerequisite_course_id']);
    $program_id = intval($input['program_id']);
    $is_strict = isset($input['is_strict']) ? (bool)$input['is_strict'] : true;
    
    try {
        // Check if course exists
        $course = $db->fetchOne("SELECT * FROM courses WHERE id = ?", [$course_id]);
        if (!$course) {
            sendErrorResponse('Course not found', 404);
        }
        
        // Check if prerequisite course exists
        $prereqCourse = $db->fetchOne("SELECT * FROM courses WHERE id = ?", [$prerequisite_course_id]);
        if (!$prereqCourse) {
            sendErrorResponse('Prerequisite course not found', 404);
        }
        
        // Check if program exists
        $program = $db->fetchOne("SELECT * FROM degree_programs WHERE id = ?", [$program_id]);
        if (!$program) {
            sendErrorResponse('Program not found', 404);
        }
        
        // Check if prerequisite relationship already exists
        $existing = $db->fetchOne(
            "SELECT id FROM course_prerequisites WHERE course_id = ? AND prerequisite_course_id = ? AND program_id = ?",
            [$course_id, $prerequisite_course_id, $program_id]
        );
        
        if ($existing) {
            sendErrorResponse('Prerequisite relationship already exists');
        }
        
        // Prevent circular dependencies
        $circular = $db->fetchOne(
            "SELECT id FROM course_prerequisites WHERE course_id = ? AND prerequisite_course_id = ?",
            [$prerequisite_course_id, $course_id]
        );
        
        if ($circular) {
            sendErrorResponse('Cannot create circular prerequisite dependency');
        }
        
        $sql = "INSERT INTO course_prerequisites 
                (course_id, prerequisite_course_id, program_id, is_strict) 
                VALUES (?, ?, ?, ?)";
        
        $db->executeQuery($sql, [$course_id, $prerequisite_course_id, $program_id, $is_strict]);
        
        $newId = $db->getLastInsertId();
        
        // Get the created prerequisite with course info
        $createdPrerequisite = $db->fetchOne(
            "SELECT cp.*, c.course_code, c.course_title, pc.course_code as prerequisite_code, pc.course_title as prerequisite_title
             FROM course_prerequisites cp
             INNER JOIN courses c ON cp.course_id = c.id
             INNER JOIN courses pc ON cp.prerequisite_course_id = pc.id
             WHERE cp.id = ?",
            [$newId]
        );
        
        sendSuccessResponse('Prerequisite created successfully', $createdPrerequisite);
    } catch (Exception $e) {
        sendErrorResponse('Failed to create prerequisite: ' . $e->getMessage());
    }
}
?>