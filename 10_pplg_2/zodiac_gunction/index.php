<?php
include "setting";
?>
<html>
    <head>
        <title>Zodiac</title>
    </head>
    <body>
        <h1>
            cek zodiac anda
        </h1>
        <h1>
            Zodiac :
        </h1>

        <hr>
        <form action="" method="GET">
            <label>Bulan</label">
            <select name="bulan">
                <option value="1">Januari</option>
                <option value="2">Feabuary</option>
                <option value="3">maret</option>
                <option value="4">april</option>
                <option value="5">mei</option>
                <option value="6">juni</option>
                <option value="7">juli</option>
                <option value="8">agustus</option>
                <option value="9">septembaer</option>
                <option value="10">oktober</option>
                <option value="11">november</option>
                <option value="12">december</option>
            </select>
            <br>
            <label>Tahun</label>
            <input type="number" name="tanggal">
            <input type="submit" name="Cek zodiac">
        </form>
        <a href="index.php">
            <button>Bersihkan</button>
        </a>
    </body>
</html>