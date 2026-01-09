<?php 

$gap = 'hi i am 19 years old';

echo strlen($gap); // strlen-> bu matnni uzunligi o'lchab beradi

echo str_replace('19', '', $gap); // str_replace ->bu code 19 ni olib tashab ichiga hech narsa berma degani

echo str_word_count($gap); //str_word_count -> nechta so'z borligini ko'rsatib beradi.

echo strrev($gap); // strrev-> bu bizga shu gapni teskarisiga qaytaradi
echo strpos($gap, 'old'); // strpos-> so'zni o'zgaruvchini ichidan OLD degan so'zni olib kel deyapmiz








?>