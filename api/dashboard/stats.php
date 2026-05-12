<?php

include "../cors.php";
include "../db.php";

$donations = $db->run("
    SELECT MONTH(created_at) as month, COUNT(*) as total 
    FROM donations 
    GROUP BY MONTH(created_at)
")->fetchAll(PDO::FETCH_ASSOC);

$requests = $db->run("
    SELECT MONTH(created_at) as month, COUNT(*) as total 
    FROM requests 
    GROUP BY MONTH(created_at)
")->fetchAll(PDO::FETCH_ASSOC);

$categoriesCount = $db->count("SELECT id FROM categories");
$requestsCount   = $db->count("SELECT id FROM requests");
$donationsCount  = $db->count("SELECT id FROM donations");

$donations_js = array_fill(1, 12, 0);
foreach ($donations as $d) {
    $donations_js[$d['month']] = $d['total'];
}

$requests_js = array_fill(1, 12, 0);
foreach ($requests as $r) {
    $requests_js[$r['month']] = $r['total'];
}

echo json_encode([
    "counts" => [
        "categories" => $categoriesCount,
        "requests" => $requestsCount,
        "donations" => $donationsCount
    ],
    "donations" => array_values($donations_js),
    "requests" => array_values($requests_js)
]);