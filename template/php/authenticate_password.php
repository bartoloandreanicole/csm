<?php
session_start();
require_once 'db_connection.php';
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

if (!isset($_SESSION['user_id'])) {
    echo "User not logged in. Please log in first.";
    exit();
}

$login_id = $_SESSION['user_id'];
$name = sanitizeInput($_POST['name']);
$email = sanitizeInput($_POST['email']);
$password = null;
$profile_img = null;

$db = getDbConnection();

// If password is being updated
if (!empty($_POST['password'])) {
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $code = rand(100000, 999999); // Generate a random 6-digit code

    // Send the authentication code via email
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'bartoloandreanicole@gmail.com'; // Replace with your Gmail
        $mail->Password = 'goiv bphq wvic viny'; // Replace with your app password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('your-email@gmail.com', 'Your Name');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Password Change Verification';
        $mail->Body    = "Your verification code is: <b>$code</b>";
        $mail->AltBody = "Your verification code is: $code";

        $mail->send();

        // Store the code in session to verify later
        $_SESSION["auth_code"] = $code;
        $_SESSION["email_for_code"] = $email;

        echo "verification-sent"; // Signal that the code has been sent
    } catch (Exception $e) {
        echo "Mailer Error: {$mail->ErrorInfo}";
    }
    exit();
}

// Handle profile image upload
if (isset($_FILES['profile_img']) && $_FILES['profile_img']['error'] == 0) {
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["profile_img"]["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if the file is an image
    $check = getimagesize($_FILES["profile_img"]["tmp_name"]);
    if ($check !== false) {
        // Move the uploaded file to the target directory
        if (move_uploaded_file($_FILES["profile_img"]["tmp_name"], $target_file)) {
            $profile_img = basename($_FILES["profile_img"]["name"]);
        } else {
            echo "Sorry, there was an error uploading your file.";
            exit();
        }
    } else {
        echo "File is not an image.";
        exit();
    }
}

// Wait for the code to be verified
if (isset($_POST['auth_code'])) {
    $input_code = $_POST['auth_code'];

    if ($input_code == $_SESSION['auth_code']) {
        // Code matches, update the profile
        try {
            $params = [$name, $email];
            $query = "UPDATE accounts SET name = ?, email = ?";
            
            if ($password) {
                $query .= ", password = ?";
                $params[] = $password;
            }
            if ($profile_img) {
                $query .= ", profile_img = ?";
                $params[] = $profile_img;
            }
            
            $query .= " WHERE Login_ID = ?";
            $params[] = $login_id;
            
            $db->executeQuery($query, $params);
            echo "Profile updated successfully!";
        } catch (Exception $e) {
            echo "Error updating profile: " . $e->getMessage();
        }
    } else {
        echo "Invalid authentication code. Please try again.";
    }
}