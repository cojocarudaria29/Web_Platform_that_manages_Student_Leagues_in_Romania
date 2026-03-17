<?php
require_once __DIR__ . '/../functions.php'; // conectare la $pdo

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(['success' => false, 'error' => 'Date invalide.']);
    exit;
}

$searchTerm = $input['searchTerm'] ?? ''; // caută în nume sau acronim
$city = $input['city'] ?? '';
$facultyId = $input['facultyId'] ?? '';
$year = $input['year'] ?? '';

$sql = "
SELECT 
    a.idAsociatie,
    a.nume AS numeAsociatie,
    a.acronim,
    a.anInfiintare,
    a.email,
    a.culoareReprezentativa,
    f.numeFacultate,
    f.oras
FROM tblAsociatiiStudentesti a
LEFT JOIN tblFacultati f ON a.idFacultate = f.idFacultate
WHERE 1=1
";
$params = [];

if (!empty($searchTerm)) {
    $sql .= " AND (a.nume LIKE :nume OR a.acronim LIKE :acronim)";
    $params[':nume'] = '%' . $searchTerm . '%';
    $params[':acronim'] = '%' . $searchTerm . '%';
}

if (!empty($city)) {
    $sql .= " AND f.oras LIKE :city";
    $params[':city'] = '%' . $city . '%';
}
if (!empty($facultyId)) {
    $sql .= " AND f.idFacultate = :facultyId";
    $params[':facultyId'] = $facultyId;
}
if (!empty($year)) {
    $sql .= " AND a.anInfiintare = :year";
    $params[':year'] = $year;
}

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $results,
        'count' => count($results)
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Eroare SQL: ' . $e->getMessage()
    ]);
}

function getAssociationDetails(PDO $pdo, int $associationId): ?array {
    $sql = "
        SELECT 
            a.idAsociatie,
            a.nume,
            a.acronim,
            a.descriere,
            a.website,
            a.email,
            a.anInfiintare,
            f.numeFacultate,
            f.oras
        FROM tblAsociatiiStudentesti a
        LEFT JOIN tblFacultati f ON a.idFacultate = f.idFacultate
        WHERE a.idAsociatie = :id
    ";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $associationId]);
    $association = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$association) {
        return null;
    }

    // Poți adăuga și membri aici, dacă ai o tabelă de membri
    $sqlMembers = "
        SELECT idMembru, nume, functie, email
        FROM tblMembriAsociatii
        WHERE idAsociatie = :id
    ";
    $stmtMembers = $pdo->prepare($sqlMembers);
    $stmtMembers->execute([':id' => $associationId]);
    $members = $stmtMembers->fetchAll(PDO::FETCH_ASSOC);

    $association['membri'] = $members;

    return $association;
}
?>