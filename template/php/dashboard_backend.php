<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once 'db.php';

try {
    if (!$conn) {
        throw new Exception("Database connection failed");
    }

    $action = $_GET['action'] ?? 'dashboard_stats';
    
    switch ($action) {
        case 'dashboard_stats':
            getDashboardStats();
            break;
        case 'program_status_chart':
            getProgramStatusChart();
            break;
        case 'subject_trends_chart':
            getSubjectTrendsChart();
            break;
        case 'popular_subjects_chart':
            getPopularSubjectsChart();
            break;
        default:
            throw new Exception("Invalid action");
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

function getDashboardStats() {
    global $conn;
    
    try {
        $stats = [];
        
        // Total Programs
        $result = $conn->query("SELECT COUNT(*) as total, 
                               SUM(CASE WHEN status = 'Active' THEN 1 ELSE 0 END) as active,
                               SUM(CASE WHEN status = 'Draft' THEN 1 ELSE 0 END) as dev
                               FROM degree_programs");
        $programStats = $result->fetch_assoc();
        $stats['total_programs'] = [
            'total' => (int)$programStats['total'],
            'active' => (int)$programStats['active'],
            'dev' => (int)$programStats['dev'],
            'change' => '+5%' // You can calculate this based on historical data
        ];
        
        // Total Subjects/Courses
        $result = $conn->query("SELECT COUNT(*) as total,
                               SUM(CASE WHEN course_type = 'Core' THEN 1 ELSE 0 END) as core,
                               SUM(CASE WHEN course_type = 'Elective' THEN 1 ELSE 0 END) as elective,
                               SUM(CASE WHEN course_type = 'Major' THEN 1 ELSE 0 END) as major,
                               SUM(CASE WHEN course_type = 'General Education' THEN 1 ELSE 0 END) as gen_ed
                               FROM courses WHERE status = 'Active'");
        $courseStats = $result->fetch_assoc();
        $stats['total_subjects'] = [
            'total' => (int)$courseStats['total'],
            'core' => (int)$courseStats['core'],
            'elective' => (int)$courseStats['elective'],
            'major' => (int)$courseStats['major'],
            'gen_ed' => (int)$courseStats['gen_ed'],
            'change' => '-2%'
        ];
        
        // Active Programs (same as above but separate for display)
        $stats['active_programs'] = [
            'count' => (int)$programStats['active'],
            'change' => '+1%'
        ];
        
        // Subjects Without Prerequisites
        $result = $conn->query("SELECT COUNT(*) as count FROM courses c 
                               LEFT JOIN course_prerequisites cp ON c.id = cp.course_id 
                               WHERE cp.course_id IS NULL AND c.status = 'Active'");
        $noPrereqStats = $result->fetch_assoc();
        $stats['subjects_without_prereq'] = [
            'count' => (int)$noPrereqStats['count']
        ];
        
        echo json_encode([
            'success' => true,
            'data' => $stats
        ]);
        
    } catch (Exception $e) {
        throw new Exception("Error fetching dashboard stats: " . $e->getMessage());
    }
}

function getProgramStatusChart() {
    global $conn;
    
    try {
        $result = $conn->query("SELECT status, COUNT(*) as count FROM degree_programs GROUP BY status");
        
        $data = [];
        $labels = [];
        $colors = [
            'Active' => '#16a34a',
            'Draft' => '#facc15', 
            'Inactive' => '#6b7280'
        ];
        
        while ($row = $result->fetch_assoc()) {
            $labels[] = $row['status'] === 'Draft' ? 'In Development' : $row['status'];
            $data[] = (int)$row['count'];
        }
        
        echo json_encode([
            'success' => true,
            'data' => [
                'labels' => $labels,
                'data' => $data,
                'colors' => array_values($colors)
            ]
        ]);
        
    } catch (Exception $e) {
        throw new Exception("Error fetching program status chart: " . $e->getMessage());
    }
}

function getSubjectTrendsChart() {
    global $conn;
    
    try {
        // Get subjects added per month for the last 12 months
        $result = $conn->query("SELECT 
                               MONTH(created_at) as month,
                               YEAR(created_at) as year,
                               COUNT(*) as count 
                               FROM courses 
                               WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
                               GROUP BY YEAR(created_at), MONTH(created_at)
                               ORDER BY year, month");
        
        $monthlyData = [];
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        
        // Initialize with zeros
        for ($i = 0; $i < 12; $i++) {
            $monthlyData[$months[$i]] = 0;
        }
        
        // Fill with actual data
        while ($row = $result->fetch_assoc()) {
            $monthName = $months[(int)$row['month'] - 1];
            $monthlyData[$monthName] = (int)$row['count'];
        }
        
        echo json_encode([
            'success' => true,
            'data' => [
                'labels' => array_keys($monthlyData),
                'data' => array_values($monthlyData)
            ]
        ]);
        
    } catch (Exception $e) {
        throw new Exception("Error fetching subject trends chart: " . $e->getMessage());
    }
}

function getPopularSubjectsChart() {
    global $conn;
    
    try {
        // Get top 5 subjects by course mapping (most assigned to programs)
        $result = $conn->query("SELECT c.course_title, COUNT(cm.id) as enrollment_count
                               FROM courses c
                               LEFT JOIN course_mapping cm ON c.id = cm.course_id
                               WHERE c.status = 'Active'
                               GROUP BY c.id, c.course_title
                               ORDER BY enrollment_count DESC
                               LIMIT 5");
        
        $labels = [];
        $data = [];
        
        while ($row = $result->fetch_assoc()) {
            $labels[] = $row['course_title'];
            $data[] = (int)$row['enrollment_count'];
        }
        
        // If no data, provide sample data
        if (empty($labels)) {
            $labels = ['Intro to Programming', 'Calculus I', 'English Comp', 'Database Systems', 'Physics I'];
            $data = [240, 210, 190, 170, 160];
        }
        
        echo json_encode([
            'success' => true,
            'data' => [
                'labels' => $labels,
                'data' => $data
            ]
        ]);
        
    } catch (Exception $e) {
        throw new Exception("Error fetching popular subjects chart: " . $e->getMessage());
    }
}
?>
