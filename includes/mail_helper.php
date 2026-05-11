<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require_once __DIR__ . '/PHPMailer/src/Exception.php';
require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/src/SMTP.php';
require_once __DIR__ . '/mail_config.php';

function send_pi_mail($to, $subject, $body, $isHTML = true) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        // $mail->SMTPDebug = SMTP::DEBUG_SERVER;       // Enable verbose debug output
        $mail->isSMTP();                                // Send using SMTP
        $mail->Host       = MAIL_HOST;                  // Set the SMTP server to send through
        $mail->SMTPAuth   = true;                       // Enable SMTP authentication
        $mail->Username   = MAIL_USERNAME;              // SMTP username
        $mail->Password   = MAIL_PASSWORD;              // SMTP password
        $mail->SMTPSecure = MAIL_ENCRYPTION;            // Enable implicit TLS encryption
        $mail->Port       = MAIL_PORT;                  // TCP port to connect to

        // Recipients
        $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
        $mail->addAddress($to);                         // Add a recipient

        // Content
        $mail->isHTML($isHTML);                         // Set email format to HTML
        $mail->Subject = $subject;

        if ($isHTML) {
            $logo = '
            <table border="0" cellpadding="0" cellspacing="0" style="color:#9A0162; font-family:\'Georgia\', serif; margin-bottom: 20px;">
                <tr>
                    <td style="font-size:50px; font-weight:bold; line-height: 1; vertical-align: middle;">&pi;</td>
                    <td style="font-size:22px; letter-spacing:2px; text-transform:uppercase; font-weight:bold; vertical-align: middle; padding-left: 8px; font-style: italic;">Jewellers</td>
                </tr>
            </table>';
            $mail->Body = $logo . $body;
        } else {
            $mail->Body = $body;
        }

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}
?>
