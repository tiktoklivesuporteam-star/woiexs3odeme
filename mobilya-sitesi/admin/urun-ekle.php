<?php include '../config.php'; adminGirisKontrol();
if ($_POST) {
    $baslik = $baglan->real_escape_string($_POST['baslik']); 
    $aciklama = $baglan->real_escape_string($_POST['aciklama']); 
    $ozellikler = $baglan->real_escape_string($_POST['ozellikler']);
    $fiyat = (float)$_POST['fiyat']; $stok = (int)$_POST['stok'];
    $resim = $_FILES['resim']['name'] ?? '';
    if ($resim) move_uploaded_file($_FILES['resim']['tmp_name'], "../uploads/$resim");
    $baglan->query("INSERT INTO urunler (baslik, aciklama, ozellikler, fiyat, stok, resim) VALUES ('$baslik', '$aciklama', '$ozellikler', $fiyat, $stok, '$resim')");
    header('Location: panel.php'); exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head><meta charset="UTF-8"><title>Ürün Ekle</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
    <div class="container">
        <h2>Ürün Ekle</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="baslik" placeholder="Başlık *" required>
            <textarea name="aciklama" placeholder="Açıklama *" required></textarea>
            <textarea name="ozellikler" placeholder="Özellikler (satır başı ile)"></textarea>
            <input type="number" name="fiyat" placeholder="Fiyat (TL)" step="0.01" required>
            <input type="number" name="stok" placeholder="Stok Adedi" required>
            <input type="file" name="resim" accept="image/*" required>
            <button type="submit" class="btn">Ekle</button>
        </form>
        <a href="panel.php" class="btn">Geri</a>
    </div>
</body>
</html>
