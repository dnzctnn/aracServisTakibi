<?php
require __DIR__ . '/auth.php';   
require __DIR__ . '/fonksiyonlar.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$eylem = $_POST['eylem'] ?? '';
$id    = $_POST['id'] ?? '';

$kayitlar = kayitlariOku();
if ($kayitlar === null) {
    $_SESSION['hatalar'] = ['Veri dosyası okunamadı, işlem yapılmadı.'];
    header('Location: index.php');
    exit;
}

if ($eylem === 'ekle' || $eylem === 'guncelle') {
    [$veri, $hatalar] = dogrula($_POST);

    
    if (count($hatalar) > 0) {
        $_SESSION['hatalar'] = $hatalar;
        $_SESSION['eski'] = $_POST;
        $geri = ($eylem === 'guncelle') ? 'index.php?duzenle=' . urlencode($id) : 'index.php';
        header('Location: ' . $geri);
        exit;
    }
    $veri['ucret'] = (float)$veri['ucret'];

    if ($eylem === 'ekle') {
        
        $veri = ['id' => uniqid('srv_')] + $veri;
        $kayitlar[] = $veri;
        $basari = 'Kayıt eklendi.';
    } else {
        
        $bulundu = false;
        foreach ($kayitlar as $i => $k) {
            if ($k['id'] === $id) {
                $kayitlar[$i] = ['id' => $id] + $veri;
                $bulundu = true;
                break;
            }
        }
        if (!$bulundu) {
            $_SESSION['hatalar'] = ['Güncellenecek kayıt bulunamadı.'];
            header('Location: index.php');
            exit;
        }
        $basari = 'Kayıt güncellendi.';
    }

} elseif ($eylem === 'sil') {
    
    $yeni = array_filter($kayitlar, fn($k) => $k['id'] !== $id);
    if (count($yeni) === count($kayitlar)) {
        $_SESSION['hatalar'] = ['Silinecek kayıt bulunamadı.'];
        header('Location: index.php');
        exit;
    }
    $kayitlar = $yeni;
    $basari = 'Kayıt silindi.';

} else {
    header('Location: index.php');
    exit;
}

if (kayitlariYaz($kayitlar)) {
    $_SESSION['basari'] = $basari;
} else {
    $_SESSION['hatalar'] = ['Kayıt dosyaya yazılamadı.'];
}
header('Location: index.php');
exit;