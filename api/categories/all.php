<?php
include "../cors.php";
include "../db.php";

$categories = $db->run("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    "categories" => $categories ?: []
]);