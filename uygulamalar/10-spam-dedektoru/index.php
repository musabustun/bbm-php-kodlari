<?php
declare(strict_types=1);
require __DIR__ . '/../ortak/ust.php';

const SPAM_ESIGI = 6;
const SUPHELI_ESIGI = 3;

// Şüpheli ifade => puan (PDF'teki "kazandınız", "şanslı", "1000" örneği genişletildi)
$ifadeler = [
    'kazandınız' => 3, 'şanslı' => 2, 'tebrikler' => 2, 'ücretsiz' => 2, 'bedava' => 2, 'hemen tıkla' => 3,
    'acil' => 1, 'son fırsat' => 2, 'ödül' => 2, 'para kazan' => 3, 'kredi kartı' => 3, 'şifrenizi' => 3,
    'hesabınız askıya' => 3, '1000' => 1, 'tl kazan' => 3, '%100' => 2, 'garanti' => 1, '!!!' => 2,
];
$ornekler = [
    'spam' => ['Tebrikler! Bugünün şanslı insanı sizsiniz', 'Hemen tıkla ve 1000 TL kazan!!! Ücretsiz ödülünüz sizi bekliyor, son fırsat.'],
    'guvenli' => ['Bulut Bilişim ödevi hakkında', 'Merhaba, ödev teslim tarihi cuma günü saat 17:00. PHP dosyalarınızı yükleyin.'],
];

$ornek = form_metin($_GET, 'ornek');
$konu = form_metin($_POST, 'konu', isset($ornekler[$ornek]) ? $ornekler[$ornek][0] : '');
$govde = form_metin($_POST, 'govde', isset($ornekler[$ornek]) ? $ornekler[$ornek][1] : '');
$konu = mb_substr($konu, 0, 200);
$govde = mb_substr($govde, 0, 3000);

$bulunanlar = [];
$puan = 0;
if ($konu !== '' || $govde !== '') {
    $tumMetin = $konu . ' ' . $govde;
    foreach ($ifadeler as $ifade => $deger) {
        $ifade = (string) $ifade;  // '1000' gibi sayısal anahtarlar PHP'de int olur
        if (mb_stripos($tumMetin, $ifade) !== false) {
            $carpan = mb_stripos($konu, $ifade) !== false ? 2 : 1;  // konuda geçiyorsa iki kat
            $bulunanlar[$ifade] = $deger * $carpan;
            $puan += $deger * $carpan;
        }
    }
    if ($puan >= SPAM_ESIGI) {
        $karar = ['hata', 'Bu mail muhtemelen bir SPAM!'];
    } elseif ($puan >= SUPHELI_ESIGI) {
        $karar = ['uyari', 'Şüpheli: dikkatli olun.'];
    } else {
        $karar = ['basari', 'Güvenli bir mail olabilir.'];
    }
}

uygulama_ust(__DIR__);
?>
<form class="kart" method="post" action="index.php">
  <div class="alan"><label for="konu">Konu</label><input type="text" id="konu" name="konu" value="<?= h($konu) ?>" maxlength="200"></div>
  <div class="alan" style="margin-top:14px"><label for="govde">İleti</label><textarea id="govde" name="govde" maxlength="3000"><?= h($govde) ?></textarea></div>
  <div class="eylemler">
    <button class="dugme ana" type="submit">Kontrol et</button>
    <a class="dugme" href="?ornek=spam">Spam örneği</a>
    <a class="dugme" href="?ornek=guvenli">Güvenli örnek</a>
  </div>
</form>

<?php if (isset($karar)): ?>
<div class="kart sonuc">
  <h2>Sonuç</h2>
  <p class="mesaj <?= $karar[0] ?>"><strong><?= h($karar[1]) ?></strong> (puan: <?= $puan ?>; spam eşiği <?= SPAM_ESIGI ?>)</p>
  <?php if ($bulunanlar): ?>
  <div class="tablo-kap"><table class="tablo">
    <tr><th>Bulunan ifade</th><th class="sag">Puan</th></tr>
    <?php arsort($bulunanlar); foreach ($bulunanlar as $ifade => $deger): ?>
    <tr><td>"<?= h($ifade) ?>"</td><td class="sag">+<?= $deger ?></td></tr>
    <?php endforeach; ?>
  </table></div>
  <p class="aciklama" style="font-size:13px;margin-top:10px">Konuda geçen ifadeler iki kat puan alır.</p>
  <?php else: ?>
  <p class="aciklama">Şüpheli ifade bulunamadı.</p>
  <?php endif; ?>
</div>
<?php endif; ?>
<?php uygulama_alt(__DIR__);
