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
    echo '<p class="hata">Böyle bir örnek yok. <a href="katalog.php">Kataloğa dön</a></p>';
    alt();
    exit;
}

kod_renklerini_ayarla();
$ornek = $liste[$anahtar];
$anahtarlar = array_keys($liste);
$sira = (int) array_search($anahtar, $anahtarlar, true);
$onceki = $anahtarlar[$sira - 1] ?? null;
$sonraki = $anahtarlar[$sira + 1] ?? null;
$klasor = dirname($anahtar);
$renk = bolum_no($klasor);
$dosyalar = [basename($anahtar), ...($ornek['ekler'] ?? [])];
$ciktiAdresi = 'ornekler/' . $anahtar . '.php';

$gezinme = '<a class="dugme kucuk" href="' . ($onceki ? '?o=' . e(rawurlencode($onceki)) : '#') . '"' . ($onceki ? '' : ' aria-disabled="true"') . ' title="Önceki (←)">←</a>'
    . '<span class="sayac">' . ($sira + 1) . ' / ' . count($liste) . '</span>'
    . '<a class="dugme kucuk" href="' . ($sonraki ? '?o=' . e(rawurlencode($sonraki)) : '#') . '"' . ($sonraki ? '' : ' aria-disabled="true"') . ' title="Sonraki (→)">→</a>';

ust($ornek['baslik'], $gezinme);
?>
<div class="renk-<?= $renk ?>">
  <div class="ornek-bas">
    <nav class="yol"><a href="index.php">Ana sayfa</a> <span>/</span> <a href="katalog.php">PDF örnekleri</a> <span>/</span> <span class="etiket-bolum"><?= e($ornek['bolum']) ?></span></nav>
    <h1><?= e($ornek['baslik']) ?></h1>
    <?php if (!empty($ornek['aciklama'])): ?><p class="aciklama"><?= not_bicimle($ornek['aciklama']) ?></p><?php endif; ?>
    <?php if (!empty($ornek['not'])): ?>
    <div class="not" role="note">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8h.01M11 12h1v4h1"/></svg>
      <p><strong>PDF'ten farkı:</strong> <?= not_bicimle($ornek['not']) ?></p>
    </div>
    <?php endif; ?>
  </div>

  <div class="ikili">
    <section class="panel">
      <div class="panel-bas">
        <div class="sekmeler" role="tablist">
        <?php foreach ($dosyalar as $i => $dosya): ?>
          <button class="sekme" role="tab" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" data-sekme="<?= $i ?>"><?= e($dosya) ?>.php</button>
        <?php endforeach; ?>
        </div>
        <button class="dugme kucuk" type="button" id="kopyala" title="Kodu kopyala">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15V6a2 2 0 0 1 2-2h9"/></svg>
          Kopyala
        </button>
      </div>
      <?php foreach ($dosyalar as $i => $dosya):
          $yol = __DIR__ . "/ornekler/$klasor/$dosya.php";
          $kaynak = (string) file_get_contents($yol);
          $satirSayisi = substr_count(rtrim(str_replace("\r\n", "\n", $kaynak), "\n"), "\n") + 1; ?>
      <div class="kaynak" data-panel="<?= $i ?>"<?= $i === 0 ? '' : ' hidden' ?>>
        <div class="satir-no" aria-hidden="true"><?= implode("\n", range(1, $satirSayisi)) ?></div>
        <div class="kaynak-kod"><?= highlight_file($yol, true) ?></div>
        <textarea hidden data-ham="<?= $i ?>"><?= e($kaynak) ?></textarea>
      </div>
      <?php endforeach; ?>
    </section>

    <section class="panel cikti">
      <div class="panel-bas">
        <div class="tarayici-cubuk">
          <span class="noktalar" aria-hidden="true"><i></i><i></i><i></i></span>
          <span class="adres" id="adres"><?= e($ciktiAdresi) ?></span>
        </div>
        <button class="dugme kucuk" type="button" id="yenile" title="Çıktıyı yenile">↻</button>
        <a class="dugme kucuk" href="<?= e($ciktiAdresi) ?>" target="_blank" rel="noopener" title="Yeni sekmede aç">↗</a>
      </div>
      <iframe id="cikti" src="<?= e($ciktiAdresi) ?>" title="Örnek çıktısı"></iframe>
    </section>
  </div>

  <nav class="alt-gezinme">
    <?php if ($onceki): ?><a href="?o=<?= e(rawurlencode($onceki)) ?>"><small>← Önceki</small><span><?= e($liste[$onceki]['baslik']) ?></span></a><?php endif; ?>
    <?php if ($sonraki): ?><a class="sonraki" href="?o=<?= e(rawurlencode($sonraki)) ?>"><small>Sonraki →</small><span><?= e($liste[$sonraki]['baslik']) ?></span></a><?php endif; ?>
  </nav>
</div>
<div class="bildirim" id="bildirim" role="status"></div>

<script>
(function () {
  var cerceve = document.getElementById('cikti');
  var adres = document.getElementById('adres');
  var etkin = 0;

  // Çıktı çerçevesini içeriğe göre büyüt; form gönderilince adres çubuğunu güncelle
  cerceve.addEventListener('load', function () {
    try {
      var belge = cerceve.contentDocument;
      cerceve.style.height = Math.max(220, belge.documentElement.scrollHeight + 24) + 'px';
      var yer = cerceve.contentWindow.location;
      var yol = (yer.pathname + yer.search).replace(/^.*?(ornekler\/)/, '$1');
      try { yol = decodeURIComponent(yol.replace(/\+/g, ' ')); } catch (e) {}
      adres.textContent = yol;
    } catch (e) {}
  });
  document.getElementById('yenile').addEventListener('click', function () {
    cerceve.src = cerceve.getAttribute('src');
  });

  // Dosya sekmeleri
  document.querySelectorAll('[data-sekme]').forEach(function (s) {
    s.addEventListener('click', function () {
      etkin = +s.getAttribute('data-sekme');
      document.querySelectorAll('[data-sekme]').forEach(function (x) { x.setAttribute('aria-selected', x === s ? 'true' : 'false'); });
      document.querySelectorAll('[data-panel]').forEach(function (p) { p.hidden = +p.getAttribute('data-panel') !== etkin; });
    });
  });

  // Kopyala: güvenli olmayan (http) adreslerde clipboard API yoksa eski yönteme düş
  var bildirim = document.getElementById('bildirim');
  function bildir(metin) {
    bildirim.textContent = metin;
    bildirim.classList.add('gorunur');
    clearTimeout(bildir.t);
    bildir.t = setTimeout(function () { bildirim.classList.remove('gorunur'); }, 1600);
  }
  document.getElementById('kopyala').addEventListener('click', function () {
    var metin = document.querySelector('[data-ham="' + etkin + '"]').value;
    function eskiYol() {
      var t = document.createElement('textarea');
      t.value = metin; t.style.position = 'fixed'; t.style.opacity = '0';
      document.body.appendChild(t); t.select();
      var oldu = false;
      try { oldu = document.execCommand('copy'); } catch (e) {}
      document.body.removeChild(t);
      bildir(oldu ? 'Kod kopyalandı' : 'Kopyalanamadı');
    }
    if (navigator.clipboard && window.isSecureContext) {
      navigator.clipboard.writeText(metin).then(function () { bildir('Kod kopyalandı'); }, eskiYol);
    } else { eskiYol(); }
  });

  // Klavye: ← → ile örnekler arasında gezin
  document.addEventListener('keydown', function (ev) {
    if (ev.altKey || ev.ctrlKey || ev.metaKey || /input|textarea|select/i.test(document.activeElement.tagName)) return;
    var hedef = ev.key === 'ArrowLeft' ? <?= json_encode($onceki ? '?o=' . rawurlencode($onceki) : null) ?>
              : ev.key === 'ArrowRight' ? <?= json_encode($sonraki ? '?o=' . rawurlencode($sonraki) : null) ?> : null;
    if (hedef) location.href = hedef;
  });
})();
</script>
<?php alt();
