<?php
include 'kalkulasi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Kalkulator Suhu</title>
</head>
<body>

    <h2>Hasil Konversi:</h2>
    <ul>
        <li>Celcius: <?php echo number_format($c, 2); ?> °C</li>
        <li>Fahrenheit: <?php echo number_format($f, 2); ?> °F</li>
        <li>Kelvin: <?php echo number_format($k, 2); ?> K</li>
        <li>Reamur: <?php echo number_format($r, 2); ?> °R</li>
    </ul>

    <hr>

    <form action="" method="GET">
        <div>
            <label>Celcius:</label>
            <input type="number" step="any" name="celcius">
            <button type="submit" name="hitung_c">Konversi Celcius</button>
        </div><br>

        <div>
            <label>Fahrenheit:</label>
            <input type="number" step="any" name="fahrenheit">
            <button type="submit" name="hitung_f">Konversi Fahrenheit</button>
        </div><br>

        <div>
            <label>Kelvin:</label>
            <input type="number" step="any" name="kelvin">
            <button type="submit" name="hitung_k">Konversi Kelvin</button>
        </div><br>

        <div>
            <label>Reamur:</label>
            <input type="number" step="any" name="reamur">
            <button type="submit" name="hitung_r">Konversi Reamur</button>
        </div>
    </form>

    <br>
    <a href="index.php">
        <button type="button">Bersihkan</button>
    </a>

</body>
</html>