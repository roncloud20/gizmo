<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';
$mail = new PHPMailer(true);
try {
$mail->isSMTP();
$mail->Host = 'live.smtp.mailtrap.io';
$mail->SMTPAuth = true;
$mail->Port = 587;
$mail->Username = 'api';
$mail->Password = '4e4ac799f47af62fe52e0a50d3d5fbe8';
} catch(\Exception $error) {
    echo "Mail not sent: {$mail->ErrorInfo}";
}