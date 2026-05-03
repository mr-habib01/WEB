<?php
// config/database.php — শুধু এই 4টা value পরিবর্তন করো
$host   = 'localhost';
$dbname = 'ice_department';
$user   = 'root';
$pass   = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('<h2>⚠️ Database Connection Failed</h2><p>' . htmlspecialchars($e->getMessage()) . '</p>');
}
