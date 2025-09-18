<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $enteredOtp = $_POST['otp'];

    if (isset($_SESSION['otp'], $_SESSION['otp_expiry'])) {
        if (time() > $_SESSION['otp_expiry']) {
            $_SESSION['error'] = "OTP expired. Please log in again.";
            session_destroy();
            header("Location: login.php");
            exit;
        }

        if ($enteredOtp == $_SESSION['otp']) {
            $_SESSION['authenticated'] = true;
            unset($_SESSION['otp'], $_SESSION['otp_expiry']);

            header("Location: dashboard.php");
            exit;
        } else {
            $_SESSION['error'] = "Invalid OTP. Try again.";
            header("Location: verify_2fa.php");
            exit;
        }
    } else {
        $_SESSION['error'] = "No OTP session found. Please log in again.";
        header("Location: login.php");
        exit;
    }
}
