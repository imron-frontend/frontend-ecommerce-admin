<?php
require_once 'auth.php';
$konten_file = '../promosi.txt';
$data = file_exists($konten_file) ? json_decode(file_get_contents($konten_file), true) : ['konten' => []];

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $konten = [];

    for ($i = 0; $i < 4; $i++) {
        $judul = $_POST["judul"][$i];
        $gambar = [];

        for ($j = 0; $j < 3; $j++) {
            $field = "gambar_" . $i . "_" . $j;
            if (isset($_FILES[$field]) && $_FILES[$field]['name']) {
                $nama_file = basename($_FILES[$field]['name']);
                $target = '../foto/' . $nama_file;
                move_uploaded_file($_FILES[$field]['tmp_name'], $target);
                $gambar[] = 'foto/' . $nama_file;
            } else {
                // Pakai gambar lama
                $gambar[] = $_POST["gambar_lama_{$i}_{$j}"];
            }
        }

        $konten[] = [
            'judul' => $judul,
            'gambar' => $gambar
        ];
    }

    file_put_contents($konten_file, json_encode(['konten' => $konten], JSON_PRETTY_PRINT));
    $pesan = "Data berhasil diperbarui!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Konten Gambar & Judul</title>
    <style>
        body { font-family: Arial; background: #f0f2f5; padding: 30px; }
        .container { max-width: 900px; margin: auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        h2 { text-align: center; }
        .blok { margin-bottom: 40px; border-top: 1px solid #ccc; padding-top: 20px; }
        label { font-weight: bold; display: block; margin-top: 10px; }
        input[type="text"], input[type="file"] {
            width: 100%; padding: 10px; margin-top: 5px; border-radius: 6px; border: 1px solid #ccc;
        }
        img { margin-top: 10px; max-width: 150px; border-radius: 10px; }
        button { padding: 12px 25px; background: #007bff; color: white; border: none; border-radius: 6px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .success { color: green; text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Foto Promo Produk</h2>
        <?php if ($pesan): ?><p class="success"><?= $pesan ?></p><?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
            <?php for ($i = 0; $i < 4; $i++): 
                $judul = $data['konten'][$i]['judul'] ?? '';
                $gambar = $data['konten'][$i]['gambar'] ?? ['', '', ''];
            ?>
            <div class="blok">
                <label>Judul <?= $i+1 ?>:</label>
                <input type="text" name="judul[]" value="<?= htmlspecialchars($judul) ?>" required>
                <?php for ($j = 0; $j < 3; $j++): ?>
                    <label>Gambar <?= $j+1 ?>:</label>
                    <img src="../<?= htmlspecialchars($gambar[$j]) ?>" alt="Gambar">
                    <input type="file" name="gambar_<?= $i ?>_<?= $j ?>" accept="image/*">
                    <input type="hidden" name="gambar_lama_<?= $i ?>_<?= $j ?>" value="<?= htmlspecialchars($gambar[$j]) ?>">
                <?php endfor; ?>
            </div>
            <?php endfor; ?>
            <button type="submit">Simpan Semua</button>
        </form>
    </div>

    <br><br>
    <div style="text-align:center;">
        <a href="dashboard.php">← Kembali ke Dashboard</a>
    </div>
</body>
</html>
