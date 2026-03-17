<?php
require_once 'functions.php';

if (!isset($_GET['id'])) {
    echo "ID facultate lipsă.";
    exit;
}

$id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM tblFacultati WHERE idFacultate = ?");
$stmt->execute([$id]);
$facultate = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$facultate) {
    echo "Facultate inexistentă.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($facultate['numeFacultate']) ?></title>
</head>
<body>
  <h1><?= htmlspecialchars($facultate['numeFacultate']) ?></h1>
  <p><strong>Oraș:</strong> <?= htmlspecialchars($facultate['oras']) ?></p>
  <p><strong>Universitate:</strong> <?= htmlspecialchars($facultate['universitateaProvenienta']) ?></p>
  <p><strong>Număr specializări:</strong> <?= htmlspecialchars($facultate['nrspecializari']) ?></p>
</body>
</html>
