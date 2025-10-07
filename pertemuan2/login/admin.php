<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Halaman Admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f1f1f1;
            padding: 40px;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            max-width: 800px;
            margin: auto;
        }

        h1 {
            color: #333;
        }

        .menu {
            margin: 20px 0;
        }

        .menu a {
            display: inline-block;
            margin-right: 15px;
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
        }

        .menu a:hover {
            text-decoration: underline;
        }

        .content {
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #eee;
        }

        .logout {
            margin-top: 30px;
            display: inline-block;
            color: red;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Selamat Datang, Admin</h1>

        <div class="menu">
            <a href="#">Kelola Pengguna</a>
            <a href="#">Lihat Data</a>
            <a href="#">Pengaturan</a>
        </div>

        <div class="content">
            <h2>Data Pengguna (Dummy)</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
                <tr>
                    <td>1</td>
                    <td>Budi</td>
                    <td>budi@gmail.com</td>
                    <td><a href="#">Edit</a> | <a href="#">Hapus</a></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Siti</td>
                    <td>siti@yahoo.com</td>
                    <td><a href="#">Edit</a> | <a href="#">Hapus</a></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Agus</td>
                    <td>agus@outlook.com</td>
                    <td><a href="#">Edit</a> | <a href="#">Hapus</a></td>
                </tr>
            </table>
        </div>

        <a class="logout" href="login.php">Logout</a>
    </div>
</body>
</html>
