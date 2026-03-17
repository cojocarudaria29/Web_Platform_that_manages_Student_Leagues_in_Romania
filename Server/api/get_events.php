<?php
require_once __DIR__ . '/../functions.php'; // Cale absolută recomandată

header('Content-Type: application/json');

$events = getEvents($pdo);
echo json_encode($events);
?>