<?php
require_once __DIR__ . '/../functions.php';

session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(["error" => "Acces interzis. Doar adminul poate actualiza evenimente."]);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['idEveniment'] ?? null;

    if ($id) {
        $fields = [];
        $params = [];

        if (!empty($_POST['nume'])) {
            $fields[] = "nume = ?";
            $params[] = $_POST['nume'];
        }
        if (!empty($_POST['dataEveniment'])) {
            $fields[] = "dataEveniment = ?";
            $params[] = $_POST['dataEveniment'];
        }
        if (!empty($_POST['locatie'])) {
            $fields[] = "locatie = ?";
            $params[] = $_POST['locatie'];
        }
        if (!empty($_POST['tipEveniment'])) {
            $fields[] = "tipEveniment = ?";
            $params[] = $_POST['tipEveniment'];
        }
        if (!empty($_POST['sponsorPrincipal'])) {
            $fields[] = "sponsorPrincipal = ?";
            $params[] = $_POST['sponsorPrincipal'];
        }
        if (isset($_POST['costuriRealizare']) && $_POST['costuriRealizare'] !== '') {
            $fields[] = "costuriRealizare = ?";
            $params[] = $_POST['costuriRealizare'];
        }

        if (!empty($fields)) {
            $sql = "UPDATE tblEveniment SET " . implode(', ', $fields) . " WHERE idEveniment = ?";
            $params[] = $id;
            executeQuery($pdo, $sql, $params);
            echo "Evenimentul a fost actualizat.";
        } else {
            echo "Nu ai completat niciun câmp de actualizat.";
        }
    } else {
        echo "ID-ul evenimentului nu este specificat.";
    }
}
?>

