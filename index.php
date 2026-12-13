<?php
require __DIR__ . '/auth.php';   
require __DIR__ . '/fonksiyonlar.php';

$basari  = $_SESSION['basari'] ?? '';
$hatalar = $_SESSION['hatalar'] ?? [];
$eski    = $_SESSION['eski'] ?? [];
unset($_SESSION['basari'], $_SESSION['hatalar'], $_SESSION['eski']);

$kayitlar = kayitlariOku();
$okumaHatasi = ($kayitlar === null);
if ($okumaHatasi) {
    $kayitlar = [];
}

$duzenlenen = null;
if (isset($_GET['duzenle'])) {
    foreach ($kayitlar as $k) {
        if ($k['id'] === $_GET['duzenle']) {
            $duzenlenen = $k;
            break;
        }
    }
    if ($duzenlenen === null && !$okumaHatasi) {
        $hatalar[] = 'Düzenlenecek kayıt bulunamadı.';
    }
}

$form = $eski ?: ($duzenlenen ?? []);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Araç Servis Takibi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="ust-cubuk">
        <div class="ust-ic">
            <div class="marka">
                <span class="logo">🔧</span>
                <span>Araç Servis Takibi</span>
            </div>
            <div class="kullanici">
                <span class="kullanici-adi"><?= htmlspecialchars($_SESSION['kullanici'] ?? '') ?></span>
                <a href="logout.php" class="btn ikincil">Çıkış Yap</a>
            </div>
        </div>
    </header>

    <main>
        <?php if ($basari): ?>
            <p class="mesaj basari"><?= htmlspecialchars($basari) ?></p>
        <?php endif; ?>

        <?php if (count($hatalar) > 0): ?>
            <div class="mesaj hata">
                <?php foreach ($hatalar as $h): ?>
                    <div><?= htmlspecialchars($h) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <section class="kart">
            <h2><?= $duzenlenen ? 'Kaydı Düzenle' : 'Yeni Servis Kaydı' ?></h2>
            <form method="post" action="islem.php" class="kayit-formu">
                <input type="hidden" name="eylem" value="<?= $duzenlenen ? 'guncelle' : 'ekle' ?>">
                <?php if ($duzenlenen): ?>
                    <input type="hidden" name="id" value="<?= htmlspecialchars($duzenlenen['id']) ?>">
                <?php endif; ?>

                <div class="alan">
                    <label for="plaka">Plaka</label>
                    <input type="text" id="plaka" name="plaka" value="<?= htmlspecialchars($form['plaka'] ?? '') ?>">
                </div>
                <div class="alan">
                    <label for="arac">Araç (marka/model)</label>
                    <input type="text" id="arac" name="arac" value="<?= htmlspecialchars($form['arac'] ?? '') ?>">
                </div>
                <div class="alan">
                    <label for="musteri">Müşteri adı</label>
                    <input type="text" id="musteri" name="musteri" value="<?= htmlspecialchars($form['musteri'] ?? '') ?>">
                </div>
                <div class="alan">
                    <label for="islem">Yapılan işlem</label>
                    <input type="text" id="islem" name="islem" value="<?= htmlspecialchars($form['islem'] ?? '') ?>">
                </div>
                <div class="alan">
                    <label for="ucret">Ücret (₺)</label>
                    <input type="text" id="ucret" name="ucret" inputmode="decimal" value="<?= htmlspecialchars($form['ucret'] ?? '') ?>">
                </div>
                <div class="alan">
                    <label for="durum">Durum</label>
                    <select id="durum" name="durum">
                        <?php foreach (DURUMLAR as $d): ?>
                            <option value="<?= htmlspecialchars($d) ?>" <?= (($form['durum'] ?? '') === $d) ? 'selected' : '' ?>><?= htmlspecialchars(ucwords($d)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-butonlar">
                    <button type="submit" class="btn"><?= $duzenlenen ? 'Güncelle' : 'Kaydı Ekle' ?></button>
                    <?php if ($duzenlenen): ?>
                        <a href="index.php" class="btn ikincil">İptal</a>
                    <?php endif; ?>
                </div>
            </form>
        </section>

        <section class="kart">
            <div class="kart-baslik">
                <h2>Servis Kayıtları</h2>
                <?php if (!$okumaHatasi && count($kayitlar) > 0): ?>
                    <div class="filtre">
                        <label for="durumFiltre">Duruma göre filtrele</label>
                        <select id="durumFiltre">
                            <option value="tümü">Tümü</option>
                            <?php foreach (DURUMLAR as $d): ?>
                                <option value="<?= htmlspecialchars($d) ?>"><?= htmlspecialchars(ucwords($d)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($okumaHatasi): ?>
                <p class="mesaj hata">Veri dosyası okunamadı.</p>
            <?php elseif (count($kayitlar) === 0): ?>
                <p class="mesaj">Henüz kayıt eklenmedi.</p>
            <?php else: ?>
                <p id="filtreMesaj" class="mesaj" hidden>Uygun kayıt bulunamadı.</p>

                <div class="tablo-sar">
                    <table id="kayitTablosu">
                        <thead>
                            <tr>
                                <th>Plaka</th>
                                <th>Araç</th>
                                <th>Müşteri</th>
                                <th>İşlem</th>
                                <th class="sag">Ücret</th>
                                <th>Durum</th>
                                <th>İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($kayitlar as $k): ?>
                                <tr data-durum="<?= htmlspecialchars($k['durum']) ?>">
                                    <td class="plaka"><?= htmlspecialchars($k['plaka']) ?></td>
                                    <td><?= htmlspecialchars($k['arac']) ?></td>
                                    <td><?= htmlspecialchars($k['musteri']) ?></td>
                                    <td><?= htmlspecialchars($k['islem']) ?></td>
                                    <td class="sag"><?= number_format($k['ucret'], 0, ',', '.') ?> ₺</td>
                                    <td><span class="durum <?= htmlspecialchars(str_replace(' ', '-', $k['durum'])) ?>"><?= htmlspecialchars($k['durum']) ?></span></td>
                                    <td class="islemler">
                                        <a href="index.php?duzenle=<?= urlencode($k['id']) ?>" class="btn kucuk ikincil">Düzenle</a>
                                        <form method="post" action="islem.php" onsubmit="return confirm('Bu kayıt silinsin mi?');">
                                            <input type="hidden" name="eylem" value="sil">
                                            <input type="hidden" name="id" value="<?= htmlspecialchars($k['id']) ?>">
                                            <button type="submit" class="btn kucuk sil">Sil</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>
    <script src="app.js"></script>
</body>
</html>