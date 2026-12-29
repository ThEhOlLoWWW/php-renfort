<?php
$prixes = [8000, 5000, 15000, 3000, 12000];
$count = 0;
$total = 0;
foreach ($prixes as $prix) {
    $total += $prix;
    if ($prix > 7000) {
        $count++;
    }
}
echo $total;
echo "$count";
 ?>