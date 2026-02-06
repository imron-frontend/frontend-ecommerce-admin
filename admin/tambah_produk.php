<?php
require_once 'auth.php';
$produk_file = '../produk.txt';
$produk = file_exists($produk_file) ? json_decode(file_get_contents($produk_file), true) : [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $kategori = $_POST['kategori'];
    $gambar = '';
    if ($_FILES['gambar']['name']) {
        $nama_file = basename($_FILES['gambar']['name']);
        $target = '../foto/' . $nama_file;
        move_uploaded_file($_FILES['gambar']['tmp_name'], $target);
        $gambar = 'foto/' . $nama_file;
    }
    $produk[] = [
        'nama' => $nama,
        'harga' => $harga,
        'kategori' => $kategori,
        'gambar' => $gambar
    ];
    file_put_contents($produk_file, json_encode($produk, JSON_PRETTY_PRINT));
    header("Location: daftar_produk.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 40px;
        }
        .container {
            max-width: 500px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
        }
        input, select {
            width: 100%;
            padding: 12px 15px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #28a745;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
        }
        button:hover {
            background-color: #218838;
        }
        a {
            display: block;
            margin-top: 20px;
            text-align: center;
            color: #007bff;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        label {
            font-weight: bold;
            margin-top: 15px;
            display: block;
        }
    </style>
</head>
<body>
<h2>Tambah Produk Baru</h2>
<form method="POST" enctype="multipart/form-data">
    <input name="nama" placeholder="Nama Produk" required><br><br>
    <input name="harga" placeholder="Harga" type="number" required><br><br>
    <select name="kategori" required>
        <option value="produk1">Produk 1</option>
        <option value="produk2">Produk 2</option>
        <option value="produk3">Produk 3</option>
        <option value="produk4">Produk 4</option>
    </select><br><br>
    <input type="file" name="gambar" accept="image/*" required><br><br>
    <button type="submit">Upload</button>
</form>
<a href="dashboard.php">← Kembali</a>
</body>
</html>
