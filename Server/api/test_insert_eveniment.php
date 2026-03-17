<?php
require_once __DIR__ . '/../functions.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $eventData = [
        'nume' => $_POST['nume'],
        'dataEveniment' => $_POST['dataEveniment'],
        'locatie' => $_POST['locatie'],
        'tipEveniment' => $_POST['tipEveniment'],
        'sponsorPrincipal' => $_POST['sponsorPrincipal'],
        'costuriRealizare' => $_POST['costuriRealizare'],
    ];

    try {
        $success = insertEvent($pdo, $eventData);
        if ($success) {
            $message = "✔ Eveniment adăugat!";
        } else {
            $errorInfo = $pdo->errorInfo();
            $message = "✖ Eroare SQL: " . implode(" | ", $errorInfo);
        }
    } catch (PDOException $e) {
        $message = "✖ Excepție: " . $e->getMessage();
    }
}
?>

<form method="POST">
    <input name="nume" placeholder="Nume" required>
    <input type="date" name="dataEveniment" required>
    <input name="locatie" placeholder="Locație" required>
    <select name="tipEveniment">
        <option value="social">Social</option>
        <option value="educational">Educational</option>
    </select>
    <input name="sponsorPrincipal" placeholder="Sponsor">
    <input type="number" step="0.01" name="costuriRealizare" placeholder="Costuri" required>
    <button type="submit">Trimite</button>
</form>

<p><?= $message ?></p>
