<?php
$host   = 'gateway01.ap-southeast-1.prod.aws.tidbcloud.com';
$port   = '4000';
$dbname = 'test';
$user   = '4VPNKgpss5taFsS.root';
$pass   = 'pPbBRFd3e3Iv1uv6';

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
