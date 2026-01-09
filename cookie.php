<?php

 // cookie => browersni ichida saqlanadigan file

 // request - stateless => bu holatsiz yani bilmaydi server qatdan so'roq kelayotganini , ketma ket ikkita so'rov yuborsak bir biridan farqlayolmaydi

 setcookie('test', 'bu uning qiymati');
 setcookie('user_name', "Asilbek"); // applicationda shu username va uning qiymati yani ismni chiqardi

 //$_COOKIE bu superglobal

 var_dump($_COOKIE['user_name']); //Superglobaldan keyin array bn uning qiymati olsak bo'ladi

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>Foydalanuvchi: <?php echo $_COOKIE['user_name'] // bu ham ekranga foydaanuvchini ismini olib chiqadi faqat htlm ni ichida ?></div>
</body>
</html>