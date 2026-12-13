const ANAHTAR = 'sonDurumFiltresi';

document.addEventListener('DOMContentLoaded', function () {
    const secim = document.getElementById('durumFiltre');
    const tablo = document.getElementById('kayitTablosu');
    const mesaj = document.getElementById('filtreMesaj');

    if (!secim || !tablo) {
        return;
    }

    function filtreyiUygula(durum) {
        const satirlar = tablo.querySelectorAll('tbody tr');
        let gorunen = 0;
        satirlar.forEach(function (satir) {
            const uygun = (durum === 'tümü' || satir.dataset.durum === durum);
            satir.hidden = !uygun;
            if (uygun) {
                gorunen++;
            }
        });
        mesaj.hidden = gorunen > 0;
        tablo.hidden = gorunen === 0;
    }

    let kayitli = 'tümü';
    try {
        kayitli = localStorage.getItem(ANAHTAR) || 'tümü';
    } catch (e) {
        
    }

    const gecerli = Array.from(secim.options).some(function (o) {
        return o.value === kayitli;
    });
    secim.value = gecerli ? kayitli : 'tümü';
    filtreyiUygula(secim.value);

    secim.addEventListener('change', function () {
        filtreyiUygula(secim.value);
        try {
            localStorage.setItem(ANAHTAR, secim.value);
        } catch (e) {
        }
    });
});