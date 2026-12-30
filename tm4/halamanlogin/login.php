<?php
    // memanggil bootstrap.php, menampilkan flash, dan form yang dikirim ke login_post.php.
    include_once("bootstrap.php");
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Halaman Login</title>
    </head>
    <body>
        <h1>Halaman Login</h1>
        <?php Flash::tampilkan(); ?>

        <form action="login_post.php" method="post">
            <input type="text" name="username" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="submit" value="Login">
        </form>
        <p>Belum punya akun? <a href="registrasi.php">Registrasi</a></p>
    </body>
</html>
