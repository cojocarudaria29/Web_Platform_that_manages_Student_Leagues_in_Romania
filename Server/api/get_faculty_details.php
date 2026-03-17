<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../functions.php';

$facultyId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$facultyId) {
    echo json_encode([
        'success' => false,
        'error' => 'ID invalid'
    ]);
    exit;
}

try {
    // Obține detalii facultate
    $stmt = $pdo->prepare("
        SELECT f.* 
        FROM tblFacultati f
        WHERE f.idFacultate = ?
    ");
    $stmt->execute([$facultyId]);
    $faculty = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$faculty) {
        echo json_encode([
            'success' => false,
            'error' => 'Facultatea nu a fost găsită'
        ]);
        exit;
    }

    // Obține asociațiile facultății
    $stmt = $pdo->prepare("
        SELECT a.* 
        FROM tblAsociatiiStudentesti a
        WHERE a.idFacultate = ?
        ORDER BY a.nume
    ");
    $stmt->execute([$facultyId]);
    $associations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => [
            ...$faculty,
            'associations' => $associations
        ]
    ]);
    
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Eroare la baza de date: ' . $e->getMessage()
    ]);
}
?>