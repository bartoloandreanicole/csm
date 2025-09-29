<?php
/**
 * Backend for Course Builder (sub_module_1.2__admin_curriculum_builder.php)
 * Handles CRUD operations for courses under degree programs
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
    error_log("Error in sub_module_1.2__admin_curriculum_builder_backend.php: " . $e->getMessage());
    sendErrorResponse('Internal server error: ' . $e->getMessage(), 500);
}

function handleGetRequest($db, $action) {
    switch ($action) {
        case 'list':
            getAllCourses($db);
            break;
        case 'get':
            getCourse($db);
            break;
        case 'search':
            searchCourses($db);
            break;
        case 'by_program':
            getCoursesByProgram($db);
            break;
        case 'programs':
            getActivePrograms($db);
            break;
        case 'statistics':
            getStatistics($db);
            break;
        default:
            getAllCourses($db);
    }
}

function handlePostRequest($db, $action) {
    switch ($action) {
        case 'create':
            createCourse($db);
            break;
        default:
            sendErrorResponse('Invalid action for POST request');
    }
}

function handlePutRequest($db, $action) {
    switch ($action) {
        case 'update':
            updateCourse($db);
            break;
        default:
            sendErrorResponse('Invalid action for PUT request');
    }
}

function handleDeleteRequest($db, $action) {
    switch ($action) {
        case 'delete':
            deleteCourse($db);
            break;
        default:
            sendErrorResponse('Invalid action for DELETE request');
    }
}

function getAllCourses($db) {
    try {
        $sql = "SELECT c.*, dp.program_code, dp.program_title,
                       cm.year_level, cm.semester, cm.is_required,
                       COUNT(cp.prerequisite_course_id) as prerequisite_count
                FROM courses c 
                INNER JOIN degree_programs dp ON c.program_id = dp.id
                LEFT JOIN course_mapping cm ON c.id = cm.course_id
                LEFT JOIN course_prerequisites cp ON c.id = cp.course_id
                GROUP BY c.id
                ORDER BY dp.program_code, c.course_code";
        
        $courses = $db->fetchAll($sql);
        
        sendSuccessResponse('Courses retrieved successfully', $courses);
    } catch (Exception $e) {
        sendErrorResponse('Failed to retrieve courses: ' . $e->getMessage());
    }
}

function getCourse($db) {
    $id = $_GET['id'] ?? null;
    
    if (!$id) {
        sendErrorResponse('Course ID is required');
    }
    
    try {
        $sql = "SELECT c.*, dp.program_code, dp.program_title,
                       cm.year_level, cm.semester, cm.is_required, cm.order_sequence
                FROM courses c 
                INNER JOIN degree_programs dp ON c.program_id = dp.id
                LEFT JOIN course_mapping cm ON c.id = cm.course_id
                WHERE c.id = ?";
        
        $course = $db->fetchOne($sql, [$id]);
        
        if (!$course) {
            sendErrorResponse('Course not found', 404);
        }
        
        // Get prerequisites
        $prereqSql = "SELECT cp.*, pc.course_code as prerequisite_code, pc.course_title as prerequisite_title
                      FROM course_prerequisites cp
                      INNER JOIN courses pc ON cp.prerequisite_course_id = pc.id
                      WHERE cp.course_id = ?";
        
        $prerequisites = $db->fetchAll($prereqSql, [$id]);
        $course['prerequisites'] = $prerequisites;
        
        // Get courses that have this as prerequisite
        $dependentSql = "SELECT cp.*, dc.course_code as dependent_code, dc.course_title as dependent_title
                         FROM course_prerequisites cp
                         INNER JOIN courses dc ON cp.course_id = dc.id
                         WHERE cp.prerequisite_course_id = ?";
        
        $dependents = $db->fetchAll($dependentSql, [$id]);
        $course['dependent_courses'] = $dependents;
        
        sendSuccessResponse('Course retrieved successfully', $course);
    } catch (Exception $e) {
        sendErrorResponse('Failed to retrieve course: ' . $e->getMessage());
    }
}

function searchCourses($db) {
    $query = $_GET['query'] ?? '';
    $program_id = $_GET['program_id'] ?? null;
    
    if (empty($query)) {
        if ($program_id) {
            getCoursesByProgram($db);
        } else {
            getAllCourses($db);
        }
        return;
    }
    
    try {
        $sql = "SELECT c.*, dp.program_code, dp.program_title,
                       cm.year_level, cm.semester, cm.is_required,
                       COUNT(cp.prerequisite_course_id) as prerequisite_count
                FROM courses c 
                INNER JOIN degree_programs dp ON c.program_id = dp.id
                LEFT JOIN course_mapping cm ON c.id = cm.course_id
                LEFT JOIN course_prerequisites cp ON c.id = cp.course_id
                WHERE (c.course_code LIKE ? OR c.course_title LIKE ? OR c.course_description LIKE ?)";
        
        $params = ["%{$query}%", "%{$query}%", "%{$query}%"];
        
        if ($program_id) {
            $sql .= " AND c.program_id = ?";
            $params[] = $program_id;
        }
        
        $sql .= " GROUP BY c.id ORDER BY dp.program_code, c.course_code";
        
        $courses = $db->fetchAll($sql, $params);
        
        sendSuccessResponse('Search results retrieved successfully', $courses);
    } catch (Exception $e) {
        sendErrorResponse('Failed to search courses: ' . $e->getMessage());
    }
}

function getCoursesByProgram($db) {
    $program_id = $_GET['program_id'] ?? null;
    
    if (!$program_id) {
        sendErrorResponse('Program ID is required');
    }
    
    try {
        $sql = "SELECT c.*, dp.program_code, dp.program_title,
                       cm.year_level, cm.semester, cm.is_required, cm.order_sequence,
                       COUNT(cp.prerequisite_course_id) as prerequisite_count
                FROM courses c 
                INNER JOIN degree_programs dp ON c.program_id = dp.id
                LEFT JOIN course_mapping cm ON c.id = cm.course_id
                LEFT JOIN course_prerequisites cp ON c.id = cp.course_id
                WHERE c.program_id = ?
                GROUP BY c.id
                ORDER BY cm.year_level, cm.semester, cm.order_sequence, c.course_code";
        
        $courses = $db->fetchAll($sql, [$program_id]);
        
        sendSuccessResponse('Courses retrieved successfully', $courses);
    } catch (Exception $e) {
        sendErrorResponse('Failed to retrieve courses by program: ' . $e->getMessage());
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

function createCourse($db) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        sendErrorResponse('Invalid JSON input');
    }
    
    $required = ['course_code', 'course_title', 'program_id', 'units'];
    $missing = validateRequired($required, $input);
    
    if (!empty($missing)) {
        sendErrorResponse('Missing required fields: ' . implode(', ', $missing));
    }
    
    // Sanitize inputs
    $course_code = sanitizeInput($input['course_code']);
    $course_title = sanitizeInput($input['course_title']);
    $course_description = sanitizeInput($input['course_description'] ?? '');
    $units = intval($input['units']);
    $program_id = intval($input['program_id']);
    $course_type = sanitizeInput($input['course_type'] ?? 'Core');
    $status = sanitizeInput($input['status'] ?? 'Active');
    
    // Validate course type
    $validCourseTypes = ['Core', 'Major', 'Elective', 'General Education'];
    if (!in_array($course_type, $validCourseTypes)) {
        sendErrorResponse('Invalid course type. Must be: ' . implode(', ', $validCourseTypes));
    }
    
    // Validate status
    $validStatuses = ['Active', 'Inactive'];
    if (!in_array($status, $validStatuses)) {
        sendErrorResponse('Invalid status. Must be: ' . implode(', ', $validStatuses));
    }
    
    // Validate units
    if ($units < 1 || $units > 12) {
        sendErrorResponse('Units must be between 1 and 12');
    }
    
    try {
        // Check if program exists
        $program = $db->fetchOne("SELECT * FROM degree_programs WHERE id = ?", [$program_id]);
        if (!$program) {
            sendErrorResponse('Degree program not found', 404);
        }
        
        // Check if course code already exists
        $checkSql = "SELECT id FROM courses WHERE course_code = ?";
        $existing = $db->fetchOne($checkSql, [$course_code]);
        
        if ($existing) {
            sendErrorResponse('Course code already exists');
        }
        
        $sql = "INSERT INTO courses 
                (course_code, course_title, course_description, units, program_id, course_type, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $db->executeQuery($sql, [
            $course_code, $course_title, $course_description, $units, 
            $program_id, $course_type, $status
        ]);
        
        $newId = $db->getLastInsertId();
        
        // Get the created course with program info
        $createdCourse = $db->fetchOne(
            "SELECT c.*, dp.program_code, dp.program_title 
             FROM courses c 
             INNER JOIN degree_programs dp ON c.program_id = dp.id 
             WHERE c.id = ?", 
            [$newId]
        );
        
        sendSuccessResponse('Course created successfully', $createdCourse);
    } catch (Exception $e) {
        sendErrorResponse('Failed to create course: ' . $e->getMessage());
    }
}

function updateCourse($db) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['id'])) {
        sendErrorResponse('Invalid input or missing course ID');
    }
    
    $id = intval($input['id']);
    
    // Check if course exists
    $existing = $db->fetchOne("SELECT * FROM courses WHERE id = ?", [$id]);
    if (!$existing) {
        sendErrorResponse('Course not found', 404);
    }
    
    // Build update query dynamically
    $updateFields = [];
    $params = [];
    
    $allowedFields = [
        'course_code', 'course_title', 'course_description', 'units', 
        'program_id', 'course_type', 'status'
    ];
    
    foreach ($allowedFields as $field) {
        if (isset($input[$field])) {
            $updateFields[] = "{$field} = ?";
            
            if ($field === 'units' || $field === 'program_id') {
                $params[] = intval($input[$field]);
            } else {
                $params[] = sanitizeInput($input[$field]);
            }
        }
    }
    
    if (empty($updateFields)) {
        sendErrorResponse('No valid fields to update');
    }
    
    // Validate course type if provided
    if (isset($input['course_type'])) {
        $validCourseTypes = ['Core', 'Major', 'Elective', 'General Education'];
        if (!in_array($input['course_type'], $validCourseTypes)) {
            sendErrorResponse('Invalid course type. Must be: ' . implode(', ', $validCourseTypes));
        }
    }
    
    // Validate status if provided
    if (isset($input['status'])) {
        $validStatuses = ['Active', 'Inactive'];
        if (!in_array($input['status'], $validStatuses)) {
            sendErrorResponse('Invalid status. Must be: ' . implode(', ', $validStatuses));
        }
    }
    
    // Validate units if provided
    if (isset($input['units'])) {
        $units = intval($input['units']);
        if ($units < 1 || $units > 12) {
            sendErrorResponse('Units must be between 1 and 12');
        }
    }
    
    try {
        // Check if program exists if program_id is being updated
        if (isset($input['program_id'])) {
            $program = $db->fetchOne("SELECT * FROM degree_programs WHERE id = ?", [$input['program_id']]);
            if (!$program) {
                sendErrorResponse('Degree program not found', 404);
            }
        }
        
        // Check for duplicate course code if it's being updated
        if (isset($input['course_code'])) {
            $checkSql = "SELECT id FROM courses WHERE course_code = ? AND id != ?";
            $duplicate = $db->fetchOne($checkSql, [$input['course_code'], $id]);
            
            if ($duplicate) {
                sendErrorResponse('Course code already exists');
            }
        }
        
        $params[] = $id; // Add ID for WHERE clause
        
        $sql = "UPDATE courses SET " . implode(', ', $updateFields) . " WHERE id = ?";
        $db->executeQuery($sql, $params);
        
        // Get updated course with program info
        $updatedCourse = $db->fetchOne(
            "SELECT c.*, dp.program_code, dp.program_title 
             FROM courses c 
             INNER JOIN degree_programs dp ON c.program_id = dp.id 
             WHERE c.id = ?", 
            [$id]
        );
        
        sendSuccessResponse('Course updated successfully', $updatedCourse);
    } catch (Exception $e) {
        sendErrorResponse('Failed to update course: ' . $e->getMessage());
    }
}

function deleteCourse($db) {
    $id = $_GET['id'] ?? null;
    
    if (!$id) {
        sendErrorResponse('Course ID is required');
    }
    
    try {
        // Check if course exists
        $existing = $db->fetchOne("SELECT * FROM courses WHERE id = ?", [$id]);
        if (!$existing) {
            sendErrorResponse('Course not found', 404);
        }
        
        // Check if course has prerequisites or is a prerequisite for other courses
        $prereqCount = $db->count("SELECT COUNT(*) FROM course_prerequisites WHERE course_id = ? OR prerequisite_course_id = ?", [$id, $id]);
        
        if ($prereqCount > 0) {
            sendErrorResponse('Cannot delete course with prerequisite relationships. Please remove prerequisites first.');
        }
        
        // Check if course is mapped to any program
        $mappingCount = $db->count("SELECT COUNT(*) FROM course_mapping WHERE course_id = ?", [$id]);
        
        if ($mappingCount > 0) {
            sendErrorResponse('Cannot delete course that is mapped to a program. Please remove mappings first.');
        }
        
        $sql = "DELETE FROM courses WHERE id = ?";
        $db->executeQuery($sql, [$id]);
        
        sendSuccessResponse('Course deleted successfully');
    } catch (Exception $e) {
        sendErrorResponse('Failed to delete course: ' . $e->getMessage());
    }
}

function getStatistics($db) {
    try {
        // Get total courses count
        $totalCoursesResult = $db->fetchOne("SELECT COUNT(*) as count FROM courses WHERE status = 'Active'");
        $totalCourses = $totalCoursesResult['count'] ?? 0;
        
        // Get total units
        $totalUnitsResult = $db->fetchOne("SELECT SUM(units) as total FROM courses WHERE status = 'Active'");
        $totalUnits = $totalUnitsResult['total'] ?? 0;
        
        // Get distinct course types count
        $courseTypesResult = $db->fetchOne("SELECT COUNT(DISTINCT course_type) as count FROM courses WHERE status = 'Active'");
        $courseTypes = $courseTypesResult['count'] ?? 0;
        
        $statistics = [
            'totalCourses' => (int)$totalCourses,
            'totalUnits' => (int)$totalUnits,
            'courseTypes' => (int)$courseTypes
        ];
        
        sendSuccessResponse('Statistics retrieved successfully', $statistics);
    } catch (Exception $e) {
        sendErrorResponse('Failed to retrieve statistics: ' . $e->getMessage());
    }
}
?>