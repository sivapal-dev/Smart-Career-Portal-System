<?php
include 'config/db_config.php';
echo "--- JOBS IN DATABASE ---\n";
$res = mysqli_query($conn, 'SELECT * FROM jobs');
while ($row = mysqli_fetch_assoc($res)) {
    echo "ID: " . $row['id'] . " | Title: " . $row['title'] . " | Status: " . $row['status'] . "\n";
}

echo "\n--- CANDIDATES IN DATABASE ---\n";
$res = mysqli_query($conn, 'SELECT * FROM candidate_applications ORDER BY id DESC LIMIT 5');
while ($row = mysqli_fetch_assoc($res)) {
    echo "ID: " . $row['id'] . " | Name: " . $row['name'] . " | Job ID: " . $row['job_id'] . " | Job Title: " . $row['job_title'] . "\n";
}
