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

function Tambah($data){
    $query = "INSERT INTO sayur VALUES(NULL,'$data')";
    mysqli_query(db(), $query);
?>
<script>
    alert("Data telah ditambahkan!");
    location.href="index.php";
</script>
<?php
}

function Rubah($id, $data_baru){
    $query = "UPDATE sayur SET nama = '$data_baru' WHERE id_sayur = $id";
    mysqli_query(db(), $query);
?>
<script>
    alert("Data telah dirubah!");
    location.href="index.php";
</script>
<?php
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

function tampil(){
    $query = "SELECT * FROM sayur";
    $source = mysqli_query(db(), $query);
    return $source;
}

if (cek_data("dor") == "Tambah"){
    Tambah(cek_data("sayur"));
}else if(cek_data("dor") == "rubah"){
    Rubah(cek_data("id"), cek_data("rubah_sayur"));
}
?>