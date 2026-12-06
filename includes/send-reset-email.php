<?php
/** Sends a one-time password reset code using the project's configured Gmail SMTP account. */
function send_password_reset_code(string $recipient, string $recipientName, string $code): void {
    $autoload = dirname(__DIR__) . '/vendor/autoload.php';
    if (!is_file($autoload)) {
        throw new RuntimeException('PHPMailer is missing. Run composer install in the project directory.');
    }
    require_once $autoload;
    $required = ['STN_SMTP_HOST', 'STN_SMTP_USERNAME', 'STN_SMTP_PASSWORD', 'STN_SMTP_FROM_EMAIL'];
    foreach ($required as $constant) {
        if (!defined($constant) || constant($constant) === '') {
            throw new RuntimeException('Missing mail configuration: ' . $constant);
        }
    }
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = STN_SMTP_HOST;
    $mail->SMTPAuth = true;
    $mail->Username = STN_SMTP_USERNAME;
    $mail->Password = STN_SMTP_PASSWORD;
    $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = defined('STN_SMTP_PORT') ? (int)STN_SMTP_PORT : 587;
    $mail->CharSet = 'UTF-8';
    $mail->setFrom(STN_SMTP_FROM_EMAIL, defined('STN_SMTP_FROM_NAME') ? STN_SMTP_FROM_NAME : 'Cebu Tourist Navigator');
    $mail->addAddress($recipient, $recipientName);
    $mail->isHTML(true);
    $mail->Subject = 'Your Cebu account password reset code';
    $safeName = htmlspecialchars($recipientName, ENT_QUOTES, 'UTF-8');
    $mail->Body = '<div style="font-family:Arial,sans-serif;max-width:520px;margin:auto;color:#183044"><h2>Password reset request</h2><p>Hello ' . $safeName . ',</p><p>Use this verification code to reset your Cebu Tourist Navigator password:</p><p style="font-size:30px;font-weight:700;letter-spacing:8px;padding:16px;background:#f1f7fa;text-align:center;border-radius:10px">' . $code . '</p><p>This code expires in 10 minutes. If you did not request a password reset, you can ignore this email.</p><p style="color:#657786;font-size:12px">Cebu Tourist Navigator</p></div>';
    $mail->AltBody = "Hello {$recipientName}, your password reset code is {$code}. It expires in 10 minutes. If you did not request this, ignore this email.";
    $mail->send();
}
