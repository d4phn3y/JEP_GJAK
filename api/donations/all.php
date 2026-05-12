<?php
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Content-Type: application/json");

include "../db.php";

$method = $_SERVER["REQUEST_METHOD"];
$payload = json_decode(file_get_contents("php://input"), true);

if ($method === "OPTIONS") {
    http_response_code(200);
    exit;
}

switch($method) {

    case "POST":
        $userId = $payload["user_id"];

        $donations = $db->run("
            SELECT 
                donations.id,
                donations.quantity,
                donations.created_at,
                requests.hospital_name,
                requests.priority,
                requests.status,
                categories.name AS blood_type
            FROM donations
            INNER JOIN requests ON donations.request_id = requests.id
            INNER JOIN categories ON requests.category_id = categories.id
            WHERE donations.user_id = ?
            ORDER BY donations.id DESC
        ", [$userId])->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode(['donations' => $donations]);
        break;

}
