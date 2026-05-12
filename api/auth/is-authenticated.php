<?php

session_start();
include "../db.php";
include "../cors.php";

$method = $_SERVER["REQUEST_METHOD"];
$payload = json_decode(file_get_contents("php://input"), true);

switch($method) {
    case "GET":
        if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
            echo json_encode(['authenticated' => true]);
        } else {
            echo json_encode(['authenticated' => false]);
        }
        break;
}
