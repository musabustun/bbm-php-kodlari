# PHP Kodları — Bulut Bilişim Mimarileri Ödevi

**Hazırlayan:** Musab Üstün

## Tek komutla kurulum (Windows 10/11)

Aşağıdaki satırı **cmd**, **PowerShell** ya da **Win+R** penceresine yapıştırıp Enter'a basın:

```bat
powershell -NoProfile -ExecutionPolicy Bypass -Command "irm https://raw.githubusercontent.com/musabustun/bbm-php-kodlari/main/kur.ps1 | iex"
```

Proje GitHub'dan indirilip **Masaüstü\bbm-php-kodlari** klasörüne açılır, ardından kurulum ekranı başlar
(XAMPP varsa onu kullanır, yoksa gerekli PHP'yi yönetici izni olmadan kendisi indirir) ve site tarayıcıda açılır.
Git gerekmez. Komut tekrar çalıştırılırsa proje en son haline güncellenir.

Zip ile: GitHub'da **Code → Download ZIP**, zip'i çıkartın, `BASLAT.bat`'a çift tıklayın.

> Not: Ders kaynağı `php_kodlar.pdf` (hocaların eseri) depoya eklenmemiştir.

`php_kodlar.pdf` dosyasındaki **tüm** örneklerin (6 bölüm, 87 sayfa) çalışan PHP sürümü.
Her örneğin sayfasında kaynak kod ve sunucuda çalışan canlı çıktısı yan yana gösterilir.

## Çalıştırma (Laravel Herd)

Laravel Herd kuruludur (PHP 8.5, nginx). Proje Herd'e bağlanmıştır:

```bash
cd ~/projects/bbm && herd link bbm
```

Tarayıcıda: **http://bbm.test**

## Okuldaki Windows bilgisayarlarda tek tıkla çalıştırma

Proje klasöründeki **`BASLAT.bat`** dosyasına çift tıklayın. Betik kendi kendine:

1. **XAMPP kuruluysa** projeyi `htdocs\bbm-php-kodlari` klasörüne kopyalar, Apache'yi başlatır
   (çalışıyorsa onu kullanır) ve tarayıcıda http://localhost/bbm-php-kodlari/ adresini açar.
2. **Apache kullanılamıyorsa** (80 portu dolu, XAMPP başka klasöre taşınmış, htdocs'a yazma izni yok…)
   bilgisayardaki uygun bir PHP'yle (XAMPP, Laragon, WAMP, PATH) PHP'nin dahili sunucusunu açar.
3. **Hiç PHP yoksa** resmi taşınabilir PHP 8.5'i (downloads.php.net) **yönetici izni olmadan** indirir,
   SHA256 ile doğrular ve `%LOCALAPPDATA%\bbm-php` altına kurar. Sonraki açılışlarda yeniden indirmez.

Düşünülen durumlar: PowerShell betik engeli (ExecutionPolicy), zip içinden çalıştırma, Türkçe karakterli
ya da ağ klasöründeki yollar, dolu portlar (8000-8099 arasında boş port arar), okul proxy'si, TLS 1.2,
32/64 bit ve ARM64 Windows, eksik Visual C++ çalışma zamanı, `mbstring` eklentisi kapalı PHP,
aynı adla başka birine ait htdocs klasörü (üzerine yazmaz), yarım kalan indirmeler (3 deneme).

Notlar:
- **SmartScreen** “Windows bilgisayarınızı korudu” derse: *Ek bilgi → Yine de çalıştır*.
- **Visual C++ çalışma zamanı** bilgisayarda yoksa yalnızca bu adım yönetici izni (UAC) ister.
  Yönetici izni verilemiyorsa laboratuvar sorumlusundan *Microsoft Visual C++ 2015-2022 Redistributable*
  kurmasını isteyin.
- Dahili sunucu modunda pencere açık kaldığı sürece site çalışır; pencereyi kapatınca durur.
- Sorun çıkarsa ayrıntılı kayıt: `%LOCALAPPDATA%\bbm-php\kurulum-log.txt`
- Seçenekler: `BASLAT.bat -Mod Dahili` (XAMPP'yi atla), `BASLAT.bat -Mod Xampp`, `BASLAT.bat -Port 8080`, `BASLAT.bat -Demo`, `BASLAT.bat -AnimasyonYok`

**Ekran:** Açılışta animasyonlu bir **M** harfi belirip **MUSAB** yazısına dönüşür. Kurulum boyunca pencerede altı adımlık bir liste (`[ OK ]`, `[ >> ]`, `[ !! ]`, `[HATA]`), o an yapılan iş,
indirme ilerleme çubuğu ve son ayrıntılar canlı görünür. Site açıldığında yeşil bir **SİTE HAZIR** kutusu ve
gelen isteklerin canlı listesi çıkar; bir sorun olursa kırmızı kutuda sebebi yazar.

**Yalnızca görünümü görmek için** (hiçbir şey kurmaz):
- Windows: `araclar\windows\ONIZLEME.bat` dosyasına çift tıklayın.
- macOS/Linux terminali: `php araclar/windows/onizleme.php`

**İnternetsiz kurulum:** İnternet olmayan bir bilgisayar için, internetli bir makinede
https://downloads.php.net/~windows/releases/ adresinden `php-8.5.x-nts-Win32-vs17-x64.zip` dosyasını
indirip `araclar\windows\` klasörüne koyun. Betik bu zip'i görürse internete çıkmadan onu kullanır.

## Çalıştırma (XAMPP — teslim ortamı)

1. `bbm` klasörünü XAMPP'nin `htdocs` klasörüne kopyalayın (Windows: `C:\xampp\htdocs\bbm`, macOS: `/Applications/XAMPP/htdocs/bbm`).
2. XAMPP Control Panel'den **Apache**'yi başlatın (MySQL gerekmez, veritabanı kullanılmıyor).
3. Tarayıcıda: **http://localhost/bbm/**

Her örnek tek başına da çalışır; doğrudan dosyasını açabilirsiniz, örneğin
http://localhost/bbm/ornekler/3-kosullar/not-dagilimi.php

Tüm linkler göreli olduğu için proje hangi klasör adıyla kopyalanırsa kopyalansın çalışır.
XAMPP'nin PHP 8.2 sürümüyle uyumludur (PHP 8.3+ özelliği kullanılmadı). Ek kurulum gerekmez;
kanyon görselleri hazır JPG olarak klasördedir.

Herd/XAMPP olmadan (yalnızca PHP ile): `php -S localhost:8000` → http://localhost:8000

## Klasör yapısı

| Yol | İçerik |
|---|---|
| `index.php` | Ana menü: bölümler ve örnekler |
| `goster.php?o=<bölüm>/<örnek>` | Kaynak kod + canlı çıktı görünümü |
| `inc/katalog.php` | Tüm örneklerin listesi, açıklamaları ve PDF'ten farkları |
| `ornekler/1-temel` … `ornekler/6-formlar` | PDF'teki örnekler (PDF'teki dosya adlarıyla: `verileri_al.php`, `8pr.php`, `post5.php`, `kanyon2.php`, `radio2.php` …) |
| `araclar/resim-uret.php` | Kanyon örneklerindeki temsili görselleri üretir |

## PDF'teki koddan farklar

PDF 2009-2022 arasında yazılmış; bazı kodlar güncel PHP 8'de çalışmıyor. Kodlar en az
değişiklikle düzeltildi ve her değişiklik ilgili örneğin sayfasında **Not** olarak yazıldı.
Başlıcaları:

- `<?` kısa etiketleri → `<?php`
- Tırnaksız metin/dizi anahtarları (`$ders = Programlama;`, `$dizi[adi]`) → tırnaklı (PHP 8'de hata)
- Word'den gelen “kıvrık” tırnaklar ve Windows-1254 bozuk karakterler düzeltildi
- Formlarda ilk açılış için `isset()`, ekrana yazılan girdiler için `htmlspecialchars()` (XSS önlemi)
- Kodu verilmemiş görevler yazıldı: 3-4-5 üçgeni, 500→1 asal sayı dizisi, 16.b tablosu, tüm ülkeli kanyon sayfası
- "Hata verir" örneği (print ile iki değer) gerçek hata mesajını yakalayıp gösterir
