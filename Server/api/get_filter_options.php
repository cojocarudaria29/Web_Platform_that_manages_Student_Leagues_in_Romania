<?php
require_once __DIR__ . '/../functions.php'; // Cale absolută recomandată

header('Content-Type: application/json');

try {
    // Obținem orașele
    $cities = getAllCities($pdo);
    // Transformăm pentru formatul așteptat
    $citiesFormatted = array_map(function($city) {
        return [
            'value' => $city['oras'],
            'text' => $city['oras']
        ];
    }, $cities);

    // Obținem facultățile
    $faculties = getAllFaculties($pdo);
    // Transformăm pentru formatul așteptat
    $facultiesFormatted = array_map(function($faculty) {
        return [
            'value' => $faculty['idFacultate'],
            'text' => $faculty['numeFacultate']
        ];
    }, $faculties);

    echo json_encode([
        'success' => true,
        'cities' => $citiesFormatted,
        'faculties' => $facultiesFormatted
    ]);

} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Eroare la baza de date: ' . $e->getMessage()
    ]);
}