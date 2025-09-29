<?php
/**
 * Backend for Subject Mapping (sub_module_2_subject_mapping.php)
 * Handles semester and year level assignment for courses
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
    error_log("Error in sub_module_2_subject_mapping_backend.php: " . $e->getMessage());
    sendErrorResponse('Internal server error: ' . $e->getMessage(), 500);
}

function handleGetRequest($db, $action) {
    switch ($action) {
        case 'list':
            getAllMappings($db);
            break;
        case 'get':
            getMapping($db);
            break;
        case 'by_program':
            getMappingsByProgram($db);
            break;
        case 'unmapped_courses':
            getUnmappedCourses($db);
            break;
        case 'programs':
            getActivePrograms($db);
            break;
        case 'courses':
            getCoursesByProgram($db);
            break;
        case 'curriculum_view':
            getCurriculumView($db);
            break;
        default:
            getAllMappings($db);
    }
}

function handlePostRequest($db, $action) {
    switch ($action) {
        case 'create':
            createMapping($db);
            break;
        case 'bulk_create':
            bulkCreateMappings($db);
            break;
        default:
            sendErrorResponse('Invalid action for POST request');
    }
}

function handlePutRequest($db, $action) {
    switch ($action) {
        case 'update':
            updateMapping($db);
            break;
        case 'bulk_update':
            bulkUpdateMappings($db);
            break;
        default:
            sendErrorResponse('Invalid action for PUT request');
    }
}

function handleDeleteRequest($db, $action) {
    switch ($action) {
        case 'delete':
            deleteMapping($db);
            break;
        case 'bulk_delete':
            bulkDeleteMappings($db);
            break;
        default:
            sendErrorResponse('Invalid action for DELETE request');
    }
}

function getAllMappings($db) {
    try {
        $sql = "SELECT cm.*, c.course_code, c.course_title, c.units, c.course_type,
                       dp.program_code, dp.program_title
                FROM course_mapping cm
                INNER JOIN courses c ON cm.course_id = c.id
                INNER JOIN degree_programs dp ON cm.program_id = dp.id
                ORDER BY dp.program_code, cm.year_level, cm.semester, cm.order_sequence, c.course_code";
        
        $mappings = $db->fetchAll($sql);
        
        sendSuccessResponse('Course mappings retrieved successfully', $mappings);
    } catch (Exception $e) {
        sendErrorResponse('Failed to retrieve course mappings: ' . $e->getMessage());
    }
}

function getMapping($db) {
    $id = $_GET['id'] ?? null;
    
    if (!$id) {
        sendErrorResponse('Mapping ID is required');
    }
    
    try {
        $sql = "SELECT cm.*, c.course_code, c.course_title, c.units, c.course_type, c.course_description,
                       dp.program_code, dp.program_title
                FROM course_mapping cm
                INNER JOIN courses c ON cm.course_id = c.id
                INNER JOIN degree_programs dp ON cm.program_id = dp.id
                WHERE cm.id = ?";
        
        $mapping = $db->fetchOne($sql, [$id]);
        
        if (!$mapping) {
            sendErrorResponse('Course mapping not found', 404);
        }
        
        sendSuccessResponse('Course mapping retrieved successfully', $mapping);
    } catch (Exception $e) {
        sendErrorResponse('Failed to retrieve course mapping: ' . $e->getMessage());
    }
}

function getMappingsByProgram($db) {
    $program_id = $_GET['program_id'] ?? null;
    
    if (!$program_id) {
        sendErrorResponse('Program ID is required');
    }
    
    try {
        $sql = "SELECT cm.*, c.course_code, c.course_title, c.units, c.course_type,
                       dp.program_code, dp.program_title
                FROM course_mapping cm
                INNER JOIN courses c ON cm.course_id = c.id
                INNER JOIN degree_programs dp ON cm.program_id = dp.id
                WHERE cm.program_id = ?
                ORDER BY cm.year_level, cm.semester, cm.order_sequence, c.course_code";
        
        $mappings = $db->fetchAll($sql, [$program_id]);
        
        sendSuccessResponse('Course mappings retrieved successfully', $mappings);
    } catch (Exception $e) {
        sendErrorResponse('Failed to retrieve course mappings by program: ' . $e->getMessage());
    }
}

function getUnmappedCourses($db) {
    $program_id = $_GET['program_id'] ?? null;
    
    try {
        $sql = "SELECT c.*, dp.program_code, dp.program_title
                FROM courses c
                INNER JOIN degree_programs dp ON c.program_id = dp.id
                LEFT JOIN course_mapping cm ON c.id = cm.course_id";
        
        $params = [];
        
        if ($program_id) {
            $sql .= " WHERE c.program_id = ? AND cm.id IS NULL";
            $params[] = $program_id;
        } else {
            $sql .= " WHERE cm.id IS NULL";
        }
        
        $sql .= " AND c.status = 'Active' ORDER BY dp.program_code, c.course_code";
        
        $courses = $db->fetchAll($sql, $params);
        
        sendSuccessResponse('Unmapped courses retrieved successfully', $courses);
    } catch (Exception $e) {
        sendErrorResponse('Failed to retrieve unmapped courses: ' . $e->getMessage());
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

function getCoursesByProgram($db) {
    $program_id = $_GET['program_id'] ?? null;
    
    if (!$program_id) {
        sendErrorResponse('Program ID is required');
    }
    
    try {
        $sql = "SELECT c.*, 
                       CASE WHEN cm.id IS NOT NULL THEN 'Mapped' ELSE 'Unmapped' END as mapping_status,
                       cm.year_level, cm.semester, cm.is_required, cm.order_sequence
                FROM courses c
                LEFT JOIN course_mapping cm ON c.id = cm.course_id AND cm.program_id = ?
                WHERE c.program_id = ? AND c.status = 'Active'
                ORDER BY cm.year_level, cm.semester, cm.order_sequence, c.course_code";
        
        $courses = $db->fetchAll($sql, [$program_id, $program_id]);
        
        sendSuccessResponse('Courses retrieved successfully', $courses);
    } catch (Exception $e) {
        sendErrorResponse('Failed to retrieve courses by program: ' . $e->getMessage());
    }
}

function getCurriculumView($db) {
    $program_id = $_GET['program_id'] ?? null;
    
    if (!$program_id) {
        sendErrorResponse('Program ID is required');
    }
    
    try {
        // Get program info
        $program = $db->fetchOne("SELECT * FROM degree_programs WHERE id = ?", [$program_id]);
        
        if (!$program) {
            sendErrorResponse('Program not found', 404);
        }
        
        // Get curriculum structure
        $sql = "SELECT cm.year_level, cm.semester,
                       c.course_code, c.course_title, c.units, c.course_type,
                       cm.is_required, cm.order_sequence
                FROM course_mapping cm
                INNER JOIN courses c ON cm.course_id = c.id
                WHERE cm.program_id = ?
                ORDER BY cm.year_level, cm.semester, cm.order_sequence, c.course_code";
        
        $mappings = $db->fetchAll($sql, [$program_id]);
        
        // Organize by year and semester
        $curriculum = [];
        foreach ($mappings as $mapping) {
            $year = $mapping['year_level'];
            $semester = $mapping['semester'];
            
            if (!isset($curriculum[$year])) {
                $curriculum[$year] = [];
            }
            
            if (!isset($curriculum[$year][$semester])) {
                $curriculum[$year][$semester] = [
                    'courses' => [],
                    'total_units' => 0
                ];
            }
            
            $curriculum[$year][$semester]['courses'][] = $mapping;
            $curriculum[$year][$semester]['total_units'] += $mapping['units'];
        }
        
        $result = [
            'program' => $program,
            'curriculum' => $curriculum
        ];
        
        sendSuccessResponse('Curriculum view retrieved successfully', $result);
    } catch (Exception $e) {
        sendErrorResponse('Failed to retrieve curriculum view: ' . $e->getMessage());
    }
}

function createMapping($db) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        sendErrorResponse('Invalid JSON input');
    }
    
    $required = ['course_id', 'program_id', 'year_level', 'semester'];
    $missing = validateRequired($required, $input);
    
    if (!empty($missing)) {
        sendErrorResponse('Missing required fields: ' . implode(', ', $missing));
    }
    
    // Sanitize inputs
    $course_id = intval($input['course_id']);
    $program_id = intval($input['program_id']);
    $year_level = sanitizeInput($input['year_level']);
    $semester = sanitizeInput($input['semester']);
    $is_required = isset($input['is_required']) ? (bool)$input['is_required'] : true;
    $order_sequence = intval($input['order_sequence'] ?? 0);
    
    // Validate year level
    $validYearLevels = ['1st Year', '2nd Year', '3rd Year', '4th Year'];
    if (!in_array($year_level, $validYearLevels)) {
        sendErrorResponse('Invalid year level. Must be: ' . implode(', ', $validYearLevels));
    }
    
    // Validate semester
    $validSemesters = ['1st Semester', '2nd Semester', 'Summer'];
    if (!in_array($semester, $validSemesters)) {
        sendErrorResponse('Invalid semester. Must be: ' . implode(', ', $validSemesters));
    }
    
    try {
        // Check if course exists and belongs to the program
        $course = $db->fetchOne("SELECT * FROM courses WHERE id = ? AND program_id = ?", [$course_id, $program_id]);
        if (!$course) {
            sendErrorResponse('Course not found or does not belong to the specified program', 404);
        }
        
        // Check if program exists
        $program = $db->fetchOne("SELECT * FROM degree_programs WHERE id = ?", [$program_id]);
        if (!$program) {
            sendErrorResponse('Program not found', 404);
        }
        
        // Check if mapping already exists
        $existing = $db->fetchOne(
            "SELECT id FROM course_mapping WHERE course_id = ? AND program_id = ? AND year_level = ? AND semester = ?",
            [$course_id, $program_id, $year_level, $semester]
        );
        
        if ($existing) {
            sendErrorResponse('Course mapping already exists for this year level and semester');
        }
        
        $sql = "INSERT INTO course_mapping 
                (course_id, program_id, year_level, semester, is_required, order_sequence) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $db->executeQuery($sql, [$course_id, $program_id, $year_level, $semester, $is_required, $order_sequence]);
        
        $newId = $db->getLastInsertId();
        
        // Get the created mapping with course and program info
        $createdMapping = $db->fetchOne(
            "SELECT cm.*, c.course_code, c.course_title, c.units, c.course_type,
                    dp.program_code, dp.program_title
             FROM course_mapping cm
             INNER JOIN courses c ON cm.course_id = c.id
             INNER JOIN degree_programs dp ON cm.program_id = dp.id
             WHERE cm.id = ?",
            [$newId]
        );
        
        sendSuccessResponse('Course mapping created successfully', $createdMapping);
    } catch (Exception $e) {
        sendErrorResponse('Failed to create course mapping: ' . $e->getMessage());
    }
}

function bulkCreateMappings($db) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['mappings']) || !is_array($input['mappings'])) {
        sendErrorResponse('Invalid input. Expected array of mappings.');
    }
    
    $mappings = $input['mappings'];
    $created = [];
    $errors = [];
    
    try {
        $db->getConnection()->beginTransaction();
        
        foreach ($mappings as $index => $mapping) {
            try {
                $required = ['course_id', 'program_id', 'year_level', 'semester'];
                $missing = validateRequired($required, $mapping);
                
                if (!empty($missing)) {
                    $errors[] = "Mapping {$index}: Missing fields - " . implode(', ', $missing);
                    continue;
                }
                
                $course_id = intval($mapping['course_id']);
                $program_id = intval($mapping['program_id']);
                $year_level = sanitizeInput($mapping['year_level']);
                $semester = sanitizeInput($mapping['semester']);
                $is_required = isset($mapping['is_required']) ? (bool)$mapping['is_required'] : true;
                $order_sequence = intval($mapping['order_sequence'] ?? 0);
                
                // Check if mapping already exists
                $existing = $db->fetchOne(
                    "SELECT id FROM course_mapping WHERE course_id = ? AND program_id = ? AND year_level = ? AND semester = ?",
                    [$course_id, $program_id, $year_level, $semester]
                );
                
                if ($existing) {
                    $errors[] = "Mapping {$index}: Already exists";
                    continue;
                }
                
                $sql = "INSERT INTO course_mapping 
                        (course_id, program_id, year_level, semester, is_required, order_sequence) 
                        VALUES (?, ?, ?, ?, ?, ?)";
                
                $db->executeQuery($sql, [$course_id, $program_id, $year_level, $semester, $is_required, $order_sequence]);
                $created[] = $db->getLastInsertId();
                
            } catch (Exception $e) {
                $errors[] = "Mapping {$index}: " . $e->getMessage();
            }
        }
        
        $db->getConnection()->commit();
        
        $result = [
            'created_count' => count($created),
            'error_count' => count($errors),
            'created_ids' => $created,
            'errors' => $errors
        ];
        
        sendSuccessResponse('Bulk mapping creation completed', $result);
        
    } catch (Exception $e) {
        $db->getConnection()->rollBack();
        sendErrorResponse('Failed to create bulk mappings: ' . $e->getMessage());
    }
}

function updateMapping($db) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['id'])) {
        sendErrorResponse('Invalid input or missing mapping ID');
    }
    
    $id = intval($input['id']);
    
    // Check if mapping exists
    $existing = $db->fetchOne("SELECT * FROM course_mapping WHERE id = ?", [$id]);
    if (!$existing) {
        sendErrorResponse('Course mapping not found', 404);
    }
    
    // Build update query dynamically
    $updateFields = [];
    $params = [];
    
    $allowedFields = ['year_level', 'semester', 'is_required', 'order_sequence'];
    
    foreach ($allowedFields as $field) {
        if (isset($input[$field])) {
            $updateFields[] = "{$field} = ?";
            
            if ($field === 'is_required') {
                $params[] = (bool)$input[$field];
            } elseif ($field === 'order_sequence') {
                $params[] = intval($input[$field]);
            } else {
                $params[] = sanitizeInput($input[$field]);
            }
        }
    }
    
    if (empty($updateFields)) {
        sendErrorResponse('No valid fields to update');
    }
    
    // Validate year level if provided
    if (isset($input['year_level'])) {
        $validYearLevels = ['1st Year', '2nd Year', '3rd Year', '4th Year'];
        if (!in_array($input['year_level'], $validYearLevels)) {
            sendErrorResponse('Invalid year level. Must be: ' . implode(', ', $validYearLevels));
        }
    }
    
    // Validate semester if provided
    if (isset($input['semester'])) {
        $validSemesters = ['1st Semester', '2nd Semester', 'Summer'];
        if (!in_array($input['semester'], $validSemesters)) {
            sendErrorResponse('Invalid semester. Must be: ' . implode(', ', $validSemesters));
        }
    }
    
    try {
        // Check for duplicate mapping if year_level or semester is being updated
        if (isset($input['year_level']) || isset($input['semester'])) {
            $year_level = $input['year_level'] ?? $existing['year_level'];
            $semester = $input['semester'] ?? $existing['semester'];
            
            $checkSql = "SELECT id FROM course_mapping 
                         WHERE course_id = ? AND program_id = ? AND year_level = ? AND semester = ? AND id != ?";
            $duplicate = $db->fetchOne($checkSql, [
                $existing['course_id'], $existing['program_id'], $year_level, $semester, $id
            ]);
            
            if ($duplicate) {
                sendErrorResponse('Course mapping already exists for this year level and semester');
            }
        }
        
        $params[] = $id; // Add ID for WHERE clause
        
        $sql = "UPDATE course_mapping SET " . implode(', ', $updateFields) . " WHERE id = ?";
        $db->executeQuery($sql, $params);
        
        // Get updated mapping with course and program info
        $updatedMapping = $db->fetchOne(
            "SELECT cm.*, c.course_code, c.course_title, c.units, c.course_type,
                    dp.program_code, dp.program_title
             FROM course_mapping cm
             INNER JOIN courses c ON cm.course_id = c.id
             INNER JOIN degree_programs dp ON cm.program_id = dp.id
             WHERE cm.id = ?",
            [$id]
        );
        
        sendSuccessResponse('Course mapping updated successfully', $updatedMapping);
    } catch (Exception $e) {
        sendErrorResponse('Failed to update course mapping: ' . $e->getMessage());
    }
}

function deleteMapping($db) {
    $id = $_GET['id'] ?? null;
    
    if (!$id) {
        sendErrorResponse('Mapping ID is required');
    }
    
    try {
        // Check if mapping exists
        $existing = $db->fetchOne("SELECT * FROM course_mapping WHERE id = ?", [$id]);
        if (!$existing) {
            sendErrorResponse('Course mapping not found', 404);
        }
        
        $sql = "DELETE FROM course_mapping WHERE id = ?";
        $db->executeQuery($sql, [$id]);
        
        sendSuccessResponse('Course mapping deleted successfully');
    } catch (Exception $e) {
        sendErrorResponse('Failed to delete course mapping: ' . $e->getMessage());
    }
}

function bulkDeleteMappings($db) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['ids']) || !is_array($input['ids'])) {
        sendErrorResponse('Invalid input. Expected array of mapping IDs.');
    }
    
    $ids = array_map('intval', $input['ids']);
    
    if (empty($ids)) {
        sendErrorResponse('No mapping IDs provided');
    }
    
    try {
        $placeholders = str_repeat('?,', count($ids) - 1) . '?';
        $sql = "DELETE FROM course_mapping WHERE id IN ({$placeholders})";
        
        $stmt = $db->executeQuery($sql, $ids);
        $deletedCount = $stmt->rowCount();
        
        sendSuccessResponse("Successfully deleted {$deletedCount} course mappings");
    } catch (Exception $e) {
        sendErrorResponse('Failed to delete course mappings: ' . $e->getMessage());
    }
}
?>