<?php
// Koneksi ke db
$conn = mysqli_connect("localhost","root","","universitas");
// Ambil data dari tabel mahasiswa
$result = mysqli_query($conn, "SELECT * FROM mahasiswa");
// cek apakah tabelnya ada atau tidak
if (!$result) {
    echo mysqli_error($conn);
}
// ambil data(fetch) mahasiswa dari object result 
// ada 4 cara
// mysqli_fetch_row() = mengembalikan array numeric (indeks angka)
// mysqli_fetch_assoc() = mengembalikan array assosiatif (indeks key)
// mysqli_fetch_array() = mengebalikan keduanya
// mysqli_fetch_object() =

// while ($mhs = mysqli_fetch_assoc($result)) {
// var_dump($mhs);
// }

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
        <?php while ($row = mysqli_fetch_assoc($result)) :?>

        <tr>
            <td><?php echo $i;?></td>
            <td>
                <a href="">Edit</a> |
                <a href="">Delete</a>
            </td>
            <td><?php echo $row["nama"]?></td>
            <td><?php echo $row["nim"]?></td>
            <td><?php echo $row["jurusan"]?></td>
            <td><?php echo $row["prodi"]?></td>
            <td><?php echo $row["kelas"]?></td>
        </tr>
        <?php $i++?>
        <?php endwhile;?>
        
    </table>

</body>
</html>