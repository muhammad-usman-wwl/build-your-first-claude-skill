<?php
// Database connection for the QuickNotes API demo (PDO).
$host = '127.0.0.1';
$port = 3310;
$db   = 'quicknotes';
$user = 'demo';
$pass = 'demo1234';

$pdo = new PDO(
    "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4",
    $user,
    $pass,
    [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]
);
