<?php
require_once __DIR__ . '/../functions.php';

// Database connection (edit as needed)
$host = 'localhost';
$db   = 'AsociatiistudentestiDB';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Conexiunea la baza de date a eșuat: " . $e->getMessage());
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $eventData = [
        'nume' => $_POST['nume'] ?? '',
        'dataEveniment' => $_POST['dataEveniment'] ?? '',
        'locatie' => $_POST['locatie'] ?? '',
        'tipEveniment' => $_POST['tipEveniment'] ?? '',
        'sponsorPrincipal' => $_POST['sponsorPrincipal'] ?? '',
        'costuriRealizare' => $_POST['costuriRealizare'] ?? 0,
    ];

    try {
        $stmt = $pdo->prepare("
            INSERT INTO tblEveniment (nume, dataEveniment, locatie, tipEveniment, sponsorPrincipal, costuriRealizare)
            VALUES (:nume, :dataEveniment, :locatie, :tipEveniment, :sponsorPrincipal, :costuriRealizare)
        ");
        $stmt->execute([
            ':nume' => $eventData['nume'],
            ':dataEveniment' => $eventData['dataEveniment'],
            ':locatie' => $eventData['locatie'],
            ':tipEveniment' => $eventData['tipEveniment'],
            ':sponsorPrincipal' => $eventData['sponsorPrincipal'],
            ':costuriRealizare' => $eventData['costuriRealizare'],
        ]);
        $message = "Evenimentul a fost adăugat cu succes!";
    } catch (PDOException $e) {
        $message = "Eroare la inserare: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Adaugă Eveniment</title>
</head>
<body>
    <h2>Formular Eveniment</h2>
    <form method="POST" action="">
        <label for="nume">Nume eveniment:</label><br>
        <input type="text" name="nume" id="nume" required><br><br>

        <label for="dataEveniment">Data eveniment:</label><br>
        <input type="date" name="dataEveniment" id="dataEveniment" required><br><br>

        <label for="locatie">Locație:</label><br>
        <input type="text" name="locatie" id="locatie" required><br><br>

        <label for="tipEveniment">Tip eveniment:</label><br>
        <select name="tipEveniment" id="tipEveniment" required>
            <option value="caritabil">Caritabil</option>
            <option value="gaming">Gaming</option>
            <option value="hackathon">Hackathon</option>
            <option value="social">Social</option>
            <option value="sportiv">Sportiv</option>
            <option value="educational">Educational</option>
        </select><br><br>

        <label for="sponsorPrincipal">Sponsor principal:</label><br>
        <input type="text" name="sponsorPrincipal" id="sponsorPrincipal"><br><br>

        <label for="costuriRealizare">Costuri realizare:</label><br>
        <input type="number" name="costuriRealizare" id="costuriRealizare" step="0.01" min="0"><br><br>

        <button type="submit">Adaugă eveniment</button>
    </form>

    <?php if ($message): ?>
        <p><strong><?= htmlspecialchars($message) ?></strong></p>
    <?php endif; ?>
</body>
</html>