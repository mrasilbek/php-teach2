<?php
// html ni ichiga hohlagancha php ishlatsak bo'ladi = php code mizni ichiga xohlagancha php ishlatsak bo'ladi.

$car = 'BMW';

$foods = ['manti', 'shashlik', 'samsa'];

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Salom</h1>
    <p>Mening yoqtirgan mashinam bu - <?php echo $car ?></p>
    <h3>Taomlar:</h3>
    <ul>
        <?php foreach($foods as $food): ?>
            <li><?php echo $food ?></li>
            <?php endforeach;?>
    </ul>
    <h5><?= 'bu echoni qisqartmasi'; ?>/h5>

</body>
</html>








