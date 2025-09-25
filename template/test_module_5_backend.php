<?php
/**
 * Test file for Module 5 Subject Offering History Backend
 * This will help debug any connection or PHP errors
 */

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Testing Module 5 Subject Offering History Backend</h2>";

// Test 1: Check if database config exists
echo "<h3>1. Testing Database Config</h3>";
$config_path = 'php/config/database.php';
if (file_exists($config_path)) {
    echo "<p style='color: green;'>✅ Database config file found</p>";
    require_once $config_path;
    
    // Test 2: Check database connection
    echo "<h3>2. Testing Database Connection</h3>";
    try {
        $database = new Database();
        $pdo = $database->getConnection();
        
        if (!$pdo) {
            throw new Exception("Database connection failed");
        }
        
        echo "<p style='color: green;'>✅ Database connection successful</p>";
        
        // Test 3: Check if required tables exist
        echo "<h3>3. Testing Required Tables</h3>";
        $required_tables = ['subjects', 'instructors', 'rooms', 'time_slots', 'subject_offerings', 'programs'];
        
        foreach ($required_tables as $table) {
            $table_check = $pdo->query("SHOW TABLES LIKE '$table'");
            if ($table_check->rowCount() > 0) {
                echo "<p style='color: green;'>✅ Table '$table' exists</p>";
                
                // Count records
                $count_query = $pdo->query("SELECT COUNT(*) as count FROM $table");
                $result = $count_query->fetch();
                echo "<p style='margin-left: 20px;'>Records: " . $result['count'] . "</p>";
            } else {
                echo "<p style='color: red;'>❌ Table '$table' does not exist</p>";
                echo "<p style='margin-left: 20px;'>You need to run the SQL script: <code>template/sql/module_5_subject_offering_history_tables.sql</code></p>";
            }
        }
        
        // Test 4: Test backend API endpoints
        echo "<h3>4. Testing Backend API Endpoints</h3>";
        
        // Test get_all_data endpoint
        echo "<h4>4.1 Testing get_all_data endpoint</h4>";
        $api_url = 'php/module_5_subject_offering_history_backend.php?action=get_all_data';
        
        // Use cURL to test the API
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $api_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, false);
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        echo "<p>API Response Code: $http_code</p>";
        
        // Try to decode JSON
        $json_data = json_decode($response, true);
        if ($json_data) {
            echo "<p style='color: green;'>✅ Valid JSON response</p>";
            if (isset($json_data['success']) && $json_data['success']) {
                echo "<p style='color: green;'>✅ get_all_data API call successful</p>";
                echo "<p>Data loaded:</p>";
                echo "<ul>";
                if (isset($json_data['data']['programs'])) {
                    echo "<li>Programs: " . count($json_data['data']['programs']) . "</li>";
                }
                if (isset($json_data['data']['subjects'])) {
                    echo "<li>Subjects: " . count($json_data['data']['subjects']) . "</li>";
                }
                if (isset($json_data['data']['instructors'])) {
                    echo "<li>Instructors: " . count($json_data['data']['instructors']) . "</li>";
                }
                if (isset($json_data['data']['rooms'])) {
                    echo "<li>Rooms: " . count($json_data['data']['rooms']) . "</li>";
                }
                if (isset($json_data['data']['time_slots'])) {
                    echo "<li>Time Slots: " . count($json_data['data']['time_slots']) . "</li>";
                }
                echo "</ul>";
            } else {
                echo "<p style='color: red;'>❌ get_all_data API returned error: " . ($json_data['message'] ?? 'Unknown error') . "</p>";
            }
        } else {
            echo "<p style='color: red;'>❌ Invalid JSON response</p>";
            echo "<p>Raw response:</p>";
            echo "<pre style='background: #f5f5f5; padding: 10px; border-radius: 5px;'>";
            echo htmlspecialchars($response);
            echo "</pre>";
        }
        
        // Test get_offerings endpoint
        echo "<h4>4.2 Testing get_offerings endpoint</h4>";
        $offerings_url = 'php/module_5_subject_offering_history_backend.php?action=get_offerings';
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $offerings_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, false);
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        echo "<p>API Response Code: $http_code</p>";
        
        $json_data = json_decode($response, true);
        if ($json_data && isset($json_data['success']) && $json_data['success']) {
            echo "<p style='color: green;'>✅ get_offerings API call successful</p>";
            echo "<p>Offerings found: " . count($json_data['data']) . "</p>";
        } else {
            echo "<p style='color: orange;'>⚠️ get_offerings API call returned: " . ($json_data['message'] ?? 'No data or error') . "</p>";
        }
        
        $pdo = null;
        
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Database connection failed: " . $e->getMessage() . "</p>";
    }
    
} else {
    echo "<p style='color: red;'>❌ Database config file not found at: $config_path</p>";
    echo "<p>Expected location: " . realpath('.') . "/$config_path</p>";
}

echo "<hr>";
echo "<h3>Setup Instructions:</h3>";
echo "<ol>";
echo "<li><strong>Database Setup:</strong> If any tables are missing, run the SQL script in phpMyAdmin:</li>";
echo "<ul><li>Open phpMyAdmin</li>";
echo "<li>Select your 'crad_sms' database</li>";
echo "<li>Go to 'Import' tab</li>";
echo "<li>Choose file: <code>template/sql/module_5_subject_offering_history_tables.sql</code></li>";
echo "<li>Click 'Go' to execute</li></ul>";
echo "<li><strong>Test the Frontend:</strong> Open <code>module_5_subject_offering_history.php</code> in your browser</li>";
echo "<li><strong>Features Available:</strong></li>";
echo "<ul>";
echo "<li>View subject offerings by academic year and semester</li>";
echo "<li>Add new subject offerings</li>";
echo "<li>Edit existing offerings</li>";
echo "<li>Delete offerings</li>";
echo "<li>Filter offerings by criteria</li>";
echo "</ul>";
echo "</ol>";

echo "<hr>";
echo "<h3>API Endpoints Available:</h3>";
echo "<ul>";
echo "<li><code>GET ?action=get_all_data</code> - Get all initial data (programs, subjects, instructors, etc.)</li>";
echo "<li><code>GET ?action=get_offerings</code> - Get subject offerings (with optional filters)</li>";
echo "<li><code>GET ?action=get_offering&id=X</code> - Get single offering by ID</li>";
echo "<li><code>POST ?action=add_offering</code> - Add new offering</li>";
echo "<li><code>PUT ?action=update_offering</code> - Update existing offering</li>";
echo "<li><code>DELETE ?action=delete_offering&id=X</code> - Delete offering</li>";
echo "</ul>";

echo "<hr>";
echo "<p><strong>Next Steps:</strong></p>";
echo "<ol>";
echo "<li>If all tests pass, your Module 5 Subject Offering History is ready to use!</li>";
echo "<li>If there are errors, check the database connection and table creation</li>";
echo "<li>Open the main module file: <a href='module_5_subject_offering_history.php' target='_blank'>module_5_subject_offering_history.php</a></li>";
echo "</ol>";
?>
