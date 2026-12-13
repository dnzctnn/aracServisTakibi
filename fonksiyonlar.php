<?php

const VERI_DOSYASI = __DIR__ . '/data/servis.json';
const DURUMLAR = ['bekliyor', 'serviste', 'hazır', 'teslim edildi'];

function kayitlariOku()
{
    if (!file_exists(VERI_DOSYASI)) {
        return null;
    }
    $icerik = file_get_contents(VERI_DOSYASI);
    $veri = json_decode($icerik, true);
    return is_array($veri) ? $veri : null;
}

function kayitlariYaz(array $kayitlar)
{
    $json = json_encode(array_values($kayitlar), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return file_put_contents(VERI_DOSYASI, $json, LOCK_EX) !== false;
}

function dogrula(array $girdi)
{
    $veri = [
        'plaka'   => trim($girdi['plaka'] ?? ''),
        'arac'    => trim($girdi['arac'] ?? ''),
        'musteri' => trim($girdi['musteri'] ?? ''),
        'islem'   => trim($girdi['islem'] ?? ''),
        'ucret'   => trim($girdi['ucret'] ?? ''),
        'durum'   => $girdi['durum'] ?? '',
    ];

    $hatalar = [];
    if ($veri['plaka'] === '')   { $hatalar[] = 'Plaka boş bırakılamaz.'; }
    if ($veri['arac'] === '')    { $hatalar[] = 'Araç (marka/model) boş bırakılamaz.'; }
    if ($veri['musteri'] === '') { $hatalar[] = 'Müşteri adı boş bırakılamaz.'; }
    if ($veri['islem'] === '')   { $hatalar[] = 'Yapılan işlem boş bırakılamaz.'; }
    if ($veri['ucret'] === '' || !is_numeric($veri['ucret'])) {
        $hatalar[] = 'Ücret sayı olarak girilmelidir.';
    } elseif ((float)$veri['ucret'] < 0) {
        $hatalar[] = 'Ücret negatif olamaz.';
    }
    if (!in_array($veri['durum'], DURUMLAR, true)) {
        $hatalar[] = 'Geçerli bir durum seçilmelidir.';
    }

    return [$veri, $hatalar];
}