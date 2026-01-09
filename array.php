<?php 

// Array => ni ichida bir nechta qiymat saqlaymiz

//index => arrayni ichidagi qiymat bu noldan boshlanadi

$list = ['begi', 'jhflj', 898];

$list2 = array('6487', 74);

$cars = ['nexia', 'matiz', 'onix']; // bu indexed arrays

echo $cars[1];

$people = ['Asilbek'=>19, 'Behruz' => 20]; // associative arrays with named keys

echo $people['Behruz'];

$types = [
    ['onix', 'cobalt'],
    ['taho', 'BMW'],
]; // Multideminsional arrays => arrayni ichida array bo'ladi bunda

echo $types[0][1]; 






?>