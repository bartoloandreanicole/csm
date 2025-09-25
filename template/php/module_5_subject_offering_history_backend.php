<?php
/**
 * Subject Offering History Backend
 * CRAD Student Management System - Module 5
 * Handles CRUD operations for subject offerings
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Database connection
require_once 'config/database.php';

try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    if (!$pdo) {
        throw new Exception("Database connection failed");
    }
    
    // Get the action from request
    $action = $_GET['action'] ?? $_POST['action'] ?? '';
    $method = $_SERVER['REQUEST_METHOD'];
    
    // Route requests based on action and method
    switch ($method) {
        case 'GET':
            handleGetRequest($action, $pdo);
            break;
        case 'POST':
            handlePostRequest($action, $pdo);
            break;
        case 'PUT':
            handlePutRequest($action, $pdo);
            break;
        case 'DELETE':
            handleDeleteRequest($action, $pdo);
            break;
        default:
            throw new Exception("Method not allowed");
    }
    
} catch (Exception $e) {
    jsonResponse([
        'success' => false,
        'message' => $e->getMessage()
    ], 500);
}

/**
 * Handle GET requests
 */
function handleGetRequest($action, $pdo) {
    switch ($action) {
        case 'get_all_data':
            getAllInitialData($pdo);
            break;
        case 'get_offerings':
            getOfferings($pdo);
            break;
        case 'get_subjects':
            getSubjects($pdo);
            break;
        case 'get_instructors':
            getInstructors($pdo);
            break;
        case 'get_rooms':
            getRooms($pdo);
            break;
        case 'get_time_slots':
            getTimeSlots($pdo);
            break;
        case 'get_programs':
            getPrograms($pdo);
            break;
        case 'get_strands_courses':
            getStrandsCourses($pdo);
            break;
        case 'get_departments':
            getDepartments($pdo);
            break;
        case 'get_program_curriculum':
            getProgramCurriculum($pdo);
            break;
        case 'get_offering':
            getOfferingById($pdo);
            break;
        default:
            throw new Exception("Invalid GET action");
    }
}

/**
 * Handle POST requests
 */
function handlePostRequest($action, $pdo) {
    switch ($action) {
        case 'add_offering':
            addOffering($pdo);
            break;
        case 'add_subject':
            addSubject($pdo);
            break;
        case 'add_instructor':
            addInstructor($pdo);
            break;
        case 'add_room':
            addRoom($pdo);
            break;
        case 'add_time_slot':
            addTimeSlot($pdo);
            break;
        case 'add_program':
            addProgram($pdo);
            break;
        default:
            throw new Exception("Invalid POST action");
    }
}

/**
 * Handle PUT requests
 */
function handlePutRequest($action, $pdo) {
    switch ($action) {
        case 'update_offering':
            updateOffering($pdo);
            break;
        default:
            throw new Exception("Invalid PUT action");
    }
}

/**
 * Handle DELETE requests
 */
function handleDeleteRequest($action, $pdo) {
    switch ($action) {
        case 'delete_offering':
            deleteOffering($pdo);
            break;
        default:
            throw new Exception("Invalid DELETE action");
    }
}

/**
 * Get all initial data needed for the frontend
 */
function getAllInitialData($pdo) {
    try {
        $data = [
            'programs' => [],
            'subjects' => [],
            'instructors' => [],
            'rooms' => [],
            'time_slots' => [],
            'academic_years' => ['2024-2025', '2023-2024', '2022-2023'],
            'semesters' => ['1st Semester', '2nd Semester', 'Summer']
        ];
        
        // Get programs from your existing table structure
        $stmt = $pdo->query("
            SELECT 
                id, 
                program_code, 
                program_name,
                description,
                status,
                created_at,
                updated_at
            FROM programs 
            WHERE status = 'active' 
            ORDER BY program_name
        ");
        $data['programs'] = $stmt->fetchAll();
        
        // Get strands and courses from new table (exclude programs)
        try {
            $stmt = $pdo->query("
                SELECT 
                    id,
                    code,
                    name,
                    type,
                    department,
                    description,
                    duration_years,
                    total_units
                FROM strands_courses 
                WHERE status = 'active' 
                AND code IS NOT NULL 
                AND name IS NOT NULL 
                AND code != '' 
                AND name != ''
                AND code != 'undefined'
                AND name != 'undefined'
                ORDER BY 
                    CASE type 
                        WHEN 'course' THEN 1 
                        WHEN 'strand' THEN 2 
                        WHEN 'program' THEN 3 
                    END, 
                    name
            ");
            $data['strands_courses'] = $stmt->fetchAll();
        } catch (Exception $e) {
            $data['strands_courses'] = [];
        }
        
        // Get subjects (using existing CRAD structure)
        $stmt = $pdo->query("SELECT id, subject_code, subject_name as subject_title, 3 as units FROM subjects WHERE status = 'active' ORDER BY subject_code");
        $data['subjects'] = $stmt->fetchAll();
        
        // Get curriculum data to help with subject auto-population
        try {
            $stmt = $pdo->query("
                SELECT 
                    c.id as curriculum_id,
                    c.strand_course_id,
                    c.subject_id,
                    s.subject_code as course_code,
                    s.subject_name as course_title,
                    s.credits as credit_units,
                    sc.code as strand_course_code,
                    sc.name as strand_course_name
                FROM curriculum c
                LEFT JOIN subjects s ON c.subject_id = s.id
                LEFT JOIN strands_courses sc ON c.strand_course_id = sc.id
                WHERE c.status = 'active' 
                AND s.status = 'active'
                AND (sc.status = 'active' OR sc.status IS NULL)
                ORDER BY sc.name, s.subject_code
            ");
            $data['curriculum'] = $stmt->fetchAll();
        } catch (Exception $e) {
            $data['curriculum'] = [];
        }
        
        // Get instructors
        $stmt = $pdo->query("SELECT id, instructor_name FROM instructors WHERE status = 'active' ORDER BY instructor_name");
        $data['instructors'] = $stmt->fetchAll();
        
        // Get rooms
        $stmt = $pdo->query("SELECT id, room_code, room_name FROM rooms WHERE status = 'active' ORDER BY room_code");
        $data['rooms'] = $stmt->fetchAll();
        
        // Get time slots
        $stmt = $pdo->query("SELECT id, time_code, time_description FROM time_slots WHERE status = 'active' ORDER BY time_code");
        $data['time_slots'] = $stmt->fetchAll();
        
        jsonResponse([
            'success' => true,
            'data' => $data
        ]);
        
    } catch (Exception $e) {
        throw new Exception("Failed to fetch initial data: " . $e->getMessage());
    }
}

/**
 * Get subject offerings with filters
 */
function getOfferings($pdo) {
    try {
        $academic_year = $_GET['academic_year'] ?? '';
        $semester = $_GET['semester'] ?? '';
        $program_id = $_GET['program_id'] ?? '';
        
        $query = "
            SELECT 
                so.id,
                so.academic_year,
                so.semester,
                so.section,
                so.max_students,
                so.enrolled_students,
                so.status,
                p.program_name,
                s.subject_code,
                s.subject_name as subject_title,
                3 as units,
                i.instructor_name,
                r.room_code,
                r.room_name,
                ts.time_code,
                ts.time_description
            FROM subject_offerings so
            LEFT JOIN programs p ON so.program_id = p.id
            LEFT JOIN subjects s ON so.subject_id = s.id
            LEFT JOIN instructors i ON so.instructor_id = i.id
            LEFT JOIN rooms r ON so.room_id = r.id
            LEFT JOIN time_slots ts ON so.time_slot_id = ts.id
            WHERE so.status = 'active'
        ";
        
        $params = [];
        
        if (!empty($academic_year)) {
            $query .= " AND so.academic_year = ?";
            $params[] = $academic_year;
        }
        
        if (!empty($semester)) {
            $query .= " AND so.semester = ?";
            $params[] = $semester;
        }
        
        if (!empty($program_id)) {
            $query .= " AND so.program_id = ?";
            $params[] = $program_id;
        }
        
        $query .= " ORDER BY so.academic_year DESC, so.semester, s.subject_code";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $offerings = $stmt->fetchAll();
        
        jsonResponse([
            'success' => true,
            'data' => $offerings
        ]);
        
    } catch (Exception $e) {
        throw new Exception("Failed to fetch offerings: " . $e->getMessage());
    }
}

/**
 * Get single offering by ID
 */
function getOfferingById($pdo) {
    try {
        $id = $_GET['id'] ?? '';
        
        if (empty($id)) {
            throw new Exception("Offering ID is required");
        }
        
        $query = "
            SELECT 
                so.*,
                p.program_name,
                s.subject_code,
                s.subject_name as subject_title,
                3 as units,
                i.instructor_name,
                r.room_code,
                r.room_name,
                ts.time_code,
                ts.time_description
            FROM subject_offerings so
            LEFT JOIN programs p ON so.program_id = p.id
            LEFT JOIN subjects s ON so.subject_id = s.id
            LEFT JOIN instructors i ON so.instructor_id = i.id
            LEFT JOIN rooms r ON so.room_id = r.id
            LEFT JOIN time_slots ts ON so.time_slot_id = ts.id
            WHERE so.id = ?
        ";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute([$id]);
        $offering = $stmt->fetch();
        
        if (!$offering) {
            throw new Exception("Offering not found");
        }
        
        jsonResponse([
            'success' => true,
            'data' => $offering
        ]);
        
    } catch (Exception $e) {
        throw new Exception("Failed to fetch offering: " . $e->getMessage());
    }
}

/**
 * Add new subject offering
 */
function addOffering($pdo) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        $required_fields = ['academic_year', 'semester', 'section'];
        foreach ($required_fields as $field) {
            if (empty($input[$field])) {
                throw new Exception("Field '$field' is required");
            }
        }
        
        // Handle subject_id - create subject if it doesn't exist
        $subject_id = $input['subject_id'] ?? null;
        
        if (!$subject_id && !empty($input['subject_code']) && !empty($input['subject_title'])) {
            // Try to find existing subject by code
            $find_subject = $pdo->prepare("SELECT id FROM subjects WHERE subject_code = ?");
            $find_subject->execute([$input['subject_code']]);
            $existing_subject = $find_subject->fetch();
            
            if ($existing_subject) {
                $subject_id = $existing_subject['id'];
            } else {
                // Create new subject
                $create_subject = $pdo->prepare("INSERT INTO subjects (subject_code, subject_name, description, status, created_at) VALUES (?, ?, ?, 'active', NOW())");
                $create_subject->execute([
                    $input['subject_code'],
                    $input['subject_title'],
                    'Auto-created from offering form'
                ]);
                $subject_id = $pdo->lastInsertId();
            }
        }
        
        if (!$subject_id) {
            throw new Exception("Subject ID is required or subject code/title must be provided");
        }
        
        // Check for duplicate offering
        $check_query = "
            SELECT id FROM subject_offerings 
            WHERE academic_year = ? AND semester = ? AND subject_id = ? AND section = ?
        ";
        $stmt = $pdo->prepare($check_query);
        $stmt->execute([
            $input['academic_year'],
            $input['semester'],
            $subject_id,
            $input['section']
        ]);
        
        if ($stmt->fetch()) {
            throw new Exception("This offering already exists for the selected academic year and semester");
        }
        
        // Handle strand_course_id from frontend (sent as program_id)
        $strand_course_id = $input['program_id'] ?? null;
        $actual_program_id = null;
        
        // If strand_course_id is provided, try to find or create a corresponding program
        if ($strand_course_id) {
            // Check if this is a strand/course ID
            $strand_check = $pdo->prepare("SELECT code, name FROM strands_courses WHERE id = ?");
            $strand_check->execute([$strand_course_id]);
            $strand_data = $strand_check->fetch();
            
            if ($strand_data) {
                // Try to find existing program with same code
                $prog_check = $pdo->prepare("SELECT id FROM programs WHERE program_code = ?");
                $prog_check->execute([$strand_data['code']]);
                $existing_program = $prog_check->fetch();
                
                if ($existing_program) {
                    $actual_program_id = $existing_program['id'];
                } else {
                    // Create a program entry for this strand/course
                    $create_prog = $pdo->prepare("
                        INSERT INTO programs (program_code, program_name, description, status, created_at) 
                        VALUES (?, ?, ?, 'active', NOW())
                    ");
                    $create_prog->execute([
                        $strand_data['code'],
                        $strand_data['name'],
                        'Auto-created from strand/course: ' . $strand_data['name']
                    ]);
                    $actual_program_id = $pdo->lastInsertId();
                }
            }
        }

        $query = "
            INSERT INTO subject_offerings (
                academic_year, semester, program_id, subject_id, section,
                instructor_id, room_id, time_slot_id, max_students
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ";
        
        $stmt = $pdo->prepare($query);
        $result = $stmt->execute([
            $input['academic_year'],
            $input['semester'],
            $actual_program_id,
            $subject_id,
            $input['section'],
            $input['instructor_id'] ?? null,
            $input['room_id'] ?? null,
            $input['time_slot_id'] ?? null,
            $input['max_students'] ?? 40
        ]);
        
        if ($result) {
            $offering_id = $pdo->lastInsertId();
            jsonResponse([
                'success' => true,
                'message' => 'Subject offering added successfully',
                'offering_id' => $offering_id
            ]);
        } else {
            throw new Exception("Failed to add offering");
        }
        
    } catch (Exception $e) {
        throw new Exception("Failed to add offering: " . $e->getMessage());
    }
}

/**
 * Update subject offering
 */
function updateOffering($pdo) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (empty($input['id'])) {
            throw new Exception("Offering ID is required");
        }
        
        $query = "
            UPDATE subject_offerings SET
                academic_year = ?,
                semester = ?,
                program_id = ?,
                subject_id = ?,
                section = ?,
                instructor_id = ?,
                room_id = ?,
                time_slot_id = ?,
                max_students = ?,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = ?
        ";
        
        $stmt = $pdo->prepare($query);
        $result = $stmt->execute([
            $input['academic_year'],
            $input['semester'],
            $input['program_id'] ?? null,
            $input['subject_id'],
            $input['section'],
            $input['instructor_id'] ?? null,
            $input['room_id'] ?? null,
            $input['time_slot_id'] ?? null,
            $input['max_students'] ?? 40,
            $input['id']
        ]);
        
        if ($result) {
            jsonResponse([
                'success' => true,
                'message' => 'Subject offering updated successfully'
            ]);
        } else {
            throw new Exception("Failed to update offering");
        }
        
    } catch (Exception $e) {
        throw new Exception("Failed to update offering: " . $e->getMessage());
    }
}

/**
 * Delete subject offering
 */
function deleteOffering($pdo) {
    try {
        $id = $_GET['id'] ?? '';
        
        if (empty($id)) {
            throw new Exception("Offering ID is required");
        }
        
        // Soft delete by updating status
        $query = "UPDATE subject_offerings SET status = 'inactive' WHERE id = ?";
        $stmt = $pdo->prepare($query);
        $result = $stmt->execute([$id]);
        
        if ($result) {
            jsonResponse([
                'success' => true,
                'message' => 'Subject offering deleted successfully'
            ]);
        } else {
            throw new Exception("Failed to delete offering");
        }
        
    } catch (Exception $e) {
        throw new Exception("Failed to delete offering: " . $e->getMessage());
    }
}

/**
 * Get all subjects
 */
function getSubjects($pdo) {
    try {
        $stmt = $pdo->query("SELECT id, subject_code, subject_name, description, status FROM subjects WHERE status = 'active' ORDER BY subject_code");
        $subjects = $stmt->fetchAll();
        
        jsonResponse([
            'success' => true,
            'data' => $subjects
        ]);
        
    } catch (Exception $e) {
        throw new Exception("Failed to fetch subjects: " . $e->getMessage());
    }
}

/**
 * Get all instructors
 */
function getInstructors($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM instructors WHERE status = 'active' ORDER BY instructor_name");
        $instructors = $stmt->fetchAll();
        
        jsonResponse([
            'success' => true,
            'data' => $instructors
        ]);
        
    } catch (Exception $e) {
        throw new Exception("Failed to fetch instructors: " . $e->getMessage());
    }
}

/**
 * Get all rooms
 */
function getRooms($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM rooms WHERE status = 'active' ORDER BY room_code");
        $rooms = $stmt->fetchAll();
        
        jsonResponse([
            'success' => true,
            'data' => $rooms
        ]);
        
    } catch (Exception $e) {
        throw new Exception("Failed to fetch rooms: " . $e->getMessage());
    }
}

/**
 * Get all time slots
 */
function getTimeSlots($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM time_slots WHERE status = 'active' ORDER BY time_code");
        $time_slots = $stmt->fetchAll();
        
        jsonResponse([
            'success' => true,
            'data' => $time_slots
        ]);
        
    } catch (Exception $e) {
        throw new Exception("Failed to fetch time slots: " . $e->getMessage());
    }
}

/**
 * Get all programs
 */
function getPrograms($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM programs WHERE status = 'active' ORDER BY program_name");
        $programs = $stmt->fetchAll();
        
        jsonResponse([
            'success' => true,
            'data' => $programs
        ]);
        
    } catch (Exception $e) {
        throw new Exception("Failed to fetch programs: " . $e->getMessage());
    }
}

/**
 * Add new subject
 */
function addSubject($pdo) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        $required_fields = ['subject_code', 'subject_name'];
        foreach ($required_fields as $field) {
            if (empty($input[$field])) {
                throw new Exception("Field '$field' is required");
            }
        }
        
        $query = "INSERT INTO subjects (subject_code, subject_name, description, status, created_at) VALUES (?, ?, ?, 'active', NOW())";
        $stmt = $pdo->prepare($query);
        $result = $stmt->execute([
            $input['subject_code'],
            $input['subject_name'],
            $input['description'] ?? ''
        ]);
        
        if ($result) {
            jsonResponse([
                'success' => true,
                'message' => 'Subject added successfully',
                'subject_id' => $pdo->lastInsertId()
            ]);
        } else {
            throw new Exception("Failed to add subject");
        }
        
    } catch (Exception $e) {
        throw new Exception("Failed to add subject: " . $e->getMessage());
    }
}

/**
 * Add new instructor
 */
function addInstructor($pdo) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (empty($input['instructor_name'])) {
            throw new Exception("Instructor name is required");
        }
        
        $query = "INSERT INTO instructors (instructor_name, email, phone, department) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($query);
        $result = $stmt->execute([
            $input['instructor_name'],
            $input['email'] ?? '',
            $input['phone'] ?? '',
            $input['department'] ?? ''
        ]);
        
        if ($result) {
            jsonResponse([
                'success' => true,
                'message' => 'Instructor added successfully',
                'instructor_id' => $pdo->lastInsertId()
            ]);
        } else {
            throw new Exception("Failed to add instructor");
        }
        
    } catch (Exception $e) {
        throw new Exception("Failed to add instructor: " . $e->getMessage());
    }
}

/**
 * Add new room
 */
function addRoom($pdo) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (empty($input['room_code'])) {
            throw new Exception("Room code is required");
        }
        
        $query = "INSERT INTO rooms (room_code, room_name, capacity, room_type) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($query);
        $result = $stmt->execute([
            $input['room_code'],
            $input['room_name'] ?? '',
            $input['capacity'] ?? 40,
            $input['room_type'] ?? 'classroom'
        ]);
        
        if ($result) {
            jsonResponse([
                'success' => true,
                'message' => 'Room added successfully',
                'room_id' => $pdo->lastInsertId()
            ]);
        } else {
            throw new Exception("Failed to add room");
        }
        
    } catch (Exception $e) {
        throw new Exception("Failed to add room: " . $e->getMessage());
    }
}

/**
 * Add new time slot
 */
function addTimeSlot($pdo) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        $required_fields = ['time_code', 'time_description'];
        foreach ($required_fields as $field) {
            if (empty($input[$field])) {
                throw new Exception("Field '$field' is required");
            }
        }
        
        $query = "INSERT INTO time_slots (time_code, time_description, start_time, end_time, days) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($query);
        $result = $stmt->execute([
            $input['time_code'],
            $input['time_description'],
            $input['start_time'] ?? null,
            $input['end_time'] ?? null,
            $input['days'] ?? ''
        ]);
        
        if ($result) {
            jsonResponse([
                'success' => true,
                'message' => 'Time slot added successfully',
                'time_slot_id' => $pdo->lastInsertId()
            ]);
        } else {
            throw new Exception("Failed to add time slot");
        }
        
    } catch (Exception $e) {
        throw new Exception("Failed to add time slot: " . $e->getMessage());
    }
}

/**
 * Get all departments
 */
function getDepartments($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM departments WHERE status = 'active' ORDER BY department_name");
        $departments = $stmt->fetchAll();
        
        jsonResponse([
            'success' => true,
            'data' => $departments
        ]);
        
    } catch (Exception $e) {
        throw new Exception("Failed to fetch departments: " . $e->getMessage());
    }
}

/**
 * Get program curriculum (subjects for a specific program)
 */
function getProgramCurriculum($pdo) {
    try {
        $program_id = $_GET['program_id'] ?? '';
        
        if (empty($program_id)) {
            throw new Exception("Program ID is required");
        }
        
        $query = "
            SELECT 
                ps.year_level,
                ps.semester,
                s.id as subject_id,
                s.subject_code,
                s.subject_name,
                ps.units,
                ps.is_required,
                prereq.subject_code as prerequisite_code,
                prereq.subject_name as prerequisite_name
            FROM program_subjects ps
            LEFT JOIN subjects s ON ps.subject_id = s.id
            LEFT JOIN subjects prereq ON ps.prerequisite_subject_id = prereq.id
            WHERE ps.program_id = ? AND ps.status = 'active'
            ORDER BY ps.year_level, ps.semester, s.subject_code
        ";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute([$program_id]);
        $curriculum = $stmt->fetchAll();
        
        jsonResponse([
            'success' => true,
            'data' => $curriculum
        ]);
        
    } catch (Exception $e) {
        throw new Exception("Failed to fetch program curriculum: " . $e->getMessage());
    }
}

/**
 * Add new program/course/strand
 */
function addProgram($pdo) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        $required_fields = ['program_code', 'program_name', 'program_type'];
        foreach ($required_fields as $field) {
            if (empty($input[$field])) {
                throw new Exception("Field '$field' is required");
            }
        }
        
        $query = "INSERT INTO programs (program_code, program_name, program_type, department_id, description, duration_years, total_units) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($query);
        $result = $stmt->execute([
            $input['program_code'],
            $input['program_name'],
            $input['program_type'],
            $input['department_id'] ?? null,
            $input['description'] ?? '',
            $input['duration_years'] ?? 4.0,
            $input['total_units'] ?? 120
        ]);
        
        if ($result) {
            jsonResponse([
                'success' => true,
                'message' => 'Program added successfully',
                'program_id' => $pdo->lastInsertId()
            ]);
        } else {
            throw new Exception("Failed to add program");
        }
        
    } catch (Exception $e) {
        throw new Exception("Failed to add program: " . $e->getMessage());
    }
}

/**
 * Get all strands and courses from new table
 */
function getStrandsCourses($pdo) {
    try {
        $stmt = $pdo->query("
            SELECT 
                id,
                code,
                name,
                type,
                department,
                description,
                duration_years,
                total_units,
                CASE 
                    WHEN type = 'strand' THEN CONCAT(code, ' - ', name, ' (Strand)')
                    WHEN type = 'course' THEN CONCAT(code, ' - ', name, ' (Course)')
                    ELSE CONCAT(code, ' - ', name, ' (Program)')
                END as display_name
            FROM strands_courses 
            WHERE status = 'active' 
            ORDER BY type, name
        ");
        $strands_courses = $stmt->fetchAll();
        
        jsonResponse([
            'success' => true,
            'data' => $strands_courses
        ]);
        
    } catch (Exception $e) {
        throw new Exception("Failed to fetch strands and courses: " . $e->getMessage());
    }
}

?>
