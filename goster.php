<?php
declare(strict_types=1);
require __DIR__ . '/inc/katalog.php';
require __DIR__ . '/inc/duzen.php';

$liste = ornek_listesi();
$anahtar = (string) ($_GET['o'] ?? '');

// Yalnızca katalogdaki anahtarlar kabul edilir; dosya yolu kullanıcıdan alınmaz.
if (!isset($liste[$anahtar])) {
    http_response_code(404);
    ust('Bulunamadı');
    echo '<p class="hata">Böyle bir örnek yok. <a href="index.php">Ana sayfaya dön</a></p>';
    alt();
    exit;
}

$ornek = $liste[$anahtar];
$anahtarlar = array_keys($liste);
$sira = (int) array_search($anahtar, $anahtarlar, true);
$onceki = $anahtarlar[$sira - 1] ?? null;
$sonraki = $anahtarlar[$sira + 1] ?? null;
$klasor = dirname($anahtar);
$dosyalar = [basename($anahtar), ...($ornek['ekler'] ?? [])];

ust($ornek['baslik']);
?>
<nav class="yol"><a href="index.php">Ana sayfa</a> › <?= e($ornek['bolum']) ?> › <span><?= $sira + 1 ?>/<?= count($liste) ?></span></nav>
<h1><?= e($ornek['baslik']) ?></h1>
<?php if (!empty($ornek['aciklama'])): ?><p class="aciklama"><?= not_bicimle($ornek['aciklama']) ?></p><?php endif; ?>
<?php if (!empty($ornek['not'])): ?><p class="not"><strong>Not:</strong> <?= not_bicimle($ornek['not']) ?></p><?php endif; ?>

<div class="ikili">
  <section class="kod">
  <?php foreach ($dosyalar as $dosya): ?>
    <h3><?= e($dosya) ?>.php</h3>
    <div class="kaynak"><?= highlight_file(__DIR__ . "/ornekler/$klasor/$dosya.php", true) ?></div>
  <?php endforeach; ?>
  </section>
  <section class="cikti">
    <h3>Çıktı <a href="ornekler/<?= e($anahtar) ?>.php" target="_blank" rel="noopener">yeni sekmede aç ↗</a></h3>
    <iframe src="ornekler/<?= e($anahtar) ?>.php" title="Örnek çıktısı"
      onload="try{this.style.height=Math.max(160,this.contentDocument.documentElement.scrollHeight+20)+'px'}catch(e){}"></iframe>
  </section>
</div>

<nav class="sayfalama">
  <?php if ($onceki): ?><a href="?o=<?= e(rawurlencode($onceki)) ?>">← <?= e($liste[$onceki]['baslik']) ?></a><?php else: ?><span></span><?php endif; ?>
  <?php if ($sonraki): ?><a href="?o=<?= e(rawurlencode($sonraki)) ?>"><?= e($liste[$sonraki]['baslik']) ?> →</a><?php endif; ?>
</nav>
<?php alt();
