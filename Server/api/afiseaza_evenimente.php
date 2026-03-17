<?php
require_once __DIR__ . '/../functions.php'; // ajustează calea dacă e necesar

$evenimente = getEvents($pdo); // fără filtre

if ($evenimente && count($evenimente) > 0): ?>
    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nume</th>
                <th>Data</th>
                <th>Locație</th>
                <th>Tip</th>
                <th>Sponsor Principal</th>
                <th>Costuri Realizare (RON)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($evenimente as $eveniment): ?>
                <tr>
                    <td><?= htmlspecialchars($eveniment['idEveniment']) ?></td>
                    <td><?= htmlspecialchars($eveniment['nume']) ?></td>
                    <td><?= htmlspecialchars($eveniment['dataEveniment']) ?></td>
                    <td><?= htmlspecialchars($eveniment['locatie']) ?></td>
                    <td><?= htmlspecialchars($eveniment['tipEveniment']) ?></td>
                    <td><?= htmlspecialchars($eveniment['sponsorPrincipal']) ?></td>
                    <td><?= number_format($eveniment['costuriRealizare'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Nu există evenimente înregistrate.</p>
<?php endif; ?>
