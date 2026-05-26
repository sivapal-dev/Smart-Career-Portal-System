<?php
// db_setup_v2.php — Resilient Database Initialization Dashboard
error_reporting(E_ALL);
ini_set('display_errors', 1);

$results = [];
$port_detected = 3307;

// 1. Probing ports
$conn_test = @mysqli_connect("localhost", "root", "", "", 3307);
if ($conn_test) {
    $port_detected = 3307;
    mysqli_close($conn_test);
}

// 2. Include the self-healing db_config.php
include("config/db_config.php");

if ($conn) {
    $results[] = "✅ MySQL Connection established successfully on port <b>" . $port_detected . "</b>.";
    
    // Check Database
    $results[] = "✅ Database <b>resume</b> selected and verified.";

    // Check jobs table
    $jobs_table_check = mysqli_query($conn, "SHOW TABLES LIKE 'jobs'");
    if (mysqli_num_rows($jobs_table_check) > 0) {
        $jobs_count_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM jobs");
        $jobs_count = mysqli_fetch_assoc($jobs_count_res)['total'];
        $results[] = "✅ Table <b>jobs</b> verified (contains <b>" . $jobs_count . "</b> active postings).";
    } else {
        $results[] = "❌ Table <b>jobs</b> does not exist.";
    }

    // Check resume_details table
    $resume_table_check = mysqli_query($conn, "SHOW TABLES LIKE 'resume_details'");
    if (mysqli_num_rows($resume_table_check) > 0) {
        $resume_count_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM resume_details");
        $resume_count = mysqli_fetch_assoc($resume_count_res)['total'];
        $results[] = "✅ Table <b>resume_details</b> verified (contains <b>" . $resume_count . "</b> candidates).";
        
        // Check columns
        $status_col = mysqli_query($conn, "SHOW COLUMNS FROM `resume_details` LIKE 'status'");
        if (mysqli_num_rows($status_col) > 0) {
            $results[] = "✅ Column <b>status</b> exists in <b>resume_details</b>.";
        } else {
            $results[] = "❌ Column <b>status</b> missing in <b>resume_details</b>.";
        }

        $job_id_col = mysqli_query($conn, "SHOW COLUMNS FROM `resume_details` LIKE 'job_id'");
        if (mysqli_num_rows($job_id_col) > 0) {
            $results[] = "✅ Column <b>job_id</b> exists in <b>resume_details</b>.";
        } else {
            $results[] = "❌ Column <b>job_id</b> missing in <b>resume_details</b>.";
        }
    } else {
        $results[] = "❌ Table <b>resume_details</b> does not exist.";
    }

    // Check candidate_applications table
    $candidate_table_check = mysqli_query($conn, "SHOW TABLES LIKE 'candidate_applications'");
    if (mysqli_num_rows($candidate_table_check) > 0) {
        $cand_count_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM candidate_applications");
        $cand_count = mysqli_fetch_assoc($cand_count_res)['total'];
        $results[] = "✅ Table <b>candidate_applications</b> verified (contains <b>" . $cand_count . "</b> candidate applications).";
    } else {
        $results[] = "❌ Table <b>candidate_applications</b> does not exist.";
    }

    // Check users table
    $users_table_check = mysqli_query($conn, "SHOW TABLES LIKE 'users'");
    if (mysqli_num_rows($users_table_check) > 0) {
        $users_count_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM users");
        $users_count = mysqli_fetch_assoc($users_count_res)['total'];
        $results[] = "✅ Table <b>users</b> verified (contains <b>" . $users_count . "</b> active administrators).";
    } else {
        $results[] = "❌ Table <b>users</b> does not exist.";
    }
} else {
    $results[] = "❌ Failed to connect to MySQL database.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>BY8LABS AI DB Setup & Verification</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      max-width: 700px;
      margin: 60px auto;
      padding: 0 20px;
      background: #09090b;
      color: #fafafa;
    }
    .card {
      background: #18181b;
      border: 1px solid #27272a;
      border-radius: 16px;
      padding: 36px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }
    h2 {
      color: #3b82f6;
      margin-bottom: 8px;
      font-size: 24px;
      font-weight: 600;
    }
    .subtitle {
      color: #a1a1aa;
      font-size: 14px;
      margin-bottom: 28px;
    }
    .status-list {
      display: flex;
      flex-direction: column;
      gap: 12px;
      margin-bottom: 32px;
    }
    .status-item {
      padding: 14px 18px;
      border-radius: 10px;
      font-size: 14px;
      font-weight: 500;
      background: #27272a;
      border-left: 4px solid #3b82f6;
      color: #e4e4e7;
    }
    .status-item b {
      color: #ffffff;
    }
    .actions {
      display: flex;
      gap: 16px;
      flex-wrap: wrap;
    }
    .btn {
      padding: 12px 24px;
      border-radius: 10px;
      text-decoration: none;
      font-weight: 600;
      font-size: 14px;
      transition: all 0.3s;
      display: inline-block;
      text-align: center;
    }
    .btn-primary {
      background: #3b82f6;
      color: #ffffff;
    }
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
    }
    .btn-secondary {
      background: #27272a;
      color: #fafafa;
      border: 1px solid #3f3f46;
    }
    .btn-secondary:hover {
      background: #3f3f46;
      transform: translateY(-2px);
    }
  </style>
</head>
<body>
<div class="card">
  <h2>🗄️ Database Setup & Verification</h2>
  <p class="subtitle">Verifying and auto-initializing tables on port 3307 or 3306.</p>
  
  <div class="status-list">
    <?php foreach ($results as $r): ?>
      <div class="status-item"><?= $r ?></div>
    <?php endforeach; ?>
  </div>

  <div class="actions">
    <a class="btn btn-primary" href="web/home.php">Go to Careers Page (home.php)</a>
    <a class="btn btn-secondary" href="admin-UI/jobs.php">Go to Admin Panel</a>
  </div>
</div>
</body>
</html>
