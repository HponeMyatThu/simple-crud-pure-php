<?php
echo json_encode([
    "message" => "PHP CRUD API is running",
    "endpoints" => [
        "POST /api/create.php",
        "GET /api/read.php",
        "PUT /api/update.php",
        "DELETE /api/delete.php"
    ]
]);
