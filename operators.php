<?php

// PHP OPERATORS


/* 
Arithmetic operators
Assignment operators
Comparison operators ==> comparison bular ko'pincha if statemantsda ishlatiladi
Increment/Decrement operators
Logical operators ==> bular and, or , not lar uchun ishlatiladi
String operators
Array operators
Conditional assignment operators
*/

$x =  5;
$y = 5;

/* ++$x; // bu bittaga ko'paytiradi x ni
--$y; // buni bitaga kamaytiradi y ni */

/* if($x == $y or $x> $y){
    echo 'x teng y yoki kotta' ;
}else{
    echo 'teng emas';
}
 */

$result = $x . $y; // 2ta stringni bir biriga qo'shadi
$x .= $y; // $result = $x . $y==> shuni qisqartirilgani
echo $result;

$x=[2,45,67,9];
$y=[45,67,89];

$res = $x != $y; // bu array operators undov bu bir biriga to'g'ri emas degani va screenda 1 chiqaradi

echo $res;

$x = 'birinchiga' ?? 'default';

// ?? yoki
// ?: 

echo $x;

$x = (1 == 1) ? 'x birga teng' :'x yechimga teng'; // bu if ni qisqartirilgani












?>