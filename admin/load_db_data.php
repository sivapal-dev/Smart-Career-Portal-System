<?php
// load_db_data.php
include("..\config/db_config.php");

// Query all jobs from database
$jobs_res = mysqli_query($conn, "SELECT * FROM jobs ORDER BY title ASC");
$db_jobs = [];
if ($jobs_res) {
    while($row = mysqli_fetch_assoc($jobs_res)) {
        // Ensure exp and openings are integers
        $row['exp'] = (int)$row['exp'];
        $row['openings'] = (int)$row['openings'];
        $db_jobs[] = $row;
    }
}

// Query all candidates from database
$cands_res = mysqli_query($conn, "SELECT * FROM candidate_applications ORDER BY id DESC");
$db_candidates = [];
if ($cands_res) {
    while($row = mysqli_fetch_assoc($cands_res)) {
        // Map skills string to array
        $skills_str = $row['skills'];
        $skills_arr = [];
        if (!empty($skills_str)) {
            $skills_arr = array_map('trim', explode(',', $skills_str));
        }
        
        $db_candidates[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'email' => $row['email'],
            'phone' => $row['phone'],
            'jobId' => $row['job_id'],
            'location' => $row['current_location'],
            'exp' => (float)$row['experience'],
            'cctc' => (float)$row['current_ctc'],
            'ectc' => (float)$row['expected_ctc'],
            'notice' => $row['notice_period'],
            'status' => $row['status'],
            'skills' => $skills_arr,
            'summary' => !empty($row['cover_letter']) ? $row['cover_letter'] : "No cover letter provided.",
            'appliedAt' => strtotime($row['created_at']) * 1000, // JS timestamp in milliseconds
            'uploadFile' => !empty($row['upload_file']) ? $row['upload_file'] : '',
            'interview_date' => !empty($row['interview_date']) ? $row['interview_date'] : null,
            'interview_time' => !empty($row['interview_time']) ? $row['interview_time'] : null
        ];
    }
}
?>
