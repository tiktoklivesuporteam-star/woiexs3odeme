<?php include '../config.php'; adminGirisKontrol();
if ($_POST) {
    $banka_adi = $baglan->real_escape_string($_POST['banka_adi']); 
    $iban = $baglan->real_escape_string($_POST['iban']); 
    $adsoyad = $baglan->real_escape_string($_POST['adsoyad']); 
    $aciklama = $baglan->real_escape_string($_POST['aciklama']);
    $baglan->query("UPDATE banka SET banka_adi='$banka_adi', iban='$iban', adsoyad='$adsoyad', aciklama='$aciklama' WHERE id=1");
    $mesaj = 'Güncellendi!';
}
$banka = $baglan->query("SELECT * FROM banka LIMIT 1")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="tr">
<head><meta charset="UTF-8"><title>IBAN Düzenle</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
    <div class="container">
        <h2>IBAN Bilgileri Düzenle</h2>
        <?php if (isset($mesaj)) echo "<p style='color:green;'>$mesaj</p>"; ?>
        <form method="POST">
            <input type="text" name="banka_adi" placeholder="Banka Adı" value="<?= htmlspecialchars($banka['banka_adi'] ?? '') ?>" required>
            <input type="text" name="iban" placeholder="IBAN" value="<?= htmlspecialchars($banka['iban'] ?? '') ?>" required>
            <input type="text" name="adsoyad" placeholder="Hesap Sahibi" value="<?= htmlspecialchars($banka['adsoyad'] ?? '') ?>" required>
            <textarea name="aciklama" placeholder="Açıklama"><?= htmlspecialchars($banka['aciklama'] ?? '') ?></textarea>
            <button type="submit" class="btn">Güncelle</button>
        </form>
        <a href="panel.php" class="btn">Geri</a>
    </div>
</body>
</html>
