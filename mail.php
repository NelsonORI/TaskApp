<?php
require_once 'ClassAutoLoad.php';
require_once 'vendor/autoload.php';
require_once 'conf.php'; // Include the configuration file

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password']; // Get the password from the form

    // 1. Validate the email address
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format.";
        exit;
    }

        // 2. Hash the password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        // 3. Connect to the PostgreSQL database
        $dsn = "{$conf['db_type']}:host={$conf['db_host']};port={$conf['db_port']};dbname={$conf['db_name']}";
        $pdo = new PDO($dsn, $conf['db_user'], $conf['db_pass']);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Prepare and execute the SQL query to insert the user
        $sql = "INSERT INTO users (email, password) VALUES (?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $email,
            $hashed_password
        ]);

        echo "User registered successfully.";

    } catch (PDOException $e) {
        // Handle database errors (e.g., duplicate email)
        if ($e->getCode() == '23505') { // PostgreSQL unique violation error code
            echo "Error: Email already exists.";
        } else {
            echo "Database error: " . $e->getMessage();
        }
        exit;
    }


    // 4. Send the email notification
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'nelson.mecha@strathmore.edu';
        $mail->Password   = 'tptj smnr miua fnqx';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom($conf['site_email'], $conf['site_name']);
        $mail->addAddress($email, $username);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Welcome to ' . $conf['site_name'];
        $mail->Body    = "Hello {$username},<br><br>You requested an account on {$conf['site_name']}. In order to use this account you need to <a href='#'>Click Here</a> to complete the registration process.<br><br>Regards,<br>Systems Admin<br>{$conf['site_name']}";
        
        $mail->send();
        echo 'Message has been sent successfully. Please check your email.';

    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>