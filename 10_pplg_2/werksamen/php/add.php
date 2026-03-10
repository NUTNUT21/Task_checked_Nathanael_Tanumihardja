<?php
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add</title>
    <link rel="stylesheet" href="style/add.css">
</head>
<body>
    <form action="" method="post">
        <label for="">Nama produk</label>
        <input type="text" name="name" id="" required>
        <label for="">Luas unit</label>
        <input type="number" name="l_amount" id="" required>
        <label for="">Baik</label>
        <input type="number" name="good" id="" required>
        <label for="">Rusak ringan</label>
        <input type="number" name="mi_damage" id="" required>
        <label for="">Rusak berat</label>
        <input type="number" name="ma_damage" id="" required>
        <label for="">Tanggal pengecekan</label>
        <input type="date" name="chk_date" id="" required>
        <label for="">Tanggal perbaikan</label>
        <input type="date" name="fix_date" id="" required>
        <label for="">Keterangan</label>
        <input type="text" name="comment" id="">
        <input type="submit" name="insert" value="add" onclick="gotoText('../index.php', 'Data has been added.');">
    </form>

    <script src="../script/util.js"></script>
</body>
</html>