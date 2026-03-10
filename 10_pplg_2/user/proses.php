<?php
function db(){
    global $koneksi;
    $koneksi = mysqli_connect(
        "localhost",
        "root",
        "root",
        "vegan"
    );
    return $koneksi;
}
function register($username, $password){
    $query = "INSERT INTO user VALUES(NULL,'$username','$password','$username')";
    mysqli_query(db(), $query);
    ?>
    <script>
        alert("Akun telah ditambah!");
    </script>
    <?php
}
function cek_data($data){
    if(isset($_GET[$data]) == true){
        if($_GET[$data] == NULL){
            return 0;
        }else{
            return $_GET[$data];
        }
    }else{
        return 0;
    }
}
$dor = cek_data("dor");
if($dor == "Register"){
    register(cek_data("user_reg"), cek_data("pass_reg"));
}
?>