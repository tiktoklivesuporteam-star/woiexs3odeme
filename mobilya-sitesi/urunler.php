<?php include 'config.php'; 
$session_id = session_id();
$sepet_sorgu = $baglan->query("SELECT SUM(adet) as toplam FROM sepet WHERE session_id='$session_id'");
$sepet_adet = $sepet_sorgu->fetch_assoc()['toplam'] ?? 0;
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobilya Dünyası</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="container">
            <h1><i class="fas fa-couch"></i> Mobilya Dünyası</h1>
            <div class="sag">
                <a href="sepet.php" class="sepet-icon">
                    <i class="fas fa-shopping-cart"></i> <span id="sepet-adet"><?= $sepet_adet ?></span>
                </a>
                <a href="https://wa.me/905545341612" target="_blank" class="whatsapp">
                    <i class="fab fa-whatsapp"></i> 0554 534 16 12
                </a>
                <a href="admin/index.php" class="admin-link">Admin</a>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="urunler">
            <?php
            $urunler = $baglan->query("SELECT * FROM urunler WHERE stok > 0 ORDER BY id DESC");
            if ($urunler->num_rows == 0) echo '<p>Henüz ürün yok. Admin panelinden ekleyin!</p>';
            while($u = $urunler->fetch_assoc()):
            ?>
            <div class="urun">
                <img src="uploads/<?= $u['resim'] ?? 'default.jpg' ?>" alt="<?= htmlspecialchars($u['baslik']) ?>" onerror="this.src='https://via.placeholder.com/250x200?text=Mobilya'">
                <h3><?= htmlspecialchars($u['baslik']) ?></h3>
                <p class="fiyat"><?= number_format($u['fiyat'], 2) ?> ₺</p>
                <p class="stok">Stok: <?= $u['stok'] ?> adet</p>
                <p class="ozellik"><?= nl2br(htmlspecialchars(substr($u['ozellikler'], 0, 100))) ?>...</p>
                <button onclick="sepeteEkle(<?= $u['id'] ?>)" class="btn">Sepete Ekle</button>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>
