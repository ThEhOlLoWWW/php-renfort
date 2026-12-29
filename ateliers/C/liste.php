<?php

require_once __DIR__ . "/db.php";

$pdo = db();

$stmt = $pdo->prepare("SELECT * FROM velos");
$stmt-> execute();
$velos = $stmt->fetchAll();

?>

<table border="1">
    <thead>
        <tr>
            <th>Modele</th>
            <th>Reference</th>
            <th>PrixJour</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($velos as $velo): ?>
            <tr>
                <td><?= htmlspecialchars($velo["modele"]) ?></td>
                <td><?= htmlspecialchars($velo["reference"]) ?></td>
                <td><?= htmlspecialchars($velo["prix_jour"]) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>