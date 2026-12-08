<?php
declare(strict_types=1);
// Ana sayfa: kurulu uygulamaları uygulamalar/*/bilgi.json dosyalarından bulup listeler.
// Kurulumda seçilmeyen uygulamalar klasörde olmadığı için burada da görünmez.
require __DIR__ . '/uygulamalar/ortak/ust.php';

$uygulamalar = [];
foreach (glob(__DIR__ . '/uygulamalar/*/bilgi.json') ?: [] as $dosya) {
    $klasor = basename(dirname($dosya));
    if ($klasor === 'ortak') {
        continue;
    }
    $uygulamalar[] = uygulama_bilgi(dirname($dosya)) + ['klasor' => $klasor];
}
usort($uygulamalar, function (array $a, array $b): int { return ($a['no'] ?? 0) <=> ($b['no'] ?? 0); });
$katalogVar = is_file(__DIR__ . '/katalog.php');
$konuSayisi = count(array_unique(array_merge([], ...array_map(function ($u) { return (array) ($u['konular'] ?? []); }, $uygulamalar ?: [[]]))));
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="generator" content="bbm-php-kodlari">
<meta name="author" content="<?= h(HAZIRLAYAN) ?>">
<title>PHP Uygulamaları · <?= h(HAZIRLAYAN) ?></title>
<link rel="stylesheet" href="assets/stil.css">
<link rel="stylesheet" href="uygulamalar/ortak/uygulama.css">
<style>
  .uygulama-izgara { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 16px; }
  .uyg-kart { display: flex; flex-direction: column; gap: 10px; padding: 18px; background: var(--yuzey); border: 1px solid var(--cizgi); border-radius: var(--yaricap);
    box-shadow: var(--golge-1); color: var(--yazi); transition-property: border-color, transform, box-shadow; transition-duration: 160ms; transition-timing-function: ease-out; }
  .uyg-kart:hover { text-decoration: none; border-color: var(--vurgu); box-shadow: var(--golge-2); transform: translateY(-2px); }
  .uyg-kart:active { transform: translateY(0) scale(.99); }
  .uyg-kart .bas { display: flex; align-items: center; gap: 12px; }
  .uyg-kart .no { width: 40px; height: 40px; border-radius: 12px; display: grid; place-items: center; font: 700 14px/1 var(--kod-tipi); color: var(--vurgu); background: var(--vurgu-zemin); flex: none; }
  .uyg-kart h2 { font-size: 17px; margin: 0; }
  .uyg-kart p { margin: 0; color: var(--yazi-2); font-size: 14px; flex: 1; }
  .uyg-kart .etiketler { display: flex; flex-wrap: wrap; gap: 6px; }
  .uyg-kart .etiketler span { font: 11.5px var(--kod-tipi); padding: 2px 8px; border-radius: 6px; background: var(--yuzey-2); border: 1px solid var(--cizgi); color: var(--soluk); }
  .uyg-kart .ac { font-size: 13px; font-weight: 600; color: var(--vurgu); }
  .katalog-kart { margin-top: 18px; display: flex; align-items: center; gap: 16px; padding: 18px 20px; border: 1px dashed var(--cizgi-guclu); border-radius: var(--yaricap); color: var(--yazi); background: var(--yuzey); }
  .katalog-kart:hover { text-decoration: none; border-style: solid; border-color: var(--ana); }
  .katalog-kart b { display: block; } .katalog-kart span { color: var(--soluk); font-size: 14px; }
  .bos { text-align: center; padding: 48px 0; color: var(--soluk); }
</style>
</head>
<body>
<header class="ust"><div class="ust-ic">
  <a href="index.php" class="logo"><span class="logo-isaret">&lt;?</span>PHP Uygulamaları</a>
  <span class="ust-bilgi">Bulut Bilişim Mimarileri · <?= h(HAZIRLAYAN) ?></span>
</div></header>
<main>
  <section class="hero">
    <div>
      <span class="ust-etiket">Bulut Bilişim Mimarileri · Ödev</span>
      <h1>PHP Uygulamaları</h1>
      <p><code>php_kodlar.pdf</code>'teki konularla (koşullar, döngüler, diziler, string fonksiyonları, tarih ve formlar)
         yapılmış basit PHP siteleri. Her uygulamanın altında kullandığı konular ve kaynak kodu yer alır.</p>
      <div class="yazar">Hazırlayan <strong><?= h(HAZIRLAYAN) ?></strong></div>
    </div>
    <div class="istatistik">
      <div><b><?= count($uygulamalar) ?></b><span>uygulama</span></div>
      <div><b><?= $konuSayisi ?></b><span>PHP konusu</span></div>
      <div><b><?= h(PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION) ?></b><span>PHP sürümü</span></div>
      <div><b><?= h(explode('/', (string) ($_SERVER['SERVER_SOFTWARE'] ?? 'PHP'))[0]) ?></b><span>sunucu</span></div>
    </div>
  </section>

  <?php if (!$uygulamalar): ?>
    <p class="bos">Bu kurulumda uygulama seçilmemiş.</p>
  <?php endif; ?>
  <div class="uygulama-izgara">
  <?php foreach ($uygulamalar as $u): $no = (int) ($u['no'] ?? 0); ?>
    <a class="uyg-kart renk-<?= (($no - 1) % 6 + 6) % 6 + 1 ?>" href="uygulamalar/<?= h(rawurlencode($u['klasor'])) ?>/">
      <div class="bas"><span class="no"><?= sprintf('%02d', $no) ?></span><h2><?= h($u['ad']) ?></h2></div>
      <p><?= h($u['aciklama']) ?></p>
      <div class="etiketler"><?php foreach (array_slice((array) ($u['konular'] ?? []), 0, 3) as $k): ?><span><?= h($k) ?></span><?php endforeach; ?></div>
      <span class="ac">Uygulamayı aç →</span>
    </a>
  <?php endforeach; ?>
  </div>

  <?php if ($katalogVar): ?>
  <a class="katalog-kart" href="katalog.php">
    <span class="logo-isaret">PDF</span>
    <div><b>PDF Örnek Kataloğu</b><span>php_kodlar.pdf'teki 87 örneğin tamamı: kaynak kod ve canlı çıktı yan yana.</span></div>
  </a>
  <?php endif; ?>
</main>
<footer><span>Hazırlayan: <strong><?= h(HAZIRLAYAN) ?></strong></span><span>PHP <?= h(PHP_VERSION) ?></span><span>Bulut Bilişim Mimarileri Ödevi</span></footer>
</body>
</html>
