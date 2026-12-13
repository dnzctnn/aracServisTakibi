# Araç Servis Takibi

Küçük bir araç servisinde çalışan görevlinin servis kayıtlarını (plaka, araç, müşteri, yapılan işlem, ücret, durum) tek yerden takip etmesini sağlayan PHP uygulaması. Veritabanı kullanılmaz, kayıtlar JSON dosyasında tutulur.

## Özellikler

1. **Servis kaydı yönetimi:** Kayıt ekleme, düzenleme, silme. Plaka, araç, müşteri ve işlem boş bırakılamaz, ücret sayı olmalı ve negatif olamaz, durum geçerli değerlerden biri olmalıdır. Kontroller PHP tarafında yapılır.
2. **Duruma göre filtreleme:** Kayıtlar `bekliyor`, `serviste`, `hazır`, `teslim edildi` durumlarına göre filtrelenir. Seçilen son filtre tarayıcıda (`localStorage`) saklanır ve sayfa yeniden açıldığında otomatik uygulanır.
3. **Girişli kullanım:** Parola `password_hash` ile hashlenerek saklanır, giriş `password_verify` ile kontrol edilir. Oturum `$_SESSION` ile tutulur. Giriş yapılmadan ana sayfa ve kayıt işlemleri kullanılamaz, çıkış yapınca erişim kapanır.

## Gereksinimler

- XAMPP (Apache + PHP 8.x). MySQL gerekmez.
- Modern bir tarayıcı

## Kurulum ve Çalıştırma

1. Bu klasörü `C:\xampp\htdocs\` içine kopyalayın (örn. `C:\xampp\htdocs\aracServisTakibi`).
2. XAMPP Control Panel'den **Apache**'yi başlatın.
3. Tarayıcıda şu adresi açın: `http://localhost/aracServisTakibi/` (klasör adı farklıysa adresi ona göre değiştirin).
4. Giriş yapılmamışsa giriş ekranı açılır. Tarayıcıda oturum zaten açıksa doğrudan ana ekran gelir (çıkmak için "Çıkış Yap").

### Deneme hesabı

| Kullanıcı adı | Parola |
|---|---|
| `admin` | `servis123` |

## Dosya Yapısı

```
aracServisTakibi/
├── index.php          Ana ekran: ekleme formu, filtre, kayıt tablosu
├── islem.php          Ekleme, güncelleme ve silme işlemleri
├── login.php          Giriş ekranı (password_verify, oturum başlatma)
├── logout.php         Çıkış (oturumu sonlandırma)
├── auth.php           Giriş kontrolü (korumalı sayfalarda kullanılır)
├── fonksiyonlar.php   JSON okuma/yazma ve doğrulama fonksiyonları
├── app.js             Filtre ve localStorage işlemleri
├── style.css          Tasarım
└── data/
    ├── servis.json    Servis kayıtları
    ├── users.json     Kullanıcı ve hashlenmiş parola
    └── .htaccess      data klasörüne tarayıcıdan erişimi engeller
```

## Verinin Akışı

- **Nereden geliyor:** Kullanıcı `index.php` içindeki formu doldurur, form `islem.php`'ye POST ile gönderilir.
- **Nerede kontrol ediliyor:** `fonksiyonlar.php` içindeki `dogrula()` fonksiyonu PHP tarafında kontrol eder. Giriş kontrolü `auth.php` ile yapılır.
- **Nereye kaydediliyor:** `data/servis.json` dosyasına, `file_put_contents` ve `LOCK_EX` ile yazılır. Her kaydın benzersiz bir `id` değeri vardır, güncelleme ve silme bu `id` ile yapılır.

## localStorage Kullanımı

| Anahtar | Değer | Etkisi |
|---|---|---|
| `sonDurumFiltresi` | `tümü`, `bekliyor`, `serviste`, `hazır` veya `teslim edildi` | Sayfa açıldığında filtre kutusu bu değere ayarlanır ve tablo buna göre filtrelenir |

Giriş bilgisi, parola veya kayıt verisi `localStorage`'da saklanmaz.

## Güvenlik Notları

- Parolalar düz metin olarak saklanmaz, `password_hash` ile hashlenir.
- `data/` klasörüne tarayıcıdan doğrudan erişim `.htaccess` ile engellenmiştir. Kontrol için `http://localhost/aracServisTakibi/data/users.json` adresi **403 Forbidden** vermelidir.
- Ekrana yazılan tüm veriler `htmlspecialchars` ile kaçırılır.
- JSON dosyası okunamazsa mevcut veriler silinmez, işlem yapılmaz.

## Bilinen Sınırlamalar

- Tek kullanıcı vardır, kayıt (register) ekranı yoktur.
- Kayıtlar tek bir JSON dosyasındadır, çok sayıda eşzamanlı kullanıcı için tasarlanmamıştır.
- Form istekleri için CSRF koruması eklenmemiştir.
