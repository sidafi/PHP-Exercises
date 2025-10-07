<?php
$resep = [
    ["nama" => "Nasi goreng", "bahan" => "Nasi", "alat" => "Panci penggorengan", "Biaya" => 40000, "gambar" => "nasigoreng.jpg"],
    ["nama" => "Mie goreng", "bahan" => "Mie", "alat" => "Panci rebus", "Biaya" => 30000, "gambar" => "miegoreng.avif"]  
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resep Makanan</title>
</head>
<body>
    <h1>Daftar resep</h1>

    <?php foreach( $resep as $r ) :?>
        <ul>
            <li>Nama : <?php echo $r["nama"]; ?></li>
            <li>Bahan : <?php echo $r["bahan"]; ?></li>
            <li>Alat : <?php echo $r["alat"]; ?></li>
            <li>Biaya : <?php echo $r["Biaya"]; ?></li>
            <li>Gambar : <img src="img/<?php echo $r["gambar"];?>"></li>
        </ul>
    <?php endforeach; ?>
</body>
</html>


