<?php
declare(strict_types=1);
require __DIR__ . '/../ortak/ust.php';

const MAKS_US = 64;

$islemler = [
    'topla' => 'A + B', 'cikar' => 'A − B', 'carp' => 'A × B', 'bol' => 'A ÷ B', 'mod' => 'A mod B',
    'us_ab' => 'A üssü B', 'us_ba' => 'B üssü A', 'fark' => '|A² − B²|', 'hipotenus' => '√(A² + B²)',
];

$a = form_sayi($_POST, 'a');
$b = form_sayi($_POST, 'b');
$islem = form_metin($_POST, 'islem', 'topla');
if (!isset($islemler[$islem])) {
    $islem = 'topla';
}
$hata = '';
$sonuc = null;

/** for döngüsüyle kuvvet alma (PDF: Kuvvet Alma örneği) */
function kuvvet(float $taban, float $us): float
{
    $sonuc = 1.0;
    for ($i = 1; $i <= (int) $us; $i++) {
        $sonuc = $sonuc * $taban;
    }
    return $sonuc;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($a === null || $b === null) {
        $hata = 'Lütfen iki sayıyı da girin.';
    } else {
        switch ($islem) {
            case 'topla':
                $sonuc = $a + $b;
                break;
            case 'cikar':
                $sonuc = $a - $b;
                break;
            case 'carp':
                $sonuc = $a * $b;
                break;
            case 'bol':
            case 'mod':
                if ($b == 0) {
                    $hata = 'Sıfıra bölme yapılamaz.';
                } else {
                    $sonuc = $islem === 'bol' ? $a / $b : fmod($a, $b);
                }
                break;
            case 'us_ab':
            case 'us_ba':
                $taban = $islem === 'us_ab' ? $a : $b;
                $us = $islem === 'us_ab' ? $b : $a;
                if ($us < 0 || $us > MAKS_US || floor($us) != $us) {
                    $hata = 'Üs 0 ile ' . MAKS_US . ' arasında tam sayı olmalı.';
                } else {
                    $sonuc = kuvvet($taban, $us);
                }
                break;
            case 'fark':
                $sonuc = abs($a * $a - $b * $b);
                break;
            case 'hipotenus':
                $sonuc = sqrt($a * $a + $b * $b);
                break;
        }
    }
}

uygulama_ust(__DIR__);
?>
<form class="kart" method="post">
  <div class="form-izgara">
    <div class="alan"><label for="a">A sayısı</label><input type="text" inputmode="decimal" id="a" name="a" value="<?= h($_POST['a'] ?? '') ?>" required></div>
    <div class="alan"><label for="b">B sayısı</label><input type="text" inputmode="decimal" id="b" name="b" value="<?= h($_POST['b'] ?? '') ?>" required></div>
  </div>
  <div class="alan" style="margin-top:16px"><span class="etiket">İşlem</span>
    <div class="secenekler">
    <?php foreach ($islemler as $kod => $etiket): ?>
      <label><input type="radio" name="islem" value="<?= $kod ?>" <?= $islem === $kod ? 'checked' : '' ?>> <?= h($etiket) ?></label>
    <?php endforeach; ?>
    </div>
  </div>
  <div class="eylemler"><button class="dugme ana" type="submit">Hesapla</button></div>
</form>

<div class="kart sonuc">
  <h2>Sonuç</h2>
  <?php if ($hata): ?>
    <p class="mesaj hata"><?= h($hata) ?></p>
  <?php elseif ($sonuc !== null): ?>
    <p class="aciklama"><?= h(str_replace(['A', 'B'], [tl($a, 2), tl($b, 2)], $islemler[$islem])) ?> =</p>
    <div class="buyuk-deger"><?= is_finite($sonuc) ? h(rtrim(rtrim(number_format($sonuc, 6, ',', '.'), '0'), ',')) : 'Çok büyük' ?></div>
  <?php else: ?>
    <p class="aciklama">İki sayı girip bir işlem seçin.</p>
  <?php endif; ?>
</div>
<?php uygulama_alt(__DIR__);
