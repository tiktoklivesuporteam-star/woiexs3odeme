<?php
include 'config.php';
if (!isset($_POST['siparis_id']) || !isset($_FILES['dekont'])) { header('Location: index.php'); exit; }
$siparis_id = (int)$_POST['siparis_id'];
$upload = $_FILES['dekont'];
$ext = pathinfo($upload['name'], PATHINFO_EXTENSION);
$allowed = ['jpg','jpeg','png','gif','pdf'];
if (!in_array(strtolower($ext), $allowed)) { echo 'Geçersiz dosya tipi'; exit; }
$filename = 'dekont_' . $siparis_id . '_' . time() . '.' . $ext;
$target = __DIR__ . '/uploads/' . $filename;
if (move_uploaded_file($upload['tmp_name'], $target)) {
    $baglan->query("UPDATE siparisler SET dekont='$filename', durum='dekont-yüklendi' WHERE id=$siparis_id");
    header("Location: siparis-onayla.php?siparis_id=$siparis_id");
    exit;
} else {
    echo 'Yükleme hatası';
}
?>