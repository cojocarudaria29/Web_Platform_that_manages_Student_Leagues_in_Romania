<?php
require_once __DIR__ . '/../functions.php'; // presupune că aici ai $pdo

header('Content-Type: application/json');

try {
    $stmt = $pdo->query("SELECT idFacultate, numeFacultate, oras FROM tblFacultati ORDER BY numeFacultate ASC");
    $faculties = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $faculties
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Eroare la interogare: ' . $e->getMessage()
    ]);
}
?>