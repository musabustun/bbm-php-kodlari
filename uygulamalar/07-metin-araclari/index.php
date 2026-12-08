<?php
declare(strict_types=1);
require __DIR__ . '/../ortak/ust.php';

const MAKS_UZUNLUK = 5000;
const KALIN = ['a', 'ı', 'o', 'u'];
const INCE = ['e', 'i', 'ö', 'ü'];

/** Türkçe büyük/küçük harf: i→İ, ı→I sorununu çözer */
function tr_buyuk(string $s): string { return mb_strtoupper(str_replace(['i', 'ı'], ['İ', 'I'], $s), 'UTF-8'); }
function tr_kucuk(string $s): string { return mb_strtolower(str_replace(['İ', 'I'], ['i', 'ı'], $s), 'UTF-8'); }
function tr_bas_harfler(string $s): string
{
    $kelimeler = preg_split('/(\s+)/u', tr_kucuk($s), -1, PREG_SPLIT_DELIM_CAPTURE) ?: [];
    foreach ($kelimeler as $i => $k) {
        $kelimeler[$i] = tr_buyuk(mb_substr($k, 0, 1)) . mb_substr($k, 1);
    }
    return implode('', $kelimeler);
}

/** PDF Program 14: kelimede hem kalın hem ince ünlü varsa uyuma uymaz */
function unlu_uyumu(string $kelime): ?bool
{
    $kalin = 0;
    $ince = 0;
    $harfler = mb_str_split(tr_kucuk($kelime));
    foreach ($harfler as $harf) {
        if (in_array($harf, KALIN, true)) {
            $kalin++;
        } elseif (in_array($harf, INCE, true)) {
            $ince++;
        }
    }
    if ($kalin + $ince < 2) {
        return null;  // tek heceli: değerlendirilmez
    }
    return !($kalin > 0 && $ince > 0);
}

$metin = mb_substr(form_metin($_POST, 'metin', 'Bulut bilişim dersi için PHP öğreniyorum'), 0, MAKS_UZUNLUK);
$aranan = form_metin($_POST, 'aranan');
$kelimeler = preg_split('/[^\p{L}\p{N}]+/u', $metin, -1, PREG_SPLIT_NO_EMPTY) ?: [];
$unluSayisi = 0;
foreach (mb_str_split(tr_kucuk($metin)) as $harf) {
    if (in_array($harf, KALIN, true) || in_array($harf, INCE, true)) {
        $unluSayisi++;
    }
}

uygulama_ust(__DIR__);
?>
<form class="kart" method="post">
  <div class="alan"><label for="metin">Metin</label><textarea id="metin" name="metin" maxlength="<?= MAKS_UZUNLUK ?>"><?= h($metin) ?></textarea></div>
  <div class="form-izgara" style="margin-top:14px">
    <div class="alan"><label for="aranan">Metinde ara (isteğe bağlı)</label><input type="text" id="aranan" name="aranan" value="<?= h($aranan) ?>" maxlength="50"></div>
  </div>
  <div class="eylemler"><button class="dugme ana" type="submit">İncele</button></div>
</form>

<div class="kart sonuc">
  <h2>Sayımlar</h2>
  <div class="ozet">
    <div><b><?= mb_strlen($metin) ?></b><span>karakter (mb_strlen)</span></div>
    <div><b><?= strlen($metin) ?></b><span>bayt (strlen)</span></div>
    <div><b><?= count($kelimeler) ?></b><span>kelime</span></div>
    <div><b><?= $unluSayisi ?></b><span>ünlü harf</span></div>
    <?php if ($aranan !== ''): $konum = mb_stripos($metin, $aranan); ?>
    <div><b><?= mb_substr_count(tr_kucuk($metin), tr_kucuk($aranan)) ?></b><span>kez "<?= h($aranan) ?>" (ilk konum: <?= $konum === false ? 'yok' : $konum ?>)</span></div>
    <?php endif; ?>
  </div>
</div>

<div class="iki-sutun">
  <div class="kart">
    <h2>Dönüşümler</h2>
    <div class="tablo-kap"><table class="tablo">
      <tr><td>BÜYÜK HARF</td><td><?= h(tr_buyuk($metin)) ?></td></tr>
      <tr><td>küçük harf</td><td><?= h(tr_kucuk($metin)) ?></td></tr>
      <tr><td>Baş Harfler</td><td><?= h(tr_bas_harfler($metin)) ?></td></tr>
      <tr><td>Ters çevir</td><td><?= h(implode('', array_reverse(mb_str_split($metin)))) ?></td></tr>
    </table></div>
  </div>
  <div class="kart">
    <h2>Büyük ünlü uyumu</h2>
    <p>
    <?php foreach (array_slice(array_unique($kelimeler), 0, 60) as $kelime): $uyum = unlu_uyumu($kelime); ?>
      <span class="cip <?= $uyum === true ? '' : 'gri' ?>" title="<?= $uyum === null ? 'tek heceli' : ($uyum ? 'uyar' : 'uymaz') ?>"><?= h($kelime) ?> <?= $uyum === null ? '·' : ($uyum ? '✓' : '✗') ?></span>
    <?php endforeach; ?>
    </p>
    <p class="aciklama" style="font-size:13px">✓ uyar · ✗ uymaz · tek heceli kelimeler değerlendirilmez.</p>
  </div>
</div>
<?php uygulama_alt(__DIR__);
