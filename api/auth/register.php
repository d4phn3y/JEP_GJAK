<?php
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit;
}


include "../db.php";

$method = $_SERVER["REQUEST_METHOD"];
$payload = json_decode(file_get_contents("php://input"), true);

switch($method) {

    case "POST":
        if(!$payload) {
            echo json_encode(["error" => "Invalid JSON payload"]);
            exit;
        }

        $user = [
            'fullname' => $payload['fullname'],
            'email' => $payload['email'],
            'password' => password_hash($payload['password'], PASSWORD_BCRYPT),
            'role_id' => 2
        ];


        if($db->insert('users', $user)) {
            echo json_encode(['message' => 'User was registered successfully']);
        } else {
            echo json_encode(['error' => 'Something went wrong!']);
        }
        break;
}
