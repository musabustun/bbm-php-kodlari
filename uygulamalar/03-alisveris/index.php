<?php
declare(strict_types=1);
require __DIR__ . '/../ortak/ust.php';
date_default_timezone_set('Europe/Istanbul');

const HAFTASONU_INDIRIMI = 10;  // %
const TUTAR_INDIRIMI = 20;      // %
const INDIRIM_SINIRI = 150;     // TL

// PDF'teki KDV örneğinin ürün türleri ve oranları
$turler = ['bilgisayar' => 'Bilgisayar', 'sarf' => 'Sarf malzemesi', 'kirtasiye' => 'Kırtasiye'];

/** Ürün türüne göre KDV oranı (switch ile) */
function kdv_orani(string $tur): int
{
    switch ($tur) {
        case 'bilgisayar':
            return 25;
        case 'sarf':
            return 15;
        case 'kirtasiye':
            return 8;
        default:
            return 0;
    }
}

$tur = form_metin($_POST, 'tur', 'bilgisayar');
if (!isset($turler[$tur])) {
    $tur = 'bilgisayar';
}
$fiyat = form_sayi($_POST, 'fiyat');
$adet = form_sayi($_POST, 'adet');
$haftasonuSorgu = form_metin($_POST, 'gun', 'bugun');
$hata = '';
$fis = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($fiyat === null || $fiyat <= 0) {
        $hata = 'Geçerli bir birim fiyat girin.';
    } elseif ($adet === null || $adet < 1 || $adet > 1000 || floor($adet) != $adet) {
        $hata = 'Adet 1 ile 1000 arasında tam sayı olmalı.';
    } else {
        $oran = kdv_orani($tur);
        $araToplam = $fiyat * $adet;
        $kdv = $araToplam * $oran / 100;
        $tutar = $araToplam + $kdv;
        $satirlar = [];

        // date("N"): 6 = Cumartesi, 7 = Pazar
        $haftasonu = $haftasonuSorgu === 'haftasonu' || ($haftasonuSorgu === 'bugun' && (int) date('N') >= 6);
        if ($haftasonu) {
            $indirim = $tutar * HAFTASONU_INDIRIMI / 100;
            $tutar -= $indirim;
            $satirlar[] = ['Hafta sonu indirimi (%' . HAFTASONU_INDIRIMI . ')', -$indirim];
        }
        if ($tutar >= INDIRIM_SINIRI) {
            $indirim = $tutar * TUTAR_INDIRIMI / 100;
            $tutar -= $indirim;
            $satirlar[] = [INDIRIM_SINIRI . ' TL üstü indirimi (%' . TUTAR_INDIRIMI . ')', -$indirim];
        }
        $fis = compact('oran', 'araToplam', 'kdv', 'tutar', 'satirlar');
    }
}

$gunAdlari = [1 => 'Pazartesi', 'Salı', 'Çarşamba', 'Perşembe', 'Cuma', 'Cumartesi', 'Pazar'];
uygulama_ust(__DIR__);
?>
<div class="iki-sutun">
  <form class="kart" method="post">
    <h2>Ürün bilgileri</h2>
    <div class="form-izgara">
      <div class="alan"><label for="tur">Ürün türü</label>
        <select id="tur" name="tur">
        <?php foreach ($turler as $kod => $ad): ?>
          <option value="<?= $kod ?>" <?= $tur === $kod ? 'selected' : '' ?>><?= h($ad) ?> (KDV %<?= kdv_orani($kod) ?>)</option>
        <?php endforeach; ?>
        </select></div>
      <div class="alan"><label for="fiyat">Birim fiyat (TL)</label><input type="text" inputmode="decimal" id="fiyat" name="fiyat" value="<?= h($_POST['fiyat'] ?? '') ?>" required></div>
      <div class="alan"><label for="adet">Adet</label><input type="number" id="adet" name="adet" min="1" max="1000" value="<?= h($_POST['adet'] ?? '1') ?>" required></div>
    </div>
    <div class="alan" style="margin-top:14px"><span class="etiket">Alışveriş günü</span>
      <div class="secenekler">
        <label><input type="radio" name="gun" value="bugun" <?= $haftasonuSorgu === 'bugun' ? 'checked' : '' ?>> Bugün (<?= $gunAdlari[(int) date('N')] ?>)</label>
        <label><input type="radio" name="gun" value="haftaici" <?= $haftasonuSorgu === 'haftaici' ? 'checked' : '' ?>> Hafta içi</label>
        <label><input type="radio" name="gun" value="haftasonu" <?= $haftasonuSorgu === 'haftasonu' ? 'checked' : '' ?>> Hafta sonu</label>
      </div></div>
    <div class="eylemler"><button class="dugme ana" type="submit">Fişi hesapla</button></div>
  </form>

  <div class="kart sonuc">
    <h2>Fiş</h2>
    <?php if ($hata): ?>
      <p class="mesaj hata"><?= h($hata) ?></p>
    <?php elseif ($fis): ?>
      <div class="tablo-kap"><table class="tablo">
        <tr><td><?= h($turler[$tur]) ?> × <?= (int) $adet ?></td><td class="sag"><?= tl($fis['araToplam']) ?> TL</td></tr>
        <tr><td>KDV (%<?= $fis['oran'] ?>)</td><td class="sag">+<?= tl($fis['kdv']) ?> TL</td></tr>
        <?php foreach ($fis['satirlar'] as [$ad, $tutar]): ?>
        <tr><td><?= h($ad) ?></td><td class="sag"><?= tl($tutar) ?> TL</td></tr>
        <?php endforeach; ?>
        <tr class="vurgulu"><td>Ödenecek tutar</td><td class="sag"><?= tl($fis['tutar']) ?> TL</td></tr>
      </table></div>
      <?php if (!$fis['satirlar']): ?><p class="mesaj uyari" style="margin-top:14px">Bu alışverişte indirim uygulanmadı.</p><?php endif; ?>
    <?php else: ?>
      <p class="aciklama">Ürün türünü ve fiyatı girin. Hafta sonu %<?= HAFTASONU_INDIRIMI ?>, <?= INDIRIM_SINIRI ?> TL ve üstü alışverişte %<?= TUTAR_INDIRIMI ?> indirim uygulanır.</p>
    <?php endif; ?>
  </div>
</div>
<?php uygulama_alt(__DIR__);
