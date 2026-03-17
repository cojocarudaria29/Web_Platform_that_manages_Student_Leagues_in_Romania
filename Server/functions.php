<?php
require_once 'connect.php';
/**
 * Execută o interogare SQL pregătită și returnează statement-ul
 */

function executeQuery($pdo, $sql, $params = []) {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}
/**
 * Caută asociații studențești după diverse criterii
 */
function searchAssociations(PDO $pdo, array $filters = []) {
    $sql = "SELECT * FROM associations WHERE 1=1";
    $params = [];
    
    if (!empty($filters['name'])) {
        $sql .= " AND name LIKE :name";
        $params[':name'] = '%' . $filters['name'] . '%';
    }
    
    if (!empty($filters['location'])) {
        $sql .= " AND location = :location";
        $params[':location'] = $filters['location'];
    }
    
    // Add other filters similarly
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    
}

/**
 * Obține evenimentele filtrate după diverse criterii
 */
function getEvents($pdo, $type = null, $startDate = null, $endDate = null, $location = null) {
    $sql = "SELECT * FROM tblEveniment WHERE 1=1";
    $params = [];
    
    if ($type) {
        $sql .= " AND tipEveniment = ?";
        $params[] = $type;
    }
    
    if ($startDate) {
        $sql .= " AND dataEveniment >= ?";
        $params[] = $startDate;
    }
    
    if ($endDate) {
        $sql .= " AND dataEveniment <= ?";
        $params[] = $endDate;
    }
    
    if ($location) {
        $sql .= " AND locatie LIKE ?";
        $params[] = "%$location%";
    }
    
    $sql .= " ORDER BY idEveniment ASC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Obține voluntarii unei asociații
 */
function getVolunteersByAssociation($pdo, $associationId) {
    $sql = "SELECT v.* 
            FROM tblVoluntari v
            JOIN tblDepartamente d ON v.idDepartament = d.idDepartament
            WHERE d.idAsociatie = ?
            ORDER BY v.nume ASC";
    
    $stmt = executeQuery($pdo, $sql, [$associationId]);
    return $stmt->fetchAll();
}

/**
 * Obține consilierii unui departament
 */
function getCounselorsByDepartment($pdo, $departmentId) {
    $sql = "SELECT * FROM tblConsilieri 
            WHERE idDepartament = ?
            ORDER BY post ASC, nume ASC";
    
    $stmt = executeQuery($pdo, $sql, [$departmentId]);
    return $stmt->fetchAll();
}

/**
 * Obține toate facultățile pentru dropdown
 */
function getAllFaculties($pdo) {
    $sql = "SELECT idFacultate, numeFacultate FROM tblFacultati ORDER BY numeFacultate ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Obține toate orașele distincte pentru dropdown
 */
function getAllCities($pdo) {
    $sql = "SELECT DISTINCT oras FROM tblFacultati ORDER BY oras ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Căutare avansată cu JOIN și GROUP BY
 */
function advancedSearch($pdo, $keywords) {
    $sql = "SELECT a.nume AS asociatie, a.acronim, f.numeFacultate, f.oras,
                   COUNT(v.idVoluntar) AS numar_voluntari,
                   GROUP_CONCAT(DISTINCT d.nume SEPARATOR ', ') AS departamente
            FROM tblAsociatiiStudentesti a
            JOIN tblFacultati f ON a.idFacultate = f.idFacultate
            LEFT JOIN tblDepartamente d ON a.idAsociatie = d.idAsociatie
            LEFT JOIN tblVoluntari v ON d.idDepartament = v.idDepartament
            WHERE a.nume LIKE ? OR f.numeFacultate LIKE ? OR f.oras LIKE ?
            GROUP BY a.idAsociatie
            ORDER BY numar_voluntari DESC";
    
    $searchTerm = "%$keywords%";
    $stmt = executeQuery($pdo, $sql, [$searchTerm, $searchTerm, $searchTerm]);
    return $stmt->fetchAll();
}

/**
 * Obține evenimentele organizate de un consilier
 */
function getEventsByCounselor($pdo, $counselorId) {
    $sql = "SELECT e.* 
            FROM tblEveniment e
            JOIN tblCoruriOrganizare co ON e.idEveniment = co.idEveniment
            WHERE co.idConsilier = ?
            ORDER BY e.dataEveniment DESC";
    
    $stmt = executeQuery($pdo, $sql, [$counselorId]);
    return $stmt->fetchAll();
}

/**
 * Obține statistici despre asociații
 */
function getAssociationStatistics($pdo) {
    $sql = "SELECT 
               a.nume AS asociatie,
               COUNT(DISTINCT d.idDepartament) AS numar_departamente,
               COUNT(DISTINCT v.idVoluntar) AS numar_voluntari,
               COUNT(DISTINCT c.idConsilier) AS numar_consilieri,
               MIN(e.dataEveniment) AS primul_eveniment,
               MAX(e.dataEveniment) AS ultimul_eveniment
            FROM tblAsociatiiStudentesti a
            LEFT JOIN tblDepartamente d ON a.idAsociatie = d.idAsociatie
            LEFT JOIN tblVoluntari v ON d.idDepartament = v.idDepartament
            LEFT JOIN tblConsilieri c ON d.idDepartament = c.idDepartament
            LEFT JOIN tblCoruriOrganizare co ON c.idConsilier = co.idConsilier
            LEFT JOIN tblEveniment e ON co.idEveniment = e.idEveniment
            GROUP BY a.idAsociatie
            ORDER BY numar_voluntari DESC";
    
    $stmt = executeQuery($pdo, $sql);
    return $stmt->fetchAll();
}

function insertEvent(PDO $pdo, array $eventData): bool {
    $sql = "INSERT INTO tblEveniment 
            (nume, dataEveniment, locatie, tipEveniment, sponsorPrincipal, costuriRealizare)
            VALUES (:nume, :dataEveniment, :locatie, :tipEveniment, :sponsorPrincipal, :costuriRealizare)";
    
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':nume' => $eventData['nume'],
        ':dataEveniment' => $eventData['dataEveniment'],
        ':locatie' => $eventData['locatie'],
        ':tipEveniment' => $eventData['tipEveniment'],
        ':sponsorPrincipal' => $eventData['sponsorPrincipal'],
        ':costuriRealizare' => $eventData['costuriRealizare'],
    ]);
}

function updateEvent(PDO $pdo, int $id, array $eventData): bool {
    $sql = "UPDATE tblEveniment SET 
                nume = :nume, 
                dataEveniment = :dataEveniment, 
                locatie = :locatie, 
                tipEveniment = :tipEveniment, 
                sponsorPrincipal = :sponsorPrincipal, 
                costuriRealizare = :costuriRealizare 
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':id' => $id,
        ':nume' => $eventData['nume'],
        ':dataEveniment' => $eventData['dataEveniment'],
        ':locatie' => $eventData['locatie'],
        ':tipEveniment' => $eventData['tipEveniment'],
        ':sponsorPrincipal' => $eventData['sponsorPrincipal'],
        ':costuriRealizare' => $eventData['costuriRealizare'],
    ]);
}


?>