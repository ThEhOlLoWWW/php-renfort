<?php

require_once __DIR__ . "/db.php";

$pdo = db();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM velos");
$stmt->execute();
$total = $stmt->fetchColumn();

echo $total;