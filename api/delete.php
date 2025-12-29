<?php
require "../config/database.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data["id"])) {
    http_response_code(400);
    echo json_encode(["error" => "User ID required"]);
    exit;
}

$stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
$stmt->execute([":id" => $data["id"]]);

echo json_encode(["message" => "User deleted"]);
