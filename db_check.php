<?php
include("config/db_config.php");
$result = mysqli_query($conn, "SELECT * FROM candidate_applications ORDER BY id DESC LIMIT 5");
echo "<h2>Last 5 Records (candidate_applications):</h2>";
echo "<table border='1'><tr><th>ID</th><th>Name</th><th>Email</th><th>File</th><th>Created</th></tr>";
while($row = mysqli_fetch_assoc($result)) {
    echo "<tr><td>" . htmlspecialchars($row['id']) . "</td><td>" . htmlspecialchars($row['name']) . "</td><td>" . htmlspecialchars($row['email']) . "</td><td>" . htmlspecialchars($row['upload_file']) . "</td><td>" . htmlspecialchars($row['created_at']) . "</td></tr>";
}
echo "</table>";
?>
