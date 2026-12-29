<?php 

if ($_SERVER["REQUEST_METHOD"] === "POST"){
    $modele = $_POST["modele"];
    $reference = $_POST["reference"];
    $prix = $_POST["prix_jour"];
}

?>

<form action="velo.php" method="post">
    <input type="text" placeholder="modele" name="modele">
    <input type="text" placeholder="reference" name="reference">
    <input type="text" placeholder="prix_jour" name="prix_jour">
    <button type="submit">sbmt</button>
</form>