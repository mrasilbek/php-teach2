<?php

// Switch ==> buni qiladigan ishi ham xuddi ifnikiga o'xshaydi

$rang = 'yashil';

switch ($rang) {
    case 'qizil':
        echo 'rang qizilga teng';
        break;
    case 'sariq':
    case 'kok':
        echo 'rang qizilga teng'; // sariq ham kok ham qizilga teng desak case'sariq' va case 'kok' deb bersak bo'ladi
        break;
    case 'qaro';
        echo 'rang qoraga teng';
        break;
    case 'yashil';
    echo 'rang yashilga teng';
    break;
        default:
       echo 'bu rang bizda yoq';
}

if( $rang == 'yashil'){
    echo ' rang yashilga teng';
}elseif($rang == 'qizil'){
    echo "rang qizilga teng";
}else{
    echo 'bu rang bizda yoq'; // bu bizda default bn bir xil 
}
