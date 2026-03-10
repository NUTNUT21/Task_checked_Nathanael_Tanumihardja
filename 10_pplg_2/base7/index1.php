<?php
    //jika isset sudah benar maka 
    //kembalikan nilainya
    //lainnya, kembalikan "belum ada umurnya"

function Pengukur_umur($data){
    if(isset($_GET[$data]) == false){
        echo "belum ada data"
    }else{
        if(isset($_GET[$data])>= 15){
            echo "Dewasa"
    }else{
        echo "Kecil"
    }
}
}
?>

<html>
<head>
    <title>cek umur</title>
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
    <input type="submit" value = "kirim">
    </form>
</body>
</html>