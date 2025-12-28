<?php include 'config.php'; 
$toplam = (float)($_GET['toplam'] ?? 0);
if ($toplam == 0) header('Location: sepet.php');

if ($_POST) {
    $adsoyad = $baglan->real_escape_string($_POST['adsoyad']); 
    $telefon = $baglan->real_escape_string($_POST['telefon']); 
    $il = $baglan->real_escape_string($_POST['il']); 
    $ilce = $baglan->real_escape_string($_POST['ilce']);
    $adres = $baglan->real_escape_string($_POST['adres']); 
    $tc = $baglan->real_escape_string($_POST['tc'] ?? '');

    // Sepetten sipariş detaylarına taşı
    $session = session_id();
    $baglan->query("INSERT INTO siparisler (adsoyad, telefon, il, ilce, adres, tc, toplam, durum) VALUES ('$adsoyad', '$telefon', '$il', '$ilce', '$adres', '$tc', $toplam, 'bekliyor')");
    $siparis_id = $baglan->insert_id;

    $sepet = $baglan->query("SELECT * FROM sepet WHERE session_id='$session'");
    while($s = $sepet->fetch_assoc()) {
        $baglan->query("INSERT INTO siparis_detay (siparis_id, urun_id, adet, fiyat) VALUES ($siparis_id, {$s['urun_id']}, {$s['adet']}, {$s['fiyat']})");
        $baglan->query("UPDATE urunler SET stok = stok - {$s['adet']} WHERE id = {$s['urun_id']}");
    }
    $baglan->query("DELETE FROM sepet WHERE session_id='$session'");

    header("Location: siparis-onayla.php?siparis_id=$siparis_id"); exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ödeme</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Adres Bilgileri</h2>
        <form method="POST">
            <input type="text" name="adsoyad" placeholder="Ad Soyad *" required>
            <input type="tel" name="telefon" placeholder="Telefon *" required>
            <input type="text" name="tc" placeholder="TC Kimlik (Opsiyonel)">
            <select name="il" required><option value="">İl Seçin</option><option>İstanbul</option><option>Ankara</option></select>
            <select name="ilce" required><option value="">İlçe Seçin</option><option>Fatih</option></select>
            <textarea name="adres" placeholder="Açık Adres *" required></textarea>
            <h3>Toplam: <?= number_format($toplam,2) ?> ₺</h3>
            <button type="submit" class="btn">Devam Et - Ödeme</button>
        </form>
    </div>
</body>
</html>
