<?php
session_start();
require_once 'db_connection.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'User not logged in']);
    exit();
}

$user_id = $_SESSION['user_id'];

try {
    $db = getDbConnection();
    
    // Fetch user profile data
    $user = $db->fetchOne(
        "SELECT Login_ID, Account_Type, name, email, img FROM accounts WHERE Login_ID = ? AND is_verified = 1", 
        [$user_id]
    );
    
    if ($user) {
        
        // Determine user role based on Account_Type
        $role = '';
        switch ($user['Account_Type']) {
            case 1:
                $role = 'Super Admin';
                break;
            case 2:
                $role = 'Admin';
                break;
            case 3:
                $role = 'User';
                break;
            default:
                $role = 'User';
        }
        
        // Handle profile image
        $profile_image = '';
        if (!empty($user['img'])) {
            // Convert blob to base64 for display
            $profile_image = 'data:image/jpeg;base64,' . base64_encode($user['img']);
        } else {
            // Use placeholder if no image
            $profile_image = 'https://placehold.co/40x40';
        }
        
        // Return user profile data
        echo json_encode([
            'success' => true,
            'user' => [
                'id' => $user['Login_ID'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $role,
                'profile_image' => $profile_image
            ]
        ]);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'User not found']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>
