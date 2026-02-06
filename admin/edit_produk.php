<?php
require_once 'auth.php';

$produk_file = '../produk.txt';
$produk = json_decode(file_get_contents($produk_file), true) ?? [];
$index = (int) ($_GET['index'] ?? -1);

if (!isset($produk[$index])) {
    die("Produk tidak ditemukan.");
}

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $kategori = $_POST['kategori'];
    $gambar = $produk[$index]['gambar'];

    if ($_FILES['gambar']['name']) {
        $nama_file = basename($_FILES['gambar']['name']);
        $target = '../foto/' . $nama_file;
        move_uploaded_file($_FILES['gambar']['tmp_name'], $target);
        $gambar = 'foto/' . $nama_file;
    }

    $produk[$index] = [
        'nama' => $nama,
        'harga' => $harga,
        'gambar' => $gambar,
        'kategori' => $kategori
    ];

    file_put_contents($produk_file, json_encode($produk, JSON_PRETTY_PRINT));
    $pesan = "Produk berhasil diupdate.";
}
$p = $produk[$index];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    <style>
        body {
            font-family: Arial;
            background: #f8f9fa;
            padding: 40px;
        }

        .form-box {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input,
        select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        button {
            margin-top: 20px;
            padding: 10px 20px;
            border: none;
            background: #28a745;
            color: white;
            border-radius: 8px;
        }

        .back {
            display: block;
            margin-top: 20px;
            text-align: center;
        }

        .success {
            color: green;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="form-box">
    <h2>Edit Produk</h2>
    <?php if ($pesan): ?><p class="success"><?= $pesan ?></p><?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        <label>Nama Produk:</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($p['nama']) ?>" required>

        <label>Harga Produk:</label>
        <input type="number" name="harga" value="<?= $p['harga'] ?>" required>

        <label>Kategori:</label>
        <select name="kategori" required>
            <option value="produk1" <?= $p['kategori'] == 'produk 1' ? 'selected' : '' ?>>Produk 1</option>
            <option value="produk2" <?= $p['kategori'] == 'produk 2' ? 'selected' : '' ?>>Produk 2</option>
            <option value="produk3" <?= $p['kategori'] == 'produk 3' ? 'selected' : '' ?>>Produk 3</option>
            <option value="produk4" <?= $p['kategori'] == 'produk 4' ? 'selected' : '' ?>>Produk 4</option>
        </select>

        <label>Ganti Gambar (opsional):</label>
        <input type="file" name="gambar" accept="image/*">

        <button type="submit">Simpan Perubahan</button>
    </form>
    <a class="back" href="daftar_produk.php">← Kembali</a>
</div>

</body>
</html>
