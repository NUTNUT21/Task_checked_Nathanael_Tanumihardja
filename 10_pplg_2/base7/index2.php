<?php

function Pengukur_umur($data){

    if(!isset($_GET[$data]) || $_GET[$data] === ""){
        echo "belum ada umurnya";
    } else {

        $umur = (int)$_GET[$data];

        if($umur >= 15){
            echo "Dewasa (" . $umur . " tahun)";
        } else {
            echo "Kecil (" . $umur . " tahun)";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cek Umur</title>
</head>
<body>
    <h1>
        <?php
        Pengukur_umur('umur');
        ?>
    </h1>

    <form action="" method="GET">
        <label>Umur</label>
        <input type="number" name="umur">
        <input type="submit" value="cek umur">
    </form>
    <br>
    <button>
        <a href="http://localhost/10_pplg_2/base7/index2.php">mulai ulang</a>
    </button>
</body>
</html>