<?php
require_once 'auth.php';
require_once 'config.php';

$pesan = '';
$konten = [
    'nama_toko' => '',
    'whatsapp' => '',
    'shopee' => ''
];

// Baca data dari file konten.txt
if (file_exists(KONTEN_FILE)) {
    $konten_json = file_get_contents(KONTEN_FILE);
    $konten = json_decode($konten_json, true);
}

// Proses jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $konten['nama_toko'] = $_POST['nama_toko'] ?? $konten['nama_toko'];
    $konten['whatsapp']  = $_POST['whatsapp'] ?? $konten['whatsapp'];
    $konten['shopee']    = $_POST['shopee'] ?? $konten['shopee'];

    // Simpan ke file
    file_put_contents(KONTEN_FILE, json_encode($konten, JSON_PRETTY_PRINT));
    $pesan = "Nama toko berhasil diperbarui!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Nama Toko</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f7;
            padding: 40px;
        }
        .form-box {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
        }
        label {
            font-weight: bold;
            display: block;
            margin: 20px 0 5px;
        }
        input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }
        button {
            margin-top: 20px;
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        .success {
            color: green;
            text-align: center;
            margin-top: 10px;
        }
        .back {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #007bff;
        }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Edit Nama Toko</h2>
        <?php if ($pesan): ?>
            <p class="success"><?= $pesan ?></p>
        <?php endif; ?>
        <form method="POST">
            <label>Nama Toko Saat Ini:</label>
            <input type="text" name="nama_toko" value="<?= htmlspecialchars($konten['nama_toko'] ?? '') ?>" required>
            <label for="whatsapp">Nomor WhatsApp (628xxxxxxxxxxx)</label>
            <input type="text" name="whatsapp" id="whatsapp" value="<?= htmlspecialchars($konten['whatsapp'] ?? '') ?>" required>

            <label for="shopee">Link Shopee</label>
            <input type="text" name="shopee" id="shopee" value="<?= htmlspecialchars($konten['shopee'] ?? '') ?>" required>
            <button type="submit">Simpan Perubahan</button>
        </form>
        <a class="back" href="dashboard.php">← Kembali ke Dashboard</a>
    </div>
</body>
</html>
