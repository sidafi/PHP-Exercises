<?php
require 'functions.php';
$mahasiswa = query("SELECT*FROM mahasiswa");
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page</title>
</head>
<body>
    
    <h1>Data Mahasiswa</h1>
    <br>
    <a href="tambahmahasiswa.php">Tambah data mahasiswa</a>
    <br>
    <br>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No.</th>
            <th>Aksi</th>
            <th>Nama</th>
            <th>Nim</th>
            <th>Jurusan</th>
            <th>Prodi</th>
            <th>Kelas</th>
        </tr>
        <?php $i = 1;?>
        <?php foreach($mahasiswa as $row) :?>

        <tr>
            <td><?php echo $i;?></td>
            <td>
                <a href="ubah.php?id=<?php echo $row["id"];?>">Edit</a> |
                <a href="hapus.php?id=<?php echo $row["id"];?>" onclick="return confirm ('Apakah anda yakin akan menghapu data ini?');">Delete</a>
            </td>
            <td><?php echo $row["nama"]?></td>
            <td><?php echo $row["nim"]?></td>
            <td><?php echo $row["jurusan"]?></td>
            <td><?php echo $row["prodi"]?></td>
            <td><?php echo $row["kelas"]?></td>
        </tr>
        <?php $i++?>
        <?php endforeach;?>
        
    </table>

</body>
</html>