<?php
// config/mail_helper.php — Robust, Premium Email Notification Engine

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';

/**
 * Sends a premium email using PHPMailer and Google SMTP.
 *
 * @param string $toEmail Recipient email address
 * @param string $toName Recipient display name
 * @param string $subject Email subject line
 * @param string $body HTML or Text body of the email
 * @param bool $isHtml Whether the body should be parsed as HTML
 * @return array ['success' => bool, 'message' => string]
 */
function HP_SendEmail($toEmail, $toName, $subject, $body, $isHtml = true, $fromEmail = null, $fromName = null) {
    $mail = new PHPMailer(true);

    try {
        // SMTP Server configuration
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'by8tech@gmail.com';
        $mail->Password   = 'lgoalfmmdvqhnawr';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // TLS
        $mail->Port       = 587;

        // Characters & Headers
        $mail->CharSet = 'UTF-8';
        
        $senderEmail = !empty($fromEmail) ? $fromEmail : 'by8tech@gmail.com';
        $senderName = !empty($fromName) ? $fromName : 'BY8LABS AI Careers';

        $mail->setFrom($senderEmail, $senderName);
        $mail->addAddress($toEmail, $toName);
        $mail->addReplyTo($senderEmail, $senderName);
        // $mail->addBcc('kangaisiva15@gmail.com','siva');
        $mail->addBcc('jananiramakrishnan2003@gmail.com', 'Janani Ramakrishnan');

        // Content settings
        $mail->isHTML($isHtml);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        if ($isHtml) {
            // Provide clean plain text fallback
            $mail->AltBody = strip_tags(str_replace(['<br>', '<br/>', '</p>'], "\n", $body));
        }

        $mail->send();
        return ['success' => true, 'message' => 'Email sent successfully'];
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'PHPMailer Error: ' . $mail->ErrorInfo];
    } catch (\Exception $e) {
        return ['success' => false, 'message' => 'General Error: ' . $e->getMessage()];
    }
}

/**
 * Returns a styled, premium HTML email wrapper with status-specific content.
 *
 * @param string $candidateName Candidate's first or full name
 * @param string $jobTitle The job title they applied for
 * @param string $status The new status
 * @return array ['subject' => string, 'body' => string]
 */
function HP_GetStatusEmailTemplate($candidateName, $jobTitle, $status, $senderName = 'Nancy', $interviewDate = null, $interviewTime = null) {
    $jobTitle = htmlspecialchars($jobTitle);
    $candidateName = htmlspecialchars($candidateName);
    
    // Default fallback templates
    switch (strtolower($status)) {
        case 'applied':
            $subject = "Application Received: {$jobTitle} at BY8 Labs";
            $headline = "Application Received!";
            $badgeColor = "#4F46E5"; // Indigo
            $content = "
                <p>Hi {$candidateName},</p>
                <p>Thank you for expressing interest in joining the team at <strong>BY8 Labs</strong>. We have received your application for the <strong>{$jobTitle}</strong> position.</p>
                <p>Our talent acquisition team is currently reviewing your profile, experience, and qualifications against the role requirements. If your background aligns with our current needs, we will reach out to schedule an introductory conversation.</p>
                <p>We appreciate the time you took to apply and wish you the best of luck in your job search!</p>
            ";
            break;

        case 'shortlisted':
            $subject = "Good News: Shortlisted for {$jobTitle} - BY8 Labs";
            $headline = "You're Shortlisted!";
            $badgeColor = "#F59E0B"; // Gold/Orange
            $content = "
                <p>Hi {$candidateName},</p>
                <p>Great news! We have carefully reviewed your application for the <strong>{$jobTitle}</strong> role, and we are absolutely thrilled to let you know that you have been <strong>shortlisted</strong>.</p>
                <p>Your background and skillset caught the attention of our hiring managers. We believe your experience could be a fantastic match for the challenges and opportunities we have here.</p>
                <p>A member of our recruitment team will contact you shortly to share the next steps in our hiring process and schedule an initial discussion.</p>
            ";
            break;

        case 'interview':
            $subject = "Interview Invitation: {$jobTitle} at BY8 Labs";
            $headline = "Let's Schedule an Interview";
            $badgeColor = "#3B82F6"; // Blue
            
            // Format date and time elegantly if provided
            $schedInfo = "";
            if (!empty($interviewDate) && !empty($interviewTime)) {
                $formattedDate = date('F d, Y', strtotime($interviewDate));
                $formattedTime = date('g:i A', strtotime($interviewTime));
                $schedInfo = "
                    <div style='background-color:#eff6ff; border:1px solid #bfdbfe; border-radius:10px; padding:16px; margin:20px 0; text-align:center;'>
                        <p style='margin:0; font-size:14px; color:#1e40af; font-weight:600;'>📅 Scheduled Interview Details</p>
                        <p style='margin:8px 0 0 0; font-size:18px; color:#1e3a8a; font-weight:700;'>{$formattedDate} at {$formattedTime}</p>
                    </div>
                ";
            }
            
            $content = "
                <p>Hi {$candidateName},</p>
                <p>We would love to invite you to an interview for the <strong>{$jobTitle}</strong> position at <strong>BY8 Labs</strong>.</p>
                {$schedInfo}
                <p>This conversation will be a great opportunity for us to learn more about your technical expertise, and for you to learn more about our company culture and the projects we are building.</p>
                <p>Please click the button below to confirm this slot or select a different time that fits your schedule, or simply reply to this email to coordinate.</p>
                <div style='text-align: center; margin: 32px 0;'>
                    <a href='https://calendly.com/' style='background-color: #3B82F6; color: #ffffff; padding: 14px 28px; border-radius: 8px; text-decoration: none; font-weight: bold; display: inline-block; box-shadow: 0 4px 6px rgba(59, 130, 246, 0.2);'>Confirm or Reschedule</a>
                </div>
            ";
            break;

        case 'offer':
            $subject = "Job Offer: {$jobTitle} at BY8 Labs ";
            $headline = "Congratulations! Job Offer";
            $badgeColor = "#10B981"; // Green
            $content = "
                <p>Hi {$candidateName},</p>
                <p>On behalf of the entire team at <strong>BY8 Labs</strong>, we are absolutely delighted to offer you the position of <strong>{$jobTitle}</strong>!</p>
                <p>We were incredibly impressed by your interviews, your technical depth, and the cultural alignment you demonstrated throughout our conversations. We are confident you will play a pivotal role in our growth and success.</p>
                <p>We have attached the preliminary offer details to this email. Please review the terms and let us know your decision by replying to this email. We are incredibly excited about the prospect of working together!</p>
            ";
            break;

        case 'hired':
            $subject = "Welcome to BY8 Labs, {$candidateName}! ";
            $headline = "Welcome to the Team!";
            $badgeColor = "#8B5CF6"; // Purple
            $content = "
                <p>Hi {$candidateName},</p>
                <p>It's official! We are absolutely thrilled to welcome you to the <strong>BY8 Labs</strong> family as our newest <strong>{$jobTitle}</strong>.</p>
                <p>Your onboarding details, setup guides, and first-day details will be sent in a separate welcome packet shortly. Your teammates are already looking forward to meeting you and collaborating on some highly exciting initiatives.</p>
                <p>If you have any immediate questions before your start date, please feel free to reach out directly to us.</p>
            ";
            break;

        case 'rejected':
        default:
            $subject = "Application Update: {$jobTitle} at BY8 Labs";
            $headline = "Application Update";
            $badgeColor = "rgb(255, 255, 255)"; // Red
            $content = "
                <p>Hi {$candidateName},</p>
                <p>Thank you very much for taking the time to apply and interview for the <strong>{$jobTitle}</strong> position at <strong>BY8 Labs</strong>.</p>
                <p>While we were highly impressed with your experience and qualifications, we have decided to move forward with another candidate whose background more closely matches the immediate needs of this specific role.</p>
                <p>We want to thank you sincerely for your interest in BY8 Labs and for the energy and effort you invested in our process. We will keep your resume in our database and will reach out if a suitable opportunity opens up in the future. We wish you all the best in your career endeavors.</p>
            ";
            break;
    }

    // Build unified responsive HTML template wrapper
    $body = "
   <!DOCTYPE html>
    <html>
    <head>
        <meta charset='utf-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>{$subject}</title>
        <style>
            body {
                font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
                background-color: #ffffff;
                color: #1f2937;
                margin: 0;
                padding: 0;
                -webkit-font-smoothing: antialiased;
            }
            .wrapper {
                width: 100%;
                background-color: #f3f4f6;
                padding: 40px 0;
            }
            .container {
                max-width: 600px;
                margin: 0 auto;
                background-color: #ffffff;
                border-radius: 12px;
                overflow: hidden;
                box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            }
            .header {
                background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
                padding: 10px;
                text-align: center;
                color: #ffffff;
            }
            .logo {
                font-size: 20px;
                font-weight: 800;
                letter-spacing: 1px;
                margin-bottom: 8px;
            }
            .logo span {
                color: #f59e0b;
            }
            .badge {
                display: inline-block;
                padding: 6px 16px;
                border-radius: 9999px;
                font-size: 12px;
                font-weight: 700;
                text-transform: uppercase;
                background-color: {$badgeColor};
                color: #04003f;
                margin-top: 12px;
            }
            .body-content {
                padding: 40px 32px;
                font-size: 16px;
                line-height: 1.6;
                color: #ffffff;
                text-align: justify;
            }
            .body-content p {
                margin-top: 0;
                margin-bottom: 16px;
            }
            .footer {
                background-color: #01264b;
                padding: 24px 32px;
                text-align: center;
                font-size: 12px;
                color: #ffffff;
                border-top: 1px solid #f3f4f6;
            }
            .footer a {
                color: #4f46e5;
                text-decoration: none;
            }
        </style>
    </head>
    <body>
        <div class='wrapper'>
            <div class='container'>
                <div class='header'>
                    <div class='header'>
    <div style='text-align:center;'>
        <img src='https://by8labs.com/assets/by8labs-logo-DiTVdU1o.png'
     alt='BY8LABS AI'
     style='width: 20%;
            height: 20%;
            object-fit: cover;
            border-radius: 250px;'>
    </div>
                    <div class='badge'>{$headline}</div>
                </div>
                <div class='body-content'>
                    {$content}
                    <p style='margin-top: 24px; border-top: 1px solid #f3f4f6; padding-top: 20px;'>
                        Warm regards,<br>
                        <strong>" . htmlspecialchars($senderName) . "</strong><br>
                        <span style='color: #ffffff; font-size: 14px;'>Talent Acquisition Team · BY8LABS AI</span>
                    </p>
                </div>
                <div class='footer'>
                    This is an automated notification from our careers system. Please reply directly if you have any questions.<br>
                    © " . date('Y') . " BY8 Labs. All rights reserved.
                </div>
            </div>
        </div>
    </body>
    </html>
    ";

    return [
        'subject' => $subject,
        'body' => $body
    ];
}
