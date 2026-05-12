<?php
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Content-Type: application/json");

include "../db.php";

$method = $_SERVER["REQUEST_METHOD"];
switch($method) {
    case "POST": 
        $payload = json_decode(file_get_contents("php://input"), true);
        if(isset($payload['request_id'])) {
            echo json_encode(["error" => "request_id is required"]);
            exit;
        }

        $request_id = $payload['request_id'];

        $donors = $db->run("Select users.fullname, SUM(donations.quantity) AS total FROm donations INNER JOIN users ON users.id = donations.user_id WHERE donations.request_id = ? GROUP BY users.id ORDER BY total DESC", [$request_id]) -> fetchAll(PDO::FETCH_ASSOC);

        echo json_encode(["donors" => $donors ?: []]);
        break;
}
