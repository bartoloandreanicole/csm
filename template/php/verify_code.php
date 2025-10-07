<?php
session_start();
require_once 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION["email_for_verification"]) || !isset($_SESSION["Login_ID_for_verification"])) {
        $_SESSION['auth_error'] = 'Session expired. Please login again.';
        header("Location: ../login.php");
        exit();
    }

    $entered_code = trim($_POST['auth_code']);
    $email = $_SESSION["email_for_verification"];
    $login_id = $_SESSION["Login_ID_for_verification"];
    
    $db = getDbConnection();

    // Fetch the correct code from the database to validate
    $user_data = $db->fetchOne(
        "SELECT auth_code, Login_ID, name, Account_Type FROM accounts WHERE email = ? AND Login_ID = ?", 
        [$email, $login_id]
    );
    
    if (!$user_data) {
        $_SESSION['auth_error'] = 'Invalid session. Please login again.';
        header("Location: ../login.php");
        exit();
    }
    
    $stored_code = $user_data['auth_code'];

    if ($entered_code === $stored_code) {
        // Update user as verified and create login session
        try {
            $db->executeQuery("UPDATE accounts SET is_verified = 1 WHERE Login_ID = ?", [$login_id]);
            // Set up user session for successful login
            $_SESSION['user_id'] = $user_data['Login_ID'];  // Use user_id for consistency
            $_SESSION['Login_ID'] = $user_data['Login_ID']; // Keep for backward compatibility
            $_SESSION['name'] = $user_data['name'];
            $_SESSION['email'] = $email;
            $_SESSION['Account_Type'] = $user_data['Account_Type'];
            $_SESSION['logged_in'] = true;
            
            // Clear verification session variables
            unset($_SESSION["email_for_verification"]);
            unset($_SESSION["Login_ID_for_verification"]);
            unset($_SESSION["auth_needed"]);
            
            // Redirect based on account type
            if ($user_data['Account_Type'] == 1) {
                header("Location: ../admin_dashboard.php");
            } else {
                header("Location: ../dashboard.php");
            }
            exit();
        } catch (Exception $e) {
            $_SESSION['auth_error'] = 'Failed to complete verification. Please try again.';
            header("Location: ../login.php");
            exit();
        }
    } else {
        $_SESSION['auth_error'] = 'Invalid verification code. Please try again.';
        header("Location: ../login.php");
        exit();
    }
}
?>
