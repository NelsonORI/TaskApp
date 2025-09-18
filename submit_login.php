<?php
session_start();
require_once "db.php";
require_once "conf.php"; 

// Include PHPMailer (make sure you've installed it with Composer: composer require phpmailer/phpmailer)
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['username']; // login form calls it 'username'
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        // Generate OTP
        $otp = random_int(100000, 999999);

        $_SESSION['otp'] = $otp;
        $_SESSION['otp_expiry'] = time() + 300; // valid for 5 mins
        $_SESSION['user_id'] = $user['id'];

        // Try sending email with PHPMailer
        $mail = new PHPMailer(true);

        try {
            // SMTP settings
            $mail->isSMTP();
            $mail->Host = "smtp.gmail.com";   // Or smtp.mailtrap.io for testing
            $mail->SMTPAuth = true;
            $mail->Username = "nelson.mecha@strathmore.edu"; // change this
            $mail->Password = "tptj smnr miua fnqx";    // Gmail app password or Mailtrap pass
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            // Email headers
            $mail->setFrom($conf['site_email'], $conf['site_name']);
            $mail->addAddress($user['email']);

            $mail->isHTML(true);
            $mail->Subject = "Your Tickyfii 2FA Code";
            $mail->Body    = "Your verification code is: <b>$otp</b> (valid for 5 minutes)";

            $mail->send();

        } catch (Exception $e) {
            // Fallback: show OTP on screen for debugging
            echo "<div style='color:red; font-size:20px; text-align:center; margin-top:20px;'>
                    DEBUG MODE: Your OTP is <b>$otp</b>
                  </div>";
            error_log("OTP for {$user['email']}: $otp");
        }

        // Redirect to OTP verification
        header("Location: verify_2fa.php");
        exit;

    } else {
        $_SESSION['error'] = "Invalid email or password.";
        header("Location: login.php");
        exit;
    }
}
