<?php 

$pdo = new PDO(
    "mysql:host=localhost;dbname=velo_nador;charset=utf8mb4",
    "root",
    "Younes-2005"
);

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 0){
    exit("ID invalide");
}

$stmt = $pdo->prepare("SELECT * FROM velos WHERE id = ?");
$stmt->execute([$id]);
$velo = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] === "POST"){
    $prix = $_POST["prix_jour"] ?? "";

    $stmt = $pdo->prepare("UPDATE velos SET prix_jour = ? WHERE id = ?");
    $stmt->execute([$prix, $id]);

    header("Location: 5.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un vélo</title>
</head>
<body>

    <form method="POST">
        <label for="prix_jour">Prix par jour</label>

        <input type="number" name="prix_jour" id="prix_jour"
               value="<?= htmlspecialchars($velo['prix_jour']) ?>"
               min="1000" max="50000" required>

        <button type="submit">Modifier</button>
    </form>

</body>
</html>