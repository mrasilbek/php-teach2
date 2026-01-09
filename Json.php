<?php

// Json 

/* json_encode(); => bu bizada jsonga aylantirish
json_decode(); */ // json_decode(); php abyektiga aylantirish

$age = array("Alex" =>34, "Lisa" => 13, "Boyka" =>67);
$decode = '{"Alex":34,"Lisa":13,"Boyka":67}';

var_dump(json_decode($decode)); 
echo json_encode($age); // bu ekranga age ni ichidagini qanday bo'lsa shundayligicha chiqarib beradi.






?>