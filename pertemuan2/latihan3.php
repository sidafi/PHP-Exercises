<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POST</title>
</head>
<body>
<?php if (isset($_POST["submit"])) :?>
<h1>Halo, Selamat datang <?php echo $_POST["nama"];?> </h1>
<?php endif;?>
<form action="" method="post">
    Masukkan nama:
    <input type="text" name="nama">
    <br>
    Masukkan password:
    <input type="password" name="password">
    <br>
    <button style="width: 100px; height: 50px;" type="submit" name="submit">Send</button>
</form>
</body>
</html>