<?php
session_start(); //selalu dipake setiap session
// jika session kunci adalah kosong
// header("location../index.php") kembalikan ke index.php diluar folder

if (isset($_SESSION) == TRUE){
    header("Location:../index.php");
    if($_SESSION["kunci"] == "kosong"){
        header("location:../index.php?status=imigran");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <h1>Selamat Datang</h1>
    <h2>Dashboard</h2>
</body>
</html>