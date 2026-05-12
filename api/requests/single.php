<?php
include "../cors.php";
include "../db.php";

$id = $_GET['id'] ?? null;

if (!$id) {
    echo json_encode([
        "message" => false,
        "error" => "Missing request id"
    ]);
    exit();
}

$request = $db->run("SELECT * FROM requests WHERE id = ?", [$id])->fetch(PDO::FETCH_ASSOC);

echo json_encode([
    "request" => $request ?: null
]);