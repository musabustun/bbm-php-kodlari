<?php
declare(strict_types=1);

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

function ust(string $baslik): void
{
    echo '<!DOCTYPE html><html lang="tr"><head><meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1"><meta name="generator" content="bbm-php-kodlari">'
        . '<title>' . e($baslik) . ' · PHP Kodları</title>'
        . '<link rel="stylesheet" href="assets/stil.css"></head><body>'
        . '<header class="ust"><a href="index.php" class="logo">PHP Kodları</a>'
        . '<span class="alt-baslik">Bulut Bilişim Mimarileri · Ödev · Musab Üstün</span></header><main>';
}

function alt(): void
{
    echo '</main><footer>Hazırlayan: Musab Üstün · PHP ' . e(PHP_VERSION) . ' · Kaynak: php_kodlar.pdf (Prof.Dr. Sibel Somyürek, Prof.Dr. Tolga Güyer)</footer></body></html>';
}
