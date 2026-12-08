<?php
declare(strict_types=1);

/**
 * 10 uygulamanın ortak sayfa iskeleti. Her uygulama kendi klasöründe:
 *   require __DIR__ . '/../ortak/ust.php';
 *   uygulama_ust(__DIR__);  ...içerik...  uygulama_alt(__DIR__);
 * Uygulama adı, açıklaması ve kullanılan PDF konuları bilgi.json dosyasından okunur.
 */

const HAZIRLAYAN = 'Musab Üstün';

/** HTML çıktısı için güvenli kaçış (XSS önlemi). */
function h($deger): string
{
    return htmlspecialchars((string) $deger, ENT_QUOTES, 'UTF-8');
}

/** Uygulamanın bilgi.json dosyasını okur. */
function uygulama_bilgi(string $klasor): array
{
    $json = @file_get_contents($klasor . '/bilgi.json');
    $bilgi = $json === false ? null : json_decode($json, true);
    return is_array($bilgi) ? $bilgi : ['no' => 0, 'ad' => basename($klasor), 'aciklama' => '', 'konular' => []];
}

/** Formdan gelen değeri sayı olarak döndürür; boş ya da sayı değilse null. */
function form_sayi(array $kaynak, string $ad): ?float
{
    if (!isset($kaynak[$ad]) || !is_numeric(str_replace(',', '.', trim((string) $kaynak[$ad])))) {
        return null;
    }
    return (float) str_replace(',', '.', trim((string) $kaynak[$ad]));
}

/** Formdan gelen metni döndürür (yoksa varsayılan). */
function form_metin(array $kaynak, string $ad, string $varsayilan = ''): string
{
    return isset($kaynak[$ad]) ? trim((string) $kaynak[$ad]) : $varsayilan;
}

/** Sayıyı Türkçe biçimde yazar: 1.234,50 */
function tl(float $sayi, int $basamak = 2): string
{
    return number_format($sayi, $basamak, ',', '.');
}

function uygulama_ust(string $klasor): void
{
    $b = uygulama_bilgi($klasor);
    $no = (int) ($b['no'] ?? 0);
    $renk = (($no - 1) % 6 + 6) % 6 + 1;
    echo '<!DOCTYPE html><html lang="tr"><head><meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<meta name="author" content="' . h(HAZIRLAYAN) . '">'
        . '<title>' . h($b['ad']) . ' · PHP Uygulamaları</title>'
        . '<link rel="stylesheet" href="../../assets/stil.css"><link rel="stylesheet" href="../ortak/uygulama.css">'
        . '</head><body class="renk-' . $renk . '">'
        . '<header class="ust"><div class="ust-ic">'
        . '<a href="../../index.php" class="logo"><span class="logo-isaret">&lt;?</span>PHP Uygulamaları</a>'
        . '<span class="ust-bilgi">Bulut Bilişim Mimarileri · ' . h(HAZIRLAYAN) . '</span>'
        . '<div class="ust-sag"><a class="dugme kucuk" href="../../index.php">← Tüm uygulamalar</a></div>'
        . '</div></header><main class="uygulama">'
        . '<div class="uyg-bas"><span class="uyg-no">' . sprintf('%02d', $no) . '</span><div>'
        . '<h1>' . h($b['ad']) . '</h1><p class="aciklama">' . h($b['aciklama']) . '</p></div></div>';
}

function uygulama_alt(string $klasor): void
{
    $b = uygulama_bilgi($klasor);
    echo '<section class="konular"><h2>Kullanılan PHP konuları <small>(php_kodlar.pdf)</small></h2><ul>';
    foreach ((array) ($b['konular'] ?? []) as $konu) {
        echo '<li>' . h($konu) . '</li>';
    }
    echo '</ul></section>';

    // Kaynak kodu sayfanın altında göster (ödevde kodun görülebilmesi için)
    foreach (['highlight.default' => 'var(--hl-varsayilan)', 'highlight.html' => 'var(--hl-html)', 'highlight.keyword' => 'var(--hl-anahtar)',
              'highlight.string' => 'var(--hl-metin)', 'highlight.comment' => 'var(--hl-yorum)'] as $ayar => $deger) {
        ini_set($ayar, $deger);
    }
    echo '<details class="kaynak-kutu"><summary>Kaynak kodu göster (index.php)</summary><div class="kaynak-ic">'
        . highlight_file($klasor . '/index.php', true) . '</div></details>';

    echo '</main><footer><span>Hazırlayan: <strong>' . h(HAZIRLAYAN) . '</strong></span>'
        . '<span>PHP ' . h(PHP_VERSION) . '</span><span>Bulut Bilişim Mimarileri Ödevi</span></footer></body></html>';
}
