<?php
declare(strict_types=1);
require __DIR__ . '/inc/katalog.php';
require __DIR__ . '/inc/duzen.php';

$liste = ornek_listesi();
$uyarlanan = count(array_filter($liste, fn ($o) => !empty($o['not'])));
$sunucu = explode('/', (string) ($_SERVER['SERVER_SOFTWARE'] ?? 'Sunucu'))[0];

/** PDF'te kodu olmayıp sıfırdan yazılan örnekleri ayırt eder. */
function yeni_mi(array $ornek): bool
{
    return isset($ornek['not']) && strpos($ornek['not'], 'kodu yok') !== false;
}

ust('PDF Örnek Kataloğu');
?>
<section class="hero">
  <div>
    <span class="ust-etiket">Bulut Bilişim Mimarileri · Ödev</span>
    <h1>PHP Kodları</h1>
    <p><code>php_kodlar.pdf</code> dosyasındaki tüm örnekler, PDF'teki sırayla ve güncel PHP'de çalışır hâlde.
       Her örneğin sayfasında kaynak kod ve sunucuda çalışan canlı çıktısı yan yana.</p>
    <div class="yazar">Hazırlayan <strong><?= e(HAZIRLAYAN) ?></strong></div>
  </div>
  <div class="istatistik">
    <div><b><?= count(BOLUMLER) ?></b><span>bölüm</span></div>
    <div><b><?= count($liste) ?></b><span>örnek</span></div>
    <div><b><?= $uyarlanan ?></b><span>PHP 8'e uyarlanan</span></div>
    <div><b><?= e(PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION) ?></b><span>PHP · <?= e($sunucu) ?></span></div>
  </div>
</section>

<div class="arama">
  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
  <input id="ara" type="search" placeholder="Örnek ara… (ör. switch, dizi, form, asal)" autocomplete="off" aria-label="Örnek ara">
  <kbd>/</kbd>
</div>

<div class="bolumler">
<?php foreach (BOLUMLER as $bolumAnahtar => $bolum): $no = bolum_no($bolumAnahtar); ?>
  <section class="bolum renk-<?= $no ?>">
    <div class="bolum-bas">
      <span class="bolum-no"><?= sprintf('%02d', $no) ?></span>
      <h2><?= e(preg_replace('/^\d+\.\s*/', '', $bolum['baslik'])) ?></h2>
      <small><?= count($bolum['ornekler']) ?></small>
    </div>
    <ol>
    <?php $sira = 1; foreach ($bolum['ornekler'] as $ornekAnahtar => $ornek): ?>
      <li data-ara="<?= e(tr_kucuk($ornek['baslik'] . ' ' . ($ornek['aciklama'] ?? '') . ' ' . $ornekAnahtar)) ?>">
        <a href="goster.php?o=<?= e(rawurlencode($bolumAnahtar . '/' . $ornekAnahtar)) ?>">
          <span class="sira"><?= $sira++ ?></span>
          <span class="ad"><?= e($ornek['baslik']) ?></span>
          <?php if (yeni_mi($ornek)): ?><span class="rozet yeni" title="PDF'te kodu yoktu; görev tanımına göre yazıldı">yeni</span>
          <?php elseif (!empty($ornek['not'])): ?><span class="rozet uyarlandi" title="PDF'teki koddan farkı var">uyarlandı</span><?php endif; ?>
          <svg class="ok" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
      </li>
    <?php endforeach; ?>
    </ol>
  </section>
<?php endforeach; ?>
</div>
<p class="sonuc-yok" id="sonuc-yok">Aramanızla eşleşen örnek yok.</p>

<script>
(function () {
  var kutu = document.getElementById('ara');
  var satirlar = document.querySelectorAll('[data-ara]');
  var bolumler = document.querySelectorAll('.bolum');
  var yok = document.getElementById('sonuc-yok');
  function kucult(s) { return s.toLocaleLowerCase('tr'); }
  kutu.addEventListener('input', function () {
    var aranan = kucult(kutu.value.trim());
    var toplam = 0;
    satirlar.forEach(function (li) {
      var uyar = !aranan || li.getAttribute('data-ara').indexOf(aranan) !== -1;
      li.classList.toggle('gizli', !uyar);
      if (uyar) toplam++;
    });
    bolumler.forEach(function (b) { b.classList.toggle('gizli', !b.querySelector('li:not(.gizli)')); });
    yok.style.display = toplam ? 'none' : 'block';
  });
  document.addEventListener('keydown', function (ev) {
    if (ev.key === '/' && document.activeElement !== kutu) { ev.preventDefault(); kutu.focus(); }
    if (ev.key === 'Escape' && document.activeElement === kutu) { kutu.value = ''; kutu.dispatchEvent(new Event('input')); kutu.blur(); }
  });
})();
</script>
<?php alt();
