<?php 

$pdo = new PDO(
    "mysql:host=localhost;dbname=velo_nador;charset=utf8mb4",
    "root",
    "Younes-2005"
);

$stmt = $pdo->prepare("SELECT l.client, v.modele, l.prix_total
                       FROM locations l
                       JOIN velos v ON l.velo_id = v.id");

$stmt->execute();
$locations = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<table border="1">
    <tr>
        <th>Client</th>
        <th>Modèle</th>
        <th>Prix total</th>
    </tr>

    <?php foreach ($locations as $location): ?>
        <tr>
            <td><?= htmlspecialchars($location['client']) ?></td>
            <td><?= htmlspecialchars($location['modele']) ?></td>
            <td><?= htmlspecialchars($location['prix_total']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>