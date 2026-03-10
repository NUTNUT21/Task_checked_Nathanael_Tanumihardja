<?php include 'system.php'; ?>
<html>
    <head>
        <title></title>
    </head>
    <body>
        <h1>Alas = <?= cek_data('Alas');?></h1>
        <h1>Tinggi = <?= cek_data('Tinggi');?></h1>
        <h1>Hasil = <?= luas_segitiga('Alas', 'Tinggi'); ?></h1>
        <br>
        <form action="" method="GET">
            <label>Tinggi</label>
            <input type="number" name="Tinggi">
            <br>
            <label>Luas Alas</label>
            <input type="number" name="Alas">
            <br>
            <input type="submit" name="hitung">
        </form>
        <button>
            <a href="http://localhost/10_pplg_2/base10/index.php">BALIK KE AWAL</a>
        </button>
    </body>
</html>