<?php
$host = "127.0.0.1";
$user = "root";
$password = "1823@G@s"; // if your MySQL root user has a password, replace this value
$database = "blood_donation";

mysqli_report(MYSQLI_REPORT_OFF);
$conn = @mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    $error = mysqli_connect_error();
    die("<div class='alert alert-danger m-4'><strong>Database Connection Failed:</strong> " . htmlspecialchars($error) . "<br>Please verify your MySQL credentials in db_connect.php.</div>");
}
?>
