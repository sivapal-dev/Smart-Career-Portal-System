<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 0); // Disable direct display to prevent corrupting JSON output

// Database connection
include(__DIR__ . "/../config/db_config.php");

// Read raw request input (JSON)
$input_raw = file_get_contents('php://input');
$data = json_decode($input_raw, true);

if (!$data || !isset($data['action'])) {
    echo json_encode(['success' => false, 'error' => 'Invalid action or request data']);
    exit;
}

$action = $data['action'];

switch ($action) {
    case 'saveJob':
        if (!isset($data['job'])) {
            echo json_encode(['success' => false, 'error' => 'Missing job data']);
            exit;
        }
        
        $job = $data['job'];
        $id = mysqli_real_escape_string($conn, $job['id']);
        $title = mysqli_real_escape_string($conn, $job['title']);
        $dept = mysqli_real_escape_string($conn, $job['dept']);
        $location = mysqli_real_escape_string($conn, $job['location']);
        $type = mysqli_real_escape_string($conn, $job['type']);
        $exp = (int)$job['exp'];
        $ctc = mysqli_real_escape_string($conn, $job['ctc']);
        
        // Handle fields that might not be set or sent by simple frontends, with safe fallbacks
        $openings = isset($job['openings']) ? (int)$job['openings'] : 1;
        $skills = isset($job['skills']) ? mysqli_real_escape_string($conn, $job['skills']) : '';
        $education = isset($job['education']) ? mysqli_real_escape_string($conn, $job['education']) : '';
        $notice = isset($job['notice']) ? mysqli_real_escape_string($conn, $job['notice']) : 'Immediate';
        $deadline = isset($job['deadline']) && !empty($job['deadline']) ? mysqli_real_escape_string($conn, $job['deadline']) : date('Y-m-d', strtotime('+30 days'));
        $status = isset($job['status']) ? mysqli_real_escape_string($conn, $job['status']) : 'open';
        $resume_upload = isset($job['resume_upload']) ? mysqli_real_escape_string($conn, $job['resume_upload']) : 'Yes';
        $description = isset($job['desc']) ? mysqli_real_escape_string($conn, $job['desc']) : (isset($job['description']) ? mysqli_real_escape_string($conn, $job['description']) : '');
        $roles = isset($job['roles']) ? mysqli_real_escape_string($conn, $job['roles']) : '';

        // Check if job exists
        $check_q = mysqli_query($conn, "SELECT id FROM jobs WHERE id = '$id'");
        if (mysqli_num_rows($check_q) > 0) {
            // Update
            $sql = "UPDATE jobs SET 
                    title = '$title',
                    dept = '$dept',
                    location = '$location',
                    type = '$type',
                    exp = $exp,
                    ctc = '$ctc',
                    openings = $openings,
                    skills = '$skills',
                    education = '$education',
                    notice = '$notice',
                    deadline = '$deadline',
                    status = '$status',
                    resume_upload = '$resume_upload',
                    description = '$description',
                    roles = '$roles'
                    WHERE id = '$id'";
        } else {
            // Insert
            $sql = "INSERT INTO jobs (id, title, dept, location, type, exp, ctc, openings, skills, education, notice, deadline, status, resume_upload, description, roles) 
                    VALUES ('$id', '$title', '$dept', '$location', '$type', $exp, '$ctc', $openings, '$skills', '$education', '$notice', '$deadline', '$status', '$resume_upload', '$description', '$roles')";
        }

        if (mysqli_query($conn, $sql)) {
            echo json_encode(['success' => true, 'job_id' => $id]);
        } else {
            echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
        }
        break;

    case 'deleteJob':
        if (!isset($data['id'])) {
            echo json_encode(['success' => false, 'error' => 'Missing job ID']);
            exit;
        }
        $id = mysqli_real_escape_string($conn, $data['id']);
        $sql = "DELETE FROM jobs WHERE id = '$id'";
        if (mysqli_query($conn, $sql)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
        }
        break;

    case 'updateCandidate':
        if (!isset($data['id']) || !isset($data['patch'])) {
            echo json_encode(['success' => false, 'error' => 'Missing candidate ID or patch data']);
            exit;
        }
        
        $id = (int)$data['id']; // Candidates in candidate_applications use auto-increment int id
        $patch = $data['patch'];
        
        if (isset($patch['status'])) {
            $status = mysqli_real_escape_string($conn, $patch['status']);
            
            // Query candidate details for email notification
            $cand_q = mysqli_query($conn, "SELECT name, email, job_title FROM candidate_applications WHERE id = $id");
            $cand = $cand_q ? mysqli_fetch_assoc($cand_q) : null;
            
            $sql = "UPDATE candidate_applications SET status = '$status'";
            if (isset($patch['interview_date']) && isset($patch['interview_time'])) {
                $int_date = mysqli_real_escape_string($conn, $patch['interview_date']);
                $int_time = mysqli_real_escape_string($conn, $patch['interview_time']);
                $sql .= ", interview_date = '$int_date', interview_time = '$int_time'";
            }
            $sql .= " WHERE id = $id";

            if (mysqli_query($conn, $sql)) {
                $email_sent = false;
                $email_error = null;
                
                $send_email = isset($data['send_email']) ? (bool)$data['send_email'] : (isset($patch['send_email']) ? (bool)$patch['send_email'] : false);
                
                if ($send_email && $cand) {
                    include_once(__DIR__ . "/../config/mail_helper.php");
                    $sender_name = isset($data['sender_name']) ? $data['sender_name'] : 'Nancy';
                    $sender_email = isset($data['sender_email']) ? $data['sender_email'] : 'by8tech@gmail.com';
                    
                    $int_date = isset($patch['interview_date']) ? $patch['interview_date'] : null;
                    $int_time = isset($patch['interview_time']) ? $patch['interview_time'] : null;
                    
                    $tpl = HP_GetStatusEmailTemplate($cand['name'], $cand['job_title'], $status, $sender_name, $int_date, $int_time);
                    $mail_res = HP_SendEmail($cand['email'], $cand['name'], $tpl['subject'], $tpl['body'], true, $sender_email, $sender_name . ' · BY8LABS AI HR');
                    
                    $email_sent = $mail_res['success'];
                    if (!$mail_res['success']) {
                        $email_error = $mail_res['message'];
                    }
                }
                
                echo json_encode([
                    'success' => true,
                    'email_sent' => $email_sent,
                    'email_error' => $email_error
                ]);
            } else {
                echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
            }
        } else {
            echo json_encode(['success' => false, 'error' => 'Only status updates are supported for candidates']);
        }
        break;

    case 'sendBulkEmail':
        if (!isset($data['candidate_ids']) || !isset($data['subject']) || !isset($data['message'])) {
            echo json_encode(['success' => false, 'error' => 'Missing candidate IDs, subject, or message']);
            exit;
        }
        
        $candidate_ids = $data['candidate_ids'];
        $subject = $data['subject'];
        $message = $data['message'];
        
        if (!is_array($candidate_ids) || empty($candidate_ids)) {
            echo json_encode(['success' => false, 'error' => 'Candidate IDs must be a non-empty array']);
            exit;
        }
        
        include_once(__DIR__ . "/../config/mail_helper.php");
        
        $success_count = 0;
        $failed_recipients = [];
        
        foreach ($candidate_ids as $cid) {
            $cid = (int)$cid;
            $cand_q = mysqli_query($conn, "SELECT name, email FROM candidate_applications WHERE id = $cid");
            if ($cand_q && $cand = mysqli_fetch_assoc($cand_q)) {
                // Personalize message: replace placeholder tags with candidate's first name
                $firstName = explode(' ', $cand['name'])[0];
                $personalized_msg = str_replace(
                    ['{name}', '[Name]', '{Name}', '[name]'], 
                    [$firstName, $firstName, $firstName, $firstName], 
                    $message
                );
                
                // Convert newlines to HTML br tags for clean formatting
                $html_message = nl2br($personalized_msg);
                
                // Build a beautiful standard HTML template for custom/bulk emails
                $email_body = "
                <!DOCTYPE html>
                <html>
                <head>
                    <meta charset='utf-8'>
                    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                    <style>
                        body {
                            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
                            background-color: #f3f4f6;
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
                            padding: 32px;
                            text-align: center;
                            color: #ffffff;
                        }
                        .logo {
                            font-size: 20px;
                            font-weight: 800;
                            letter-spacing: 1px;
                        }
                        .logo span {
                            color: #f59e0b;
                        }
                        .body-content {
                            padding: 40px 32px;
                            font-size: 16px;
                            line-height: 1.6;
                            color: #374151;
                        }
                        .footer {
                            background-color: #f9fafb;
                            padding: 24px 32px;
                            text-align: center;
                            font-size: 12px;
                            color: #6b7280;
                            border-top: 1px solid #f3f4f6;
                        }
                    </style>
                </head>
                <body>
                    <div class='wrapper'>
                        <div class='container'>
                            <div class='header'>
                                <div class='logo'>BY8<span>LABS</span> HR</div>
                            </div>
                            <div class='body-content'>
                                {$html_message}
                            </div>
                            <div class='footer'>
                                © " . date('Y') . " BY8 Labs. All rights reserved.
                            </div>
                        </div>
                    </div>
                </body>
                </html>
                ";
                
                $sender_name = isset($data['sender_name']) ? $data['sender_name'] : 'Nancy';
                $sender_email = isset($data['sender_email']) ? $data['sender_email'] : 'kangaisiva15@gmail.com';
                $mail_res = HP_SendEmail($cand['email'], $cand['name'], $subject, $email_body, true, $sender_email, $sender_name . ' · BY8LABS AI HR');
                if ($mail_res['success']) {
                    $success_count++;
                } else {
                    $failed_recipients[] = [
                        'name' => $cand['name'],
                        'email' => $cand['email'],
                        'error' => $mail_res['message']
                    ];
                }
            }
        }
        
        echo json_encode([
            'success' => true,
            'sent_count' => $success_count,
            'failed_recipients' => $failed_recipients
        ]);
        break;

    default:
        echo json_encode(['success' => false, 'error' => 'Unknown action: ' . $action]);
        break;
}

mysqli_close($conn);
?>
