<!-- >= 15 lebih dari -->
<?php

function angka2(){
    echo 16;
}
function angka3(){
    return 16; //return = sama kek variabel
}

$angka1 = 16;   
if (angka3() >= 15){
    echo "dewasa";
}
else{
    echo "kicik";
}
?>