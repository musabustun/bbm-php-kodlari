# PHP Uygulamaları — Bulut Bilişim Mimarileri Ödevi

**Hazırlayan:** Musab Üstün

`php_kodlar.pdf`'teki konularla (koşullar, döngüler, diziler, string fonksiyonları, tarih, formlar)
yapılmış **10 basit PHP uygulaması**. Her uygulamanın sayfasında kullandığı PHP konuları ve kaynak kodu yer alır.
Veritabanı gerekmez; XAMPP'de ek ayar olmadan çalışır.

## Tek komutla kurulum (Windows 10/11)

Aşağıdaki satırı **cmd**, **PowerShell** ya da **Win+R** penceresine yapıştırıp Enter'a basın:

```bat
powershell -NoProfile -ExecutionPolicy Bypass -Command "irm https://raw.githubusercontent.com/musabustun/bbm-php-kodlari/main/kur.ps1 | iex"
```

Proje GitHub'dan **Masaüstü\bbm-php-kodlari** klasörüne indirilir ve kurulum ekranı açılır:

1. Açılışta **M → MUSAB** animasyonu.
2. **Seçim menüsü:** kurmak istediğiniz **tek bir** uygulamayı seçin
   (`↑ ↓` gez, `1-9, 0` numaraya git, `K` PDF kataloğu, `Enter` kur ve çalıştır).
3. XAMPP varsa onu kullanır; yoksa gerekli PHP'yi **yönetici izni olmadan** kendisi indirir.
4. Seçilen uygulama kurulur ve tarayıcıda **doğrudan açılır**.

**Tekrar çalıştırınca:** Yeni seçilen uygulama eskisinin yerine geçer. Örneğin önce 1'i, sonra 2'yi seçerseniz
1 silinir, 2 kurulur. (XAMPP'de `htdocs\bbm-php-kodlari` klasörü yeni seçimle eşitlenir; aynı adda
başka birine ait klasör varsa ona dokunulmaz.)

Zip ile: GitHub'da **Code → Download ZIP**, zip'i çıkartın, `BASLAT.bat`'a çift tıklayın.

## Uygulamalar

| # | Uygulama | Ne yapar | PDF'teki konular |
|---|---|---|---|
| 01 | Not Hesaplama | Vize/final ortalaması, harf notu, geçti/kaldı | `$_POST`, if/elseif, Not Dağılımı |
| 02 | Hesap Makinesi | Dört işlem, mod, üs, \|A²−B²\|, hipotenüs | radio, switch, for ile kuvvet, sqrt |
| 03 | Alışveriş Hesaplayıcı | KDV, hafta sonu ve 150 TL üstü indirimli fiş | select, switch, `date()`, KDV örneği |
| 04 | Yaş ve Burç | Yaş, yaşanan gün, burç, doğum gününe kalan gün | `date()`, `mktime()`, `checkdate()`, switch |
| 05 | Sayı Analizi | Tek/çift, asal, tam kare, basamaklar, bölenler, Collatz, OBEB/OKEK | for, while, `%`, Asal/Tam kare örnekleri |
| 06 | Döngü Atölyesi | Renkli çarpım tablosu, yazı piramidi, katlar tablosu | iç içe for, while, Program 5-6-17 |
| 07 | Metin Araçları | Karakter/kelime sayımı, dönüşümler, büyük ünlü uyumu | string fonksiyonları, Program 14 |
| 08 | Gezi Rehberi | Şehrin meşhur ürünü, ülke → kanyon → resim | select, `$_GET`, switch, çok boyutlu dizi |
| 09 | Öğrenci Listesi | Süzme, sıralama, istatistik, fakülte tablosu | ilişkisel diziler, foreach, Program 13-15-16 |
| 10 | Spam Dedektörü | Şüpheli ifadeleri puanlayıp spam tahmini | `strpos()`, dizi, if/elseif, Spam örneği |

Menüdeki ayrı bir seçenek: **PDF Örnek Kataloğu** — PDF'teki 87 örneğin tamamı, kaynak kod ve canlı çıktı yan yana
(menüde `K` ile ya da `-Katalog` ile).

## Kurulum betiği seçenekleri

```bat
BASLAT.bat                          :: menüden bir uygulama seç
BASLAT.bat -Uygulama 3              :: menüsüz: 3 numaralı uygulamayı kur
BASLAT.bat -Katalog                 :: menüsüz: PDF örnek kataloğunu kur
BASLAT.bat -Mod Dahili              :: XAMPP'yi atla, PHP'nin dahili sunucusunu kullan
BASLAT.bat -Mod Xampp               :: yalnızca XAMPP/Apache
BASLAT.bat -Port 8080               :: dahili sunucu portu
BASLAT.bat -AnimasyonYok            :: açılış animasyonunu atla
BASLAT.bat -Demo                    :: yalnızca görünüm, hiçbir şey kurmaz
```

- **SmartScreen** "Windows bilgisayarınızı korudu" derse: *Ek bilgi → Yine de çalıştır*.
- **Visual C++ çalışma zamanı** yoksa yalnızca bu adım yönetici izni (UAC) ister.
- Sorun çıkarsa ayrıntılı kayıt: `%LOCALAPPDATA%\bbm-php\kurulum-log.txt`
- **Yalnızca görünümü görmek için:** Windows'ta `araclar\windows\ONIZLEME.bat`,
  macOS/Linux'ta `php araclar/windows/onizleme.php`.
- **İnternetsiz kurulum:** https://downloads.php.net/~windows/releases/ adresinden
  `php-8.5.x-nts-Win32-vs17-x64.zip` dosyasını `araclar\windows\` klasörüne koyun.

## Elle çalıştırma

- **XAMPP:** Klasörü `C:\xampp\htdocs\bbm` olarak kopyalayın, Apache'yi başlatın → http://localhost/bbm/
  (bu yolla 10 uygulamanın hepsi ve katalog görünür).
- **Laravel Herd (macOS):** `cd ~/projects/bbm && herd link bbm` → http://bbm.test
- **Yalnızca PHP:** `php -S localhost:8000` → http://localhost:8000

## Klasör yapısı

| Yol | İçerik |
|---|---|
| `index.php` | Ana sayfa: kurulu uygulamaları `uygulamalar/*/bilgi.json`'dan listeler |
| `uygulamalar/01-…` … `10-…` | Uygulamalar (her biri `index.php` + `bilgi.json`) |
| `uygulamalar/ortak/` | Ortak sayfa iskeleti ve stiller |
| `katalog.php`, `goster.php`, `inc/`, `ornekler/` | İsteğe bağlı PDF örnek kataloğu (87 örnek, PHP 8'e uyarlanmış) |
| `BASLAT.bat`, `kur.ps1`, `araclar/windows/` | Windows kurulum betikleri |

> Not: Ders kaynağı `php_kodlar.pdf` (hocaların eseri) depoya eklenmemiştir.
