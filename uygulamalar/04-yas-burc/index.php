<?php
declare(strict_types=1);
require __DIR__ . '/../ortak/ust.php';
date_default_timezone_set('Europe/Istanbul');

$aylar = [1 => 'Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'];
$gunler = [1 => 'Pazartesi', 'Salı', 'Çarşamba', 'Perşembe', 'Cuma', 'Cumartesi', 'Pazar'];
$buYil = (int) date('Y');

/** Ay ve güne göre burç (switch ile) */
function burc(int $ay, int $gun): string
{
    switch ($ay) {
        case 1:  return $gun < 20 ? 'Oğlak' : 'Kova';
        case 2:  return $gun < 19 ? 'Kova' : 'Balık';
        case 3:  return $gun < 21 ? 'Balık' : 'Koç';
        case 4:  return $gun < 20 ? 'Koç' : 'Boğa';
        case 5:  return $gun < 21 ? 'Boğa' : 'İkizler';
        case 6:  return $gun < 21 ? 'İkizler' : 'Yengeç';
        case 7:  return $gun < 23 ? 'Yengeç' : 'Aslan';
        case 8:  return $gun < 23 ? 'Aslan' : 'Başak';
        case 9:  return $gun < 23 ? 'Başak' : 'Terazi';
        case 10: return $gun < 23 ? 'Terazi' : 'Akrep';
        case 11: return $gun < 22 ? 'Akrep' : 'Yay';
        default: return $gun < 22 ? 'Yay' : 'Oğlak';
    }
}

$gun = (int) form_metin($_POST, 'gun', '0');
$ay = (int) form_metin($_POST, 'ay', '0');
$yil = (int) form_metin($_POST, 'yil', '0');
$hata = '';
$sonuc = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!checkdate($ay, $gun, $yil)) {
        $hata = 'Böyle bir tarih yok. Gün, ay ve yılı kontrol edin.';
    } elseif ($yil < 1900 || mktime(0, 0, 0, $ay, $gun, $yil) > time()) {
        $hata = 'Doğum tarihi 1900 ile bugün arasında olmalı.';
    } else {
        $dogum = mktime(0, 0, 0, $ay, $gun, $yil);
        $bugun = mktime(0, 0, 0, (int) date('n'), (int) date('j'), $buYil);

        $yas = $buYil - $yil;
        if ((int) date('n') < $ay || ((int) date('n') === $ay && (int) date('j') < $gun)) {
            $yas--;   // bu yılki doğum günü henüz gelmedi
        }
        $yasananGun = (int) round(($bugun - $dogum) / 86400);

        $sonrakiYil = $buYil;
        if (mktime(0, 0, 0, $ay, $gun, $buYil) < $bugun) {
            $sonrakiYil++;
        }
        $kalanGun = (int) round((mktime(0, 0, 0, $ay, $gun, $sonrakiYil) - $bugun) / 86400);

        if ($yas < 13) {
            $donem = 'Çocukluk';
        } elseif ($yas < 18) {
            $donem = 'Ergenlik';
        } elseif ($yas < 30) {
            $donem = 'Gençlik';
        } elseif ($yas < 65) {
            $donem = 'Yetişkinlik';
        } else {
            $donem = 'Olgunluk';
        }
        $sonuc = [
            'yas' => $yas, 'gun' => $yasananGun, 'kalan' => $kalanGun, 'donem' => $donem,
            'burc' => burc($ay, $gun), 'haftaninGunu' => $gunler[(int) date('N', $dogum)],
        ];
    }
}

uygulama_ust(__DIR__);
?>
<div class="iki-sutun">
  <form class="kart" method="post">
    <h2>Doğum tarihi</h2>
    <div class="form-izgara">
      <div class="alan"><label for="gun">Gün</label><select id="gun" name="gun">
        <?php for ($i = 1; $i <= 31; $i++): ?><option value="<?= $i ?>" <?= $gun === $i ? 'selected' : '' ?>><?= $i ?></option><?php endfor; ?>
      </select></div>
      <div class="alan"><label for="ay">Ay</label><select id="ay" name="ay">
        <?php foreach ($aylar as $no => $adi): ?><option value="<?= $no ?>" <?= $ay === $no ? 'selected' : '' ?>><?= $adi ?></option><?php endforeach; ?>
      </select></div>
      <div class="alan"><label for="yil">Yıl</label><select id="yil" name="yil">
        <?php for ($i = $buYil; $i >= 1900; $i--): ?><option value="<?= $i ?>" <?= ($yil ?: 2004) === $i ? 'selected' : '' ?>><?= $i ?></option><?php endfor; ?>
      </select></div>
    </div>
    <div class="eylemler"><button class="dugme ana" type="submit">Hesapla</button></div>
  </form>

  <div class="kart sonuc">
    <h2>Sonuç</h2>
    <?php if ($hata): ?>
      <p class="mesaj hata"><?= h($hata) ?></p>
    <?php elseif ($sonuc): ?>
      <div class="buyuk-deger"><?= $sonuc['yas'] ?> yaş</div>
      <p class="aciklama" style="margin:6px 0 14px"><?= h($sonuc['donem']) ?> dönemi · <?= h($sonuc['haftaninGunu']) ?> günü doğmuşsunuz</p>
      <div class="ozet">
        <div><b><?= tl($sonuc['gun'], 0) ?></b><span>gün yaşadınız</span></div>
        <div><b><?= h($sonuc['burc']) ?></b><span>burcunuz</span></div>
        <div><b><?= $sonuc['kalan'] === 0 ? '🎂' : $sonuc['kalan'] ?></b><span><?= $sonuc['kalan'] === 0 ? 'İyi ki doğdunuz!' : 'gün sonra doğum gününüz' ?></span></div>
      </div>
    <?php else: ?>
      <p class="aciklama">Doğum tarihinizi seçip <strong>Hesapla</strong>'ya basın.</p>
    <?php endif; ?>
  </div>
</div>
<?php uygulama_alt(__DIR__);
