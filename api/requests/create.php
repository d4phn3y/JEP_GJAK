<?php
include "../cors.php";
include "../db.php";

$payload = json_decode(file_get_contents("php://input"), true);

$category_id   = $payload['category_id'] ?? null;
$hospital_name = trim($payload['hospital_name'] ?? '');
$quantity      = $payload['quantity'] ?? null;
$priority      = trim($payload['priority'] ?? '');

$errors = [];

if (empty($category_id)) $errors[] = "Please select a blood type.";
if (empty($hospital_name)) $errors[] = "Location is required.";
if (empty($quantity) || $quantity < 1) $errors[] = "Quantity must be at least 1.";
if (empty($priority)) $errors[] = "Please select priority.";

if (!empty($errors)) {
    echo json_encode([
        "message" => false,
        "error" => implode(" ", $errors)
    ]);
    exit();
}

$inserted = $db->insert("requests", [
    "category_id"   => $category_id,
    "hospital_name" => $hospital_name,
    "quantity"      => $quantity,
    "priority"      => $priority
]);

if ($inserted) {
    echo json_encode([
        "message" => true
    ]);
} else {
    echo json_encode([
        "message" => false,
        "error" => "Something went wrong while adding the blood request."
    ]);
}