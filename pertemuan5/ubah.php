<?php
require 'functions.php';


// Ambil data dari url
$id = $_GET["id"];


// cek apakah tombol sudah ditekan apa belum
if (isset ($_POST["submit"])) {

    // cek apakah data berhasil ditambahkan atau tidak
    if (ubah ($_POST) > 0) {
        echo "
        <script>
        alert('data berhasil ubah');
        document.location.href = 'index.php';
        </script>
        ";
    } else {
        echo "
        <script>
        alert('data gagal diubah');
        document.location.href = 'index.php';
        </script>
        ";
    }
    
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah data mahasiswa</title>
</head>
<body>
    
    <h1>Ubah data mahasiswa</h1>

    <form action="" method="post">
        <ul>
            <li>
                <label for="nama">Nama : </label>
                <input type="text" name="nama" id="nama" required>
            </li>
            <li>
                <label for="nim">Nim : </label>
                <input type="text" name="nim" id="nim" required>
            </li>
            <li>
                <label for="jurusan">Jurusan : </label>
                <input type="text" name="jurusan" id="jurusan" required>
            </li>
            <li>
                <label for="prodi">Program Studi : </label>
                <input type="text" name="prodi" id="prodi" required>
            </li>
            <li>
                <label for="kelas">Kelas : </label>
                <input type="text" name="kelas" id="kelas" required>
            </li>
            <button style="height: 50px; width: 100px" type="submit" name="submit">Ubah data</button>
        </ul>
    </form>
    <br>
    <a href="index.php">Kembali ke data</a>


</body>
</html>