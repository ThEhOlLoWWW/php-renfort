<?php

require_once __DIR__ . "/db.php";

$pdo = db();

if ($_SERVER["REQUEST_METHOD"] === "POST"){
    $modele = $_POST["modele"] ?? "";
    $reference = $_POST["reference"] ?? "";
    $prix = $_POST["prix_jour"] ?? "";

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM velos where reference = :reference");
    $stmt->execute();
    $count = $stmt->fetchColumn();

    if ($count > 0){
        echo "Cette référence existe déjà.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO velos (modele, reference, prix_jour)
                           VALUES (?, ?, ?)");
        $stmt->execute([$modele, $reference, $prix]);

        header("Location: liste.php");
        exit();
    }
}
?>


<form method="post">
    <input type="text" placeholder="modele" name="modele">
    <input type="text" placeholder="reference" name="reference">
    <input type="text" placeholder="prix" name="prix_jour">
    <button type="submit">submt</button>
</form>