<?php include 'config.php'; 
$session = session_id();
$sepet = $baglan->query("SELECT s.*, u.baslik, u.fiyat, u.resim FROM sepet s JOIN urunler u ON s.urun_id=u.id WHERE s.session_id='$session'");
$toplam = 0;
while($s = $sepet->fetch_assoc()) $toplam += $s['fiyat'] * $s['adet'];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Sepetim</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"></script>
</head>
<body>
    <div class="container">
        <h2><i class="fas fa-shopping-cart"></i> Sepetiniz</h2>
        <?php if ($sepet->num_rows == 0): ?>
            <p>Sepet boş. <a href="index.php">Alışverişe devam et</a></p>
        <?php else: ?>
            <?php $sepet->data_seek(0); while($s = $sepet->fetch_assoc()): ?>
            <div class="sepet-urun" style="display:flex; align-items:center; margin:1rem 0; padding:1rem; background:#fff; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.04);">
                <img src="uploads/<?= $s['resim'] ?? 'default.jpg' ?>" width="80" style="border-radius:5px;">
                <div style="flex:1; margin-left:1rem;">
                    <h4><?= htmlspecialchars($s['baslik']) ?></h4>
                    <p><?= number_format($s['fiyat'],2) ?> ₺ x <?= $s['adet'] ?></p>
                </div>
                <div style="display:flex; flex-direction:column; gap:0.5rem; align-items:flex-end;">
                    <div>
                        <button class="btn" onclick="sepetGuncelle(<?= $s['urun_id'] ?>, 'azalt')">-</button>
                        <span style="padding:0.5rem 0.8rem; display:inline-block;"><?= $s['adet'] ?></span>
                        <button class="btn" onclick="sepetGuncelle(<?= $s['urun_id'] ?>, 'artir')">+</button>
                        <button class="btn" style="background:#6c757d;" onclick="sepetGuncelle(<?= $s['urun_id'] ?>, 'sil')">Sil</button>
                    </div>
                    <strong><?= number_format($s['fiyat'] * $s['adet'],2) ?> ₺</strong>
                </div>
            </div>
            <?php endwhile; ?>
            <h3>Toplam: <?= number_format($toplam,2) ?> ₺</h3>
            <a href="odeme.php?toplam=<?= $toplam ?>" class="btn" style="display:inline-block;">Ödeme Yap →</a>
        <?php endif; ?>
        <a href="index.php" class="btn" style="background:#6c757d; margin-top:1rem;">Devam Et</a>
    </div>
    <script src="assets/js/script.js"></script>
</body>
</html>
