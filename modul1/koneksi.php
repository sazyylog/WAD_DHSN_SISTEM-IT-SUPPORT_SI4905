<?php

$host = "localhost";
$user = "root";       
$pass = "";           
$db   = "db_aset";    

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $koneksi = new mysqli($host, $user, $pass, $db);
    $koneksi->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    die("Koneksi database gagal. Periksa pengaturan di koneksi.php.");
}
