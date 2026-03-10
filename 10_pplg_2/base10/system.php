<?php
function cek_data($data){
    //isset = cek apakah datanya sudah di cek
    if(isset($_GET[$data]) == true){
        //NULL = data yang dikirim kosong
        if($_GET[$data] == NULL){
            return 0;
        }
        else{
            return $_GET[$data];
        }
    }
    else{
        return 0;
    }
}

function luas_segitiga($Alas, $Tinggi){
    return 0.5 * cek_data($Alas) * cek_data($Tinggi);
}
function luas_persegi($sisi){
    return cek_data($sisi) * cek_data($sisi);
}
function luas_lingkaran($sisi){
    return pi() * cek_data($sisi) * cek_data($sisi);
}
?>