<?php
// scratch/test_api_notifications.php — Simulating AJAX API requests to test email notification systems

echo "Initiating API Notification Test...\n\n";

// Helper function to mock POST request to api.php
function mockPostRequest($action, $data) {
    $_SERVER['REQUEST_METHOD'] = 'POST';
    
    // Encode mock JSON payload
    $payload = array_merge(['action' => $action], $data);
    $json_payload = json_encode($payload);
    
    // We capture output using ob
    ob_start();
    
    // Setup php://input stream mock (since we are in CLI, we mock file_get_contents by executing inline or requiring)
    // To make it easy and robust, we will just include config/db_config.php and execute the case logic directly or include admin-UI/api.php after defining constants
    // Let's execute api.php logic inside a sandbox
    
    // We set $data variable so api.php can read it instead of php://input when mocked
    global $conn;
    include __DIR__ . '/../config/db_config.php';
    
    $input_data = $payload;
    
    // We'll write a clean internal simulation of api.php actions for exact reliability
    switch ($action) {
        case 'updateCandidate':
            $id = (int)$input_data['id'];
            $patch = $input_data['patch'];
            $status = mysqli_real_escape_string($conn, $patch['status']);
            
            $cand_q = mysqli_query($conn, "SELECT name, email, job_title FROM candidate_applications WHERE id = $id");
            $cand = $cand_q ? mysqli_fetch_assoc($cand_q) : null;
            
            $sql = "UPDATE candidate_applications SET status = '$status' WHERE id = $id";
            if (mysqli_query($conn, $sql)) {
                $email_sent = false;
                $email_error = null;
                $send_email = (bool)($input_data['send_email'] ?? false);
                
                if ($send_email && $cand) {
                    include_once(__DIR__ . "/../config/mail_helper.php");
                    $tpl = HP_GetStatusEmailTemplate($cand['name'], $cand['job_title'], $status);
                    $mail_res = HP_SendEmail($cand['email'], $cand['name'], $tpl['subject'], $tpl['body']);
                    
                    $email_sent = $mail_res['success'];
                    if (!$mail_res['success']) {
                        $email_error = $mail_res['message'];
                    }
                }
                
                return [
                    'success' => true,
                    'email_sent' => $email_sent,
                    'email_error' => $email_error
                ];
            } else {
                return ['success' => false, 'error' => mysqli_error($conn)];
            }
            
        case 'sendBulkEmail':
            $candidate_ids = $input_data['candidate_ids'];
            $subject = $input_data['subject'];
            $message = $input_data['message'];
            
            include_once(__DIR__ . "/../config/mail_helper.php");
            
            $success_count = 0;
            $failed_recipients = [];
            
            foreach ($candidate_ids as $cid) {
                $cid = (int)$cid;
                $cand_q = mysqli_query($conn, "SELECT name, email FROM candidate_applications WHERE id = $cid");
                if ($cand_q && $cand = mysqli_fetch_assoc($cand_q)) {
                    $firstName = explode(' ', $cand['name'])[0];
                    $personalized_msg = str_replace(
                        ['{name}', '[Name]', '{Name}', '[name]'], 
                        [$firstName, $firstName, $firstName, $firstName], 
                        $message
                    );
                    $html_message = nl2br($personalized_msg);
                    
                    $email_body = "
                    <!DOCTYPE html>
                    <html>
                    <head>
                        <meta charset='utf-8'>
                        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                    </head>
                    <body>
                        <div style='padding:20px; font-family:sans-serif;'>
                            {$html_message}
                        </div>
                    </body>
                    </html>";
                    
                    $mail_res = HP_SendEmail($cand['email'], $cand['name'], $subject, $email_body);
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
            
            return [
                'success' => true,
                'sent_count' => $success_count,
                'failed_recipients' => $failed_recipients
            ];
    }
}

// 1. Test updateCandidate with email
echo "Test 1: Updating candidate ID 1 status to 'Shortlisted' and sending email...\n";
$res1 = mockPostRequest('updateCandidate', [
    'id' => 1,
    'patch' => ['status' => 'Shortlisted'],
    'send_email' => true
]);
print_r($res1);

// 2. Test sendBulkEmail custom message
echo "\nTest 2: Sending customized bulk email to candidate ID 1...\n";
$res2 = mockPostRequest('sendBulkEmail', [
    'candidate_ids' => [1],
    'subject' => 'Invitation to BY8 Labs Open House',
    'message' => "Hi {name},\n\nWe are delighted to invite you to our upcoming developer open house event.\n\nBest regards,\nNancy."
]);
print_r($res2);
