<?php 

function validerVelo($data) {
    $erreurs = [];

    $modele = trim($data["modele"] ?? "");
    $reference = trim($data["reference"] ?? "");
    $prix = $data["prix_jour"] ?? "";

    if (mb_strlen($modele) < 2 || mb_strlen($modele) > 40) {
        $erreurs[] = "Le modèle doit contenir entre 2 et 40 caractères.";
    }
    if (!preg_match('/^VEL-[0-9]{3}$/D', $reference)) {
        $erreurs[] = "La référence doit respecter le format VEL-000.";
    }
    if (!ctype_digit((string)$prix) || $prix < 1000 || $prix > 50000) {
        $erreurs[] = "Le prix doit être un entier entre 1000 et 50000.";
    }
    return $erreurs;
}

$erreurs = [];
$modele = "";
$reference = "";
$prix = "";

if ($_SERVER["REQUEST_METHOD"] === "POST"){
    $modele = $_POST["modele"];
    $reference = $_POST["reference"];
    $prix = $_POST["prix_jour"];

    $erreurs = validerVelo($_POST);
}

?>

<?php if (!empty($erreurs)): ?>
    <ul>
        <?php foreach ($erreurs as $erreur): ?>
            <li><?= htmlspecialchars($erreur) ?></li>
        <?php endforeach; ?>
    </ul>
<?php elseif ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
    <p>Vélo valide</p>
<?php endif; ?>

<form action="velo.php" method="post">
    <input type="text" placeholder="modele" name="modele">
    <input type="text" placeholder="reference" name="reference">
    <input type="text" placeholder="prix_jour" name="prix_jour">
    <button type="submit">sbmt</button>
</form>
