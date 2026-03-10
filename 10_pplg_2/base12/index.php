<?php include 'proses.php' ?>
<html>
    <head>
        <title>CRUD Function</title>
        <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }

        h1 {
            color: #fff;
            text-align: center;
            margin-bottom: 30px;
            font-size: 2.5em;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        /* Form Tambah Sayur */
        form {
            background: rgba(255, 255, 255, 0.95);
            max-width: 500px;
            margin: 0 auto 30px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        label {
            display: block;
            margin-bottom: 10px;
            color: #555;
            font-weight: 600;
            font-size: 1.1em;
        }

        input[type="text"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1em;
            transition: border-color 0.3s;
            margin-bottom: 15px;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #667eea;
        }

        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        input[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        /* Tombol Refresh */
        a {
            text-decoration: none;
            display: block;
            text-align: center;
            margin-bottom: 30px;
        }

        button {
            padding: 10px 25px;
            background: #fff;
            color: #667eea;
            border: 2px solid #fff;
            border-radius: 25px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        button:hover {
            background: transparent;
            color: #fff;
        }

        hr {
            border: none;
            height: 2px;
            background: rgba(255,255,255,0.3);
            margin: 30px auto;
            max-width: 800px;
        }

        /* Tabel Daftar Sayur */
        table {
            background: rgba(255, 255, 255, 0.95);
            margin: 0 auto;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            border-collapse: collapse;
            width: 90%;
            max-width: 800px;
        }

        th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #eee;
            color: #555;
        }

        tr:hover {
            background: #f8f9ff;
        }

        tr:last-child td {
            border-bottom: none;
        }

        /* Link Aksi */
        td a {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: 600;
            transition: all 0.3s;
            margin: 0 5px;
        }

        td a[href*="hapus"] {
            background: #ff6b6b;
            color: white;
        }

        td a[href*="hapus"]:hover {
            background: #ee5a5a;
            transform: scale(1.05);
        }

        td a[href*="rubah"] {
            background: #4ecdc4;
            color: white;
        }

        td a[href*="rubah"]:hover {
            background: #45b7b8;
            transform: scale(1.05);
        }

        /* Responsive */
        @media (max-width: 600px) {
            body {
                padding: 20px 10px;
            }

            h1 {
                font-size: 1.8em;
            }

            table {
                font-size: 0.9em;
            }

            td a {
                padding: 6px 12px;
                font-size: 0.8em;
            }
        }
        </style>
    </head>
    <body>
        
        <table>
        </table>

        <h1>Tambah sayur</h1>
        <form action="" method="GET">
            <label>Sayur</label>
            <input type="text" name="sayur">
            <input type="submit" name="dor" value="Tambah">
        </form>

        <a href="index.php">
            <button>Refresh</button>
        </a>

        <hr>

        <h1>Daftar Sayur</h1>
        <table border="1">
            <tr>
                <th>No</th>
                <th>Nama Sayur</th>
                <th colspan="2">Aksi</th>
            </tr>

            <?php 
            $num = 1;
            foreach(tampil() as $data){
            ?>
            <tr>
                <td><?= $num; ?></td>
                <td><?= $data['nama']; ?></td>
                <td><a href="hapus.php?id=<?= $data['id_sayur']; ?>">Hapus</a></td>
                <td><a href="rubah.php?id=<?= $data['id_sayur']; ?>">Rubah</a></td>
            </tr>
            <?php
                $num++;
            }
            ?>
        </table>
        
    </body>
</html>