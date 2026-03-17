<?php
// sterge_eveniment.php

header('Content-Type: text/plain');

// Conectare la baza de date (exemplu cu MySQLi)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "AsociatiistudentestiDB";
$charset = 'utf8mb4';

$conn = new mysqli($servername, $username, $password, $dbname);

session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(["error" => "Acces interzis. Doar adminul poate șterge evenimente."]);
    exit();
}

if ($conn->connect_error) {
    http_response_code(500);
    echo "Eroare la conectarea cu baza de date.";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Preluare ID eveniment din POST
    $event_id = isset($_POST['event_id']) ? intval($_POST['event_id']) : 0;

    if ($event_id <= 0) {
        http_response_code(400);
        echo "ID invalid.";
        exit();
    }

    // Query de ștergere
    $stmt = $conn->prepare("DELETE FROM tblEveniment WHERE idEveniment = ?");
    $stmt->bind_param("i", $event_id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo "Evenimentul cu ID-ul $event_id a fost șters.";
        } else {
            http_response_code(404);
            echo "Evenimentul nu a fost găsit.";
        }
    } else {
        http_response_code(500);
        echo "Eroare la ștergerea evenimentului.";
    }

    $stmt->close();
} else {
    http_response_code(405);
    echo "Metodă nepermisă.";
}

$conn->close();
?>
