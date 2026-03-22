<?php
// db.php - Database Connection
define('DB_HOST', '127.0.0.1:3307');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'phishing_demo');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function getDBConnection() {
    try {
        $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $conn->set_charset("utf8mb4");
        return $conn;
    } catch (mysqli_sql_exception $e) {
        error_log($e->getMessage()); 
        die("<h3>Database Offline</h3> Please ensure MySQL is running in XAMPP.");
    }
}

$conn = getDBConnection();
?>