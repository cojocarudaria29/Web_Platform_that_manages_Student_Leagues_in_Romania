<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../functions.php'; // Cale absolută recomandată

// Verificăm dacă ID-ul este trimis corect
$associationId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$associationId) {
    echo json_encode([
        'success' => false,
        'error' => 'ID invalid'
    ]);
    exit;
}

try {
    // Obținem detaliile asociației
    $association = getAssociationDetails($pdo, $associationId);
    
    if (!$association) {
        echo json_encode([
            'success' => false,
            'error' => 'Asociația nu a fost găsită'
        ]);
        exit;
    }
    
    // Returnăm datele structurate
    echo json_encode([
    'success' => true,
    'data' => [
        'id' => $association['idAsociatie'],
        'nume' => $association['nume'] ?? null,
        'acronim' => $association['acronim'] ?? null,
        'descriere' => $association['descriere'] ?? null,
        'numeFacultate' => $association['numeFacultate'] ?? null,
        'oras' => $association['oras'] ?? null,
        'anInfiintare' => $association['anInfiintare'] ?? null,
        'website' => $association['website'] ?? null,
        'email' => $association['email'] ?? null,
        'membri' => $association['membri'] ?? []
    ]
]);
    
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Eroare la baza de date: ' . $e->getMessage()
    ]);
}