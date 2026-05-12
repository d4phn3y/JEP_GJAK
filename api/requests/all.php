<?php

include "../cors.php";
include "../db.php";

$method = $_SERVER["REQUEST_METHOD"];
$payload = json_decode(file_get_contents("php://input"), true);

$query = "SELECT * FROM requests WHERE 1=1";
$params = [];

if ($method === "POST") {
    if (isset($payload["category_id"]) && $payload["category_id"] !== "") {
        $query .= " AND category_id = ?";
        $params[] = $payload["category_id"];
    }

    if (isset($payload["search"]) && trim($payload["search"]) !== "") {
        $query .= " AND hospital_name LIKE ?";
        $params[] = "%" . trim($payload["search"]) . "%";
    }
}

$requests = $db->rows($query, $params);

foreach ($requests as $req) {
    $cat = $db->row("SELECT name FROM categories WHERE id = ?", [$req->category_id]);
    $req->category = $cat ? $cat->name : "Unknown";

    $totalDonated = $db->row("
        SELECT SUM(quantity) AS donated
        FROM donations
        WHERE request_id = ?
    ", [$req->id]);

    $donated = $totalDonated->donated ?? 0;

    $req->remaining = $req->quantity - $donated;
    $req->status = $req->remaining <= 0 ? "finished" : "pending";
}

echo json_encode([
    "requests" => $requests ?: []
]);