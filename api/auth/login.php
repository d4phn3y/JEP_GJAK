<?php

session_start();

include "../cors.php";
include "../db.php";

$method = $_SERVER["REQUEST_METHOD"];
$payload = json_decode(file_get_contents("php://input"), true);

switch ($method) {
    case "POST":
        $email = $payload['email'] ?? '';
        $password = $payload['password'] ?? '';

        if (empty($email) || empty($password)) {
            echo json_encode([
                'message' => false,
                'error' => 'Email and password are required!'
            ]);
            exit();
        }

        $user = $db->run("SELECT * FROM users WHERE email = ?", [$email])->fetch();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role_id'] = $user['role_id'];
                $_SESSION['loggedin'] = true;

                echo json_encode([
                    'message' => true,
                    'user_id' => $user['id'],
                    'role_id' => $user['role_id'],
                    'email' => $user['email']
                ]);
            } else {
                echo json_encode([
                    'message' => false,
                    'error' => 'Password is not valid!'
                ]);
            }
        } else {
            echo json_encode([
                'message' => false,
                'error' => 'Email is not valid!'
            ]);
        }
        break;

    default:
        echo json_encode([
            'message' => false,
            'error' => 'Method not allowed'
        ]);
        break;
}