<?php
// admin/auth_api.php — Secure Database Authentication & Profile Management API
header('Content-Type: application/json; charset=utf-8');
session_start();

// Database connection
require_once __DIR__ . '/../config/db_config.php';

// Read raw request input (JSON)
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

switch ($action) {
    case 'login':
        $username = isset($data['username']) ? trim($data['username']) : '';
        $password = isset($data['password']) ? $data['password'] : '';

        if (empty($username) || empty($password)) {
            echo json_encode(['success' => false, 'message' => 'Please provide both username and password.']);
            exit;
        }

        $email = mysqli_real_escape_string($conn, $username);
        $query = "SELECT * FROM users WHERE email = '$email'";
        $res = mysqli_query($conn, $query);

        if ($res && $user = mysqli_fetch_assoc($res)) {
            if (password_verify($password, $user['password'])) {
                // Return verified user details to the frontend
                echo json_encode([
                    'success' => true,
                    'message' => 'Login successful.',
                    'user' => [
                        'name' => $user['name'],
                        'email' => $user['email'],
                        'notify_email' => $user['notify_email']
                    ]
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid credentials.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid credentials.']);
        }
        break;

    case 'register':
        $name = isset($data['name']) ? trim($data['name']) : '';
        $username = isset($data['username']) ? trim($data['username']) : '';
        $notifyEmail = isset($data['notifyEmail']) ? trim($data['notifyEmail']) : '';
        $password = isset($data['password']) ? $data['password'] : '';

        if (empty($name) || empty($username) || empty($notifyEmail) || empty($password)) {
            echo json_encode(['success' => false, 'message' => 'All registration fields are required.']);
            exit;
        }

        // Rigorous password strength validation
        if (strlen($password) < 8 || 
            !preg_match('/[A-Za-z]/', $password) || 
            !preg_match('/[0-9]/', $password) || 
            !preg_match('/[^A-Za-z0-9]/', $password)) {
            echo json_encode(['success' => false, 'message' => 'Password is too weak. It must be at least 8 characters long and contain at least one letter, one number, and one special character.']);
            exit;
        }

        $esc_name = mysqli_real_escape_string($conn, $name);
        $esc_username = mysqli_real_escape_string($conn, $username);
        $esc_notifyEmail = mysqli_real_escape_string($conn, $notifyEmail);

        // Check if the username/email is already taken
        $check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$esc_username'");
        if (mysqli_num_rows($check) > 0) {
            echo json_encode(['success' => false, 'message' => 'Username/email is already taken.']);
            exit;
        }

        // Hash the password securely using BCRYPT
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        $insert = "INSERT INTO users (name, email, notify_email, password) VALUES ('$esc_name', '$esc_username', '$esc_notifyEmail', '$hashed_password')";
        if (mysqli_query($conn, $insert)) {
            echo json_encode(['success' => true, 'message' => 'Account created successfully!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to register account: ' . mysqli_error($conn)]);
        }
        break;

    case 'update_profile':
        $current_email = isset($data['current_email']) ? trim($data['current_email']) : '';
        $name = isset($data['name']) ? trim($data['name']) : '';
        $email = isset($data['email']) ? trim($data['email']) : '';
        $notify_email = isset($data['notify_email']) ? trim($data['notify_email']) : '';

        if (empty($current_email) || empty($name) || empty($email) || empty($notify_email)) {
            echo json_encode(['success' => false, 'message' => 'All profile fields are required.']);
            exit;
        }

        $esc_current = mysqli_real_escape_string($conn, $current_email);
        $esc_name = mysqli_real_escape_string($conn, $name);
        $esc_email = mysqli_real_escape_string($conn, $email);
        $esc_notify = mysqli_real_escape_string($conn, $notify_email);

        // Check duplicate if email has changed
        if ($current_email !== $email) {
            $check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$esc_email'");
            if (mysqli_num_rows($check) > 0) {
                echo json_encode(['success' => false, 'message' => 'The new username/email is already taken.']);
                exit;
            }
        }

        $update = "UPDATE users SET name = '$esc_name', email = '$esc_email', notify_email = '$esc_notify' WHERE email = '$esc_current'";
        if (mysqli_query($conn, $update)) {
            echo json_encode(['success' => true, 'message' => 'Profile updated successfully.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update profile: ' . mysqli_error($conn)]);
        }
        break;

    case 'change_password':
        $email = isset($data['email']) ? trim($data['email']) : '';
        $current_password = isset($data['current_password']) ? $data['current_password'] : '';
        $new_password = isset($data['new_password']) ? $data['new_password'] : '';

        if (empty($email) || empty($current_password) || empty($new_password)) {
            echo json_encode(['success' => false, 'message' => 'All password fields are required.']);
            exit;
        }

        // Rigorous password strength validation
        if (strlen($new_password) < 8 || 
            !preg_match('/[A-Za-z]/', $new_password) || 
            !preg_match('/[0-9]/', $new_password) || 
            !preg_match('/[^A-Za-z0-9]/', $new_password)) {
            echo json_encode(['success' => false, 'message' => 'New password is too weak. It must be at least 8 characters long and contain at least one letter, one number, and one special character.']);
            exit;
        }

        $esc_email = mysqli_real_escape_string($conn, $email);
        $query = "SELECT * FROM users WHERE email = '$esc_email'";
        $res = mysqli_query($conn, $query);

        if ($res && $user = mysqli_fetch_assoc($res)) {
            if (password_verify($current_password, $user['password'])) {
                // Hash new password securely
                $hashed_new = password_hash($new_password, PASSWORD_BCRYPT);
                $update = "UPDATE users SET password = '$hashed_new' WHERE email = '$esc_email'";
                if (mysqli_query($conn, $update)) {
                    echo json_encode(['success' => true, 'message' => 'Password updated successfully.']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Failed to update password: ' . mysqli_error($conn)]);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Incorrect current password.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'User not found.']);
        }
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Unknown action: ' . $action]);
        break;
}

mysqli_close($conn);
?>
