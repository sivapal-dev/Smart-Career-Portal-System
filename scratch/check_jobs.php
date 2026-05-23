<?php
include 'config/db_config.php';
$res = mysqli_query($conn, "SELECT * FROM jobs");
if ($res) {
    while ($row = mysqli_fetch_assoc($res)) {
        echo "ID: " . $row['id'] . "\n";
        echo "  Title: " . $row['title'] . "\n";
        echo "  Dept: " . $row['dept'] . "\n";
        echo "  Location: " . $row['location'] . "\n";
        echo "  Type: " . $row['type'] . "\n";
        echo "  Exp: " . $row['exp'] . "\n";
        echo "  CTC: " . $row['ctc'] . "\n";
        echo "  Status: " . $row['status'] . "\n";
        echo "---------------------------\n";
    }
} else {
    echo "Error: " . mysqli_error($conn) . "\n";
}
?>
