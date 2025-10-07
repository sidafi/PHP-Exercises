<?php
if(!isset($_GET["nama"]) || !isset($_GET["bahan"]) || !isset($_GET["alat"]) || !isset($_GET["Biaya"]) || !isset($_GET["gambar"])) {
    header("Location: latihan1.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail menu</title>
</head>
<body>
    <h1>Detail menu</h1>    
<ul>
    <li><img src="img/<?php echo $_GET["gambar"];?>"></li>
    <li><?php echo $_GET["nama"];?></li>
    <li><?php echo $_GET["alat"];?></li>
    <li><?php echo $_GET["bahan"];?></li>
    <li><?php echo $_GET["Biaya"];?></li>
</ul>

</body>
</html>