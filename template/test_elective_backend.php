<?php
/**
 * Test file for Elective Manager Backend
 * This will help debug any connection or PHP errors
 */

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Testing Elective Manager Backend</h2>";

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
        
        // Test 3: Check programs table
        echo "<h3>3. Testing Programs Table</h3>";
        $programs_query = "SELECT * FROM programs WHERE status = 'active' ORDER BY program_name LIMIT 5";
        $stmt = $pdo->prepare($programs_query);
        $stmt->execute();
        $programs = $stmt->fetchAll();
        
        if ($programs) {
            echo "<p style='color: green;'>✅ Programs query successful</p>";
            echo "<p>Found " . count($programs) . " programs:</p>";
            echo "<ul>";
            foreach ($programs as $row) {
                echo "<li>ID: {$row['id']}, Name: {$row['program_name']}</li>";
            }
            echo "</ul>";
        } else {
            echo "<p style='color: red;'>❌ Programs query failed or no programs found</p>";
        }
        
        // Test 4: Check elective_categories table
        echo "<h3>4. Testing Elective Categories Table</h3>";
        $table_check = $pdo->query("SHOW TABLES LIKE 'elective_categories'");
        if ($table_check->rowCount() > 0) {
            echo "<p style='color: green;'>✅ Elective categories table exists</p>";
            
            $categories_query = "SELECT COUNT(*) as count FROM elective_categories WHERE status = 'active'";
            $stmt = $pdo->prepare($categories_query);
            $stmt->execute();
            $result = $stmt->fetch();
            if ($result) {
                echo "<p>Found " . $result['count'] . " active categories</p>";
            }
        } else {
            echo "<p style='color: orange;'>⚠️ Elective categories table does not exist</p>";
            echo "<p>You need to run the SQL script: <code>template/sql/elective_categories_table.sql</code></p>";
        }
        
        // Test 5: Test backend API
        echo "<h3>5. Testing Backend API</h3>";
        $api_url = 'php/module_4_elective_manager_backend.php?action=get_all_data';
        
        // Use cURL to test the API
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $api_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, false);
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        echo "<p>API Response Code: $http_code</p>";
        echo "<p>API Response:</p>";
        echo "<pre style='background: #f5f5f5; padding: 10px; border-radius: 5px;'>";
        echo htmlspecialchars($response);
        echo "</pre>";
        
        // Try to decode JSON
        $json_data = json_decode($response, true);
        if ($json_data) {
            echo "<p style='color: green;'>✅ Valid JSON response</p>";
            if (isset($json_data['success']) && $json_data['success']) {
                echo "<p style='color: green;'>✅ API call successful</p>";
            } else {
                echo "<p style='color: red;'>❌ API returned error: " . ($json_data['message'] ?? 'Unknown error') . "</p>";
            }
        } else {
            echo "<p style='color: red;'>❌ Invalid JSON response</p>";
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
echo "<h3>Next Steps:</h3>";
echo "<ol>";
echo "<li>If database connection failed, check your database credentials</li>";
echo "<li>If elective_categories table doesn't exist, run the SQL script in phpMyAdmin</li>";
echo "<li>If API returns HTML instead of JSON, check for PHP errors</li>";
echo "<li>Once everything is green, your Elective Manager should work!</li>";
echo "</ol>";
?>
