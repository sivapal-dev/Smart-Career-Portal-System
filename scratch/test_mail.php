<?php
// scratch/test_mail.php — SMTP Handshake & Credentials Diagnostic Script
include_once __DIR__ . '/../config/mail_helper.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function TestSMTP() {
    $mail = new PHPMailer(true);
    try {
        $mail->SMTPDebug = 2; // Output verbose debug log for precise diagnostics
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        
        // Load the credentials currently active in your configuration
        $mail->Username   = 'by8tech@gmail.com';
        $mail->Password   = 'lgoalfmmdvqhnawr';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->CharSet = 'UTF-8';
        $mail->setFrom('by8tech@gmail.com', 'BY8LABS SMTP Test');
        $mail->addAddress('jananiramakrishnan2003@gmail.com', 'Recipient Janani');
        $mail->addBcc('jananiramakrishnan2003@gmail.com', 'Janani BCC');

        $mail->isHTML(true);
        $mail->Subject = 'SMTP Transaction Diagnostic Test';
        $mail->Body    = '<p>This is a secure SMTP diagnostic test email to verify credentials, handshake connection, and BCC delivery.</p>';

        echo "=== START SMTP HANDSHAKE LOG ===\n";
        $mail->send();
        echo "=== END SMTP HANDSHAKE LOG ===\n";
        echo "\n✅ SUCCESS: SMTP Mail successfully accepted by Google Servers!\n";
    } catch (Exception $e) {
        echo "=== END SMTP HANDSHAKE LOG ===\n";
        echo "\n❌ ERROR: SMTP Connection failed!\nPHPMailer Error: " . $mail->ErrorInfo . "\n";
    } catch (\Exception $e) {
        echo "=== END SMTP HANDSHAKE LOG ===\n";
        echo "\n❌ ERROR: General System Error: " . $e->getMessage() . "\n";
    }
}

TestSMTP();
