<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="#" method="post">
    <input type="text" name="prix">
    <button type="submit">hash</button>
    </form>
</body>
</html>

<?php

$prix = $_POST["prix"] ?? "";
if ($prix >= 1000 && $prix <= 50000){
    echo "prix accepter";
} else {
    echo "nuh uh";
}

?>