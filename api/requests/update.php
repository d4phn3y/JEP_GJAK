<?php
include "../cors.php";
include "../db.php";

$payload = json_decode(file_get_contents("php://input"), true);

$id            = $payload['id'] ?? null;
$category_id   = $payload['category_id'] ?? null;
$hospital_name = trim($payload['hospital_name'] ?? '');
$quantity      = $payload['quantity'] ?? null;
$priority      = trim($payload['priority'] ?? '');

$errors = [];

if (empty($id)) $errors[] = "Missing request id.";
if (empty($category_id)) $errors[] = "Blood type is required.";
if (empty($quantity) || $quantity < 1) $errors[] = "Quantity must be at least 1.";
if (empty($hospital_name)) $errors[] = "Hospital name is required.";
if (empty($priority)) $errors[] = "Priority is required.";

if (!empty($errors)) {
    echo json_encode([
        "message" => false,
        "error" => implode(" ", $errors)
    ]);
    exit();
}

$updated = $db->update("requests", [
    "category_id"   => $category_id,
    "quantity"      => $quantity,
    "hospital_name" => $hospital_name,
    "priority"      => $priority
], [
    "id" => $id
]);

echo json_encode([
    "message" => $updated ? true : false,
    "error"   => $updated ? null : "Something went wrong while updating request."
]);