<?php

//Loops

/* 
while
do.... while
for
foreach
*/

/* echo '1 <br>';
echo '2 <br>';
echo '3 <br>';
echo '4 <br>';
echo '5 <br>';

for ($x = 1; $x <= 100; $x++) {
    echo $x  . '<br>';
}  */
// $x = 1 bu boshlang'ich codeni bildiradi
//$x <= 100 bu esa shundan katta yoki teng bo'lmagunigacha  $x++ => boshlang'ich qiymatga son qo'shib boraveramiz

$royhat = ['yashil', 'qizil', 'sariq'];
$age = array("Joe" => "33", "Alex" => "45", "Lisa" => "67");

/* foreach($age as $people=> $yoshi){
    echo $people . ' - '. $yoshi. '<br>';
} // har bir yosh egasini ismi va yoshini screen ga olib chiqadi

 */

do {
    echo $x. '<br>';
    $x++;
}while($x<=5);