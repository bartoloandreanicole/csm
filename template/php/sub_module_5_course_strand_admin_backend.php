<?php
/**
 * Backend for Course Strand Assignment (sub_module_5_course_strand_admin.php)
 * Handles final course and strand assignment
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
    error_log("Error in sub_module_5_course_strand_admin_backend.php: " . $e->getMessage());
    sendErrorResponse('Internal server error: ' . $e->getMessage(), 500);
}

function handleGetRequest($db, $action) {
    switch ($action) {
        case 'assignments':
            getAllAssignments($db);
            break;
        case 'assignment':
            getAssignment($db);
            break;
        case 'by_program':
            getAssignmentsByProgram($db);
            break;
        case 'programs':
            getActivePrograms($db);
            break;
        case 'courses':
            getCoursesByProgram($db);
            break;
        case 'curriculum_summary':
            getCurriculumSummary($db);
            break;
        case 'strand_overview':
            getStrandOverview($db);
            break;
        default:
            getAllAssignments($db);
    }
}

function handlePostRequest($db, $action) {
    switch ($action) {
        case 'create':
            createAssignment($db);
            break;
        case 'bulk_create':
            bulkCreateAssignments($db);
            break;
        case 'finalize':
            finalizeAssignments($db);
            break;
        default:
            sendErrorResponse('Invalid action for POST request');
    }
}

function handlePutRequest($db, $action) {
    switch ($action) {
        case 'update':
            updateAssignment($db);
            break;
        case 'bulk_update':
            bulkUpdateAssignments($db);
            break;
        default:
            sendErrorResponse('Invalid action for PUT request');
    }
}

function handleDeleteRequest($db, $action) {
    switch ($action) {
        case 'delete':
            deleteAssignment($db);
            break;
        case 'bulk_delete':
            bulkDeleteAssignments($db);
            break;
        default:
            sendErrorResponse('Invalid action for DELETE request');
    }
}

function getAllAssignments($db) {
    try {
        $sql = "SELECT csa.*, c.course_code, c.course_title, c.units, c.course_type,
                       dp.program_code, dp.program_title,
                       cm.semester as mapped_semester, cm.is_required
                FROM course_strand_assignments csa
                INNER JOIN courses c ON csa.course_id = c.id
                INNER JOIN degree_programs dp ON csa.program_id = dp.id
                LEFT JOIN course_mapping cm ON c.id = cm.course_id AND cm.program_id = csa.program_id
                ORDER BY dp.program_code, csa.year_level, csa.semester, c.course_code";
        
        $assignments = $db->fetchAll($sql);
        
        sendSuccessResponse('Course strand assignments retrieved successfully', $assignments);
    } catch (Exception $e) {
        sendErrorResponse('Failed to retrieve course strand assignments: ' . $e->getMessage());
    }
}

function getAssignment($db) {
    $id = $_GET['id'] ?? null;
    
    if (!$id) {
        sendErrorResponse('Assignment ID is required');
    }
    
    try {
        $sql = "SELECT csa.*, c.course_code, c.course_title, c.units, c.course_type, c.course_description,
                       dp.program_code, dp.program_title,
                       cm.semester as mapped_semester, cm.is_required
                FROM course_strand_assignments csa
                INNER JOIN courses c ON csa.course_id = c.id
                INNER JOIN degree_programs dp ON csa.program_id = dp.id
                LEFT JOIN course_mapping cm ON c.id = cm.course_id AND cm.program_id = csa.program_id
                WHERE csa.id = ?";
        
        $assignment = $db->fetchOne($sql, [$id]);
        
        if (!$assignment) {
            sendErrorResponse('Course strand assignment not found', 404);
        }
        
        sendSuccessResponse('Course strand assignment retrieved successfully', $assignment);
    } catch (Exception $e) {
        sendErrorResponse('Failed to retrieve course strand assignment: ' . $e->getMessage());
    }
}

function getAssignmentsByProgram($db) {
    $program_id = $_GET['program_id'] ?? null;
    
    if (!$program_id) {
        sendErrorResponse('Program ID is required');
    }
    
    try {
        $sql = "SELECT csa.*, c.course_code, c.course_title, c.units, c.course_type,
                       dp.program_code, dp.program_title,
                       cm.semester as mapped_semester, cm.is_required
                FROM course_strand_assignments csa
                INNER JOIN courses c ON csa.course_id = c.id
                INNER JOIN degree_programs dp ON csa.program_id = dp.id
                LEFT JOIN course_mapping cm ON c.id = cm.course_id AND cm.program_id = csa.program_id
                WHERE csa.program_id = ?
                ORDER BY csa.year_level, csa.semester, c.course_code";
        
        $assignments = $db->fetchAll($sql, [$program_id]);
        
        sendSuccessResponse('Course strand assignments retrieved successfully', $assignments);
    } catch (Exception $e) {
        sendErrorResponse('Failed to retrieve course strand assignments by program: ' . $e->getMessage());
    }
}

function getActivePrograms($db) {
    try {
        $sql = "SELECT dp.*, 
                       COUNT(DISTINCT c.id) as total_courses,
                       COUNT(DISTINCT csa.id) as assigned_courses,
                       COUNT(DISTINCT CASE WHEN csa.assignment_status = 'Assigned' THEN csa.id END) as finalized_assignments
                FROM degree_programs dp 
                LEFT JOIN courses c ON dp.id = c.program_id AND c.status = 'Active'
                LEFT JOIN course_strand_assignments csa ON dp.id = csa.program_id
                WHERE dp.status IN ('Active', 'Draft')
                GROUP BY dp.id
                ORDER BY dp.program_code";
        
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
        $sql = "SELECT c.*, cm.year_level, cm.semester, cm.is_required,
                       CASE WHEN csa.id IS NOT NULL THEN 'Assigned' ELSE 'Unassigned' END as assignment_status,
                       csa.strand_name, csa.assignment_status as strand_status
                FROM courses c
                INNER JOIN course_mapping cm ON c.id = cm.course_id
                LEFT JOIN course_strand_assignments csa ON c.id = csa.course_id AND csa.program_id = ?
                WHERE c.program_id = ? AND c.status = 'Active'
                ORDER BY cm.year_level, cm.semester, c.course_code";
        
        $courses = $db->fetchAll($sql, [$program_id, $program_id]);
        
        sendSuccessResponse('Courses retrieved successfully', $courses);
    } catch (Exception $e) {
        sendErrorResponse('Failed to retrieve courses by program: ' . $e->getMessage());
    }
}

function getCurriculumSummary($db) {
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
        
        // Get curriculum summary by year and semester
        $sql = "SELECT cm.year_level, cm.semester,
                       COUNT(c.id) as total_courses,
                       SUM(c.units) as total_units,
                       COUNT(csa.id) as assigned_courses,
                       COUNT(CASE WHEN csa.assignment_status = 'Assigned' THEN 1 END) as finalized_courses
                FROM course_mapping cm
                INNER JOIN courses c ON cm.course_id = c.id
                LEFT JOIN course_strand_assignments csa ON c.id = csa.course_id AND csa.program_id = cm.program_id
                WHERE cm.program_id = ?
                GROUP BY cm.year_level, cm.semester
                ORDER BY cm.year_level, cm.semester";
        
        $summary = $db->fetchAll($sql, [$program_id]);
        
        // Get strand distribution
        $strandSql = "SELECT csa.strand_name, 
                             COUNT(csa.id) as course_count,
                             SUM(c.units) as total_units
                      FROM course_strand_assignments csa
                      INNER JOIN courses c ON csa.course_id = c.id
                      WHERE csa.program_id = ? AND csa.strand_name IS NOT NULL
                      GROUP BY csa.strand_name
                      ORDER BY csa.strand_name";
        
        $strands = $db->fetchAll($strandSql, [$program_id]);
        
        $result = [
            'program' => $program,
            'curriculum_summary' => $summary,
            'strand_distribution' => $strands
        ];
        
        sendSuccessResponse('Curriculum summary retrieved successfully', $result);
    } catch (Exception $e) {
        sendErrorResponse('Failed to retrieve curriculum summary: ' . $e->getMessage());
    }
}

function getStrandOverview($db) {
    $program_id = $_GET['program_id'] ?? null;
    
    if (!$program_id) {
        sendErrorResponse('Program ID is required');
    }
    
    try {
        $sql = "SELECT DISTINCT csa.strand_name
                FROM course_strand_assignments csa
                WHERE csa.program_id = ? AND csa.strand_name IS NOT NULL
                ORDER BY csa.strand_name";
        
        $strands = $db->fetchAll($sql, [$program_id]);
        
        sendSuccessResponse('Strand overview retrieved successfully', $strands);
    } catch (Exception $e) {
        sendErrorResponse('Failed to retrieve strand overview: ' . $e->getMessage());
    }
}

function createAssignment($db) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        sendErrorResponse('Invalid JSON input');
    }
    
    $required = ['program_id', 'course_id', 'year_level', 'semester'];
    $missing = validateRequired($required, $input);
    
    if (!empty($missing)) {
        sendErrorResponse('Missing required fields: ' . implode(', ', $missing));
    }
    
    // Sanitize inputs
    $program_id = intval($input['program_id']);
    $course_id = intval($input['course_id']);
    $strand_name = sanitizeInput($input['strand_name'] ?? '');
    $year_level = sanitizeInput($input['year_level']);
    $semester = sanitizeInput($input['semester']);
    $assignment_status = sanitizeInput($input['assignment_status'] ?? 'Pending');
    $assigned_by = intval($input['assigned_by'] ?? 1); // Default admin user
    $notes = sanitizeInput($input['notes'] ?? '');
    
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
    
    // Validate assignment status
    $validStatuses = ['Assigned', 'Unassigned', 'Pending'];
    if (!in_array($assignment_status, $validStatuses)) {
        sendErrorResponse('Invalid assignment status. Must be: ' . implode(', ', $validStatuses));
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
        
        // Check if assignment already exists
        $existing = $db->fetchOne(
            "SELECT id FROM course_strand_assignments WHERE program_id = ? AND course_id = ? AND year_level = ? AND semester = ?",
            [$program_id, $course_id, $year_level, $semester]
        );
        
        if ($existing) {
            sendErrorResponse('Course strand assignment already exists for this combination');
        }
        
        $assigned_date = ($assignment_status === 'Assigned') ? date('Y-m-d H:i:s') : null;
        
        $sql = "INSERT INTO course_strand_assignments 
                (program_id, course_id, strand_name, year_level, semester, assignment_status, assigned_by, assigned_date, notes) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $db->executeQuery($sql, [
            $program_id, $course_id, $strand_name, $year_level, $semester, 
            $assignment_status, $assigned_by, $assigned_date, $notes
        ]);
        
        $newId = $db->getLastInsertId();
        
        // Get the created assignment with course and program info
        $createdAssignment = $db->fetchOne(
            "SELECT csa.*, c.course_code, c.course_title, c.units, c.course_type,
                    dp.program_code, dp.program_title
             FROM course_strand_assignments csa
             INNER JOIN courses c ON csa.course_id = c.id
             INNER JOIN degree_programs dp ON csa.program_id = dp.id
             WHERE csa.id = ?",
            [$newId]
        );
        
        sendSuccessResponse('Course strand assignment created successfully', $createdAssignment);
    } catch (Exception $e) {
        sendErrorResponse('Failed to create course strand assignment: ' . $e->getMessage());
    }
}

function updateAssignment($db) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['id'])) {
        sendErrorResponse('Invalid input or missing assignment ID');
    }
    
    $id = intval($input['id']);
    
    // Check if assignment exists
    $existing = $db->fetchOne("SELECT * FROM course_strand_assignments WHERE id = ?", [$id]);
    if (!$existing) {
        sendErrorResponse('Course strand assignment not found', 404);
    }
    
    // Build update query dynamically
    $updateFields = [];
    $params = [];
    
    $allowedFields = ['strand_name', 'year_level', 'semester', 'assignment_status', 'notes'];
    
    foreach ($allowedFields as $field) {
        if (isset($input[$field])) {
            $updateFields[] = "{$field} = ?";
            $params[] = sanitizeInput($input[$field]);
        }
    }
    
    // Handle assigned_date based on status change
    if (isset($input['assignment_status'])) {
        if ($input['assignment_status'] === 'Assigned' && $existing['assignment_status'] !== 'Assigned') {
            $updateFields[] = "assigned_date = ?";
            $params[] = date('Y-m-d H:i:s');
        } elseif ($input['assignment_status'] !== 'Assigned') {
            $updateFields[] = "assigned_date = ?";
            $params[] = null;
        }
    }
    
    if (empty($updateFields)) {
        sendErrorResponse('No valid fields to update');
    }
    
    try {
        $params[] = $id; // Add ID for WHERE clause
        
        $sql = "UPDATE course_strand_assignments SET " . implode(', ', $updateFields) . " WHERE id = ?";
        $db->executeQuery($sql, $params);
        
        // Get updated assignment with course and program info
        $updatedAssignment = $db->fetchOne(
            "SELECT csa.*, c.course_code, c.course_title, c.units, c.course_type,
                    dp.program_code, dp.program_title
             FROM course_strand_assignments csa
             INNER JOIN courses c ON csa.course_id = c.id
             INNER JOIN degree_programs dp ON csa.program_id = dp.id
             WHERE csa.id = ?",
            [$id]
        );
        
        sendSuccessResponse('Course strand assignment updated successfully', $updatedAssignment);
    } catch (Exception $e) {
        sendErrorResponse('Failed to update course strand assignment: ' . $e->getMessage());
    }
}

function finalizeAssignments($db) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['program_id'])) {
        sendErrorResponse('Invalid input or missing program ID');
    }
    
    $program_id = intval($input['program_id']);
    $assigned_by = intval($input['assigned_by'] ?? 1);
    
    try {
        $db->getConnection()->beginTransaction();
        
        // Update all pending assignments to assigned
        $sql = "UPDATE course_strand_assignments 
                SET assignment_status = 'Assigned', assigned_by = ?, assigned_date = NOW() 
                WHERE program_id = ? AND assignment_status = 'Pending'";
        
        $stmt = $db->executeQuery($sql, [$assigned_by, $program_id]);
        $updatedCount = $stmt->rowCount();
        
        $db->getConnection()->commit();
        
        sendSuccessResponse("Successfully finalized {$updatedCount} course strand assignments");
    } catch (Exception $e) {
        $db->getConnection()->rollBack();
        sendErrorResponse('Failed to finalize assignments: ' . $e->getMessage());
    }
}

function deleteAssignment($db) {
    $id = $_GET['id'] ?? null;
    
    if (!$id) {
        sendErrorResponse('Assignment ID is required');
    }
    
    try {
        // Check if assignment exists
        $existing = $db->fetchOne("SELECT * FROM course_strand_assignments WHERE id = ?", [$id]);
        if (!$existing) {
            sendErrorResponse('Course strand assignment not found', 404);
        }
        
        $sql = "DELETE FROM course_strand_assignments WHERE id = ?";
        $db->executeQuery($sql, [$id]);
        
        sendSuccessResponse('Course strand assignment deleted successfully');
    } catch (Exception $e) {
        sendErrorResponse('Failed to delete course strand assignment: ' . $e->getMessage());
    }
}

function bulkDeleteAssignments($db) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['ids']) || !is_array($input['ids'])) {
        sendErrorResponse('Invalid input. Expected array of assignment IDs.');
    }
    
    $ids = array_map('intval', $input['ids']);
    
    if (empty($ids)) {
        sendErrorResponse('No assignment IDs provided');
    }
    
    try {
        $placeholders = str_repeat('?,', count($ids) - 1) . '?';
        $sql = "DELETE FROM course_strand_assignments WHERE id IN ({$placeholders})";
        
        $stmt = $db->executeQuery($sql, $ids);
        $deletedCount = $stmt->rowCount();
        
        sendSuccessResponse("Successfully deleted {$deletedCount} course strand assignments");
    } catch (Exception $e) {
        sendErrorResponse('Failed to delete course strand assignments: ' . $e->getMessage());
    }
}
?>