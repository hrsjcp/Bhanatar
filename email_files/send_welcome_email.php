<?php
require_once __DIR__ . '/../vendor/PHPMailer/src/Exception.php';
require_once __DIR__ . '/../vendor/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../vendor/PHPMailer/src/SMTP.php';

require_once __DIR__ . '/../config/mail.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function sendWelcomeEmail($email, $studentName, $studentId, $password)
{
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;
        $mail->setFrom(SMTP_FROM, SMTP_NAME);
        $mail->addAddress($email, $studentName);
        $mail->isHTML(true);
        $mail->Subject = "Welcome to Bhanatar Learning Portal!";
        $mail->Body = "
        <p>Dear <strong>{$studentName}</strong>,</p>
        <p>Your account has been created successfully.</p><br>
        <table cellpadding='8' cellspacing='0' border='1'>
            <tr>
                <td><strong>Student ID</strong></td>
                <td>{$studentId}</td>
            </tr>
            <tr>
                <td><strong>Password</strong></td>
                <td>{$password}</td>
            </tr>
        </table><br>
        <p>You can now log in using your Student ID and Password.</p>
        <p>Thank you for joining Bhanatar Learning Portal.</p>
        <p style='margin: 28px 0px 2px 0px;'>Best Regards,</p>
        <p style='margin: 2px 0px;'><b>Bhanatar Team</b></p>
        <p style='margin: 2px 0px;'><a href='https://bhanatar.com/'>Bhanatar</a></p>
        ";
        return $mail->send();
    } catch (Exception $e) {
        return false;
    }
}
