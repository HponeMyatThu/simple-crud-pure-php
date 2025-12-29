<?php
require "../config/database.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data["id"], $data["name"], $data["email"])) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid data"]);
    exit;
}

$sql = "UPDATE users 
        SET name = :name, email = :email 
        WHERE id = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ":id" => $data["id"],
    ":name" => $data["name"],
    ":email" => $data["email"]
]);

echo json_encode(["message" => "User updated"]);
