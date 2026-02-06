<?php
// Ambil konten utama dari file
$konten1 = [
    'nama_toko' => 'Toko Default',
    'judul' => 'Judul Default',
    'gambar' => 'foto/default.jpg',
    'video' => 'video/default.mp4'
];
$produk = [];

if (file_exists('konten.txt')) {
    $konten1 = json_decode(file_get_contents('konten.txt'), true);
}

if (file_exists('produk.txt')) {
    $produk = json_decode(file_get_contents('produk.txt'), true);
}

// Kelompokkan produk berdasarkan kategori
$produk_produk1 = [];
$produk_produk2 = [];
$produk_produk3 = [];
$produk_produk4 = [];

foreach ($produk as $item) {
    switch (strtolower($item['kategori'] ?? '')) {
        case 'produk1':
            $produk_produk1[] = $item;
            break;
        case 'produk2':
            $produk_produk2[] = $item;
            break;
        case 'produk3':
            $produk_produk3[] = $item;
            break;
        case 'produk4':
            $produk_produk4[] = $item;
            break;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= htmlspecialchars($konten1['nama_toko']) ?> - Promo</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>

<header>
    <h1><?= htmlspecialchars($konten1['nama_toko']) ?></h1>
</header>

<section class="video">
    <video controls autoplay loop muted playsinline height="650" width="1300">
        <source src="<?= htmlspecialchars($konten1['video']) ?>" type="video/mp4" />
    </video>
</section>

<section class="products">
    <h2>Produk Unggulan</h2>
    <?php if (!empty($produk_produk1)): ?>
        <div class="product-list">
            <div class="product">
                <?php foreach ($produk_produk1 as $item): ?>
                    <img src="<?= $item['gambar'] ?>" alt="<?= $item['nama'] ?>">
                    <p><?= $item['nama'] ?></p>
                    <p><strong>Rp <?= number_format($item['harga'], 0, ',', '.') ?></strong></p>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <?php if (!empty($produk_produk2)): ?>
            <div class="product">
                <?php foreach ($produk_produk2 as $item): ?>
                    <img src="<?= $item['gambar'] ?>" alt="<?= $item['nama'] ?>">
                    <p><?= $item['nama'] ?></p>
                    <p><strong>Rp <?= number_format($item['harga'], 0, ',', '.') ?></strong></p>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <?php if (!empty($produk_produk3)): ?>
            <div class="product">
                <?php foreach ($produk_produk3 as $item): ?>
                    <img src="<?= $item['gambar'] ?>" alt="<?= $item['nama'] ?>">
                    <p><?= $item['nama'] ?></p>
                    <p><strong>Rp <?= number_format($item['harga'], 0, ',', '.') ?></strong></p>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <?php if (!empty($produk_produk4)): ?>
            <div class="product">
                <?php foreach ($produk_produk4 as $item): ?>
                    <img src="<?= $item['gambar'] ?>" alt="<?= $item['nama'] ?>">
                    <p><?= $item['nama'] ?></p>
                    <p><strong>Rp <?= number_format($item['harga'], 0, ',', '.') ?></strong></p>
                <?php endforeach; ?>

            </div>
        </div>
    <?php endif; ?>
    <a
            href="<?= htmlspecialchars($konten1['shopee'] ?? '#') ?>"
            target="_blank"
            >Lihat di Shopee</a
          >
</section>

  <?php
$file = "promosi.txt";
$konten = [];

if (file_exists($file)) {
    $data = json_decode(file_get_contents($file), true);
    $konten = $data['konten'] ?? [];
}
?>

<section class="poto-produk">
  <div class="promo1">
    <?php foreach ($konten as $blok): ?>
      <div class="blok-konten">
        <h2 style="text-align:center; font-weight:bold;"><?= htmlspecialchars($blok['judul']) ?></h2>
        <div class="gambar-grid">
          <?php foreach ($blok['gambar'] as $img): ?>
            <div class="gambar-item">
              <img src="<?= htmlspecialchars($img) ?>" alt="Gambar Produk" />
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<footer>
    <p>
        <?= htmlspecialchars($konten1['nama_toko']) ?> |
        <a href="<?= htmlspecialchars($konten1['shopee'] ?? '#') ?>" target="_blank">Kunjungi Toko</a>
    </p>
</footer>

<div class="wa-float">
  <a href="https://wa.me/<?= htmlspecialchars($konten1['whatsapp'] ?? '6281234567890') ?>" target="_blank">
    <img src="icon/wa.png" alt="WhatsApp">
  </a>
</div>

<script src="script.js"></script>
</body>
</html>
