<?php
declare(strict_types=1);

const HAZIRLAYAN = 'Musab Üstün';

/** HTML çıktısı için güvenli kaçış. */
function e(string $metin): string
{
    return htmlspecialchars($metin, ENT_QUOTES, 'UTF-8');
}

/** Not metnindeki `kod` parçalarını <code> etiketine çevirir. */
function not_bicimle(string $metin): string
{
    return preg_replace('/`([^`]+)`/u', '<code>$1</code>', e($metin)) ?? e($metin);
}

/** Bölüm anahtarından ("3-kosullar") renk sınıfı ve iki haneli numara üretir. */
function bolum_no(string $bolumAnahtar): int
{
    return (int) strtok($bolumAnahtar, '-');
}

/** highlight_file renklerini tema değişkenlerine bağlar (açık/koyu temaya uyar). */
function kod_renklerini_ayarla(): void
{
    ini_set('highlight.default', 'var(--hl-varsayilan)');
    ini_set('highlight.html', 'var(--hl-html)');
    ini_set('highlight.keyword', 'var(--hl-anahtar)');
    ini_set('highlight.string', 'var(--hl-metin)');
    ini_set('highlight.comment', 'var(--hl-yorum)');
}

function ust(string $baslik, string $sagIcerik = ''): void
{
    echo '<!DOCTYPE html><html lang="tr"><head><meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1"><meta name="generator" content="bbm-php-kodlari">'
        . '<meta name="author" content="' . e(HAZIRLAYAN) . '">'
        . '<title>' . e($baslik) . ' · PHP Kodları</title>'
        . '<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 32 32%22%3E%3Crect width=%2232%22 height=%2232%22 rx=%228%22 fill=%22%236366f1%22/%3E%3Ctext x=%2216%22 y=%2221%22 font-family=%22monospace%22 font-size=%2213%22 font-weight=%22700%22 fill=%22white%22 text-anchor=%22middle%22%3E%3C?%3C/text%3E%3C/svg%3E">'
        . '<link rel="stylesheet" href="assets/stil.css"></head><body>'
        . '<header class="ust"><div class="ust-ic">'
        . '<a href="index.php" class="logo"><span class="logo-isaret">&lt;?</span>PHP Kodları</a>'
        . '<span class="ust-bilgi">Bulut Bilişim Mimarileri · ' . e(HAZIRLAYAN) . '</span>'
        . '<div class="ust-sag">' . $sagIcerik . '</div>'
        . '</div></header><main>';
}

function alt(): void
{
    echo '</main><footer>'
        . '<span>Hazırlayan: <strong>' . e(HAZIRLAYAN) . '</strong></span>'
        . '<span>PHP ' . e(PHP_VERSION) . '</span>'
        . '<span>Kaynak: php_kodlar.pdf (Prof.Dr. Sibel Somyürek, Prof.Dr. Tolga Güyer)</span>'
        . '</footer></body></html>';
}

/** Türkçe küçük harf (İ→i, I→ı); tarayıcıdaki toLocaleLowerCase('tr') ile aynı sonucu verir. */
function tr_kucuk(string $metin): string
{
    return mb_strtolower(str_replace(['İ', 'I'], ['i', 'ı'], $metin), 'UTF-8');
}
