<?php
declare(strict_types=1);
require __DIR__ . '/inc/katalog.php';
require __DIR__ . '/inc/duzen.php';

$toplam = count(ornek_listesi());
ust('Ana Sayfa');
?>
<section class="giris">
  <h1>PHP Kodları</h1>
  <p><code>php_kodlar.pdf</code> dosyasındaki tüm örnekler, PDF'teki sırayla. Her örneğin sayfasında
     <strong>kaynak kod</strong> ve sunucuda çalışan <strong>canlı çıktısı</strong> yan yana gösterilir.</p>
  <ul class="ozet">
    <li><strong><?= count(BOLUMLER) ?></strong> bölüm</li>
    <li><strong><?= $toplam ?></strong> örnek</li>
    <li>PHP <strong><?= e(PHP_VERSION) ?></strong></li>
    <li><?= e($_SERVER['SERVER_SOFTWARE'] ?? 'Sunucu') ?></li>
  </ul>
</section>
<div class="bolumler">
<?php foreach (BOLUMLER as $bolumAnahtar => $bolum): ?>
  <section class="bolum">
    <h2><?= e($bolum['baslik']) ?> <small><?= count($bolum['ornekler']) ?></small></h2>
    <ol>
    <?php foreach ($bolum['ornekler'] as $ornekAnahtar => $ornek): ?>
      <li><a href="goster.php?o=<?= e(rawurlencode($bolumAnahtar . '/' . $ornekAnahtar)) ?>"><?= e($ornek['baslik']) ?></a></li>
    <?php endforeach; ?>
    </ol>
  </section>
<?php endforeach; ?>
</div>
<?php alt();
