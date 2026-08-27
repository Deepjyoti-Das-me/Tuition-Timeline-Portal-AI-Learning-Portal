<?php
session_start();

$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "tuition_timeline";

// Establish connection without database first to check/create it
$conn = new mysqli($db_host, $db_user, $db_pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Select database, if it fails, it might not exist yet
try {
    $conn->select_db($db_name);
} catch (mysqli_sql_exception $e) {
    // We will let init_db.php handle the creation if accessed, or we could redirect there.
    // For now we just silently fail the selection so that init_db can create it.
}
?>
