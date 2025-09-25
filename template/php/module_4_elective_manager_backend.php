<?php
/**
 * Elective Manager Backend
 * CRAD Student Management System
 * Handles CRUD operations for elective categories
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
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'error_details' => [
            'file' => __FILE__,
            'line' => __LINE__,
            'trace' => $e->getTraceAsString()
        ]
    ]);
} finally {
    // PDO connections are automatically closed when the script ends
    $pdo = null;
}

/**
 * Handle GET requests
 */
function handleGetRequest($action, $conn) {
    switch ($action) {
        case 'get_programs':
            getPrograms($conn);
            break;
        case 'get_categories':
            getElectiveCategories($conn);
            break;
        case 'get_category':
            $id = $_GET['id'] ?? 0;
            getElectiveCategory($conn, $id);
            break;
        case 'get_all_data':
            getAllData($conn);
            break;
        default:
            getAllData($conn);
            break;
    }
}

/**
 * Handle POST requests
 */
function handlePostRequest($action, $conn) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    switch ($action) {
        case 'create_category':
            createElectiveCategory($conn, $input);
            break;
        default:
            throw new Exception("Invalid POST action");
    }
}

/**
 * Handle PUT requests
 */
function handlePutRequest($action, $conn) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    switch ($action) {
        case 'update_category':
            updateElectiveCategory($conn, $input);
            break;
        default:
            throw new Exception("Invalid PUT action");
    }
}

/**
 * Handle DELETE requests
 */
function handleDeleteRequest($action, $conn) {
    switch ($action) {
        case 'delete_category':
            $id = $_GET['id'] ?? 0;
            deleteElectiveCategory($conn, $id);
            break;
        default:
            throw new Exception("Invalid DELETE action");
    }
}

/**
 * Get all programs
 */
function getPrograms($pdo) {
    $query = "SELECT * FROM programs WHERE status = 'active' ORDER BY program_name";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    
    $programs = $stmt->fetchAll();
    
    echo json_encode(['success' => true, 'data' => $programs]);
}

/**
 * Get all elective categories
 */
function getElectiveCategories($pdo) {
    $program_id = $_GET['program_id'] ?? 0;
    
    // Check if elective_categories table exists
    $table_check = $pdo->query("SHOW TABLES LIKE 'elective_categories'");
    if ($table_check->rowCount() == 0) {
        // Table doesn't exist, return empty array
        echo json_encode(['success' => true, 'data' => [], 'message' => 'Elective categories table not found. Please run the SQL script first.']);
        return;
    }
    
    $query = "SELECT ec.*, p.program_name 
              FROM elective_categories ec
              LEFT JOIN programs p ON ec.program_id = p.id
              WHERE ec.status = 'active'";
    
    $params = [];
    if ($program_id > 0) {
        $query .= " AND ec.program_id = ?";
        $params[] = $program_id;
    }
    
    $query .= " ORDER BY p.program_name, ec.category_name";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    
    $categories = $stmt->fetchAll();
    
    echo json_encode(['success' => true, 'data' => $categories]);
}

/**
 * Get single elective category
 */
function getElectiveCategory($pdo, $id) {
    if (!$id) {
        throw new Exception("Category ID is required");
    }
    
    $query = "SELECT ec.*, p.program_name 
              FROM elective_categories ec
              LEFT JOIN programs p ON ec.program_id = p.id
              WHERE ec.id = ? AND ec.status = 'active'";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute([$id]);
    $category = $stmt->fetch();
    
    if ($category) {
        echo json_encode(['success' => true, 'data' => $category]);
    } else {
        throw new Exception("Category not found");
    }
}

/**
 * Create new elective category
 */
function createElectiveCategory($pdo, $data) {
    $program_id = $data['program_id'] ?? 0;
    $category_name = $data['category_name'] ?? '';
    $description = $data['description'] ?? '';
    
    if (empty($program_id) || empty($category_name)) {
        throw new Exception("Program ID and category name are required");
    }
    
    // Check if category already exists for this program
    $check_query = "SELECT id FROM elective_categories WHERE program_id = ? AND category_name = ? AND status = 'active'";
    $check_stmt = $pdo->prepare($check_query);
    $check_stmt->execute([$program_id, $category_name]);
    
    if ($check_stmt->fetch()) {
        throw new Exception("This category already exists for the selected program");
    }
    
    $query = "INSERT INTO elective_categories (program_id, category_name, description, status, created_at) 
              VALUES (?, ?, ?, 'active', NOW())";
    
    $stmt = $pdo->prepare($query);
    
    if ($stmt->execute([$program_id, $category_name, $description])) {
        $category_id = $pdo->lastInsertId();
        echo json_encode([
            'success' => true, 
            'message' => 'Elective category created successfully',
            'category_id' => $category_id
        ]);
    } else {
        throw new Exception("Failed to create elective category");
    }
}

/**
 * Update elective category
 */
function updateElectiveCategory($pdo, $data) {
    $id = $data['id'] ?? 0;
    $program_id = $data['program_id'] ?? 0;
    $category_name = $data['category_name'] ?? '';
    $description = $data['description'] ?? '';
    
    if (empty($id) || empty($program_id) || empty($category_name)) {
        throw new Exception("Category ID, program ID, and category name are required");
    }
    
    // Check if category already exists for this program (excluding current record)
    $check_query = "SELECT id FROM elective_categories WHERE program_id = ? AND category_name = ? AND id != ? AND status = 'active'";
    $check_stmt = $pdo->prepare($check_query);
    $check_stmt->execute([$program_id, $category_name, $id]);
    
    if ($check_stmt->fetch()) {
        throw new Exception("This category already exists for the selected program");
    }
    
    $query = "UPDATE elective_categories 
              SET program_id = ?, category_name = ?, description = ?, updated_at = NOW() 
              WHERE id = ? AND status = 'active'";
    
    $stmt = $pdo->prepare($query);
    
    if ($stmt->execute([$program_id, $category_name, $description, $id])) {
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Elective category updated successfully']);
        } else {
            throw new Exception("Category not found or no changes made");
        }
    } else {
        throw new Exception("Failed to update elective category");
    }
}

/**
 * Delete elective category
 */
function deleteElectiveCategory($pdo, $id) {
    if (!$id) {
        throw new Exception("Category ID is required");
    }
    
    // Soft delete - mark as deleted instead of removing from database
    $query = "UPDATE elective_categories SET status = 'deleted', updated_at = NOW() WHERE id = ?";
    
    $stmt = $pdo->prepare($query);
    
    if ($stmt->execute([$id])) {
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Elective category deleted successfully']);
        } else {
            throw new Exception("Category not found");
        }
    } else {
        throw new Exception("Failed to delete elective category");
    }
}

/**
 * Get all data (programs and categories)
 */
function getAllData($pdo) {
    // Get programs
    $programs_query = "SELECT * FROM programs WHERE status = 'active' ORDER BY program_name";
    $programs_stmt = $pdo->prepare($programs_query);
    $programs_stmt->execute();
    $programs = $programs_stmt->fetchAll();
    
    // Get elective categories (check if table exists first)
    $categories = [];
    $table_check = $pdo->query("SHOW TABLES LIKE 'elective_categories'");
    if ($table_check->rowCount() > 0) {
        $categories_query = "SELECT ec.*, p.program_name 
                            FROM elective_categories ec
                            LEFT JOIN programs p ON ec.program_id = p.id
                            WHERE ec.status = 'active'
                            ORDER BY p.program_name, ec.category_name";
        $categories_stmt = $pdo->prepare($categories_query);
        $categories_stmt->execute();
        $categories = $categories_stmt->fetchAll();
    }
    
    echo json_encode([
        'success' => true,
        'data' => [
            'programs' => $programs,
            'categories' => $categories
        ],
        'message' => count($categories) == 0 && $table_check->rowCount() == 0 ? 'Please run the SQL script to create the elective_categories table.' : null
    ]);
}
?>
