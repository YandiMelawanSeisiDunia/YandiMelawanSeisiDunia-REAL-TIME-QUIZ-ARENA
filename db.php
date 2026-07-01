<?php

$host = "localhost";
$dbname = "real_time_quiz_arena";
$username = "root";
$password = "";

$dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
];

try {
    $pdo = new PDO(
        $dsn,
        $username,
        $password,
        $options
    );

} catch (PDOException $error) {
    error_log(
        "Koneksi database gagal: " .
        $error->getMessage()
    );

    http_response_code(500);

    die(
        "Koneksi database gagal. " .
        "Pastikan MySQL Laragon aktif dan database tersedia."
    );
}