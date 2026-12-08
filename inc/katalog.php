<?php
/**
 * Örnek kataloğu: php_kodlar.pdf'teki tüm başlıklar, PDF'teki sırayla.
 *
 * Her örnek "ornekler/<anahtar>.php" dosyasıdır. Anahtar aynı zamanda
 * goster.php?o=<anahtar> adresinde kullanılır; yalnızca bu listedeki
 * anahtarlar gösterilir (dosya yolu kullanıcıdan alınmaz).
 *
 * Alanlar:
 *   baslik   PDF'teki başlık
 *   aciklama PDF'teki görev metni (varsa)
 *   not      PDF'teki koddan farkı / dikkat edilecek nokta (varsa)
 *   ekler    Aynı örneğe ait diğer sayfalar (form hedefi gibi)
 */

const BOLUMLER = [
    '1-temel' => [
        'baslik' => '1. Temel Konular',
        'ornekler' => [
            'php-surumu' => ['baslik' => 'PHP sürümü', 'aciklama' => 'phpinfo() ile sunucudaki PHP sürümü ve ayarları.'],
            'echo' => ['baslik' => 'Echo'],
            'print' => ['baslik' => 'Print'],
            'echo-ozellikler-1' => ['baslik' => 'Echo özellikler 1'],
            'echo-ozellikler-2' => ['baslik' => 'Echo özellikler 2', 'aciklama' => 'echo virgülle ayrılmış birden fazla değer alabilir.'],
            'br-etiketi' => ['baslik' => '<br> etiketi'],
            'echo-print-fark-1' => [
                'baslik' => 'Echo–Print arasındaki Fark-1',
                'aciklama' => 'PDF: "Hata verir". print yalnızca tek değer alır.',
                'not' => 'Hatalı satır eval() içinde denenir ve yakalanan gerçek ParseError mesajı ekrana yazılır; böylece sayfa çökmeden hata görülebilir.',
            ],
            'echo-print-fark-2' => ['baslik' => 'Echo–Print arasındaki Fark-2', 'aciklama' => 'print bir değer döndürür (her zaman 1), echo döndürmez.', 'not' => 'PDF\'te bu başlık da "Fark-1" olarak yazılmış.'],
            'html-den-kacis' => ['baslik' => 'HTML\'den kaçış'],
            'yorum-satirlari' => ['baslik' => 'Yorum satırları', 'not' => 'PDF\'teki “kıvrık” tırnaklar PHP\'de ayrıştırma hatası verdiği için düz " tırnak yapıldı.'],
        ],
    ],
    '2-degiskenler' => [
        'baslik' => '2. Değişkenlerle Çalışmak',
        'ornekler' => [
            'degisken-atama' => ['baslik' => 'Değişken Atama'],
            'degisken-atama-2' => ['baslik' => 'Değişken Atama-2', 'not' => 'Kıvrık tırnaklar düz tırnak yapıldı.'],
            'degisim-1' => ['baslik' => 'Değişken değerlerinin Değişmesi-1', 'aciklama' => 'Üçüncü bir değişkenle iki değişkenin değerini takas etme.'],
            'degisim-2' => ['baslik' => 'Değişken değerlerinin Değişmesi-2', 'aciklama' => 'Üçüncü değişken kullanmadan toplama/çıkarma ile takas.'],
            'turler-1' => ['baslik' => 'Değişkenler-türler 1'],
            'turler-2' => ['baslik' => 'Değişkenler-türler 2', 'not' => 'PDF\'te `$ders = Programlama;` tırnaksız. PHP 7\'de uyarıyla çalışırdı; PHP 8\'de "Undefined constant" hatası verir. Değerler tırnak içine alındı.'],
            'turler-3' => ['baslik' => 'Değişkenler-türler 3', 'not' => 'Türler 2 ile aynı düzeltme (tırnaksız metinler tırnağa alındı).'],
            'string-birlestirme' => ['baslik' => 'String değişkenlerin birleştirilme yöntemleri'],
            'iki-sayinin-toplami' => ['baslik' => 'İki Sayının Toplamı'],
            'toplama-islemi' => ['baslik' => 'Toplama İşlemi'],
            'string-1' => ['baslik' => 'String Değişkenler-1', 'not' => 'strlen() bayt sayar: "Ö" ve "ğ" UTF-8\'de 2 bayttır. Karşılaştırma için mb_strlen() satırı eklendi.'],
            'string-2' => ['baslik' => 'String Değişkenler-2', 'aciklama' => 'strpos(): aranan metnin başladığı konum (bayt cinsinden).'],
            'string-3' => ['baslik' => 'String Değişkenler-3', 'aciklama' => 'similar_text(): iki metindeki ortak karakter sayısı.'],
            'string-4' => ['baslik' => 'String Değişkenler-4', 'not' => 'strtoupper() PHP 8\'de yalnızca İngilizce harfleri büyütür ("öğ" küçük kalır). Türkçe için mb_strtoupper() satırı eklendi.'],
            'string-int-donusum' => ['baslik' => 'String ve integer değişkenlerin dönüşümü', 'not' => 'Kıvrık tırnaklar düz tırnak yapıldı.'],
            'tarih-bicimleri' => ['baslik' => 'Tarih Biçimleri', 'not' => 'Saat dilimi Europe/Istanbul olarak ayarlandı.'],
            'aritmetik' => ['baslik' => 'Aritmetik işlemler'],
        ],
    ],
    '3-kosullar' => [
        'baslik' => '3. Koşul Yapıları',
        'ornekler' => [
            'if-deyimi' => ['baslik' => 'IF Deyimi', 'not' => 'PDF\'teki `$ s=0;` (boşluklu) ayrıştırma hatası verdiği için `$s=0;` yapıldı. $s=0 olduğu için ekrana bir şey yazılmaz.'],
            'if-deyimi-2' => ['baslik' => 'IF Deyimi-2', 'not' => 'PDF\'te <?php etiketi unutulmuş; kod HTML metni olarak görünürdü. Etiket eklendi.'],
            'if-else' => ['baslik' => 'If … Else'],
            'if-elseif-else' => ['baslik' => 'If … Elseif … Else'],
            'not-dagilimi' => ['baslik' => 'Not Dağılımı'],
            'spam' => ['baslik' => 'E-mail Spam Olabilir', 'not' => 'Kod PDF\'teki gibi `<> \'\'` ile karşılaştırıyor. Doğru kullanım `strpos(...) !== false` olurdu: metin 0. konumda bulunursa `<>` karşılaştırması yanılabilir.'],
            'boy-mesaj' => ['baslik' => 'Boy-Mesaj'],
            'burs' => ['baslik' => 'Burs-örneği', 'not' => 'PDF\'te iç if\'in iki dalı da "Bursu ver" yazıyor; kod aynen korundu.'],
            'switch-sayi' => ['baslik' => 'Switch Case (1,2,3 sayılarını harflerle gösteren program)'],
            'switch-goz-rengi' => ['baslik' => 'Switch… Case (anne ve baba göz rengine göre çocuğun göz rengi)'],
            'switch-isim' => ['baslik' => 'Switch… Case (baş harfe göre isim öneren program)', 'not' => '`<?` kısa etiketi `<?php` yapıldı (kısa etiketler varsayılan olarak kapalı).'],
            'dort-basamak-1' => ['baslik' => 'Dört Basamaklı Sayıyı Çözümleyen Program-1', 'not' => '`<?` kısa etiketi `<?php` yapıldı.'],
            'dort-basamak-2' => ['baslik' => 'Dört Basamaklı Sayıyı Çözümleyen Program-2'],
            'uc-sayi-siralama' => ['baslik' => 'Girilen Üç Sayıyı Küçükten Büyüğe Sıralayan Program'],
            'iq-eq' => ['baslik' => 'Kişinin IQ, EQ ve Zekasına Göre Başarısını Tahmin Eden Program', 'not' => 'PDF\'te `Case 0;` noktalı virgülle yazılmış; PHP 8.5\'te kullanımdan kalktığı için `case 0:` yapıldı.'],
            'on-sayi-siralama' => ['baslik' => '10 sayıyı büyükten küçüğe doğru sıralayan program', 'aciklama' => 'Değişken değişkenler ($$a) kullanılarak, dizi kullanmadan sıralama.'],
        ],
    ],
    '4-donguler' => [
        'baslik' => '4. Döngüler',
        'ornekler' => [
            'kod-1a' => ['baslik' => 'Program-1 / Kod-1(a)', 'aciklama' => '1\'den 50\'ye kadar olan sayılardan tek olanlara tek, çift olanlara çift yazan program.'],
            'kod-1b' => ['baslik' => 'Kod-1(b) – Aynı sonucu tabloda gösteren program', 'not' => 'PDF\'te tablo sonunda `<table>` yazılmış; `</table>` yapıldı.'],
            'kod-2a' => ['baslik' => 'Program-2 / Kod-2(a) – For döngüsü ile', 'aciklama' => '1 ile 1000 arasındaki sayılardan tam kare olanların listelenmesi.'],
            'kod-2b' => ['baslik' => 'Kod-2(b) – While döngüsü ile', 'not' => 'Yorumdaki bozuk karakterler (sayýlardan) düzeltildi.'],
            'kod-3' => ['baslik' => 'Program-3 / Kod-3 – Yuvarlama Fonksiyonları', 'not' => 'Kıvrık tırnak düz tırnak yapıldı.'],
            'kod-4' => ['baslik' => 'Program-4 / Kod-4', 'aciklama' => 'Kişinin yaşını alıp 5 yıllık dönem boyunca 18\'den küçükse üste, 18-30 arası normal, 30\'dan büyükse alta yuvarlayan program.'],
            'kod-5a' => ['baslik' => 'Program-5 / Kod-5(a) – For döngüsü ile', 'aciklama' => 'Font boyutunu 1\'den 7\'ye kadar artırarak "PHP Öğreniyorum" yazan program.'],
            'kod-5b' => ['baslik' => 'Kod-5(b) – While döngüsü ile'],
            'kod-6' => ['baslik' => 'Program-6 / Kod-6', 'aciklama' => '"Gazi BÖTE" yazısını önce büyüyen sonra küçülen boyutlarda yazan program.'],
            'kod-7' => ['baslik' => 'Program-7 / Kod-7', 'aciklama' => '500\'den 1\'e kadar sayıları her satırda 20 tane olacak şekilde yazan program.'],
        ],
    ],
    '5-diziler' => [
        'baslik' => '5. Diziler',
        'ornekler' => [
            'program-8' => ['baslik' => 'Program-8', 'not' => 'PDF\'teki `$dizi["ulkeler"]` dizide olmayan bir anahtar; PHP 8\'de "Undefined array key" uyarısı verir. Bu durum ?? ile gösterildi, ardından indisle erişim eklendi.'],
            'program-9' => ['baslik' => 'Program-9'],
            'kod-10' => ['baslik' => 'Program-10 / Kod-10', 'aciklama' => '5,3,20,25 bileşenlerinden oluşan dizinin toplamı.'],
            'kod-11' => ['baslik' => 'Program-11 / Kod-11', 'aciklama' => '10 sayıyı büyükten küçüğe sıralayan program (dizi ile).', 'not' => 'PDF\'te döngüler `<=10` ile 11. elemana (indis 10) erişiyordu; 10 elemanlı dizide indisler 0-9 olduğu için `<10` yapıldı.'],
            'siralama-fonksiyonlari' => ['baslik' => 'İpucu: Sıralama fonksiyonları', 'aciklama' => 'rsort() büyükten küçüğe, sort() küçükten büyüğe sıralar.'],
            'kuvvet-alma' => ['baslik' => 'Kuvvet Alma', 'aciklama' => 'Bir sayının kuvvetini hesaplayan ve her adımı dizinin bir elemanına aktaran program.'],
            'asal-sayi-1' => ['baslik' => 'Asal Sayı – Kod', 'aciklama' => 'Bir sayının asal olup olmadığını bulan program.'],
            'asal-sayi-2' => ['baslik' => 'Asal Sayı – Kod 2'],
            'asal-sayilar-dizi' => ['baslik' => 'Döngüler – Asal Sayı', 'aciklama' => '500\'den 1\'e kadar asal sayıları bir diziye aktaran ve ardından dizinin elemanlarını listeleyen program.', 'not' => 'PDF\'te bu görevin kodu yok; görev tanımına göre yazıldı.'],
            'collatz' => ['baslik' => 'Döngüler – While', 'aciklama' => 'Girilen a sayısı için a çiftse b=a/2, tekse b=3a+1 kuralıyla bulunan b sayılarını listeleyen program.'],
            'kod-12' => ['baslik' => 'Program 12 / Kod-12', 'aciklama' => '2 öğrencinin adı, yaşı ve okulunu tutan dizi; ilk öğrencinin adını yazdırma.', 'not' => 'Tırnaksız anahtarlar (adi, yasi, okul) PHP 8\'de hata verdiği için tırnağa alındı.'],
            'kod-13' => ['baslik' => 'Program 13 / Kod-13', 'aciklama' => '3 öğrencinin bilgilerini ekrana yazdırma.', 'not' => 'Anahtarlar tırnağa alındı.'],
            'kod-14' => ['baslik' => 'Program 14 / Kod-14', 'aciklama' => 'Girilen bir ismin büyük ünlü uyumuna uyup uymadığını yazdırma.', 'not' => 'strtoupper/substr/strlen Türkçe harflerde bayt bayt çalıştığı için mb_ fonksiyonları kullanıldı; i→İ dönüşümü eklendi; döngüdeki `<=` sınırı düzeltildi; ismi formdan girme eklendi (varsayılan: Ayşe).'],
            'program-15' => ['baslik' => 'Program 15', 'aciklama' => '5 personelin adı, doğum yılı ve birimini tutan dizi; 1950 doğumlu ve Kütüphane\'de çalışanları listeleme.', 'not' => 'Anahtarlar tırnağa alındı. PDF\'te 4 kişi vardı, görevdeki "5 personel" için bir kişi eklendi.'],
            'program-16a' => ['baslik' => 'Program 16 / 16.a', 'aciklama' => 'Gazi Üniversitesi toplam öğrenci ve toplam öğretim elemanı sayısını hesaplama.', 'not' => 'PDF kodundaki veriler tablodan farklıydı (hepsi aynı dekan); dizi Program 16 tablosundaki verilerle kuruldu ve görevde istenen toplam öğretim elemanı da hesaplandı.'],
            'program-16b' => ['baslik' => '16.b', 'aciklama' => 'Fakülte adı, dekan adı ve öğretim elemanı başına düşen öğrenci sayısını tablo içinde yazdırma.', 'not' => 'PDF\'te bu görevin kodu yok; görev tanımına göre yazıldı.'],
            'kod-17' => ['baslik' => 'Program 17 / Kod 17', 'aciklama' => '30 ile 80 arasındaki 3 ile tam bölünebilen sayıları tabloda listeleme.', 'not' => 'Başlık hücresindeki `</tr>` → `</td></tr>` düzeltildi.'],
        ],
    ],
    '6-formlar' => [
        'baslik' => '6. Formlarla Çalışmak',
        'ornekler' => [
            'get-sayfa1' => ['baslik' => 'GET (farklı sayfa)', 'aciklama' => 'SAYFA1 formu verileri_al.php sayfasına GET ile gönderir.', 'ekler' => ['verileri_al'], 'not' => 'Ekrana yazılan form verileri htmlspecialchars() ile güvenli hale getirildi (XSS önlemi).'],
            'gonder_get' => ['baslik' => 'GET (aynı sayfa)', 'not' => 'Sayfa ilk açıldığında veri olmadığı için isset() kontrolü ve htmlspecialchars() eklendi.'],
            'gonder_post' => ['baslik' => 'POST (aynı sayfa)', 'not' => 'isset() kontrolü ve htmlspecialchars() eklendi.'],
            'post-sayfa1' => ['baslik' => 'POST (farklı sayfa)', 'aciklama' => 'Sayfa 1 formu verileri_al2.php sayfasına POST ile gönderir. $_REQUEST hem GET hem POST verisini içerir.', 'ekler' => ['verileri_al2']],
            '8pr' => ['baslik' => 'Girilen a ve b değerleri için hipotenüsü hesaplayan program', 'not' => 'PDF\'teki `$_REQUEST[sayıa]` tırnaksız anahtar PHP 8\'de hata verir; tırnağa alındı, `<?` → `<?php`, sayı kontrolü eklendi.'],
            'ucgen' => ['baslik' => 'Girilen a, b ve c değerleri için 3,4,5 üçgeni olup olmadığını belirleyen program', 'not' => 'PDF\'te bu görevin kodu yok; görev tanımına göre yazıldı.'],
            'post5' => ['baslik' => 'Option box – Bayan Erkek', 'not' => 'İlk açılışta liste seçilmediği için isset() kontrolü eklendi.'],
            'kdv' => ['baslik' => 'Fiyat ve ürün türünü girince KDV\'yi hesaplayan program', 'aciklama' => 'Bilgisayar %25, Sarf malzemesi %15, Kırtasiye %8.', 'not' => 'PDF formunda gönder düğmesi yoktu, eklendi. KDV tutarının yanında KDV dahil fiyat da yazdırıldı.'],
            'yas' => ['baslik' => 'Kişinin doğduğu yılı soran ve yaşını hesaplayan program', 'not' => 'Form etiketi "Adınız" yazıyordu, "Doğum yılınız" yapıldı.'],
            'obeb-okek-1' => ['baslik' => 'OBEB ve OKEK – Yöntem 1', 'aciklama' => 'Girilen 2 sayı için OBEB (EBOB) ve OKEK (EKOK) hesaplama.', 'not' => '$ebob/$ekok başlangıç değerleri ve sayı doğrulaması (1–1.000.000) eklendi; aksi halde PHP 8 metin girişinde hata verir.'],
            'obeb-okek-2' => ['baslik' => 'OBEB ve OKEK – Yöntem 2', 'not' => 'PDF\'teki Yöntem 2 yalnızca PHP kısmıdır ve algoritma Yöntem 1 ile aynıdır; çalışabilmesi için form eklendi.'],
            'alisveris' => ['baslik' => 'Alışveriş indirimi', 'aciklama' => 'Haftasonu ise %10, 150 TL üstü ise %20 indirim uygulayan program.', 'not' => 'PDF\'teki Windows-1254 bozuk karakterler (Alýþveriþ) düzeltildi; saat dilimi Europe/Istanbul.'],
            'sehir' => ['baslik' => 'Liste kutusundan seçilen şehir için meşhur ürünü yazan program'],
            'isset-empty' => ['baslik' => 'İpucu: isset() ve empty()'],
            'kanyon2' => ['baslik' => 'Kanyonlar – Yöntem 1', 'aciklama' => 'Yeri seçince listede kanyon isimleri, kanyonu seçince sayfanın altında kanyonun resmi görünür.', 'not' => '`<?` → `<?php`, eksik `</select>` eklendi, ilk açılıştaki tanımsız $_GET uyarıları giderildi. Resimler araclar/resim-uret.php ile üretilen temsili görsellerdir.'],
            'kanyonlar' => ['baslik' => 'Kanyonlar – Tüm ülkeler', 'aciklama' => 'Görev tablosundaki tüm ülke ve kanyonlar (Dünya/Tümü dahil) diziyle.', 'not' => 'PDF\'teki Yöntem 1 yalnızca Türkiye ve ABD\'yi içeriyor; bu sürüm tablodaki tüm ülkeleri kapsar.'],
            'radio2' => ['baslik' => 'Girilen 2 sayı için radio buton ile A^b, B^a veya |A²-B²| hesaplayan program', 'not' => 'Üçüncü seçeneğin etiketi PDF\'te |A²-B^b| yazıyordu, koda uygun olarak |A²-B²| yapıldı; isset() kontrolü eklendi.'],
        ],
    ],
];

/** Tüm örnekleri sırayla düz bir listeye çevirir: "bolum/ornek" => bilgiler */
function ornek_listesi(): array
{
    $liste = [];
    foreach (BOLUMLER as $bolumAnahtar => $bolum) {
        foreach ($bolum['ornekler'] as $ornekAnahtar => $ornek) {
            $liste[$bolumAnahtar . '/' . $ornekAnahtar] = $ornek + ['bolum' => $bolum['baslik']];
        }
    }
    return $liste;
}
