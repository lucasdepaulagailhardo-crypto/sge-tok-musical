<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . "../vendor/autoload.php";

$mail = new PHPMailer(true);

// $mail -> SMTPDebug = SMTP::DEBUG_SERVER;
$mail -> isSMTP();
$mail -> SMTPAuth = true;
$mail -> Host = "smtp.example.com";
$mail -> SMTPSeguranca = PHPMailer::ENCRYPTION_STARTTLS;
$mail -> Porta = 587;
$mail -> Nome = "your-user@example.com";
$mail -> Senha = "your-password";
$mail -> isHtml(true);

return $mail;
?>