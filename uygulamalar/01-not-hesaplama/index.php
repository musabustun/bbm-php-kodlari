<?php
declare(strict_types=1);
require __DIR__ . '/../ortak/ust.php';

const VIZE_ORANI = 0.4;
const FINAL_ORANI = 0.6;
const FINAL_BARAJI = 50;

// PDF'teki "Not Dağılımı" örneğinin aralıkları
$harfAraliklari = [
    ['ust' => 20,  'harf' => 'EE', 'aciklama' => 'Başarısız'],
    ['ust' => 40,  'harf' => 'DD', 'aciklama' => 'Koşullu'],
    ['ust' => 60,  'harf' => 'CC', 'aciklama' => 'Orta'],
    ['ust' => 80,  'harf' => 'BB', 'aciklama' => 'İyi'],
    ['ust' => 100, 'harf' => 'AA', 'aciklama' => 'Pekiyi'],
];

$ad = form_metin($_POST, 'ad');
$vize = form_sayi($_POST, 'vize');
$final = form_sayi($_POST, 'final');
$hata = '';
$sonuc = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($vize === null || $final === null) {
        $hata = 'Lütfen vize ve final notlarını sayı olarak girin.';
    } elseif ($vize < 0 || $vize > 100 || $final < 0 || $final > 100) {
        $hata = 'Sınav notu 0 ile 100 arasında olmalı.';
    } else {
        $ortalama = round($vize * VIZE_ORANI + $final * FINAL_ORANI, 2);

        // if / elseif ile harf notu
        if ($ortalama <= 20) {
            $harf = 'EE';
        } elseif ($ortalama <= 40) {
            $harf = 'DD';
        } elseif ($ortalama <= 60) {
            $harf = 'CC';
        } elseif ($ortalama <= 80) {
            $harf = 'BB';
        } else {
            $harf = 'AA';
        }

        if ($final < FINAL_BARAJI) {
            $durum = 'Kaldı — final notu ' . FINAL_BARAJI . ' barajının altında';
            $gecti = false;
        } elseif ($harf === 'EE' || $harf === 'DD') {
            $durum = 'Kaldı — ortalama yetersiz';
            $gecti = false;
        } else {
            $durum = 'Geçti';
            $gecti = true;
        }
        $sonuc = compact('ortalama', 'harf', 'durum', 'gecti');
    }
}

uygulama_ust(__DIR__);
?>
<div class="iki-sutun">
  <form class="kart" method="post">
    <h2>Öğrenci notları</h2>
    <div class="form-izgara">
      <div class="alan" style="grid-column: 1 / -1"><label for="ad">Öğrenci adı (isteğe bağlı)</label>
        <input type="text" id="ad" name="ad" value="<?= h($ad) ?>" maxlength="60"></div>
      <div class="alan"><label for="vize">Vize (%<?= VIZE_ORANI * 100 ?>)</label>
        <input type="number" id="vize" name="vize" min="0" max="100" step="0.5" value="<?= h($_POST['vize'] ?? '') ?>" required></div>
      <div class="alan"><label for="final">Final (%<?= FINAL_ORANI * 100 ?>)</label>
        <input type="number" id="final" name="final" min="0" max="100" step="0.5" value="<?= h($_POST['final'] ?? '') ?>" required></div>
    </div>
    <div class="eylemler"><button class="dugme ana" type="submit">Hesapla</button></div>
  </form>

  <div class="kart sonuc">
    <h2>Sonuç</h2>
    <?php if ($hata): ?>
      <p class="mesaj hata"><?= h($hata) ?></p>
    <?php elseif ($sonuc): ?>
      <?php if ($ad !== ''): ?><p><strong><?= h($ad) ?></strong></p><?php endif; ?>
      <div class="ozet">
        <div><b><?= tl($sonuc['ortalama']) ?></b><span>Ortalama</span></div>
        <div><b class="buyuk-deger" style="font-size:22px"><?= h($sonuc['harf']) ?></b><span>Harf notu</span></div>
      </div>
      <p class="mesaj <?= $sonuc['gecti'] ? 'basari' : 'hata' ?>" style="margin-top:14px"><?= h($sonuc['durum']) ?></p>
    <?php else: ?>
      <p class="aciklama">Notları girip <strong>Hesapla</strong>'ya basın. Ortalama = vize × 0,4 + final × 0,6.</p>
    <?php endif; ?>
  </div>
</div>

<div class="kart">
  <h2>Harf notu tablosu</h2>
  <div class="tablo-kap"><table class="tablo">
    <tr><th>Ortalama aralığı</th><th>Harf</th><th>Açıklama</th></tr>
    <?php $alt = 0; foreach ($harfAraliklari as $aralik): ?>
      <tr class="<?= ($sonuc && $sonuc['harf'] === $aralik['harf']) ? 'vurgulu' : '' ?>">
        <td><?= $alt ?> – <?= $aralik['ust'] ?></td><td><?= $aralik['harf'] ?></td><td><?= h($aralik['aciklama']) ?></td>
      </tr>
    <?php $alt = $aralik['ust'] + 1; endforeach; ?>
  </table></div>
</div>
<?php uygulama_alt(__DIR__);
