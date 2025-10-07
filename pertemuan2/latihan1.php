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
    <title>Daftar makanan</title>
</head>
<body>
    <h1>Daftar menu</h1>
    <ul>
    <?php foreach($resep as $r) :?>
        <li>
        <a href="latihan2.php?nama=<?php echo $r["nama"];?>&bahan=<?php echo $r["bahan"]?>&alat=<?php echo $r["alat"]?>&Biaya=<?php echo $r["Biaya"]?>&gambar=<?php echo $r["gambar"]?>"><?php echo $r["nama"];?></a>
        </li>
    <?php endforeach;?>
    </ul>
</body>
</html>