<?php

$isLocal = false;

$serverName = $_SERVER['SERVER_NAME'] ?? '';
$serverAddr = $_SERVER['SERVER_ADDR'] ?? '';
$remoteAddr = $_SERVER['REMOTE_ADDR'] ?? '';

if (PHP_SAPI === 'cli') {
    $isLocal = true;
} elseif (
    in_array($serverName, ['localhost', '127.0.0.1', '::1'], true) ||
    in_array($serverAddr, ['127.0.0.1', '::1'], true) ||
    in_array($remoteAddr, ['127.0.0.1', '::1'], true)
) {
    $isLocal = true;
}

$localConfig = [
    'host' => 'localhost',
    'user' => 'root',
    'pass' => '',
    'dbname' => 'mysql',
];

$prodConfig = [
    'host' => 'sql211.infinityfree.com',
    'user' => 'if0_42891965',
    'pass' => 'aThHnnlT7Ti',
    'dbname' => 'if0_42891965_tokmusical',
];

$config = $isLocal ? $localConfig : $prodConfig;

$host = $config['host'];
$dbname = $config['dbname'];
$user = $config['user'];
$pass = $config['pass'];

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Erro na conexão: ' . $e->getMessage());
}