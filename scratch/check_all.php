<?php
include 'config/db_config.php';

echo "=== CANDIDATE APPLICATIONS (candidate_applications) ===\n";
$res = mysqli_query($conn, 'SELECT * FROM candidate_applications');
if ($res) {
    while ($row = mysqli_fetch_assoc($res)) {
        echo "ID: " . $row['id'] . "\n";
        echo "  Name: " . $row['name'] . "\n";
        echo "  Email: " . $row['email'] . "\n";
        echo "  Job ID: " . $row['job_id'] . "\n";
        echo "  Job Title: " . $row['job_title'] . "\n";
        echo "  Exp: " . $row['experience'] . "\n";
        echo "  CCTC: " . $row['current_ctc'] . "\n";
        echo "  ECTC: " . $row['expected_ctc'] . "\n";
        echo "  Status: " . $row['status'] . "\n";
        echo "  Created At: " . $row['created_at'] . "\n";
        echo "---------------------------------\n";
    }
} else {
    echo "Query failed: " . mysqli_error($conn) . "\n";
}

echo "\n=== RESUME DETAILS (resume_details) ===\n";
$res2 = mysqli_query($conn, 'SELECT * FROM resume_details');
if ($res2) {
    while ($row = mysqli_fetch_assoc($res2)) {
        echo "ID: " . $row['id'] . "\n";
        echo "  Name: " . $row['name'] . "\n";
        echo "  Email: " . $row['email'] . "\n";
        echo "  Job ID: " . $row['job_id'] . "\n";
        echo "  Job Title: " . $row['job_title'] . "\n";
        echo "  Exp: " . $row['experience'] . "\n";
        echo "  CCTC: " . $row['current_ctc'] . "\n";
        echo "  ECTC: " . $row['expected_ctc'] . "\n";
        echo "  Status: " . $row['status'] . "\n";
        echo "  Created At: " . $row['created_at'] . "\n";
        echo "---------------------------------\n";
    }
} else {
    echo "Query failed: " . mysqli_error($conn) . "\n";
}
?>
