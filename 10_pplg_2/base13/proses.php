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

function cek_table($username, $password){
    $query = "SELECT * FROM user WHERE username = '$username' AND password = '$password'";
    $data = mysqli_query(db(), $query);
    if($data->num_rows == 0){
    ?>
        <script>
            alert("data tidak di temukan");
        </script>
    <?php
    }else{
    ?>
    <script>
        alert("Selamat Datang!");
        location.href = "user/index.php";
    </script>
    <?php
    }
}

function cek_data($data){
    if(isset($_POST[$data])){
        if($_POST[$data] == NULL){
            return 0;
        }else{
            return $_POST[$data];
        }
    }else{
        return 0;
    }
}

$dor = cek_data("dor");

if($dor == "Register"){
    register(cek_data("user_reg"), cek_data("pass_reg"));
}elseif($dor == "Login"){
    cek_table(cek_data("user"), cek_data("pass"));
}
    

?>