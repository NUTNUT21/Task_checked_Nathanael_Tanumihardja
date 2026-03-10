<?php
$c = 0; $f = 32; $k = 273.15; $r = 0;

function dariCelcius() {
    global $c, $f, $k, $r;
    $f = ($c * 9/5) + 32;
    $k = $c + 273.15;
    $r = $c * 4/5;
}

function dariFahrenheit() {
    global $c, $f, $k, $r;
    $c = ($f - 32) * 5/9;
    $k = $c + 273.15;
    $r = $c * 4/5;
}

function dariKelvin() {
    global $c, $f, $k, $r;
    $c = $k - 273.15;
    $f = ($c * 9/5) + 32;
    $r = $c * 4/5;
}

function dariReamur() {
    global $c, $f, $k, $r;
    $c = $r * 5/4;
    $f = ($c * 9/5) + 32;
    $k = $c + 273.15;
}

if ($_GET) {
    if (isset($_GET['hitung_c']) && $_GET['celcius'] !== "") {
        $c = $_GET['celcius'];
        dariCelcius();
    } 
    elseif (isset($_GET['hitung_f']) && $_GET['fahrenheit'] !== "") {
        $f = $_GET['fahrenheit'];
        dariFahrenheit();
    } 
    elseif (isset($_GET['hitung_k']) && $_GET['kelvin'] !== "") {
        $k = $_GET['kelvin'];
        dariKelvin();
    } 
    elseif (isset($_GET['hitung_r']) && $_GET['reamur'] !== "") {
        $r = $_GET['reamur'];
        dariReamur();
    }
}
?>