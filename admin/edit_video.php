<?php
require_once 'auth.php';
require_once 'config.php';

$pesan = '';
$konten = [
    'nama_toko' => '',
    'judul' => '',
    'gambar' => '',
    'video' => ''
];

// Baca data dari konten.txt
if (file_exists(KONTEN_FILE)) {
    $konten = json_decode(file_get_contents(KONTEN_FILE), true);
}

// Proses upload video
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['video'])) {
    $file = $_FILES['video'];
    $target_dir = '../video/';
    $nama_file = basename($file['name']);
    $target_file = $target_dir . $nama_file;
    $tipe_file = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Validasi tipe video
    $tipe_valid = ['mp4', 'webm', 'ogg'];
    if (in_array($tipe_file, $tipe_valid)) {
        if (move_uploaded_file($file['tmp_name'], $target_file)) {
            $konten['video'] = 'video/' . $nama_file;
            file_put_contents(KONTEN_FILE, json_encode($konten, JSON_PRETTY_PRINT));
            $pesan = "Video berhasil diupload dan diperbarui!";
        } else {
            $pesan = "Gagal mengupload file video.";
        }
    } else {
        $pesan = "Hanya file video (mp4, webm, ogg) yang diizinkan.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Video Utama</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f7;
            padding: 40px;
        }
        .form-box {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
        }
        video {
            display: block;
            margin: 15px auto;
            max-width: 100%;
            border-radius: 8px;
        }
        input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
        }
        button {
            margin-top: 20px;
            width: 100%;
            padding: 12px;
            background-color: #6f42c1;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        button:hover {
            background-color: #5a32a3;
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
        <h2>Edit Video Website</h2>
        <?php if ($pesan): ?>
            <p class="success"><?= $pesan ?></p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <label>Video Saat Ini:</label>
            <video controls>
                <source src="../<?= $konten['video'] ?>" type="video/mp4">
                Browser Anda tidak mendukung video.
            </video>

            <label>Upload Video Baru:</label>
            <input type="file" name="video" accept="video/mp4,video/webm,video/ogg" required>
            <button type="submit">Upload dan Simpan</button>
        </form>

        <a class="back" href="dashboard.php">← Kembali ke Dashboard</a>
    </div>
</body>
</html>
