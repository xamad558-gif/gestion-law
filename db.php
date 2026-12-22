<?php
require_once __DIR__ . '/demo-assets.php';
$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "gestion_law_db";
$port       = (int) (getenv('GESTION_LAW_DB_PORT') ?: 3306);

$conn = mysqli_connect($servername, $username, $password, $database, $port);

if (!$conn) {
    die("Ошибка подключения к БД: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>
