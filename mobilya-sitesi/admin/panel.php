<?php include '../config.php'; adminGirisKontrol(); ?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Admin Panel - Mobilya Yönetimi</h1>
        <a href="cikis.php" class="btn" style="background:#dc3545; float:right;">Çıkış</a>

        <h2>İşlemler</h2>
        <a href="urun-ekle.php" class="btn">Ürün Ekle</a>
        <a href="siparisler.php" class="btn">Siparişler</a>
        <a href="iban-duzenle.php" class="btn">IBAN Düzenle</a>

        <h2>Son Ürünler</h2>
        <table class="admin-table">
            <tr><th>ID</th><th>Başlık</th><th>Fiyat</th><th>Stok</th><th>İşlem</th></tr>
            <?php
            $urunler = $baglan->query("SELECT * FROM urunler ORDER BY id DESC LIMIT 10");
            while($u = $urunler->fetch_assoc()):
            ?>
            <tr>
                <td><?= $u['id'] ?></td>
                <td><?= htmlspecialchars($u['baslik']) ?></td>
                <td><?= number_format($u['fiyat'],2) ?> ₺</td>
                <td><?= $u['stok'] ?></td>
                <td>
                    <a href="urun-duzenle.php?id=<?= $u['id'] ?>" class="btn" style="padding:0.25rem;">Düzenle</a>
                    <a href="urun-sil.php?id=<?= $u['id'] ?>" onclick="return confirm('Sil?')" class="btn" style="background:#dc3545;">Sil</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>

        <h2>Bekleyen Siparişler</h2>
        <table class="admin-table">
            <tr><th>ID</th><th>Müşteri</th><th>Toplam</th><th>Durum</th><th>Dekont</th><th>İşlem</th></tr>
            <?php
            $sip = $baglan->query("SELECT * FROM siparisler ORDER BY id DESC LIMIT 10");
            while($s = $sip->fetch_assoc()):
            ?>
            <tr>
                <td><?= $s['id'] ?></td>
                <td><?= htmlspecialchars($s['adsoyad']) ?></td>
                <td><?= number_format($s['toplam'],2) ?> ₺</td>
                <td><?= htmlspecialchars($s['durum']) ?></td>
                <td><?php if ($s['dekont']) echo '<a href="../uploads/' . $s['dekont'] . '" target="_blank">Gör</a>'; else echo 'Yok'; ?></td>
                <td>
                    <?php if ($s['durum'] == 'dekont-yüklendi' || $s['durum'] == 'bekliyor'): ?>
                    <a href="siparis-onayla.php?id=<?= $s['id'] ?>&durum=onaylandi" class="btn-yesno btn-onayla">Onayla</a>
                    <a href="siparis-onayla.php?id=<?= $s['id'] ?>&durum=reddedildi" class="btn-yesno btn-reddet">Reddet</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
