<?php include 'auth.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #e9f0f7;
            margin: 0;
            padding: 0;
        }
        .navbar {
            background-color: #007bff;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .navbar h2 {
            margin: 0;
        }
        .container {
            max-width: 600px;
            background: white;
            margin: 30px auto;
            padding: 20px 30px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .container ul {
            list-style: none;
            padding: 0;
        }
        .container li {
            margin: 15px 0;
        }
        .container a {
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
        }
        .container a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>Dashboard Admin</h2>
    </div>
    <div class="container">
        <ul>
            <li><a href="edit_nama_toko.php">📝 Edit Nama Toko</a></li>
            <li><a href="edit_foto.php">🖼️ Edit Foto</a></li>
            <li><a href="edit_video.php">🎬 Edit Video</a></li>
            <li><a href="daftar_produk.php">📝 Kelola Produk</a></li>
            <li><a href="tambah_produk.php">➕ Tambah Produk</a></li>
            <li><a href="logout.php">🚪 Logout</a></li>
        </ul>
    </div>
</body>
</html>
