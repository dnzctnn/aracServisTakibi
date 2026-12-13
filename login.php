<?php
session_start(['cookie_httponly' => true]);

if (!empty($_SESSION['giris'])) {
    header('Location: index.php');
    exit;
}

$hata = '';
$kullanici = '';
$bilgi = isset($_GET['cikis']) ? 'Çıkış yapıldı.' : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kullanici = trim($_POST['kullanici'] ?? '');
    $sifre = $_POST['sifre'] ?? '';

    if ($kullanici === '' || $sifre === '') {
        $hata = 'Kullanıcı adı ve parola boş bırakılamaz.';
    } else {

        $dosya = __DIR__ . '/data/users.json';
        $kullanicilar = [];
        if (file_exists($dosya)) {
            $kullanicilar = json_decode(file_get_contents($dosya), true) ?: [];
        }


        $girisBasarili = false;
        foreach ($kullanicilar as $k) {
            if ($k['kullanici'] === $kullanici && password_verify($sifre, $k['sifre_hash'])) {
                $girisBasarili = true;
                break;
            }
        }

        if ($girisBasarili) {
            session_regenerate_id(true); 
            $_SESSION['giris'] = true;
            $_SESSION['kullanici'] = $kullanici;
            header('Location: index.php');
            exit;
        }
        $hata = 'Kullanıcı adı veya parola hatalı.';
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Giriş - Araç Servis Takibi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="giris-sayfasi">
    <main class="giris-karti">
        <div class="marka giris-marka">
            <span class="logo">🔧</span>
            <span>Araç Servis Takibi</span>
        </div>
        <h2>Giriş Yap</h2>

        <?php if ($bilgi): ?>
            <p class="mesaj basari"><?= htmlspecialchars($bilgi) ?></p>
        <?php endif; ?>
        <?php if ($hata): ?>
            <p class="mesaj hata"><?= htmlspecialchars($hata) ?></p>
        <?php endif; ?>

        <form method="post" action="login.php" class="giris-formu">
            <div class="alan">
                <label for="kullanici">Kullanıcı adı</label>
                <input type="text" id="kullanici" name="kullanici" value="<?= htmlspecialchars($kullanici) ?>" autofocus>
            </div>
            <div class="alan">
                <label for="sifre">Parola</label>
                <input type="password" id="sifre" name="sifre">
            </div>
            <button type="submit" class="btn genis">Giriş Yap</button>
        </form>
    </main>
</body>
</html>