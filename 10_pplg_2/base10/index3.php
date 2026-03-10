<?php include 'system.php'; ?>
<html>
    <head>
        <title></title>
    </head>
    <body>
        <h1>Sisi = <?= cek_data('sisi');?></h1>
        <h1>Hasil = <?= luas_lingkaran('sisi'); ?></h1>
        <br>
        <form action="" method="GET">
            <label>SISI</label>
            <input type="number" name="sisi">
            <br>
            <input type="submit" name="hitung">
        </form>
            <a href="http://localhost/10_pplg_2/base10/index.php">
                <button>BALIK KE AWAL</button>
            </a>
    </body>
</html> 