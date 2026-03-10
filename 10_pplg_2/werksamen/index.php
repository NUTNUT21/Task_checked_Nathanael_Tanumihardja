<?php
include 'php/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foo</title>
    <style>
        p, h1, h2, h3, h4, h5, h6 {
            font-family: MassaGraph;
        }
        th, td {
            font-family: MassaGraph;
        }
    </style>
    <link rel="stylesheet" href="style/font.css">
    <link rel="stylesheet" href="style/main.css">
</head>
    <body>
        <h1>Test</h1>
        <button onclick="messagebox('TEEEEEEST')">ButtonTest</button>
        <script src="script/util.js"></script>
        <div>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Aktiva Lengkap</th>
                        <th>Luas Unit</th>
                        <th>baik</th>
                        <th>Rusak Ringan</th>
                        <th>Rusak Parah</th>
                        <th>Tanggal pengecekan</th>
                        <th>Tanggal perbaikan</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="9" style="background:#F4F4F5;font-size:20px;">LAB KOMPUTER 01</td>
                    </tr>
                </tbody>
                <tbody>
                    <?php 
                        foreach(show() as $dat) {
                    ?>
                    <tr>
                        <th><?= $idlist; ?></th>
                        <th class="nama_lengkap">
                            <?= $dat['name']; ?>
                        </th>
                        <th><?= $dat['l_amount']; ?></th>
                        <th><?= $dat['good']; ?></th>
                        <th class="kondisi-ringan">
                            <?= $dat['mi_damage']; ?>
                        </th>
                        <th class="kondisi-berat">
                            <?= $dat['ma_damage']; ?>
                        </th>
                        <th> <!-- Tanggal cek -->
                            <?= $dat['chk_date']; ?>
                        </th>
                        <th> <!-- Tanggal perbaikan -->
                            <?= $dat['fix_date']; ?>
                        </th>
                        <th> <!-- Keterangan -->
                            <?= $dat['comment']; ?>
                        </th>
                    </tr>
                    <?php
                            $idlist++;
                        }
                    ?>
                </tbody>
                <tr>
                </tr>
            </table>
        </div>

        <h2>
            Add <a href="php/add.php">here.</a>
        </h2>
        <h2>
            Remove <a href="php/remove_look.php">here.</a>
        </h2>
    </body>
</html>

<!-- Kalo mau, I bikin repo Github :] -->