<?php
header("Content-Type: application/json");

$host = "127.0.0.1";
$db   = "default";
$user = "root";
$pass = "root";

try {
    $pdo = new PDO(
        "mysql:host=$host;port=3306;dbname=$db;charset=utf8mb4",
        $user,
        $pass
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo json_encode(["status" => "DB connected"]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "error" => "Database connection failed",
        "debug" => $e->getMessage()
    ]);
    exit;
}
