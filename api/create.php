<?php
require "../config/database.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data["name"], $data["email"])) {
    http_response_code(400);
    echo json_encode(["error" => "Name and email required"]);
    exit;
}

$sql = "INSERT INTO users (name, email) VALUES (:name, :email)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ":name" => $data["name"],
    ":email" => $data["email"]
]);

echo json_encode([
    "message" => "User created",
    "id" => $pdo->lastInsertId()
]);
