<?php
$host   = 'TEMPEL_HOST_TIDB_DISINI';
$port   = '4000';
$dbname = 'test';
$user   = 'TEMPEL_USER_TIDB_DISINI';
$pass   = 'TEMPEL_PASSWORD_TIDB_DISINI';

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    Pdo\Mysql::ATTR_SSL_CA       => '/etc/ssl/certs/ca-certificates.crt',
    Pdo\Mysql::ATTR_SSL_VERIFY_SERVER_CERT => false,
];

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    http_response_code(500);
    die('Koneksi database gagal: ' . $e->getMessage());
}
