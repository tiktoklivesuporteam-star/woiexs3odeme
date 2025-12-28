<?php include '../config.php'; 
if (isset($_SESSION['admin_id'])) header('Location: panel.php');

if ($_POST) {
    $kullanici = $baglan->real_escape_string($_POST['kullanici']);
    $sifre = $_POST['sifre'];
    $sorgu = $baglan->query("SELECT * FROM admin WHERE kullanici='$kullanici'");
    if ($sorgu->num_rows) {
        $row = $sorgu->fetch_assoc();
        if (password_verify($sifre, $row['sifre'])) {
            $_SESSION['admin_id'] = $row['id'];
            header('Location: panel.php'); exit;
        }
    }
    $hata = 'Yanlış bilgi!';
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Admin Giriş</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container" style="max-width:400px; margin-top:5rem;">
        <h2>Admin Panel Giriş</h2>
        <?php if (isset($hata)) echo "<p style='color:red;'>$hata</p>"; ?>
        <form method="POST">
            <input type="text" name="kullanici" placeholder="Kullanıcı" required value="admin">
            <input type="password" name="sifre" placeholder="Şifre" required>
            <button type="submit" class="btn">Giriş Yap</button>
        </form>
    </div>
</body>
</html>
