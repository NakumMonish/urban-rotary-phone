<?php
//Import PHPMailer classes into the global namespace
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Include PHPMailer files (check path)
require 'phpmailer/Exception.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';


//Create instance
$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;   // Show debug output (change to SMTP::DEBUG_OFF in production)
    $mail->isSMTP();                         // Send using SMTP
    $mail->Host       = 'smtp.gmail.com';    // Gmail SMTP server
    $mail->SMTPAuth   = true;                // Enable SMTP authentication
    $mail->Username   = 'nakummonish17@gmail.com'; // Your Gmail address
    $mail->Password   = 'NMS@2004';       // Your Gmail App Password (16-char)
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // Encryption
    $mail->Port       = 465;                 // TCP port

    //Recipients
    $mail->setFrom('nakummonish17@gmail.com', 'Send Us A Message');
    $mail->addAddress('sonagrarutunj@gmail.com', 'Rutunj Sonagra'); // Recipient

    //Content
    $mail->isHTML(true);                     // Email format is HTML
    $mail->Subject = 'Nakum Monish';
    $mail->Body    = 'This is the HTML message body <b>in bold!</b>';
    $mail->AltBody = 'This is the plain text version of the email content'; // For non-HTML clients

    //Send email
    $mail->send();
    echo 'Message has been sent successfully ✅';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
