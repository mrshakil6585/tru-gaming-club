<?php
// database connection (MAMP default settings)
$db_host = '127.0.0.1';
$db_port = 8889;
$db_user = 'root';
$db_pass = 'root';
$db_name = 'tru_gaming';

// make mysqli throw exceptions so errors don't fail silently
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name, $db_port);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    die('Could not connect to the database.');
}