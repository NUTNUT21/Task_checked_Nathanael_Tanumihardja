<?php
// super global variabel 
//$_get['nama input] = ambil data get
// $_['nama input'] = ambil data post

// shorthnd if el

$umur = 17;;
if ($umur < 18){
    echo "tidak dapat ktp";
}else{
    echo "dapat ktp";
}

//second if else

$ya = ($umur < 18) ? "tidak dapat  ktp" : "dapat ktp"
echo $ya

?>