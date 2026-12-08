<?php
declare(strict_types=1);
require __DIR__ . '/../ortak/ust.php';

$boyut = (int) form_metin($_GET, 'boyut', '10');
$boyut = max(2, min(15, $boyut));
$kat = (int) form_metin($_GET, 'kat', '3');
$kat = max(2, min(12, $kat));
$metin = form_metin($_GET, 'metin', 'Gazi BÖTE');
$metin = mb_substr($metin === '' ? 'Gazi BÖTE' : $metin, 0, 30);

uygulama_ust(__DIR__);
?>
<form class="kart" method="get">
  <div class="form-izgara">
    <div class="alan"><label for="boyut">Tablo boyutu (2–15)</label><input type="number" id="boyut" name="boyut" min="2" max="15" value="<?= $boyut ?>"></div>
    <div class="alan"><label for="kat">Vurgulanacak katlar (2–12)</label><input type="number" id="kat" name="kat" min="2" max="12" value="<?= $kat ?>"></div>
    <div class="alan"><label for="metin">Piramit yazısı</label><input type="text" id="metin" name="metin" maxlength="30" value="<?= h($metin) ?>"></div>
  </div>
  <div class="eylemler"><button class="dugme ana" type="submit">Oluştur</button></div>
</form>

<div class="kart">
  <h2><?= $boyut ?> × <?= $boyut ?> çarpım tablosu <span class="cip"><?= $kat ?>'ün katları vurgulu</span></h2>
  <div class="tablo-kap"><table class="tablo" style="text-align:center">
    <tr><th>×</th><?php for ($s = 1; $s <= $boyut; $s++): ?><th class="sag"><?= $s ?></th><?php endfor; ?></tr>
    <?php for ($r = 1; $r <= $boyut; $r++): ?>
      <tr><th><?= $r ?></th>
      <?php for ($s = 1; $s <= $boyut; $s++): $carpim = $r * $s; ?>
        <td class="sag" style="<?= $carpim % $kat == 0 ? 'background:var(--vurgu-zemin);color:var(--vurgu);font-weight:700' : '' ?>"><?= $carpim ?></td>
      <?php endfor; ?>
      </tr>
    <?php endfor; ?>
  </table></div>
</div>

<div class="iki-sutun">
  <div class="kart">
    <h2>Yazı piramidi (for ile büyüt, for ile küçült)</h2>
    <?php for ($k = 1; $k <= 6; $k++): ?><div style="font-size:<?= 10 + $k * 4 ?>px;line-height:1.25"><?= h($metin) ?></div><?php endfor; ?>
    <?php for ($k = 5; $k >= 1; $k--): ?><div style="font-size:<?= 10 + $k * 4 ?>px;line-height:1.25"><?= h($metin) ?></div><?php endfor; ?>
  </div>
  <div class="kart">
    <h2>30–80 arasında <?= $kat ?>'e bölünenler (while ile)</h2>
    <div class="tablo-kap"><table class="tablo">
      <?php $a = 30; $sira = 0; while ($a <= 80): ?>
        <?php if ($a % $kat == 0): $sira++; ?>
          <tr style="<?= $sira % 2 == 0 ? 'background:var(--vurgu-zemin)' : '' ?>"><td><?= $sira ?>.</td><td class="sag"><?= $a ?></td></tr>
        <?php endif; ?>
      <?php $a++; endwhile; ?>
    </table></div>
  </div>
</div>
<?php uygulama_alt(__DIR__);
