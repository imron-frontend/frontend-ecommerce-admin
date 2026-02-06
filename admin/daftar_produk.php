<?php
require_once 'auth.php';

$produk_file = '../produk.txt';
$produk = [];

if (file_exists($produk_file)) {
    $produk = json_decode(file_get_contents($produk_file), true) ?? [];
}

// Hapus produk jika ada parameter ?hapus=index
if (isset($_GET['hapus'])) {
    $index = (int) $_GET['hapus'];
    if (isset($produk[$index])) {
        // Hapus gambar jika perlu
        $gambar_path = '../' . $produk[$index]['gambar'];
        if (file_exists($gambar_path)) unlink($gambar_path);

        // Hapus dari array
        array_splice($produk, $index, 1);
        file_put_contents($produk_file, json_encode($produk, JSON_PRETTY_PRINT));
        header("Location: daftar_produk.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Produk</title>
    <style>
        body { font-family: Arial; padding: 30px; background: #f5f5f5; }
        h2 { text-align: center; }
        .produk-container { display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; }
        .produk-card {
            width: 200px;
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        img { width: 100%; height: 150px; object-fit: cover; border-radius: 8px; }
        a.btn {
            display: inline-block;
            margin-top: 10px;
            padding: 6px 12px;
            background: #007bff;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }
        a.btn.delete { background: #dc3545; }
    </style>
</head>
<body>

<h2>Daftar Produk</h2>
<div class="produk-container">
    <?php foreach ($produk as $i => $p): ?>
        <div class="produk-card">
            <img src="../<?= $p['gambar'] ?>" alt="<?= $p['nama'] ?>">
            <h4><?= htmlspecialchars($p['nama']) ?></h4>
            <p>Rp <?= number_format($p['harga'], 0, ',', '.') ?></p>
            <small><?= ucfirst($p['kategori']) ?></small><br>
            <a href="edit_produk.php?index=<?= $i ?>" class="btn">Edit</a>
            <a href="daftar_produk.php?hapus=<?= $i ?>" class="btn delete" onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</a>
        </div>
    <?php endforeach; ?>
</div>

<br><br>
<div style="text-align:center;">
    <a href="dashboard.php">← Kembali ke Dashboard</a>
</div>
</body>
</html>
