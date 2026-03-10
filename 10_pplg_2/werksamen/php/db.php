<?php

function check($dat) {
    if(isset($_POST[$dat])) {
        if($_POST[$dat] == NULL) return 0; else return $_POST[$dat];
    } else return 0;
}

function check_get($dat) {
    if(isset($_GET[$dat])) {
        if($_GET[$dat] == NULL)  return 0; else return $_GET[$dat];
    } else return 0;
}

function SQL() {
    $connection = mysqli_connect(
        "localhost",
        "root", // username
        "", // Password
        "lab_computer" // Database
    );

    return $connection;
}
        
function show() {
    $query = "SELECT * FROM inventory";
    $src = mysqli_query(SQL(), $query);
    return $src;
}
SQL();


function update($id) {
    // ...
}

function remove($id) {
    $query = "DELETE FROM inventory WHERE id = $id";
    mysqli_query(SQL(), $query);
}

function add($name, $amount, $good, $mi_damage, $ma_damage, $chk_date, $fix_date, $comment) {
    if(!isset($_POST[$comment])) $comment = "none";
    $query = "INSERT INTO inventory VALUES(NULL, '$name', '$amount', '$good', '$mi_damage', '$ma_damage', '$chk_date', '$fix_date', '$comment')";
    mysqli_query(SQL(), $query);
}

$idlist = 1;
// MySQL
$insert = check("insert");
if($insert == "add") add(check("name"), check("l_amount"), check("good"), check("mi_damage"), check("ma_damage"), check("chk_date"), check("fix_date"), check("comment"));


?>