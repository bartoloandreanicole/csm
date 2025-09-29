<?php
/**
 * Backend for Elective Manager (sub_module_4_admin_elective_manager.php)
 * Handles elective grouping for 3rd year+ courses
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
    error_log("Error in sub_module_4_admin_elective_manager_backend.php: " . $e->getMessage());
    sendErrorResponse('Internal server error: ' . $e->getMessage(), 500);
}

function handleGetRequest($db, $action) {
    switch ($action) {
        case 'list':
            getAllElectives($db);
            break;
        case 'programs':
            getActivePrograms($db);
            break;
        case 'courses':
            getAllCourses($db);
            break;
        default:
            getAllElectives($db);
    }
}

function handlePostRequest($db, $action) {
    switch ($action) {
        case 'create':
            createElective($db);
            break;
        default:
            sendErrorResponse('Invalid action for POST request');
    }
}

function handlePutRequest($db, $action) {
    switch ($action) {
        case 'update':
            updateElective($db);
            break;
        default:
            sendErrorResponse('Invalid action for PUT request');
    }
}

function handleDeleteRequest($db, $action) {
    switch ($action) {
        case 'delete':
            deleteElective($db);
            break;
        default:
            sendErrorResponse('Invalid action for DELETE request');
    }
}

function getAllElectives($db) {
    try {
        $sql = "SELECT eg.*, dp.program_code, dp.program_title, c.course_code, c.course_title
                FROM elective_groups eg
                INNER JOIN degree_programs dp ON eg.program_id = dp.id
                LEFT JOIN courses c ON eg.course_id = c.id
                ORDER BY dp.program_code, eg.group_name";
        
        $electives = $db->fetchAll($sql);
        
        sendSuccessResponse('Electives retrieved successfully', $electives);
    } catch (Exception $e) {
        sendErrorResponse('Failed to retrieve electives: ' . $e->getMessage());
    }
}

function getAllCourses($db) {
    try {
        $program_id = $_GET['program_id'] ?? null;
        
        $sql = "SELECT c.id, c.course_code, c.course_title, c.course_description, c.units, 
                       c.program_id, c.course_type, c.status,
                       dp.program_code, dp.program_title
                FROM courses c
                INNER JOIN degree_programs dp ON c.program_id = dp.id
                WHERE c.status = 'Active'";
        
        $params = [];
        
        // Filter by program if specified
        if ($program_id) {
            $sql .= " AND c.program_id = ?";
            $params[] = intval($program_id);
        }
        
        $sql .= " ORDER BY dp.program_code, c.course_code";
        
        $courses = $db->fetchAll($sql, $params);
        
        sendSuccessResponse('Courses retrieved successfully', $courses);
    } catch (Exception $e) {
        sendErrorResponse('Failed to retrieve courses: ' . $e->getMessage());
    }
}

function getElectiveGroup($db) {
    $id = $_GET['id'] ?? null;
    
    if (!$id) {
        sendErrorResponse('Group ID is required');
    }
    
    try {
        $sql = "SELECT eg.*, dp.program_code, dp.program_title
                FROM elective_groups eg
                INNER JOIN degree_programs dp ON eg.program_id = dp.id
                WHERE eg.id = ?";
        
        $group = $db->fetchOne($sql, [$id]);
        
        if (!$group) {
            sendErrorResponse('Elective group not found', 404);
        }
        
        // Get courses in this group
        $coursesSql = "SELECT c.*, egc.is_default
                       FROM elective_group_courses egc
                       INNER JOIN courses c ON egc.course_id = c.id
                       WHERE egc.elective_group_id = ?
                       ORDER BY c.course_code";
        
        $courses = $db->fetchAll($coursesSql, [$id]);
        $group['courses'] = $courses;
        
        sendSuccessResponse('Elective group retrieved successfully', $group);
    } catch (Exception $e) {
        sendErrorResponse('Failed to retrieve elective group: ' . $e->getMessage());
    }
}

function getElectiveGroupCourses($db) {
    $group_id = $_GET['group_id'] ?? null;
    
    if (!$group_id) {
        sendErrorResponse('Group ID is required');
    }
    
    try {
        $sql = "SELECT c.*, egc.is_default, egc.id as group_course_id
                FROM elective_group_courses egc
                INNER JOIN courses c ON egc.course_id = c.id
                WHERE egc.elective_group_id = ?
                ORDER BY egc.is_default DESC, c.course_code";
        
        $courses = $db->fetchAll($sql, [$group_id]);
        
        sendSuccessResponse('Elective group courses retrieved successfully', $courses);
    } catch (Exception $e) {
        sendErrorResponse('Failed to retrieve elective group courses: ' . $e->getMessage());
    }
}

function getAvailableCourses($db) {
    $program_id = $_GET['program_id'] ?? null;
    $year_level = $_GET['year_level'] ?? null;
    
    if (!$program_id) {
        sendErrorResponse('Program ID is required');
    }
    
    try {
        $sql = "SELECT c.*, cm.year_level, cm.semester
                FROM courses c
                INNER JOIN course_mapping cm ON c.id = cm.course_id
                LEFT JOIN elective_group_courses egc ON c.id = egc.course_id
                WHERE c.program_id = ? AND c.status = 'Active' AND egc.id IS NULL";
        
        $params = [$program_id];
        
        if ($year_level) {
            $sql .= " AND cm.year_level = ?";
            $params[] = $year_level;
        } else {
            $sql .= " AND cm.year_level IN ('3rd Year', '4th Year')";
        }
        
        $sql .= " ORDER BY cm.year_level, cm.semester, c.course_code";
        
        $courses = $db->fetchAll($sql, $params);
        
        sendSuccessResponse('Available courses retrieved successfully', $courses);
    } catch (Exception $e) {
        sendErrorResponse('Failed to retrieve available courses: ' . $e->getMessage());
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

function createElective($db) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        sendErrorResponse('Invalid JSON input');
    }
    
    $required = ['elective_name', 'elective_code', 'program_id', 'course_ids'];
    $missing = validateRequired($required, $input);
    
    if (!empty($missing)) {
        sendErrorResponse('Missing required fields: ' . implode(', ', $missing));
    }
    
    // Sanitize inputs
    $elective_name = sanitizeInput($input['elective_name']);
    $elective_code = sanitizeInput($input['elective_code']);
    $program_id = intval($input['program_id']);
    $course_ids_string = sanitizeInput($input['course_ids']);
    $description = sanitizeInput($input['description'] ?? '');
    
    // Parse course IDs
    if (empty($course_ids_string)) {
        sendErrorResponse('At least one course must be selected');
    }
    
    $course_ids = array_map('intval', explode(',', $course_ids_string));
    
    try {
        // Check if program exists
        $program = $db->fetchOne("SELECT * FROM degree_programs WHERE id = ?", [$program_id]);
        if (!$program) {
            sendErrorResponse('Program not found', 404);
        }
        
        // Validate all course IDs exist and belong to the program
        foreach ($course_ids as $course_id) {
            $course = $db->fetchOne("SELECT * FROM courses WHERE id = ? AND program_id = ?", [$course_id, $program_id]);
            if (!$course) {
                sendErrorResponse("Course ID {$course_id} not found or does not belong to the selected program", 404);
            }
        }
        
        // Check if elective code already exists
        $existing = $db->fetchOne("SELECT id FROM elective_groups WHERE elective_code = ?", [$elective_code]);
        if ($existing) {
            sendErrorResponse('Elective code already exists');
        }
        
        // Start transaction
        $db->getConnection()->beginTransaction();
        
        try {
            // Create the elective group (without course_id since we'll use the junction table)
            $sql = "INSERT INTO elective_groups 
                    (group_name, elective_code, program_id, group_description, year_level, semester) 
                    VALUES (?, ?, ?, ?, '3rd Year', '1st Semester')";
            
            $db->executeQuery($sql, [
                $elective_name, $elective_code, $program_id, $description
            ]);
            
            $newId = $db->getLastInsertId();
            
            // Add all selected courses to the elective group
            foreach ($course_ids as $index => $course_id) {
                $is_default = ($index === 0) ? 1 : 0; // First course is default
                $courseSql = "INSERT INTO elective_group_courses (elective_group_id, course_id, is_default) VALUES (?, ?, ?)";
                $db->executeQuery($courseSql, [$newId, $course_id, $is_default]);
            }
            
            $db->getConnection()->commit();
            
            // Get the created elective with program info and course count
            $createdElective = $db->fetchOne(
                "SELECT eg.*, dp.program_code, dp.program_title,
                        COUNT(egc.course_id) as course_count
                 FROM elective_groups eg 
                 INNER JOIN degree_programs dp ON eg.program_id = dp.id 
                 LEFT JOIN elective_group_courses egc ON eg.id = egc.elective_group_id
                 WHERE eg.id = ?
                 GROUP BY eg.id", 
                [$newId]
            );
            
        } catch (Exception $e) {
            $db->getConnection()->rollBack();
            throw $e;
        }
        
        sendSuccessResponse('Elective created successfully', $createdElective);
    } catch (Exception $e) {
        sendErrorResponse('Failed to create elective: ' . $e->getMessage());
    }
}

function addCourseToGroup($db) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        sendErrorResponse('Invalid JSON input');
    }
    
    $required = ['elective_group_id', 'course_id'];
    $missing = validateRequired($required, $input);
    
    if (!empty($missing)) {
        sendErrorResponse('Missing required fields: ' . implode(', ', $missing));
    }
    
    $elective_group_id = intval($input['elective_group_id']);
    $course_id = intval($input['course_id']);
    $is_default = isset($input['is_default']) ? (bool)$input['is_default'] : false;
    
    try {
        // Check if group exists
        $group = $db->fetchOne("SELECT * FROM elective_groups WHERE id = ?", [$elective_group_id]);
        if (!$group) {
            sendErrorResponse('Elective group not found', 404);
        }
        
        // Check if course exists and belongs to the same program
        $course = $db->fetchOne("SELECT * FROM courses WHERE id = ? AND program_id = ?", [$course_id, $group['program_id']]);
        if (!$course) {
            sendErrorResponse('Course not found or does not belong to the same program', 404);
        }
        
        // Check if course is already in the group
        $existing = $db->fetchOne(
            "SELECT id FROM elective_group_courses WHERE elective_group_id = ? AND course_id = ?",
            [$elective_group_id, $course_id]
        );
        
        if ($existing) {
            sendErrorResponse('Course is already in this elective group');
        }
        
        $sql = "INSERT INTO elective_group_courses (elective_group_id, course_id, is_default) VALUES (?, ?, ?)";
        $db->executeQuery($sql, [$elective_group_id, $course_id, $is_default]);
        
        sendSuccessResponse('Course added to elective group successfully');
    } catch (Exception $e) {
        sendErrorResponse('Failed to add course to elective group: ' . $e->getMessage());
    }
}

function updateElective($db) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['id'])) {
        sendErrorResponse('Invalid input or missing elective ID');
    }
    
    $id = intval($input['id']);
    
    // Check if elective exists
    $existing = $db->fetchOne("SELECT * FROM elective_groups WHERE id = ?", [$id]);
    if (!$existing) {
        sendErrorResponse('Elective not found', 404);
    }
    
    // Build update query dynamically
    $updateFields = [];
    $params = [];
    
    $allowedFields = ['group_name', 'elective_code', 'program_id', 'course_id', 'group_description'];
    
    foreach ($allowedFields as $field) {
        if (isset($input[$field])) {
            if ($field === 'group_name') {
                $updateFields[] = "group_name = ?";
                $params[] = sanitizeInput($input['elective_name']);
            } elseif ($field === 'elective_code') {
                $updateFields[] = "elective_code = ?";
                $params[] = sanitizeInput($input['elective_code']);
            } elseif ($field === 'group_description') {
                $updateFields[] = "group_description = ?";
                $params[] = sanitizeInput($input['description']);
            } elseif (in_array($field, ['program_id', 'course_id'])) {
                $updateFields[] = "{$field} = ?";
                $params[] = intval($input[$field]);
            }
        }
    }
    
    if (empty($updateFields)) {
        sendErrorResponse('No valid fields to update');
    }
    
    try {
        $params[] = $id; // Add ID for WHERE clause
        
        $sql = "UPDATE elective_groups SET " . implode(', ', $updateFields) . " WHERE id = ?";
        $db->executeQuery($sql, $params);
        
        // Get updated elective with program and course info
        $updatedElective = $db->fetchOne(
            "SELECT eg.*, dp.program_code, dp.program_title, c.course_code, c.course_title
             FROM elective_groups eg 
             INNER JOIN degree_programs dp ON eg.program_id = dp.id 
             LEFT JOIN courses c ON eg.course_id = c.id
             WHERE eg.id = ?", 
            [$id]
        );
        
        sendSuccessResponse('Elective updated successfully', $updatedElective);
    } catch (Exception $e) {
        sendErrorResponse('Failed to update elective: ' . $e->getMessage());
    }
}

function deleteElective($db) {
    $id = $_GET['id'] ?? null;
    
    if (!$id) {
        sendErrorResponse('Elective ID is required');
    }
    
    try {
        // Check if elective exists
        $existing = $db->fetchOne("SELECT * FROM elective_groups WHERE id = ?", [$id]);
        if (!$existing) {
            sendErrorResponse('Elective not found', 404);
        }
        
        // Delete elective
        $sql = "DELETE FROM elective_groups WHERE id = ?";
        $db->executeQuery($sql, [$id]);
        
        sendSuccessResponse('Elective deleted successfully');
    } catch (Exception $e) {
        sendErrorResponse('Failed to delete elective: ' . $e->getMessage());
    }
}

function removeCourseFromGroup($db) {
    $group_course_id = $_GET['group_course_id'] ?? null;
    
    if (!$group_course_id) {
        sendErrorResponse('Group course ID is required');
    }
    
    try {
        // Check if group course exists
        $existing = $db->fetchOne("SELECT * FROM elective_group_courses WHERE id = ?", [$group_course_id]);
        if (!$existing) {
            sendErrorResponse('Group course not found', 404);
        }
        
        $sql = "DELETE FROM elective_group_courses WHERE id = ?";
        $db->executeQuery($sql, [$group_course_id]);
        
        sendSuccessResponse('Course removed from elective group successfully');
    } catch (Exception $e) {
        sendErrorResponse('Failed to remove course from elective group: ' . $e->getMessage());
    }
}
?>