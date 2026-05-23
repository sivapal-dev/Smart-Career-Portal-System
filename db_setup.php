<?php
// =====================================================
//  DB Setup Script — run ONCE to create DB + table
//  URL: http://localhost/siva/php_project/resume-upload/db_setup.php
//  DELETE this file after running it!
// =====================================================

// Connect WITHOUT selecting a database first
$conn = mysqli_connect("localhost", "root", "", "", 3307);

if (!$conn) {
    die("<b style='color:red'>❌ Connection failed: " . mysqli_connect_error() . "</b>");
}

$results = [];

// 1. Create database
$sql = "CREATE DATABASE IF NOT EXISTS `resume` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql)) {
    $results[] = "✅ Database <b>resume</b> created (or already exists).";
} else {
    $results[] = "❌ Failed to create database: " . $conn->error;
}

// 2. Select the database
$conn->select_db("resume");

// 3. Create table
$sql = "CREATE TABLE IF NOT EXISTS `resume_details` (
    `id`                    INT(11)      NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `name`                  VARCHAR(150) NOT NULL,
    `email`                 VARCHAR(150) NOT NULL,
    `phone`                 VARCHAR(20)  NOT NULL,
    `job_title`             VARCHAR(100) NOT NULL,
    `experience`            VARCHAR(50)  NOT NULL,
    `relevant_experience`   VARCHAR(50)  DEFAULT NULL,
    `current_company`       VARCHAR(150) DEFAULT NULL,
    `designation`           VARCHAR(100) DEFAULT NULL,
    `current_ctc`           VARCHAR(50)  DEFAULT NULL,
    `expected_ctc`          VARCHAR(50)  DEFAULT NULL,
    `notice_period`         VARCHAR(50)  DEFAULT NULL,
    `last_working_day`      DATE         DEFAULT NULL,
    `last_working_company`  VARCHAR(150) DEFAULT NULL,
    `current_location`      VARCHAR(100) DEFAULT NULL,
    `qualification`         VARCHAR(150) DEFAULT NULL,
    `graduation_year`       VARCHAR(10)  DEFAULT NULL,
    `linkedin`              VARCHAR(255) DEFAULT NULL,
    `portfolio`             VARCHAR(255) DEFAULT NULL,
    `skills`                TEXT         DEFAULT NULL,
    `cover_letter`          TEXT         NOT NULL,
    `upload_file`           VARCHAR(255) NOT NULL,
    `created_at`            TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

if ($conn->query($sql)) {
    $results[] = "✅ Table <b>resume_details</b> created (or already exists).";
} else {
    $results[] = "❌ Failed to create table: " . $conn->error;
}

// 4. Show existing rows count
$row = $conn->query("SELECT COUNT(*) AS total FROM resume_details")->fetch_assoc();
$results[] = "📊 Current records in table: <b>" . $row['total'] . "</b>";

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>DB Setup</title>
  <style>
    body { font-family: 'Segoe UI', sans-serif; max-width: 600px; margin: 60px auto; padding: 0 20px; background: #f8fafc; }
    .card { background: #fff; border-radius: 12px; padding: 32px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
    h2 { color: #1e1b4b; margin-bottom: 20px; }
    p { padding: 10px 14px; margin: 8px 0; border-radius: 8px; font-size: 0.95rem; }
    p:has(b:first-child) { background: #f0fdf4; border: 1px solid #bbf7d0; }
    .btn { display: inline-block; margin-top: 24px; padding: 12px 24px; background: #6c63ff;
           color: #fff; border-radius: 8px; text-decoration: none; font-weight: 600; }
    .warn { background: #fef9c3; border: 1px solid #fde68a; color: #92400e; border-radius: 8px;
            padding: 12px 16px; margin-top: 20px; font-size: 0.85rem; }
  </style>
</head>
<body>
<div class="card">
  <h2>🗄️ Database Setup</h2>
  <?php foreach ($results as $r): ?>
    <p><?= $r ?></p>
  <?php endforeach; ?>
  <div class="warn">
    ⚠️ <strong>Security:</strong> Delete this file after setup is complete!<br>
    <code>c:\xampp\htdocs\siva\php_project\resume-upload\db_setup.php</code>
  </div>
  <a class="btn" href="home.php">← Go to Application Form</a>
</div>
</body>
</html>
