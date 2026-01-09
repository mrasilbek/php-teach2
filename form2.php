<?php

// GET uri orqali jo'natadi
// POST esa requestni ichida jo'natadi

//echo 'bu form php'; // GET so'rovi(methodi) orqali jo'natdi buni 

// var_dump($_POST); 

$name = $_POST['name'];
$surname = $_POST['surname'];


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>Sizning ismingiz:<?= $name ?></div>
    <div>Sizning familiyangiz: <?= $surname ?></div>
</body>
</html>

