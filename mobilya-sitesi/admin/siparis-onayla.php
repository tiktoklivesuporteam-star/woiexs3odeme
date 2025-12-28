<?php include '../config.php'; adminGirisKontrol();
$id = (int)$_GET['id'];
$durum = $_GET['durum'] ?? '';
if ($id && $durum) {
    $baglan->query("UPDATE siparisler SET durum='$durum' WHERE id=$id");
}
header('Location: siparisler.php'); exit;
?>