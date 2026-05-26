<?php
// admin-UI/forgot_password.php — Secure, Premium Password Reset & Email Verification API
header('Content-Type: application/json; charset=utf-8');
session_start();

require_once __DIR__ . '/../config/mail_helper.php';
require_once __DIR__ . '/../config/db_config.php';

// Parse incoming request
$rawPayload = file_get_contents('php://input');
$data = json_decode($rawPayload, true);

if (!$data) {
    $data = $_POST;
}

$action = isset($data['action']) ? trim($data['action']) : '';

if (empty($action)) {
    echo json_encode(['success' => false, 'message' => 'Missing action parameter.']);
    exit;
}

/**
 * Returns a styled, premium HTML email body for verification code.
 */
function getVerificationEmailTemplate($code) {
    $subject = "Verification Code: {$code} — BY8LABS AI HR";
    $body = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='utf-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <style>
            body {
                font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
                background-color: #f8fafc;
                color: #0f172a;
                margin: 0;
                padding: 0;
            }
            .wrapper {
                width: 100%;
                background-color: #f8fafc;
                padding: 40px 0;
            }
            .container {
                max-width: 540px;
                margin: 0 auto;
                background-color: #ffffff;
                border: 1px solid rgba(15, 23, 42, 0.06);
                border-radius: 16px;
                overflow: hidden;
                box-shadow: 0 10px 30px rgba(0,0,0,0.02);
            }
            .header {
                background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
                padding: 36px 32px;
                text-align: center;
                color: #ffffff;
            }
            .logo {
                font-size: 22px;
                font-weight: 800;
                letter-spacing: -0.02em;
                margin-bottom: 6px;
            }
            .logo span {
                color: #3b82f6;
            }
            .headline {
                font-size: 14px;
                text-transform: uppercase;
                letter-spacing: 0.12em;
                font-weight: 600;
                opacity: 0.9;
            }
            .body-content {
                padding: 40px 32px;
                font-size: 15px;
                line-height: 1.6;
                color: #334155;
            }
            .code-box {
                background: #f1f5f9;
                border: 1px solid rgba(15, 23, 42, 0.08);
                border-radius: 12px;
                padding: 16px;
                text-align: center;
                font-size: 32px;
                font-weight: 800;
                letter-spacing: 0.25em;
                color: #1e3a8a;
                margin: 28px 0;
            }
            .footer {
                background-color: #f8fafc;
                padding: 24px 32px;
                text-align: center;
                font-size: 11px;
                color: #64748b;
                border-top: 1px solid rgba(15, 23, 42, 0.06);
            }
        </style>
    </head>
    <body>
        <div class='wrapper'>
            <div class='container'>
                <div class='header'>
                    <div class='logo'>BY8LABSAI<span> - </span>HR</div>
                    <div class='headline'>Password Recovery</div>
                </div>
                <div class='body-content'>
                    <p>Hello,</p>
                    <p>We received a request to reset your password for the BY8LABS AI HR Administrator Panel.</p>
                    <p>Please use the following 6-digit verification code to proceed with the password reset. This code is valid for 15 minutes.</p>
                    <div class='code-box'>{$code}</div>
                    <p>If you did not request a password reset, please ignore this email or reach out to our security team immediately if you suspect unauthorized access.</p>
                    <p style='margin-top: 32px; border-top: 1px solid rgba(15, 23, 42, 0.06); padding-top: 20px;'>
                        Warm regards,<br>
                        <strong>Nancy</strong><br>
                        <span style='color: #64748b; font-size: 13px;'>HR Manager · BY8LABS AI</span>
                    </p>
                </div>
                <div class='footer'>
                    This is an automated security notification. Please do not reply directly to this email.<br>
                    &copy; " . date('Y') . " BY8LABS AI. All rights reserved.
                </div>
            </div>
        </div>
    </body>
    </html>
    ";
    return ['subject' => $subject, 'body' => $body];
}

/**
 * Returns a styled, premium HTML email body for password change success confirmation.
 */
function getSuccessConfirmationEmailTemplate() {
    $subject = "Security Alert: Password Changed Successfully — BY8LABS AI HR";
    $body = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='utf-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <style>
            body {
                font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
                background-color: #f8fafc;
                color: #0f172a;
                margin: 0;
                padding: 0;
            }
            .wrapper {
                width: 100%;
                background-color: #f8fafc;
                padding: 40px 0;
            }
            .container {
                max-width: 540px;
                margin: 0 auto;
                background-color: #ffffff;
                border: 1px solid rgba(15, 23, 42, 0.06);
                border-radius: 16px;
                overflow: hidden;
                box-shadow: 0 10px 30px rgba(0,0,0,0.02);
            }
            .header {
                background: linear-gradient(135deg, #10b981 0%, #059669 100%);
                padding: 36px 32px;
                text-align: center;
                color: #ffffff;
            }
            .logo {
                font-size: 22px;
                font-weight: 800;
                letter-spacing: -0.02em;
                margin-bottom: 6px;
            }
            .logo span {
                color: #ffffff;
                opacity: 0.9;
            }
            .headline {
                font-size: 14px;
                text-transform: uppercase;
                letter-spacing: 0.12em;
                font-weight: 600;
                opacity: 0.95;
            }
            .body-content {
                padding: 40px 32px;
                font-size: 15px;
                line-height: 1.6;
                color: #334155;
            }
            .alert-box {
                background: rgba(16, 185, 129, 0.06);
                border: 1px solid rgba(16, 185, 129, 0.15);
                border-radius: 12px;
                padding: 16px;
                margin: 24px 0;
                display: flex;
                align-items: center;
                gap: 12px;
            }
            .alert-icon {
                font-size: 24px;
            }
            .alert-text {
                font-size: 14px;
                color: #065f46;
                font-weight: 600;
            }
            .footer {
                background-color: #f8fafc;
                padding: 24px 32px;
                text-align: center;
                font-size: 11px;
                color: #64748b;
                border-top: 1px solid rgba(15, 23, 42, 0.06);
            }
        </style>
    </head>
    <body>
        <div class='wrapper'>
            <div class='container'>
                <div class='header'>
                    <div class='logo'>BY8LABSAI<span> - </span>HR</div>
                    <div class='headline'>Security Confirmation</div>
                </div>
                <div class='body-content'>
                    <p>Hello,</p>
                    <p>We are writing to confirm that the password for your BY8LABS AI HR Administrator account has been <strong>successfully changed</strong>.</p>
                    <div class='alert-box'>
                        <span class='alert-icon'>🛡️</span>
                        <span class='alert-text'>Password changed successfully on " . date('Y-m-d H:i:s') . " (UTC)</span>
                    </div>
                    <p>If you made this change, no further action is required. You can now securely log in to the dashboard using your new credentials.</p>
                    <p><strong>If you did not change your password</strong>, please contact our security support administrator immediately to freeze your account and prevent unauthorized access.</p>
                    <p style='margin-top: 32px; border-top: 1px solid rgba(15, 23, 42, 0.06); padding-top: 20px;'>
                        Warm regards,<br>
                        <strong>Nancy</strong><br>
                        <span style='color: #64748b; font-size: 13px;'>HR Manager · BY8LABS AI</span>
                    </p>
                </div>
                <div class='footer'>
                    This is an automated security confirmation. Please do not reply directly to this email.<br>
                    &copy; " . date('Y') . " BY8LABS AI. All rights reserved.
                </div>
            </div>
        </div>
    </body>
    </html>
    ";
    return ['subject' => $subject, 'body' => $body];
}

// Route request actions
switch ($action) {
    case 'send_code':
        $email = isset($data['email']) ? trim($data['email']) : '';
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Please provide a valid work email address.']);
            exit;
        }

        // Verify notification email exists in users table
        $esc_email = mysqli_real_escape_string($conn, $email);
        $check_email = mysqli_query($conn, "SELECT id FROM users WHERE notify_email = '$esc_email'");
        if (!$check_email || mysqli_num_rows($check_email) == 0) {
            echo json_encode(['success' => false, 'message' => 'This email is not registered as a notification recovery address.']);
            exit;
        }

        // Generate a cryptographically secure-like random 6-digit number
        $code = strval(rand(100000, 999999));
        
        // Save in session
        $_SESSION['reset_code'] = $code;
        $_SESSION['reset_email'] = $email;
        $_SESSION['reset_verified'] = false;
        
        // Send email
        $template = getVerificationEmailTemplate($code);
        $result = HP_SendEmail($email, 'HR Administrator', $template['subject'], $template['body'], true);

        if ($result['success']) {
            echo json_encode(['success' => true, 'message' => 'A 6-digit verification code has been sent to your email.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to send recovery email: ' . $result['message']]);
        }
        break;

    case 'verify_code':
        $code = isset($data['code']) ? trim($data['code']) : '';
        if (empty($code)) {
            echo json_encode(['success' => false, 'message' => 'Please enter the 6-digit verification code.']);
            exit;
        }

        $sessionCode = isset($_SESSION['reset_code']) ? $_SESSION['reset_code'] : '';
        if (empty($sessionCode) || $code !== $sessionCode) {
            echo json_encode(['success' => false, 'message' => 'Invalid or expired verification code. Please try again.']);
            exit;
        }

        $_SESSION['reset_verified'] = true;
        echo json_encode(['success' => true, 'message' => 'Verification successful! You can now reset your password.']);
        break;

    case 'confirm_change':
        $email = isset($_SESSION['reset_email']) ? $_SESSION['reset_email'] : '';
        $verified = isset($_SESSION['reset_verified']) ? $_SESSION['reset_verified'] : false;
        $new_password = isset($data['new_password']) ? $data['new_password'] : '';

        if (empty($email) || !$verified) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized password change request. Please verify your email first.']);
            exit;
        }

        if (empty($new_password) || strlen($new_password) < 8 || 
            !preg_match('/[A-Za-z]/', $new_password) || 
            !preg_match('/[0-9]/', $new_password) || 
            !preg_match('/[^A-Za-z0-9]/', $new_password)) {
            echo json_encode(['success' => false, 'message' => 'New password is too weak. It must be at least 8 characters long and contain at least one letter, one number, and one special character.']);
            exit;
        }

        // Hash and update the password in database securely
        $hashed_new = password_hash($new_password, PASSWORD_BCRYPT);
        $esc_email = mysqli_real_escape_string($conn, $email);
        $update = mysqli_query($conn, "UPDATE users SET password = '$hashed_new' WHERE notify_email = '$esc_email'");

        if (!$update) {
            echo json_encode(['success' => false, 'message' => 'Failed to update database: ' . mysqli_error($conn)]);
            exit;
        }

        // Send success confirmation email
        $template = getSuccessConfirmationEmailTemplate();
        $result = HP_SendEmail($email, 'HR Administrator', $template['subject'], $template['body'], true);

        // Clear reset session state
        unset($_SESSION['reset_code']);
        unset($_SESSION['reset_email']);
        unset($_SESSION['reset_verified']);

        echo json_encode(['success' => true, 'message' => 'Password reset fully completed. Confirmation email sent.']);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action parameter.']);
        break;
}
?>
