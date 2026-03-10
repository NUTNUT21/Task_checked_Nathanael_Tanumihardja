<?php include 'proses.php' ?>
<html>
    <head>
        <title>Login dan Register menggunakan MySql</title>
    </head>
    <body>
        <h1>Login</h1>
        <form action="" method="post">
            <label for="">Username</label>
            <input type="text" name="user">
            <br>
            <label for="">Password</label>
            <input type="password" name="pass">
            <br>
            <input type="submit" name="dor" value="Login">
        </form>
        <h2>Tidak punya akun? Buat <a href="register.php">disini!</a></h2>
    </body>
</html>