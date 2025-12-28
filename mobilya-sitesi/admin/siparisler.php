<?php include '../config.php'; adminGirisKontrol();
$siparisler = $baglan->query("SELECT * FROM siparisler ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="tr">
<head><meta charset="UTF-8"><title>Siparişler</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
    <div class="container">
        <h2>Tüm Siparişler</h2>
        <table class="admin-table">
            <tr><th>ID</th><th>Müşteri</th><th>Telefon</th><th>Adres</th><th>Toplam</th><th>Durum</th><th>Dekont</th><th>İşlem</th></tr>
            <?php while($s = $siparisler->fetch_assoc()): ?>
            <tr>
                <td><?= $s['id'] ?></td>
                <td><?= htmlspecialchars($s['adsoyad']) ?></td>
                <td><?= htmlspecialchars($s['telefon']) ?></td>
                <td><?= htmlspecialchars($s['il'] . ' / ' . $s['ilce'] . ' - ' . $s['adres']) ?></td>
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
        <a href="panel.php" class="btn">Geri</a>
    </div>
</body>
</html>
