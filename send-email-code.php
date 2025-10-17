<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();                                      // Use SMTP
    $mail->Host = 'smtp.gmail.com';                       // Gmail SMTP server
    $mail->SMTPAuth = true;                               // Enable authentication
    $mail->Username = 'darrenagustin32@gmail.com';              // ✅ Your Gmail email
    $mail->Password = 'imjndhrrmnfptjbu';                // ✅ Your 16-char App Password (no spaces)
    $mail->SMTPSecure = 'tls';                            // Encryption
    $mail->Port = 587;                                    // TLS port

    $mail->setFrom('darrenagustin32@gmail.com', 'Power Up!');
    $mail->addAddress($_POST['email']);                   // Send to the user’s email

    $verificationCode = rand(100000, 999999);
    $_SESSION['verification_code'] = $verificationCode;

    $mail->isHTML(true);
    $mail->Subject = 'Your Power Up Verification Code';
    $mail->Body    = "Your verification code is: <b>$verificationCode</b>";

    $mail->send();

    echo 'Verification code sent!';
    // ✅ You can also store the code in session or DB for checking later
} catch (Exception $e) {
    echo "Email could not be sent. Error: {$mail->ErrorInfo}";
}
echo "DEBUG: Verification code is $verificationCode"; // REMOVE THIS in production

?>
