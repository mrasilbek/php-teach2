<?php 

// session - sessiya Misol uchun:"Campni yoqib windowsga kiramiz bu sessiyani boshlandi, browserni yopginimizgacha shu turadi
// $_SESSION 

session_start();

$_SESSION['Username'] = "Asilbek"; // bu serverda saqlanadi
$_SESSION['rang'] = "qizil"; // bu yerda yozganimizni pastdagi html ni ichiga bersak ekranga QIZIL ni chiqaradi 

// var_dump($_SESSION);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>Foydalanuvchi: <?= $_SESSION['Username'] ?></div>
    <div><?=  $_SESSION['rang'] ?></div>
</body>
</html>