<?php
// config/db_config.php — Highly Resilient & Self-Healing Connection Layer

// 1. Probe ports 3307 and 3306 to connect to MySQL
$port = 3307;
$conn = @mysqli_connect("localhost", "root", "", "", 3307);
if (!$conn) {
    $port = 3306;
    $conn = @mysqli_connect("localhost", "root", "", "", 3306);
}

if (!$conn) {
    die("Database Connection Failed: Could not connect to MySQL on port 3307 or 3306. " . mysqli_connect_error());
}

// 2. Ensure database 'resume' exists
$db_create = mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS `resume` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
if (!$db_create) {
    die("Database Initialization Failed: " . mysqli_error($conn));
}

// 3. Select database 'resume'
if (!mysqli_select_db($conn, "resume")) {
    die("Database Selection Failed: " . mysqli_error($conn));
}

// 4. Ensure 'jobs' table exists
$table_jobs = "CREATE TABLE IF NOT EXISTS `jobs` (
    `id` VARCHAR(50) NOT NULL PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `dept` VARCHAR(100) NOT NULL,
    `location` VARCHAR(100) NOT NULL,
    `type` VARCHAR(50) NOT NULL,
    `exp` INT NOT NULL,
    `ctc` VARCHAR(100) NOT NULL,
    `openings` INT NOT NULL DEFAULT 1,
    `skills` TEXT NOT NULL,
    `education` VARCHAR(255) NOT NULL,
    `notice` VARCHAR(50) NOT NULL,
    `deadline` DATE NOT NULL,
    `status` VARCHAR(20) NOT NULL DEFAULT 'open',
    `resume_upload` VARCHAR(10) NOT NULL DEFAULT 'Yes',
    `description` TEXT NOT NULL,
    `roles` TEXT NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (!mysqli_query($conn, $table_jobs)) {
    die("Jobs Table Creation Failed: " . mysqli_error($conn));
}

// 5. Ensure 'resume_details' table exists
$table_resume = "CREATE TABLE IF NOT EXISTS `resume_details` (
    `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(200) NOT NULL,
    `email` VARCHAR(200) NOT NULL,
    `phone` VARCHAR(20) NOT NULL,
    `job_title` VARCHAR(200) NOT NULL,
    `experience` VARCHAR(100) NOT NULL,
    `relevant_experience` VARCHAR(100) NOT NULL,
    `current_company` VARCHAR(200) NOT NULL,
    `designation` VARCHAR(200) NOT NULL,
    `current_ctc` VARCHAR(100) NOT NULL,
    `expected_ctc` VARCHAR(100) NOT NULL,
    `notice_period` VARCHAR(100) NOT NULL,
    `last_working_day` DATE DEFAULT NULL,
    `last_working_company` VARCHAR(200) DEFAULT NULL,
    `current_location` VARCHAR(150) NOT NULL,
    `qualification` VARCHAR(150) NOT NULL,
    `graduation_year` VARCHAR(20) NOT NULL,
    `linkedin` VARCHAR(255) DEFAULT NULL,
    `portfolio` VARCHAR(255) DEFAULT NULL,
    `skills` TEXT NOT NULL,
    `cover_letter` TEXT DEFAULT NULL,
    `upload_file` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `status` VARCHAR(50) NOT NULL DEFAULT 'Applied',
    `job_id` VARCHAR(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (!mysqli_query($conn, $table_resume)) {
    die("Resume Details Table Creation Failed: " . mysqli_error($conn));
}

// 5b. Ensure 'candidate_applications' table exists
$table_candidate = "CREATE TABLE IF NOT EXISTS `candidate_applications` (
    `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(200) NOT NULL,
    `email` VARCHAR(200) NOT NULL,
    `phone` VARCHAR(20) NOT NULL,
    `job_title` VARCHAR(200) NOT NULL,
    `experience` VARCHAR(100) NOT NULL,
    `relevant_experience` VARCHAR(100) NOT NULL,
    `current_company` VARCHAR(200) NOT NULL,
    `designation` VARCHAR(200) NOT NULL,
    `current_ctc` VARCHAR(100) NOT NULL,
    `expected_ctc` VARCHAR(100) NOT NULL,
    `notice_period` VARCHAR(100) NOT NULL,
    `last_working_day` DATE DEFAULT NULL,
    `last_working_company` VARCHAR(200) DEFAULT NULL,
    `current_location` VARCHAR(150) NOT NULL,
    `qualification` VARCHAR(150) NOT NULL,
    `graduation_year` VARCHAR(20) NOT NULL,
    `linkedin` VARCHAR(255) DEFAULT NULL,
    `portfolio` VARCHAR(255) DEFAULT NULL,
    `skills` TEXT NOT NULL,
    `cover_letter` TEXT DEFAULT NULL,
    `upload_file` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `status` VARCHAR(50) NOT NULL DEFAULT 'Applied',
    `job_id` VARCHAR(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (!mysqli_query($conn, $table_candidate)) {
    die("Candidate Applications Table Creation Failed: " . mysqli_error($conn));
}

// 6. Ensure columns 'status' and 'job_id' exist in 'resume_details'
$check_status = mysqli_query($conn, "SHOW COLUMNS FROM `resume_details` LIKE 'status'");
if (mysqli_num_rows($check_status) == 0) {
    mysqli_query($conn, "ALTER TABLE `resume_details` ADD COLUMN `status` VARCHAR(50) NOT NULL DEFAULT 'Applied'");
}

$check_job_id = mysqli_query($conn, "SHOW COLUMNS FROM `resume_details` LIKE 'job_id'");
if (mysqli_num_rows($check_job_id) == 0) {
    mysqli_query($conn, "ALTER TABLE `resume_details` ADD COLUMN `job_id` VARCHAR(50) DEFAULT NULL");
}

// 7. Ensure columns 'interview_date' and 'interview_time' exist in 'candidate_applications'
$check_interview_date = mysqli_query($conn, "SHOW COLUMNS FROM `candidate_applications` LIKE 'interview_date'");
if (mysqli_num_rows($check_interview_date) == 0) {
    mysqli_query($conn, "ALTER TABLE `candidate_applications` ADD COLUMN `interview_date` DATE DEFAULT NULL");
}

$check_interview_time = mysqli_query($conn, "SHOW COLUMNS FROM `candidate_applications` LIKE 'interview_time'");
if (mysqli_num_rows($check_interview_time) == 0) {
    mysqli_query($conn, "ALTER TABLE `candidate_applications` ADD COLUMN `interview_time` TIME DEFAULT NULL");
}

// 8. Ensure 'users' table exists
$table_users = "CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `notify_email` VARCHAR(150) DEFAULT NULL,
    `password` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (!mysqli_query($conn, $table_users)) {
    die("Users Table Creation Failed: " . mysqli_error($conn));
}

// 9. Ensure default admin user exists
$check_user = mysqli_query($conn, "SELECT id FROM `users` WHERE `email` = 'by8labsai_Hr'");
if (mysqli_num_rows($check_user) == 0) {
    $default_password_hash = password_hash('by8labs@123', PASSWORD_BCRYPT);
    $insert_default = "INSERT INTO `users` (`name`, `email`, `notify_email`, `password`) VALUES ('Nancy', 'by8labsai_Hr', 'kangaisiva15@gmail.com', '$default_password_hash')";
    mysqli_query($conn, $insert_default);
}

?>