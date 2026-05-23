<?php
// scratch/test_mail.php — Simple script to verify PHPMailer SMTP settings

require_once __DIR__ . '/../config/mail_helper.php';

echo "Initiating SMTP Connection Test...\n";

$toEmail = 'kangaisiva15@gmail.com';
$toName  = 'Siva';
$subject = 'SMTP Connection Test — BY8 Labs Careers';
$body    = '<h3>SMTP Check Successful!</h3><p>Your Gmail SMTP settings are configured correctly and PHPMailer is working perfectly.</p>';

$result = HP_SendEmail($toEmail, $toName, $subject, $body, true);

if ($result['success']) {
    echo "SUCCESS: Email sent successfully to {$toEmail}!\n";
} else {
    echo "FAILURE: " . $result['message'] . "\n";
}
