<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: DELETE, OPTIONS");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

include "../db.php";

$id = $_GET['id'] ?? null;

if (!$id) {
    echo json_encode([
        "message" => false,
        "error" => "Missing request id"
    ]);
    exit();
}

$deleted = $db->delete("requests", ["id" => $id], 1);

echo json_encode([
    "message" => $deleted ? true : false
]);