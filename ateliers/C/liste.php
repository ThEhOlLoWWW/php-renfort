<?php

require_once __DIR__ . "/db.php";

$pdo = db();

$stmt = $pdo->prepare("SELECT * FROM velos");
$stmt-> execute();
$velos = $stmt->fetchAll();

?>

<ul>
    <?php foreach ($velos as $velo): ?>
        <li><?= htmlspecialchars($velo["modele"]) ?></li>
        <li><?= htmlspecialchars($velo["reference"]) ?></li>
        <li><?= htmlspecialchars($velo["prix_jour"]) ?></li>
    <?php endforeach; ?>
</ul>