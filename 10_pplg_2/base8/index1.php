<?php
function ($data1 , $data2){
    if (!isset($_GET[$data1]) || $_GET[$data1]== "" || !isset($_GET[$data2] || $_GET[$data2]) == ""){
        return 0;
    }else{
        $angka1 = $_GET[$data1] ; 
        $angka2 = $_GET[$data2] ; 
        $hasil = $angka1 + $angka2 ;
        echo $hasil
    }
}
?>

<html>
    <head>
        <title>
            best practice
        </title>
    </head>
    <body>
        <h1>angka 1 = </h1>
        <h2>angka 2 = </h2>
        <h2>hasil = </h2>
        <br>
        <form action="">
            <label>
                angka 1
            </label>
            <input type="number" name = "angka1">
            <label>angka 2</label>
            <input type="number" name = "angka2">
            <br>
            <input type="submit" value="tambah">
        </form>
    </body>
</html>