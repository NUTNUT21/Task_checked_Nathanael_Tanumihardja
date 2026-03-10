<?php
function oke(){
    return 10;
}
function yakali(){
    echo 10;
}
?>
<html>
    <head>
        <title>
            return to og
        </title>
    </head>
    <body>
        <h1>
            <?php
            if(oke()==10){
                echo "berhasil";
            }
            ?>
        </h1>
    </body>
</html>