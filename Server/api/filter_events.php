<?php
require_once __DIR__ . '/../functions.php'; // Cale absolută recomandată

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

$results = getEvents(
    $pdo,
    $data['type'] ?? null,
    $data['startDate'] ?? null,
    $data['endDate'] ?? null,
    $data['location'] ?? null
);

echo json_encode($results);
?>