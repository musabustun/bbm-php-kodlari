<?php
declare(strict_types=1);

/**
 * Windows kurulum ekranının (kur-ve-calistir.ps1 -Demo) macOS/Linux terminal önizlemesi.
 * Hiçbir şey kurmaz; yalnızca görünümü ve akışı gösterir. Düzen ps1'deki Ciz ile aynıdır.
 *
 * Çalıştırma:  php araclar/windows/onizleme.php
 */

const HAZIRLAYAN = 'Musab Üstün';
const KAYIT_SATIRI = 8;
const RENK = [
    'Cyan' => '36', 'Green' => '32', 'Yellow' => '33', 'Red' => '31', 'Magenta' => '35',
    'Gray' => '37', 'DarkGray' => '90', 'White' => '97',
];
const DURUM = [
    'bekliyor' => ['[    ]', 'DarkGray'], 'suruyor' => ['[ >> ]', 'Cyan'], 'tamam' => ['[ OK ]', 'Green'],
    'uyari' => ['[ !! ]', 'Yellow'], 'atlandi' => ['[ -- ]', 'DarkGray'], 'hata' => ['[HATA]', 'Red'],
];
const DONEN = ['|', '/', '-', '\\'];
const HARFLER = [
    'M' => ['██     ██', '███   ███', '████ ████', '██ ███ ██', '██  █  ██', '██     ██', '██     ██'],
    'U' => ['██     ██', '██     ██', '██     ██', '██     ██', '██     ██', ' ██   ██ ', '  █████  '],
    'S' => [' ███████ ', '██     ██', '██       ', ' ███████ ', '       ██', '██     ██', ' ███████ '],
    'A' => ['   ███   ', '  ██ ██  ', ' ██   ██ ', '██     ██', '█████████', '██     ██', '██     ██'],
    'B' => ['████████ ', '██     ██', '██     ██', '████████ ', '██     ██', '██     ██', '████████ '],
];

/** Bir blok harfi terminalde (x, y) konumuna sütun sütun çizer (ps1'deki Ciz-Harf). */
function harf(string $h, int $x, int $y, string $renk, int $gecikmeMs = 0, bool $sil = false): void
{
    for ($c = 0; $c < 9; $c++) {
        for ($r = 0; $r < 7; $r++) {
            $k = mb_substr(HARFLER[$h][$r], $c, 1);
            if ($sil) { $k = ' '; } elseif ($k === ' ') { continue; }
            echo "\e[" . ($y + $r + 1) . ';' . ($x + $c + 1) . 'H' . "\e[" . RENK[$renk] . 'm' . $k;
        }
        if ($gecikmeMs > 0) { usleep($gecikmeMs * 1000); }
    }
}

/** Açılış: ortada M belirir, parlar, sola kayar; ardından MUSAB ve alt yazı (ps1'deki Show-Acilis). */
function acilis(): void
{
    $w = (int) (exec('tput cols 2>/dev/null') ?: 80);
    echo "\e[2J";
    $y = 3;
    $sol = intdiv($w - (5 * 9 + 4 * 2), 2);
    $orta = intdiv($w - 9, 2);
    harf('M', $orta, $y, 'Magenta', 45);
    usleep(180000);
    foreach (['White', 'Magenta', 'White', 'Magenta'] as $r) { harf('M', $orta, $y, $r); usleep(90000); }
    usleep(250000);
    for ($x = $orta; $x > $sol;) {
        harf('M', $x, $y, 'Magenta', 0, true);
        $x = max($sol, $x - 2);
        harf('M', $x, $y, 'Magenta');
        usleep(18000);
    }
    foreach (['U', 'S', 'A', 'B'] as $i => $h) { harf($h, $sol + ($i + 1) * 11, $y, 'Cyan', 22); usleep(70000); }
    $alt = 'Musab Üstün  ·  PHP Kodları Kurulumu';
    echo "\e[" . ($y + 10) . ';' . (intdiv($w - mb_strlen($alt), 2) + 1) . 'H';
    foreach (mb_str_split($alt) as $k) { echo "\e[" . RENK[$k === '·' ? 'DarkGray' : 'Gray'] . 'm' . $k; usleep(22000); }
    $cx = intdiv($w - 30, 2) + 1;
    for ($i = 1; $i <= 30; $i++) {
        echo "\e[" . ($y + 12) . ";{$cx}H\e[35m" . str_repeat('━', $i) . "\e[90m" . str_repeat('─', 30 - $i);
        usleep(25000);
    }
    usleep(450000);
    echo "\e[0m\e[2J";
}

$durum = [
    'adimlar' => [
        'ortam' => ['Ortam kontrolü', 'bekliyor', ''],
        'secim' => ['Uygulama seçimi', 'bekliyor', ''],
        'xampp' => ['XAMPP / Apache', 'bekliyor', ''],
        'php' => ['PHP', 'bekliyor', ''],
        'vc' => ['Visual C++ çalışma zamanı', 'bekliyor', ''],
        'sunucu' => ['Web sunucusu', 'bekliyor', ''],
        'tarayici' => ['Tarayıcı', 'bekliyor', ''],
    ],
    'kayitlar' => [], 'suAn' => '', 'ilerleme' => null, 'sonuc' => null, 'istekler' => null, 'donen' => 0,
];

/** Uygulama seçim menüsü (ps1'deki Ciz-Menu ile aynı düzen) */
function ciz_menu(array $liste, int $imlec): void
{
    $w = genislik();
    $ic = $w - 4;
    $s = [];
    $s[] = ['  ╔' . str_repeat('═', $ic) . '╗', 'Cyan'];
    $s[] = ['  ║ ', 'Cyan', doldur('PHP UYGULAMALARI  ·  Kurulum ve Çalıştırma', $ic - 2), 'White', ' ║', 'Cyan'];
    $s[] = ['  ║ ', 'Cyan', doldur('Bulut Bilişim Mimarileri Ödevi  ·  Hazırlayan: ' . HAZIRLAYAN, $ic - 2), 'Gray', ' ║', 'Cyan'];
    $s[] = ['  ╚' . str_repeat('═', $ic) . '╝', 'Cyan'];
    $s[] = ['  DEMO — hiçbir şey kurulmaz ya da değiştirilmez, yalnızca görünüm gösterilir', 'Magenta'];
    $s[] = [''];
    $s[] = ['  KURULACAK UYGULAMALARI SEÇİN', 'White'];
    $s[] = ['  ↑ ↓ ', 'Cyan', 'gez   ', 'DarkGray', 'Boşluk ', 'Cyan', 'seç/bırak   ', 'DarkGray', '1-9, 0 ', 'Cyan', 'numarayla   ', 'DarkGray', 'A ', 'Cyan', 'tümü   ', 'DarkGray', 'Enter ', 'Cyan', 'kur', 'DarkGray'];
    $s[] = [''];
    foreach ($liste as $i => $u) {
        if ($u['katalog']) { $s[] = ['']; }
        $adRenk = $i === $imlec ? 'Cyan' : ($u['secili'] ? 'White' : 'DarkGray');
        $s[] = [' ', 'Gray', $i === $imlec ? ' ► ' : '   ', 'Cyan', $u['secili'] ? '[x]' : '[ ]', $u['secili'] ? 'Green' : 'DarkGray',
            '  ' . ($u['katalog'] ? ' K' : sprintf('%02d', $u['no'])) . '  ', 'DarkGray', doldur(kes($u['ad'], 24), 25), $adRenk, $u['aciklama'], 'DarkGray'];
    }
    $sayi = count(array_filter($liste, fn ($u) => $u['secili'] && !$u['katalog']));
    $s[] = [''];
    $s[] = ['  Seçili: ', 'Gray', "$sayi uygulama", 'Green'];
    echo "\e[H", implode('', array_map(fn ($p) => satir($p, $w), $s)), "\e[J";
}

/** Gerçek uygulama listesini bilgi.json dosyalarından okur */
function uygulama_listesi(): array
{
    $liste = [];
    foreach (glob(__DIR__ . '/../../uygulamalar/*/bilgi.json') ?: [] as $dosya) {
        if (basename(dirname($dosya)) === 'ortak') { continue; }
        $b = json_decode((string) file_get_contents($dosya), true) ?: [];
        $liste[] = ['no' => (int) ($b['no'] ?? 0), 'ad' => (string) ($b['ad'] ?? ''), 'aciklama' => (string) ($b['aciklama'] ?? ''), 'katalog' => false, 'secili' => true];
    }
    usort($liste, fn ($a, $b) => $a['no'] <=> $b['no']);
    $liste[] = ['no' => 0, 'ad' => 'PDF Örnek Kataloğu', 'aciklama' => "php_kodlar.pdf'teki 87 örnek (isteğe bağlı)", 'katalog' => true, 'secili' => false];
    return $liste;
}
function uzunluk(string $s): int { return mb_strlen($s); }
function kes(string $s, int $n): string { return $n <= 0 ? '' : (uzunluk($s) <= $n ? $s : mb_substr($s, 0, $n - 1) . '…'); }
function doldur(string $s, int $n): string { return $s . str_repeat(' ', max(0, $n - uzunluk($s))); }

function genislik(): int
{
    $w = (int) (exec('tput cols 2>/dev/null') ?: 80);
    return min(max($w, 64) - 1, 96);
}

/** Bir satırı (metin, renk, metin, renk, ...) çizer ve satır sonunu temizler. */
function satir(array $p, int $w): string
{
    $cikti = '';
    $uz = 0;
    for ($i = 0; $i < count($p); $i += 2) {
        $m = kes((string) $p[$i], $w - $uz);
        $cikti .= "\e[" . RENK[$p[$i + 1] ?? 'Gray'] . 'm' . $m;
        $uz += uzunluk($m);
    }
    return $cikti . "\e[0m\e[K\n";
}

function ciz(array $d): void
{
    $w = genislik();
    $ic = $w - 4;
    $s = [];
    $s[] = ['  ╔' . str_repeat('═', $ic) . '╗', 'Cyan'];
    $s[] = ['  ║ ', 'Cyan', doldur('PHP UYGULAMALARI  ·  Kurulum ve Çalıştırma', $ic - 2), 'White', ' ║', 'Cyan'];
    $s[] = ['  ║ ', 'Cyan', doldur('Bulut Bilişim Mimarileri Ödevi  ·  Hazırlayan: ' . HAZIRLAYAN, $ic - 2), 'Gray', ' ║', 'Cyan'];
    $s[] = ['  ╚' . str_repeat('═', $ic) . '╝', 'Cyan'];
    $s[] = ['  DEMO — hiçbir şey kurulmaz ya da değiştirilmez, yalnızca görünüm gösterilir', 'Magenta'];
    $s[] = [''];
    $s[] = ['  ADIMLAR', 'White'];
    $no = 1;
    foreach ($d['adimlar'] as [$ad, $dr, $not]) {
        [$etiket, $renk] = DURUM[$dr];
        $adRenk = in_array($dr, ['bekliyor', 'atlandi'], true) ? 'DarkGray' : 'White';
        $notRenk = $dr === 'uyari' ? 'Yellow' : ($dr === 'hata' ? 'Red' : 'Gray');
        $s[] = ['  ', 'Gray', $etiket, $renk, doldur("  $no. $ad", 31), $adRenk, $not, $notRenk];
        $no++;
    }
    if ($d['suAn'] !== '') {
        $s[] = [''];
        $s[] = ['  ŞU AN  ', 'White', DONEN[$d['donen'] % 4] . ' ', 'Cyan', $d['suAn'], 'Cyan'];
        if ($d['ilerleme'] !== null) {
            [$oran, $metin] = $d['ilerleme'];
            $dolu = (int) round(30 * $oran);
            $s[] = ['         ', 'Gray', '[', 'DarkGray', str_repeat('█', $dolu), 'Green', str_repeat('░', 30 - $dolu), 'DarkGray', '] ', 'DarkGray', $metin, 'Gray'];
        }
    }
    if ($d['sonuc'] !== null) {
        $ic2 = $w - 6;
        $baslik = ' SİTE HAZIR ';
        $s[] = [''];
        $s[] = ['  ┌─', 'Green', $baslik, 'White', str_repeat('─', max(0, $ic2 - uzunluk($baslik) - 2)) . '┐', 'Green'];
        foreach ($d['sonuc'] as $r) {
            $s[] = ['  │ ', 'Green', doldur($r[0], 10), 'White', doldur(kes($r[1], $ic2 - 13), $ic2 - 13), $r[2] ?? 'Gray', ' │', 'Green'];
        }
        $s[] = ['  └' . str_repeat('─', $ic2 - 1) . '┘', 'Green'];
        $s[] = [''];
        $s[] = ['  ♥  ', 'Magenta', 'Bu kurulumu ', 'Gray', HAZIRLAYAN, 'Magenta', " hazırladı. Musab'a teşekkür etmeyi unutma!", 'Gray'];
    }
    $s[] = [''];
    if ($d['istekler'] !== null) {
        $s[] = ['  ── Canlı istekler ' . str_repeat('─', max(0, $w - 20)), 'DarkGray'];
        if (!$d['istekler']) {
            $s[] = ['  Henüz istek yok. Tarayıcıda sayfa açıldıkça burada görünecek.', 'DarkGray'];
        }
        foreach ($d['istekler'] as [$z, $k, $r, $y]) {
            $s[] = ["  $z  ", 'DarkGray', "$k  ", $r, $y, 'Gray'];
        }
    } else {
        $s[] = ['  ── Ayrıntılar ' . str_repeat('─', max(0, $w - 16)), 'DarkGray'];
        foreach ($d['kayitlar'] as [$z, $m, $r]) {
            $s[] = ["  $z  ", 'DarkGray', $m, $r];
        }
    }
    echo "\e[H", implode('', array_map(fn ($p) => satir($p, $w), $s)), "\e[J";
}

// ---- Durum değiştiren yardımcılar (ps1'deki Set-Adim, Adim, Bilgi... karşılıkları)
function adim(array &$d, string $a, string $dr, ?string $not = null): void { $d['adimlar'][$a][1] = $dr; if ($not !== null) { $d['adimlar'][$a][2] = $not; } ciz($d); }
function kaydet(array &$d, string $m, string $r): void { $d['kayitlar'] = array_slice([...$d['kayitlar'], [date('H:i:s'), $m, $r]], -KAYIT_SATIRI); ciz($d); }
function suAn(array &$d, string $m): void { $d['suAn'] = $m; $d['ilerleme'] = null; kaydet($d, $m, 'Cyan'); }
function bekle(array &$d, float $sn): void { $bitis = microtime(true) + $sn; while (microtime(true) < $bitis) { $d['donen']++; ciz($d); usleep(120000); } }

// ---- Demo akışı (ps1'deki Start-Demo ile aynı)
echo "\e[?25l\e[2J";
register_shutdown_function(fn () => print("\e[0m\e[?25h"));
date_default_timezone_set('Europe/Istanbul');
acilis();
$d = $durum;
ciz($d);

adim($d, 'ortam', 'suruyor'); suAn($d, 'Proje dosyaları denetleniyor'); bekle($d, 0.8);
kaydet($d, 'Proje: C:\Users\ogrenci\Desktop\bbm', 'Gray'); suAn($d, 'Çalışma klasörü hazırlanıyor'); bekle($d, 0.6);
adim($d, 'ortam', 'tamam', 'Win 10.0.22631 · x64 · yönetici: hayır');

adim($d, 'secim', 'suruyor'); suAn($d, 'Uygulama seçimi bekleniyor'); usleep(500000);
$liste = uygulama_listesi();
$imlec = 0;
foreach (['bekle', 'asagi', 'asagi', 'bosluk', 'asagi', 'asagi', 'asagi', 'bosluk', 'bekle', 'bekle'] as $hamle) {
    ciz_menu($liste, $imlec);
    usleep(550000);
    if ($hamle === 'asagi') { $imlec = min($imlec + 1, count($liste) - 1); }
    if ($hamle === 'bosluk') { $liste[$imlec]['secili'] = !$liste[$imlec]['secili']; }
}
$secilenSayi = count(array_filter($liste, fn ($u) => $u['secili'] && !$u['katalog']));
echo "\e[2J";
adim($d, 'secim', 'tamam', "$secilenSayi uygulama");
suAn($d, 'Seçilen uygulamalarla site hazırlanıyor');
foreach ($liste as $u) { if ($u['secili']) { kaydet($d, sprintf('+ %02d %s', $u['no'], $u['ad']), 'Gray'); usleep(90000); } }

adim($d, 'xampp', 'suruyor'); suAn($d, 'XAMPP aranıyor (tüm sürücüler ve kayıt defteri)'); bekle($d, 1.2);
kaydet($d, 'XAMPP bulunamadı', 'Gray'); adim($d, 'xampp', 'atlandi', 'bulunamadı');

adim($d, 'php', 'suruyor'); suAn($d, 'Bilgisayardaki PHP kurulumları aranıyor'); bekle($d, 1.0);
kaydet($d, 'Uygun PHP bulunamadı; taşınabilir PHP kurulacak.', 'Gray');
suAn($d, 'Resmi PHP sürüm listesi alınıyor'); bekle($d, 0.8);
adim($d, 'php', 'suruyor', 'PHP 8.5.13 (x64) indiriliyor'); suAn($d, 'PHP 8.5.13 indiriliyor');
for ($i = 0; $i <= 40; $i++) {
    $mb = 31.4 * $i / 40;
    $d['ilerleme'] = [$i / 40, sprintf('%3d%%   %s / 31,4 MB   %s MB/sn', $i * 100 / 40, number_format($mb, 1, ',', ''), number_format($mb / max(0.5, $i * 0.11), 1, ',', ''))];
    $d['donen']++;
    ciz($d);
    usleep(110000);
}
suAn($d, 'İndirilen dosya doğrulanıyor (SHA256)'); bekle($d, 0.7); kaydet($d, 'İndirme doğrulandı (SHA256).', 'Green');
suAn($d, 'PHP arşivi açılıyor'); bekle($d, 1.0); adim($d, 'php', 'tamam', 'PHP 8.5.13 (taşınabilir)');

adim($d, 'vc', 'suruyor'); suAn($d, 'Visual C++ çalışma zamanı denetleniyor'); bekle($d, 0.7); adim($d, 'vc', 'tamam', 'yüklü (14.42)');
adim($d, 'sunucu', 'suruyor', 'port 8000'); suAn($d, 'PHP dahili sunucusu başlatılıyor (127.0.0.1:8000)'); bekle($d, 1.5);
adim($d, 'sunucu', 'tamam', '127.0.0.1:8000'); adim($d, 'tarayici', 'tamam', 'açıldı');

$d['suAn'] = '';
$d['sonuc'] = [
    ['Adres', 'http://127.0.0.1:8000/', 'Green'],
    ['Uygulamalar', "$secilenSayi uygulama"],
    ['PHP', '8.5.13  (C:\Users\ogrenci\AppData\Local\bbm-php\php\php.exe)'],
    ['Dosyalar', 'C:\Users\ogrenci\AppData\Local\bbm-php\site'],
    ['Kapatmak', 'Bu pencereyi kapatın ya da Ctrl+C', 'Yellow'],
];
$d['istekler'] = [];
ciz($d);
$ornek = ['GET /', 'GET /assets/stil.css', 'GET /uygulamalar/01-not-hesaplama/', 'POST /uygulamalar/01-not-hesaplama/',
    'GET /uygulamalar/05-sayi-analizi/', 'POST /uygulamalar/05-sayi-analizi/',
    'GET /uygulamalar/08-gezi-rehberi/?sehir=2', 'GET /uygulamalar/08-gezi-rehberi/resimler/koprulu.jpg', 'GET /favicon.ico'];
foreach ($ornek as $yol) {
    usleep(700000);
    $hata = str_contains($yol, 'favicon');
    $d['istekler'] = array_slice([...$d['istekler'], [date('H:i:s'), $hata ? '404' : '200', $hata ? 'Yellow' : 'Green', $yol]], -KAYIT_SATIRI);
    ciz($d);
}
echo "\n  Önizleme bitti. (Windows'ta: araclar\\windows\\ONIZLEME.bat ya da BASLAT.bat -Demo)\n";
