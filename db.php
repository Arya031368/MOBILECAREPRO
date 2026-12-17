
<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "mobilecare_pro";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $username, $password, $database);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Database connection failed. Check that MySQL is running and the database 'mobilecare_pro' exists.");
}
?>

