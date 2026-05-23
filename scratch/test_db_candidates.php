<?php
include("../config/db_config.php");

$res = mysqli_query($conn, "SELECT id, name, email, job_id, job_title, experience, current_ctc, expected_ctc, status FROM candidate_applications ORDER BY id DESC");
echo "<h2>Candidate Applications</h2>";
echo "<table border='1'>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Job ID</th>
<th>Job Title</th>
<th>Experience</th>
<th>Current CTC</th>
<th>Expected CTC</th>
<th>Status</th>
</tr>";

while ($row = mysqli_fetch_assoc($res)) {
    echo "<tr>
    <td>{$row['id']}</td>
    <td>" . htmlspecialchars($row['name']) . "</td>
    <td>" . htmlspecialchars($row['email']) . "</td>
    <td>" . htmlspecialchars($row['job_id']) . "</td>
    <td>" . htmlspecialchars($row['job_title']) . "</td>
    <td>" . htmlspecialchars($row['experience']) . "</td>
    <td>" . htmlspecialchars($row['current_ctc']) . "</td>
    <td>" . htmlspecialchars($row['expected_ctc']) . "</td>
    <td>" . htmlspecialchars($row['status']) . "</td>
    </tr>";
}
echo "</table>";
?>
