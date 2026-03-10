<?php

function hitung_tambah($data1, $data2, $data3) {
    if (!isset($_GET[$data1]) || $_GET[$data1] === "" || !isset($_GET[$data2]) || $_GET[$data2] === "" || !isset($_GET[$data3]) || $_GET[$data3] === "") {
        echo "Silakan isi kedua angka dan memilih metode";
    } else {
        $angka1 = (int)$_GET[$data1];
        $angka2 = (int)$_GET[$data2];
        $metode = (int)$_GET[$data3];
        if ($metode == 1){
            $hasil = $angka1 * $angka2;
            echo "Hasil: " . $hasil;
        }elseif ($metode == 2){
            $hasil = $angka1 + $angka2;
            echo "Hasil: " . $hasil;
        }elseif ($metode == 3){
            $hasil = $angka1 - $angka2;
            echo "Hasil: " . $hasil;
        }elseif ($metode == 4){
            $hasil = $angka1 / $angka2;
            echo "Hasil: " . $hasil;
        }else{
            echo "tidak ada metode";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Calculator</title>
</head>
<body>
    <h1>
        <?php
        hitung_tambah('angka1', 'angka2', 'cara');
        ?>
    </h1>

    <form action="" method="GET">
        <label>
            Metode
            <br>
            1.perkalian
            <br>
            2.pertambahan
            <br>
            3.pengurangan
            <br>
            4.pembagian
        </label>
        <input type="number" name="cara">

        <label>Angka Pertama:</label>
        <input type="number" name="angka1">

        <label>Angka Kedua:</label>
        <input type="number" name="angka2">
        
        <input type="submit" value="Hitung">
    </form>
    <br>
    <button>
        <a href="http://localhost/10_pplg_2/base8/index.php">refresh</a>
    </button>
</body>
</html>