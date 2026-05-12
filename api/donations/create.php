<?php
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit;
}

include "../db.php";

$payload = json_decode(file_get_contents("php://input"), true);

if (!$payload) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid JSON payload"
    ]);
    exit;
}

try {

    $req = $db->run(
        "SELECT quantity FROM requests WHERE id = ?",
        [$payload['request_id']]
    )->fetch(PDO::FETCH_ASSOC);

    if (!$req) {
        echo json_encode([
            "success" => false,
            "message" => "Request not found"
        ]);
        exit;
    }

    $currentQty = (int)$req['quantity'];
    $donateQty = (int)$payload['quantity'];

    if ($donateQty > $currentQty) {
        echo json_encode([
            "success" => false,
            "message" => "You can donate only $currentQty unit(s)."
        ]);
        exit;
    }

    $db->run(
        "INSERT INTO donations (user_id, request_id, quantity, status, created_at) VALUES (?, ?, ?, 'completed', NOW())",
        [
            $payload['user_id'],
            $payload['request_id'],
            $donateQty
        ]
    );


    $remaining = $currentQty - $donateQty;

    if ($remaining <= 0) {

        $db->run(
            "UPDATE requests SET quantity = 0, status = 'finished' WHERE id = ?",
            [$payload['request_id']]
        );

    } else {
        $db->run(
            "UPDATE requests SET quantity = ?, status = 'pending' WHERE id = ?",
            [$remaining, $payload['request_id']]
        );
    }

    echo json_encode([
        "success" => true,
        "message" => "Donation added successfully",
        "remaining" => $remaining
    ]);

} catch (Exception $e) {

    echo json_encode([
        "success" => false,
        "error" => $e->getMessage(),
        "payload" => $payload
    ]);
}
