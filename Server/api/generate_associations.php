<?php
require_once __DIR__ . '/../functions.php';

try {
    $stmt = $pdo->query("
        SELECT 
            a.idAsociatie,
            a.nume,
            a.acronim,
            a.descriere,
            a.culoareReprezentativa,
            f.numeFacultate,
            f.idFacultate
        FROM tblAsociatiiStudentesti a
        LEFT JOIN tblFacultati f ON a.idFacultate = f.idFacultate
        ORDER BY a.nume
    ");
    
    $asociatii = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Eroare la încărcare: " . $e->getMessage();
    exit;
}
?>

<?php foreach ($asociatii as $a): ?>
  <section id="asociatie-<?= htmlspecialchars($a['idAsociatie']) ?>">
    <div class="association-content">
      <div class="association-header"> 
      </div>
      <div class="association-acronym" style="color: <?= htmlspecialchars($a['culoareReprezentativa']) ?>">
        <?= htmlspecialchars($a['nume']) ?>
      </div>
      <p>
        <?= nl2br(htmlspecialchars($a['descriere'])) ?>
      </p>
      <div class="faculty-name">
        <strong>Facultate:</strong> <?= htmlspecialchars($a['numeFacultate']) ?>
      </div>
    </div>
  </section>
<?php endforeach; ?>
