<?php

$pdo = new PDO(
    "mysql:host=localhost;dbname=velo_nador;charset=utf8mb4",
    "root",
    "Younes-2005"
);

$stmt = $pdo->prepare("SELECT modele, prix_jour FROM velos");
$stmt->execute();
$velos = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<table border="1">
    <tr>
        <th>Modèle</th>
        <th>Prix par jour</th>
    </tr>

    <?php foreach ($velos as $velo): ?>
        <tr>
            <td><?= htmlspecialchars($velo['modele']) ?></td>
            <td><?= htmlspecialchars($velo['prix_jour']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>