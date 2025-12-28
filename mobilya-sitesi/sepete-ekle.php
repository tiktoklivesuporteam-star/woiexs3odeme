<?php
include 'config.php';
$urun_id = (int)($_POST['urun_id'] ?? 0);
$session = session_id();

if (!$urun_id) { echo 'Hata'; exit; }

// Stok kontrol
$stok_sorgu = $baglan->query("SELECT stok, fiyat FROM urunler WHERE id=$urun_id");
if ($stok_sorgu->num_rows == 0) { echo 'Ürün yok'; exit; }
$row = $stok_sorgu->fetch_assoc();
$stok = (int)$row['stok'];
$fiyat = (float)$row['fiyat'];
if ($stok <= 0) { echo 'Stok yok'; exit; }

// Sepet kontrol
$kontrol = $baglan->query("SELECT adet FROM sepet WHERE session_id='$session' AND urun_id=$urun_id");
if ($kontrol->num_rows > 0) {
    $adet = $kontrol->fetch_assoc()['adet'] + 1;
    if ($adet > $stok) { echo 'Stok yetersiz'; exit; }
    $baglan->query("UPDATE sepet SET adet=$adet WHERE session_id='$session' AND urun_id=$urun_id");
} else {
    $baglan->query("INSERT INTO sepet (session_id, urun_id, adet, fiyat) VALUES ('$session', $urun_id, 1, $fiyat)");
}
echo 'Eklendi!';
?>