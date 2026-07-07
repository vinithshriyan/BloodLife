<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . "/PHPMailer/src/Exception.php";
require __DIR__ . "/PHPMailer/src/PHPMailer.php";
require __DIR__ . "/PHPMailer/src/SMTP.php";

function sendMail($to, $subject, $body)
{
    $mail = new PHPMailer(true);

    try {
        $smtpUsername = getenv('MAIL_USERNAME');
        $smtpPassword = getenv('MAIL_PASSWORD');

        if (!$smtpUsername || !$smtpPassword) {
            error_log("Mail configuration is missing.");
            return false;
        }

        $mail->isSMTP();

        $mail->Host = "smtp.gmail.com";
        $mail->SMTPAuth = true;

        $mail->Username = $smtpUsername;
        $mail->Password = $smtpPassword;

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->CharSet = "UTF-8";

        $mail->setFrom($smtpUsername, "BloodLife");
        $mail->addAddress($to);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body;

        $mail->send();

        return true;

    } catch (Exception $e) {

        error_log("Email could not be sent: " . $mail->ErrorInfo);

        return false;
    }
}
?>