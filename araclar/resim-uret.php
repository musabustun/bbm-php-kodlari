<?php
declare(strict_types=1);

/**
 * Kanyon örnekleri için temsili JPG görselleri üretir (gerçek fotoğraf değildir).
 * Çalıştırma: php araclar/resim-uret.php
 */

const GENISLIK = 480;
const YUKSEKLIK = 270;

$hedef = __DIR__ . '/../ornekler/6-formlar';

$gorseller = [
    // kanyon2.php (PDF Yöntem 1) dosya adları
    'turkey/Dock.jpg' => 'Valla Kanyonu',
    'turkey/forest.jpg' => 'Köprülü Kanyon',
    'turkey/Creek.jpg' => 'Karacehennem Boğazı',
    'abd/Tree.jpg' => 'Siyah Kanyon',
    'abd/Garden.jpg' => 'Hells Canyon',
    // kanyonlar.php (tüm ülkeler)
    'kanyonlar/valla.jpg' => 'Valla Kanyonu',
    'kanyonlar/koprulu.jpg' => 'Köprülü Kanyon',
    'kanyonlar/karacehennem.jpg' => 'Karacehennem Boğazı',
    'kanyonlar/gunnison.jpg' => 'Gunnison Siyah Kanyon',
    'kanyonlar/columbia.jpg' => 'Columbia River Gorge',
    'kanyonlar/hells.jpg' => 'Hells Canyon',
    'kanyonlar/avon.jpg' => 'Avon Gorge',
    'kanyonlar/cheddar.jpg' => 'Cheddar Gorge',
    'kanyonlar/ironbridge.jpg' => 'Ironbridge Gorge',
    'kanyonlar/fortaleza.jpg' => 'Fortaleza Cambará',
    'kanyonlar/cataract.jpg' => 'Cataract Gorge',
];

if (!extension_loaded('gd')) {
    fwrite(STDERR, "GD eklentisi gerekli.\n");
    exit(1);
}

foreach ($gorseller as $dosya => $ad) {
    $yol = "$hedef/$dosya";
    if (!is_dir(dirname($yol)) && !mkdir(dirname($yol), 0755, true)) {
        fwrite(STDERR, "Klasör oluşturulamadı: " . dirname($yol) . "\n");
        exit(1);
    }
    if (!imagejpeg(kanyon_ciz($ad, crc32($ad)), $yol, 85)) {
        fwrite(STDERR, "Yazılamadı: $yol\n");
        exit(1);
    }
    echo "✓ $dosya\n";
}

/** Gökyüzü, iki kayalık yamaç ve ortadan akan nehirden oluşan basit bir kanyon çizimi. */
function kanyon_ciz(string $ad, int $tohum): GdImage
{
    mt_srand($tohum);
    $r = imagecreatetruecolor(GENISLIK, YUKSEKLIK);

    for ($y = 0; $y < YUKSEKLIK; $y++) {   // gökyüzü gradyanı
        $t = $y / YUKSEKLIK;
        imageline($r, 0, $y, GENISLIK, $y, imagecolorallocate($r, (int) (120 + 100 * $t), (int) (170 + 60 * $t), 235));
    }

    $kaya = imagecolorallocate($r, mt_rand(150, 190), mt_rand(80, 110), mt_rand(40, 70));
    $koyu = imagecolorallocate($r, mt_rand(100, 130), mt_rand(50, 70), mt_rand(25, 45));
    $su = imagecolorallocate($r, 60, 140, 190);
    $orta = GENISLIK / 2 + mt_rand(-40, 40);

    imagefilledpolygon($r, [0, YUKSEKLIK, 0, mt_rand(40, 90), (int) ($orta - 60), mt_rand(120, 170), (int) ($orta - 25), YUKSEKLIK], $kaya);
    imagefilledpolygon($r, [GENISLIK, YUKSEKLIK, GENISLIK, mt_rand(40, 90), (int) ($orta + 60), mt_rand(120, 170), (int) ($orta + 25), YUKSEKLIK], $koyu);
    imagefilledpolygon($r, [(int) ($orta - 25), YUKSEKLIK, (int) ($orta - 6), 190, (int) ($orta + 6), 190, (int) ($orta + 25), YUKSEKLIK], $su);

    // Başlık (GD yerleşik yazı tipi yalnızca ASCII destekler)
    $yazi = strtr($ad, ['ç' => 'c', 'Ç' => 'C', 'ğ' => 'g', 'ı' => 'i', 'İ' => 'I', 'ö' => 'o', 'Ö' => 'O', 'ş' => 's', 'Ş' => 'S', 'ü' => 'u', 'Ü' => 'U', 'á' => 'a']);
    imagefilledrectangle($r, 0, 0, GENISLIK, 30, imagecolorallocatealpha($r, 0, 0, 0, 60));
    imagestring($r, 5, 10, 8, $yazi, imagecolorallocate($r, 255, 255, 255));

    return $r;
}
