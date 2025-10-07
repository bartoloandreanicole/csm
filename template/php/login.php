<?php
session_start();
require_once 'db_connection.php'; // Your database connection

// Document routing for deployment - PHPMailer dependencies
$base_path = $_SERVER['DOCUMENT_ROOT'] . '/CRAD/template/PHPMailer/src/';
$phpmailer_path = dirname(__DIR__) . '/PHPMailer/src/';

// Try deployment path first, fallback to development path
if (file_exists($base_path . 'Exception.php')) {
    require $base_path . 'Exception.php';
    require $base_path . 'PHPMailer.php';
    require $base_path . 'SMTP.php';
} elseif (file_exists($phpmailer_path . 'Exception.php')) {
    require $phpmailer_path . 'Exception.php';
    require $phpmailer_path . 'PHPMailer.php';
    require $phpmailer_path . 'SMTP.php';
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    
    $db = getDbConnection();
    
    // Check if account exists
    $user = $db->fetchOne("SELECT * FROM accounts WHERE email = ?", [$email]);

    if (!$user) {
        $_SESSION['login_error'] = "Account is not yet registered.";
        header("Location: ../login.php");
        exit();
    } else {

        if (password_verify($password, $user['password'])) {
            // Always generate new authentication code
            $new_auth_code = random_int(100000, 999999);

            // Update authentication code
            $db->executeQuery(
                "UPDATE accounts SET auth_code = ?, is_verified = 0 WHERE Login_ID = ?", 
                [$new_auth_code, $user['Login_ID']]
            );

            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'bartoloandreanicole@gmail.com'; // Your Gmail
                $mail->Password   = 'goiv bphq wvic viny';        // Your App Password
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                $mail->setFrom('BSIT3215@gmail.com', '4106 ARTH ');
                $mail->addAddress($user['email'], $user['name']);
                $mail->isHTML(true);
                $mail->Subject = 'Your Authentication Code';
                $mail->Body    = "Your authentication code is: <b>$new_auth_code</b>";

                $mail->send();
            } catch (Exception $e) {
                $_SESSION['login_error'] = "Error sending authentication email. Please try again.";
                header("Location: ../login.php");
                exit();
            }

            // Prepare session for verification
            $_SESSION['email_for_verification'] = $user['email'];
            $_SESSION['Login_ID_for_verification'] = $user['Login_ID'];
            $_SESSION['auth_needed'] = true;

            header("Location: ../login.php");
            exit();
        } else {
            $_SESSION['login_error'] = "Email or password is incorrect.";
            header("Location: ../login.php");
            exit();
        }
    }
} else {
    header("Location: ../login.php");
    exit();
}
?>