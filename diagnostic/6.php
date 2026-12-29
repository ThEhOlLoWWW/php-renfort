<form method="POST">
    <input type="text" name="modele" required>
    <input type="text" name="reference"  required>
    <input type="number" name="prix_jour"  required>
    <button type="submit">Ajouter</button>
</form>

<?php 

$pdo = new PDO(
    "mysql:host=localhost;dbname=velo_nador;charset=utf8mb4",
    "root",
    "Younes-2005"
);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $modele = $_POST["modele"];
    $reference = $_POST["reference"];
    $prix = $_POST["prix_jour"];
    
    $stmt = $pdo->prepare(
    "INSERT INTO velos (modele, reference, prix_jour)
     VALUES (?, ?, ?)"
);
    $stmt->execute([$modele, $reference, $prix]);
    
    header("Location:  5.php");
    exit();
}
?>