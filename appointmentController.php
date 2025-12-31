<?php
include 'db_connect.php';
// Now $conn is available for queries
$sql = "SELECT * FROM appointments";
$result = $conn->query($sql);
?>
