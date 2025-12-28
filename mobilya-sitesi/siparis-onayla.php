<?php include 'config.php'; 
$siparis_id = (int)($_GET['siparis_id'] ?? 0);
$siparis = $baglan->query("SELECT * FROM siparisler WHERE id=$siparis_id")->fetch_assoc();
$banka = $baglan->query("SELECT * FROM banka LIMIT 1")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Sipariş Onayı</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Siparişiniz Alındı! (ID: <?= $siparis_id ?>)</h2>
        <p>Adres: <?= htmlspecialchars($siparis['adsoyad'] . ' - ' . $siparis['adres']) ?></p>
        <p>Toplam: <?= number_format($siparis['toplam'],2) ?> ₺</p>

        <h3>Ödeme Bilgileri (Havale/EFT)</h3>
        <div style="background:#f8f9fa; padding:1rem; border-radius:10px;">
            <p><strong>Banka:</strong> <?= htmlspecialchars($banka['banka_adi']) ?></p>
            <p><strong>IBAN:</strong> <?= htmlspecialchars($banka['iban']) ?></p>
            <p><strong>Hesap Sahibi:</strong> <?= htmlspecialchars($banka['adsoyad']) ?></p>
            <p><strong>Açıklama:</strong> <?= nl2br(htmlspecialchars($banka['aciklama'])) ?></p>
        </div>

        <p>Dekontu aşağıdan yükleyebilirsiniz veya WhatsApp'tan (0554 534 16 12) gönderebilirsiniz.</p>

        <h3>Dekont Yükle</h3>
        <?php if ($siparis['dekont']): ?>
            <p>Yüklü dekont: <a href="uploads/<?= htmlspecialchars($siparis['dekont']) ?>" target="_blank">Görüntüle</a></p>
        <?php endif; ?>
        <form method="POST" action="dekont-yukle.php" enctype="multipart/form-data">
            <input type="hidden" name="siparis_id" value="<?= $siparis_id ?>">
            <input type="file" name="dekont" accept="image/*,application/pdf" required>
            <button type="submit" class="btn">Dekont Yükle</button>
        </form>

        <p>Admin onayı bekleniyor. Sipariş durumunu admin panelinden takip edebilirsiniz.</p>
        <a href="index.php" class="btn">Ana Sayfa</a>
    </div>
</body>
</html>
