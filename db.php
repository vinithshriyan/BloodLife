<?php

$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USERNAME') ?: 'root';
$pass = getenv('DB_PASSWORD') ?: '';
$db   = getenv('DB_DATABASE') ?: 'bloodlife_db';
$port = getenv('DB_PORT') ?: 3306;

$conn = mysqli_init();

if (!$conn) {
    die("MySQL initialization failed.");
}

mysqli_options($conn, MYSQLI_OPT_CONNECT_TIMEOUT, 10);

$connected = mysqli_real_connect(
    $conn,
    $host,
    $user,
    $pass,
    $db,
    (int)$port
);

if (!$connected) {
    error_log("Database connection failed: " . mysqli_connect_error());
    die("Database connection failed.");
}

mysqli_set_charset($conn, "utf8mb4");
?>