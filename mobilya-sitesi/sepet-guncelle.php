<?php
include 'config.php';
$session = session_id();
$urun_id = (int)($_POST['urun_id'] ?? 0);
$action = $_POST['action'] ?? '';

if (!$urun_id || !$action) { echo 'Hata'; exit; }

// Get current
$kontrol = $baglan->query("SELECT adet FROM sepet WHERE session_id='$session' AND urun_id=$urun_id");
if ($kontrol->num_rows == 0) { echo 'Bulunamadı'; exit; }
$adet = (int)$kontrol->fetch_assoc()['adet'];

if ($action == 'artir') {
    // check stok
    $stok_r = $baglan->query("SELECT stok FROM urunler WHERE id=$urun_id");
    $stok = (int)$stok_r->fetch_assoc()['stok'];
    if ($adet + 1 > $stok) { echo 'Stok yetersiz'; exit; }
    $baglan->query("UPDATE sepet SET adet=adet+1 WHERE session_id='$session' AND urun_id=$urun_id");
} elseif ($action == 'azalt') {
    if ($adet - 1 <= 0) {
        $baglan->query("DELETE FROM sepet WHERE session_id='$session' AND urun_id=$urun_id");
    } else {
        $baglan->query("UPDATE sepet SET adet=adet-1 WHERE session_id='$session' AND urun_id=$urun_id");
    }
} elseif ($action == 'sil') {
    $baglan->query("DELETE FROM sepet WHERE session_id='$session' AND urun_id=$urun_id");
} else {
    echo 'Geçersiz işlem'; exit;
}
echo 'Tamam';
?>