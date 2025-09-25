<?php
/**
 * Module 3: Curriculum Builder Management Backend
 * CRAD Student Management System
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// Suppress PHP errors from being displayed
error_reporting(0);
ini_set('display_errors', 0);

try {
    require_once 'db.php';
    
    // Test database connection
    if ($conn === null || $conn->connect_error) {
        throw new Exception("Database connection failed");
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()]);
    exit;
}

// Get request method and action
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {
    switch ($method) {
        case 'GET':
            handleGetRequest($action, $conn);
            break;
        case 'POST':
            handlePostRequest($action, $conn);
            break;
        case 'PUT':
            handlePutRequest($action, $conn);
            break;
        case 'DELETE':
            handleDeleteRequest($action, $conn);
            break;
        default:
            throw new Exception("Method not allowed");
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

/**
 * Handle GET requests
 */
function handleGetRequest($action, $conn) {
    switch ($action) {
        case 'get_programs':
            getPrograms($conn);
            break;
        case 'get_courses':
            getCourses($conn);
            break;
        case 'get_strands_courses':
            getStrandsCourses($conn);
            break;
        case 'get_curriculum':
            getCurriculum($conn);
            break;
        case 'get_program_courses':
            $program_id = $_GET['program_id'] ?? null;
            getProgramCourses($conn, $program_id);
            break;
        case 'get_all_data':
            getAllData($conn);
            break;
        default:
            getAllData($conn);
    }
}

/**
 * Handle POST requests
 */
function handlePostRequest($action, $conn) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    switch ($action) {
        case 'create_program':
            createProgram($conn, $input);
            break;
        case 'create_course':
            createCourse($conn, $input);
            break;
        case 'create_strand_course':
            createStrandCourse($conn, $input);
            break;
        case 'create_curriculum_entry':
            createCurriculumEntry($conn, $input);
            break;
        case 'create_complete_program':
            createCompleteProgramWithStrand($conn, $input);
            break;
        default:
            throw new Exception("Invalid action for POST request");
    }
}

/**
 * Handle PUT requests
 */
function handlePutRequest($action, $conn) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    switch ($action) {
        case 'update_program':
            updateProgram($conn, $input);
            break;
        case 'update_course':
            updateCourse($conn, $input);
            break;
        case 'update_curriculum_entry':
            updateCurriculumEntry($conn, $input);
            break;
        default:
            throw new Exception("Invalid action for PUT request");
    }
}

/**
 * Handle DELETE requests
 */
function handleDeleteRequest($action, $conn) {
    switch ($action) {
        case 'delete_program':
            $id = $_GET['id'] ?? null;
            deleteProgram($conn, $id);
            break;
        case 'delete_course':
            $id = $_GET['id'] ?? null;
            deleteCourse($conn, $id);
            break;
        case 'delete_curriculum_entry':
            $id = $_GET['id'] ?? null;
            deleteCurriculumEntry($conn, $id);
            break;
        default:
            throw new Exception("Invalid action for DELETE request");
    }
}

/**
 * Get all programs
 */
function getPrograms($conn) {
    $query = "SELECT * FROM programs WHERE status = 'active' ORDER BY program_name";
    $result = $conn->query($query);
    
    $programs = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $programs[] = $row;
        }
    }
    
    echo json_encode(['success' => true, 'data' => $programs]);
}

/**
 * Get all subjects (using existing subjects table)
 */
function getCourses($conn) {
    $query = "SELECT s.*, p.program_name 
              FROM subjects s 
              LEFT JOIN programs p ON s.program_id = p.id 
              WHERE s.status = 'active' 
              ORDER BY s.subject_code";
    $result = $conn->query($query);
    
    $subjects = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $subjects[] = $row;
        }
    }
    
    echo json_encode(['success' => true, 'data' => $subjects]);
}

/**
 * Get curriculum data with program, subject, and strand/course details
 */
function getCurriculum($conn) {
    $query = "SELECT 
                c.id as curriculum_id,
                c.program_id,
                c.subject_id,
                c.strand_course_id,
                c.academic_year,
                c.semester,
                c.year_level,
                c.created_at,
                p.program_name,
                s.subject_code as course_code,
                s.subject_name as course_title,
                s.credits as credit_units,
                s.description as course_description,
                sc.code as strand_course_code,
                sc.name as strand_course_name,
                sc.type as strand_course_type,
                sc.department as strand_course_department
              FROM curriculum c
              LEFT JOIN programs p ON c.program_id = p.id
              LEFT JOIN subjects s ON c.subject_id = s.id
              LEFT JOIN strands_courses sc ON c.strand_course_id = sc.id
              WHERE c.status = 'active'
              ORDER BY sc.name, p.program_name, c.year_level, c.semester, s.subject_code";
    
    $result = $conn->query($query);
    
    $curriculum = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $curriculum[] = $row;
        }
    }
    
    echo json_encode(['success' => true, 'data' => $curriculum]);
}

/**
 * Get subjects for a specific program
 */
function getProgramCourses($conn, $program_id) {
    if (!$program_id) {
        throw new Exception("Program ID is required");
    }
    
    $query = "SELECT 
                c.id as curriculum_id,
                c.academic_year,
                c.semester,
                c.year_level,
                s.id as subject_id,
                s.subject_code as course_code,
                s.subject_name as course_title,
                3 as credit_units,
                s.description as course_description
              FROM curriculum c
              LEFT JOIN subjects s ON c.subject_id = s.id
              WHERE c.program_id = ? AND c.status = 'active'
              ORDER BY c.year_level, c.semester, s.subject_code";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $program_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $subjects = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $subjects[] = $row;
        }
    }
    
    echo json_encode(['success' => true, 'data' => $subjects]);
}

/**
 * Get all data (programs, subjects, curriculum)
 */
function getAllData($conn) {
    // Get programs
    $programs_query = "SELECT * FROM programs WHERE status = 'active' ORDER BY program_name";
    $programs_result = $conn->query($programs_query);
    $programs = [];
    if ($programs_result && $programs_result->num_rows > 0) {
        while ($row = $programs_result->fetch_assoc()) {
            $programs[] = $row;
        }
    }
    
    // Get subjects
    $subjects_query = "SELECT s.*, p.program_name 
                       FROM subjects s 
                       LEFT JOIN programs p ON s.program_id = p.id 
                       WHERE s.status = 'active' 
                       ORDER BY s.subject_code";
    $subjects_result = $conn->query($subjects_query);
    $subjects = [];
    if ($subjects_result && $subjects_result->num_rows > 0) {
        while ($row = $subjects_result->fetch_assoc()) {
            $subjects[] = $row;
        }
    }
        // Get strands and courses
        $strands_courses_query = "SELECT * FROM strands_courses WHERE status = 'active' ORDER BY type, name";
        $strands_courses_result = $conn->query($strands_courses_query);
        $strands_courses = [];
        if ($strands_courses_result && $strands_courses_result->num_rows > 0) {
            while ($row = $strands_courses_result->fetch_assoc()) {
                $strands_courses[] = $row;
            }
        }

        // Get curriculum data with strand/course information
        $curriculum_query = "SELECT 
                          c.id as curriculum_id,
                          c.program_id,
                          c.subject_id,
                          c.strand_course_id,
                          c.academic_year,
                          c.semester,
                          c.year_level,
                          c.created_at,
                          p.program_name,
                          s.subject_code as course_code,
                          s.subject_name as course_title,
                          s.credits as credit_units,
                          s.description as course_description,
                          sc.code as strand_course_code,
                          sc.name as strand_course_name,
                          sc.type as strand_course_type
                        FROM curriculum c
                        LEFT JOIN programs p ON c.program_id = p.id
                        LEFT JOIN subjects s ON c.subject_id = s.id
                        LEFT JOIN strands_courses sc ON c.strand_course_id = sc.id
                        WHERE c.status = 'active'
                        ORDER BY sc.name, p.program_name, c.year_level, c.semester, s.subject_code";
        
        $curriculum_result = $conn->query($curriculum_query);
        $curriculum = [];
        if ($curriculum_result && $curriculum_result->num_rows > 0) {
            while ($row = $curriculum_result->fetch_assoc()) {
                $curriculum[] = $row;
            }
        } 
    echo json_encode([
        'success' => true,
        'data' => [
            'programs' => $programs,
            'courses' => $subjects,
            'strands_courses' => $strands_courses,
            'curriculum' => $curriculum
        ]
    ]);
}

/**
 * Create a new program
 */
function createProgram($conn, $data) {
    $program_name = $data['program_name'] ?? '';
    
    if (empty($program_name)) {
        throw new Exception("Program name is required");
    }
    
    $query = "INSERT INTO programs (program_name, status, created_at) 
              VALUES (?, 'active', NOW())";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $program_name);
    
    if ($stmt->execute()) {
        $program_id = $conn->insert_id;
        echo json_encode(['success' => true, 'message' => 'Program created successfully', 'program_id' => $program_id]);
    } else {
        throw new Exception("Failed to create program");
    }
}

/**
 * Create a new course
 */
function createCourse($conn, $data) {
    $course_code = $data['course_code'] ?? '';
    $course_title = $data['course_title'] ?? '';
    $credit_units = $data['credit_units'] ?? 0;
    $course_description = $data['course_description'] ?? '';
    $learning_objectives = $data['learning_objectives'] ?? '';
    $learning_outcomes = $data['learning_outcomes'] ?? '';
    
    if (empty($course_code) || empty($course_title)) {
        throw new Exception("Course code and title are required");
    }
    
    $query = "INSERT INTO courses (course_code, course_title, credit_units, course_description, learning_objectives, learning_outcomes, status, created_at) 
              VALUES (?, ?, ?, ?, ?, ?, 'active', NOW())";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssisss", $course_code, $course_title, $credit_units, $course_description, $learning_objectives, $learning_outcomes);
    
    if ($stmt->execute()) {
        $course_id = $conn->insert_id;
        echo json_encode(['success' => true, 'message' => 'Course created successfully', 'course_id' => $course_id]);
    } else {
        throw new Exception("Failed to create course");
    }
}

/**
 * Create a curriculum entry (link program to subject)
 */
function createCurriculumEntry($conn, $data) {
    $program_id = $data['program_id'] ?? 0;
    $subject_id = $data['subject_id'] ?? 0;
    $academic_year = $data['academic_year'] ?? '';
    $semester = $data['semester'] ?? 1;
    $year_level = $data['year_level'] ?? 1;
    
    if (empty($program_id) || empty($subject_id)) {
        throw new Exception("Program ID and Subject ID are required");
    }
    
    // Check if this combination already exists
    $check_query = "SELECT id FROM curriculum WHERE program_id = ? AND subject_id = ? AND status = 'active'";
    $check_stmt = $conn->prepare($check_query);
    $check_stmt->bind_param("ii", $program_id, $subject_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        throw new Exception("This subject is already assigned to this program");
    }
    
    $query = "INSERT INTO curriculum (program_id, subject_id, academic_year, semester, year_level, status, created_at) 
              VALUES (?, ?, ?, ?, ?, 'active', NOW())";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("iisii", $program_id, $subject_id, $academic_year, $semester, $year_level);
    
    if ($stmt->execute()) {
        $curriculum_id = $conn->insert_id;
        echo json_encode(['success' => true, 'message' => 'Curriculum entry created successfully', 'curriculum_id' => $curriculum_id]);
    } else {
        throw new Exception("Failed to create curriculum entry");
    }
}

/**
 * Create complete program with course (from modal form)
 */
function createCompleteProgram($conn, $data) {
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Create or get program
        $program_name = $data['program_name'] ?? '';
        $academic_year = $data['academic_year'] ?? '';
        
        if (empty($program_name)) {
            throw new Exception("Program name is required");
        }
        
        // Check if program already exists
        $program_check = "SELECT id FROM programs WHERE program_name = ? AND status = 'active'";
        $program_stmt = $conn->prepare($program_check);
        $program_stmt->bind_param("s", $program_name);
        $program_stmt->execute();
        $program_result = $program_stmt->get_result();
        
        if ($program_result->num_rows > 0) {
            $program_row = $program_result->fetch_assoc();
            $program_id = $program_row['id'];
        } else {
            // Create new program
            $program_query = "INSERT INTO programs (program_name, status, created_at) 
                             VALUES (?, 'active', NOW())";
            $program_stmt = $conn->prepare($program_query);
            $program_stmt->bind_param("s", $program_name);
            
            if (!$program_stmt->execute()) {
                throw new Exception("Failed to create program");
            }
            $program_id = $conn->insert_id;
        }
        
        // Create subject
        $subject_code = $data['course_code'] ?? '';
        $subject_name = $data['course_title'] ?? '';
        $units = $data['credit_units'] ?? 0;
        $description = $data['course_description'] ?? '';
        
        if (empty($subject_code) || empty($subject_name)) {
            throw new Exception("Subject code and name are required");
        }
        
        $subject_query = "INSERT INTO subjects (subject_code, subject_name, description, program_id, status, created_at) 
                         VALUES (?, ?, ?, ?, 'active', NOW())";
        
        $subject_stmt = $conn->prepare($subject_query);
        $subject_stmt->bind_param("sssi", $subject_code, $subject_name, $description, $program_id);
        
        if (!$subject_stmt->execute()) {
            throw new Exception("Failed to create subject");
        }
        $subject_id = $conn->insert_id;
        
        // Create curriculum entry
        $curriculum_query = "INSERT INTO curriculum (program_id, subject_id, academic_year, semester, year_level, status, created_at) 
                            VALUES (?, ?, ?, 1, 1, 'active', NOW())";
        
        $curriculum_stmt = $conn->prepare($curriculum_query);
        $curriculum_stmt->bind_param("iis", $program_id, $subject_id, $academic_year);
        
        if (!$curriculum_stmt->execute()) {
            throw new Exception("Failed to create curriculum entry");
        }
        
        // Commit transaction
        $conn->commit();
        
        echo json_encode([
            'success' => true, 
            'message' => 'Program and subject created successfully',
            'data' => [
                'program_id' => $program_id,
                'subject_id' => $subject_id,
                'curriculum_id' => $conn->insert_id
            ]
        ]);
        
    } catch (Exception $e) {
        $conn->rollback();
        throw $e;
    }
}

/**
 * Update program
 */
function updateProgram($conn, $data) {
    $id = $data['id'] ?? 0;
    $program_name = $data['program_name'] ?? '';
    
    if (empty($id) || empty($program_name)) {
        throw new Exception("Program ID and name are required");
    }
    
    $query = "UPDATE programs SET program_name = ?, updated_at = NOW() WHERE id = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("si", $program_name, $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Program updated successfully']);
    } else {
        throw new Exception("Failed to update program");
    }
}

/**
 * Update course
 */
function updateCourse($conn, $data) {
    $id = $data['id'] ?? 0;
    $course_code = $data['course_code'] ?? '';
    $course_title = $data['course_title'] ?? '';
    $credit_units = $data['credit_units'] ?? 0;
    $course_description = $data['course_description'] ?? '';
    $learning_objectives = $data['learning_objectives'] ?? '';
    $learning_outcomes = $data['learning_outcomes'] ?? '';
    
    if (empty($id) || empty($course_code) || empty($course_title)) {
        throw new Exception("Course ID, code, and title are required");
    }
    
    $query = "UPDATE courses SET course_code = ?, course_title = ?, credit_units = ?, course_description = ?, learning_objectives = ?, learning_outcomes = ?, updated_at = NOW() WHERE id = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssisssi", $course_code, $course_title, $credit_units, $course_description, $learning_objectives, $learning_outcomes, $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Course updated successfully']);
    } else {
        throw new Exception("Failed to update course");
    }
}

/**
 * Update curriculum entry
 */
function updateCurriculumEntry($conn, $data) {
    $id = $data['id'] ?? 0;
    $academic_year = $data['academic_year'] ?? '';
    $semester = $data['semester'] ?? 1;
    $year_level = $data['year_level'] ?? 1;
    
    if (empty($id)) {
        throw new Exception("Curriculum ID is required");
    }
    
    $query = "UPDATE curriculum SET academic_year = ?, semester = ?, year_level = ?, updated_at = NOW() WHERE id = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("siii", $academic_year, $semester, $year_level, $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Curriculum entry updated successfully']);
    } else {
        throw new Exception("Failed to update curriculum entry");
    }
}

/**
 * Delete program (soft delete)
 */
function deleteProgram($conn, $id) {
    if (empty($id)) {
        throw new Exception("Program ID is required");
    }
    
    $query = "UPDATE programs SET status = 'deleted', updated_at = NOW() WHERE id = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Program deleted successfully']);
    } else {
        throw new Exception("Failed to delete program");
    }
}

/**
 * Delete course (soft delete)
 */
function deleteCourse($conn, $id) {
    if (empty($id)) {
        throw new Exception("Course ID is required");
    }
    
    $query = "UPDATE courses SET status = 'deleted', updated_at = NOW() WHERE id = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Course deleted successfully']);
    } else {
        throw new Exception("Failed to delete course");
    }
}

/**
 * Delete curriculum entry (soft delete)
 */
function deleteCurriculumEntry($conn, $id) {
    if (empty($id)) {
        throw new Exception("Curriculum ID is required");
    }
    
    $query = "UPDATE curriculum SET status = 'deleted', updated_at = NOW() WHERE id = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Curriculum entry deleted successfully']);
    } else {
        throw new Exception("Failed to delete curriculum entry");
    }
}

/**
 * Get all strands and courses
 */
function getStrandsCourses($conn) {
    $query = "SELECT * FROM strands_courses WHERE status = 'active' ORDER BY type, name";
    $result = $conn->query($query);
    
    $strands_courses = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $strands_courses[] = $row;
        }
    }
    
    echo json_encode(['success' => true, 'data' => $strands_courses]);
}

/**
 * Create a new strand or course
 */
function createStrandCourse($conn, $data) {
    $code = $data['code'] ?? '';
    $name = $data['name'] ?? '';
    $type = $data['type'] ?? 'course';
    $department = $data['department'] ?? '';
    $description = $data['description'] ?? '';
    $duration_years = $data['duration_years'] ?? 4.0;
    $total_units = $data['total_units'] ?? 120;
    
    if (empty($code) || empty($name)) {
        throw new Exception("Code and name are required");
    }
    
    $query = "INSERT INTO strands_courses (code, name, type, department, description, duration_years, total_units, status, created_at) 
              VALUES (?, ?, ?, ?, ?, ?, ?, 'active', NOW())";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssssdi", $code, $name, $type, $department, $description, $duration_years, $total_units);
    
    if ($stmt->execute()) {
        $strand_course_id = $conn->insert_id;
        echo json_encode(['success' => true, 'message' => 'Strand/Course created successfully', 'id' => $strand_course_id]);
    } else {
        throw new Exception("Failed to create strand/course");
    }
}

/**
 * Update createCompleteProgram to work with strands_courses table
 */
function createCompleteProgramWithStrand($conn, $data) {
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // First, check if strand/course exists, if not create it
        $strand_course = $data['strand_course'] ?? '';
        $strand_course_id = null;
        
        if (!empty($strand_course)) {
            // Check if it exists
            $check_query = "SELECT id FROM strands_courses WHERE code = ? OR name = ?";
            $check_stmt = $conn->prepare($check_query);
            $check_stmt->bind_param("ss", $strand_course, $strand_course);
            $check_stmt->execute();
            $result = $check_stmt->get_result();
            
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $strand_course_id = $row['id'];
            } else {
                // Create new strand/course
                $insert_query = "INSERT INTO strands_courses (code, name, type, status, created_at) VALUES (?, ?, 'course', 'active', NOW())";
                $insert_stmt = $conn->prepare($insert_query);
                $insert_stmt->bind_param("ss", $strand_course, $strand_course);
                $insert_stmt->execute();
                $strand_course_id = $conn->insert_id;
            }
        }
        
        // Create program entry (if needed)
        $program_name = $data['program_name'] ?? '';
        $program_id = null;
        
        if (!empty($program_name)) {
            $program_query = "INSERT INTO programs (program_code, program_name, description, status, created_at) VALUES (?, ?, ?, 'active', NOW())";
            $program_stmt = $conn->prepare($program_query);
            $program_code = strtoupper(substr($program_name, 0, 10));
            $description = "Program for " . $program_name;
            $program_stmt->bind_param("sss", $program_code, $program_name, $description);
            $program_stmt->execute();
            $program_id = $conn->insert_id;
        }
        
        // Create subject
        $subject_code = $data['course_code'] ?? '';
        $subject_name = $data['course_title'] ?? '';
        $units = $data['credit_units'] ?? 3;
        $description = $data['course_description'] ?? '';
        
        if (empty($subject_code) || empty($subject_name)) {
            throw new Exception("Subject code and name are required");
        }
        
        $subject_query = "INSERT INTO subjects (subject_code, subject_name, subject_title, program_id, credits, description, status, created_at) VALUES (?, ?, ?, ?, ?, ?, 'active', NOW())";
        $subject_stmt = $conn->prepare($subject_query);
        $subject_stmt->bind_param("sssiss", $subject_code, $subject_name, $subject_name, $program_id, $units, $description);
        $subject_stmt->execute();
        $subject_id = $conn->insert_id;
        
        // Create curriculum entry with strand_course_id
        $academic_year = $data['academic_year'] ?? '2024-2025';
        $semester = 1;
        $year_level = 1;
        
        $curriculum_query = "INSERT INTO curriculum (program_id, subject_id, strand_course_id, academic_year, semester, year_level, is_required, status, created_at) VALUES (?, ?, ?, ?, ?, ?, 1, 'active', NOW())";
        $curriculum_stmt = $conn->prepare($curriculum_query);
        $curriculum_stmt->bind_param("iiisii", $program_id, $subject_id, $strand_course_id, $academic_year, $semester, $year_level);
        $curriculum_stmt->execute();
        
        $conn->commit();
        echo json_encode(['success' => true, 'message' => 'Complete program created successfully']);
        
    } catch (Exception $e) {
        $conn->rollback();
        throw new Exception("Failed to create complete program: " . $e->getMessage());
    }
}

$conn->close();
?>
