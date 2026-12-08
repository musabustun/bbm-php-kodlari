<?php
declare(strict_types=1);
require __DIR__ . '/../ortak/ust.php';

$sehirler = ['Adana', 'Afyon', 'Çorum', 'Erzincan', 'Kocaeli', 'Niğde', 'Trabzon'];

/** PDF'teki şehir örneği: switch ile meşhur ürün */
function meshur_urun(int $k): string
{
    switch ($k) {
        case 0: return 'Pamuk';
        case 1: return 'Haşhaş';
        case 2: return 'Leblebi';
        case 3: return 'Tulum Peyniri';
        case 4: return 'Pişmaniye';
        case 5: return 'Elma';
        case 6: return 'Akçaabat Köftesi';
        default: return '';
    }
}

// Ülke => [kanyon adı => resim]
$kanyonlar = [
    'Türkiye'    => ['Valla Kanyonu' => 'valla.jpg', 'Köprülü Kanyon' => 'koprulu.jpg', 'Karacehennem Boğazı' => 'karacehennem.jpg'],
    'ABD'        => ['Gunnison Siyah Kanyon' => 'gunnison.jpg', 'Columbia River Gorge' => 'columbia.jpg', 'Hells Canyon' => 'hells.jpg'],
    'İngiltere'  => ['Avon Gorge' => 'avon.jpg', 'Cheddar Gorge' => 'cheddar.jpg', 'Ironbridge Gorge' => 'ironbridge.jpg'],
    'Brezilya'   => ['Canyon Fortaleza Cambará' => 'fortaleza.jpg'],
    'Avustralya' => ['Cataract Gorge' => 'cataract.jpg'],
];

$sehir = isset($_GET['sehir']) && ctype_digit((string) $_GET['sehir']) ? (int) $_GET['sehir'] : -1;
if (!isset($sehirler[$sehir])) {
    $sehir = -1;
}
$ulke = form_metin($_GET, 'ulke');
if (!isset($kanyonlar[$ulke])) {
    $ulke = '';
}
$kanyon = form_metin($_GET, 'kanyon');
if ($ulke === '' || !isset($kanyonlar[$ulke][$kanyon])) {
    $kanyon = '';
}

uygulama_ust(__DIR__);
?>
<div class="iki-sutun">
  <form class="kart" method="get">
    <h2>Hangi şehrin neyi meşhur?</h2>
    <div class="alan"><label for="sehir">Şehir</label>
      <select id="sehir" name="sehir" onchange="this.form.submit()">
        <option value="">Şehir seçin</option>
        <?php foreach ($sehirler as $i => $ad): ?><option value="<?= $i ?>" <?= $sehir === $i ? 'selected' : '' ?>><?= h($ad) ?></option><?php endforeach; ?>
      </select></div>
    <?php if ($ulke !== ''): ?><input type="hidden" name="ulke" value="<?= h($ulke) ?>"><?php endif; ?>
    <?php if ($kanyon !== ''): ?><input type="hidden" name="kanyon" value="<?= h($kanyon) ?>"><?php endif; ?>
    <noscript><div class="eylemler"><button class="dugme ana" type="submit">Göster</button></div></noscript>
    <?php if ($sehir >= 0): ?>
      <p class="mesaj basari" style="margin-top:16px"><strong><?= h($sehirler[$sehir]) ?></strong> denince akla <strong><?= h(meshur_urun($sehir)) ?></strong> gelir.</p>
    <?php endif; ?>
  </form>

  <form class="kart" method="get">
    <h2>Kanyonlar</h2>
    <?php if ($sehir >= 0): ?><input type="hidden" name="sehir" value="<?= $sehir ?>"><?php endif; ?>
    <div class="form-izgara">
      <div class="alan"><label for="ulke">Ülke</label>
        <select id="ulke" name="ulke" onchange="this.form.kanyon && (this.form.kanyon.value=''); this.form.submit()">
          <option value="">Ülke seçin</option>
          <?php foreach ($kanyonlar as $ad => $liste): ?><option <?= $ulke === $ad ? 'selected' : '' ?>><?= h($ad) ?></option><?php endforeach; ?>
        </select></div>
      <?php if ($ulke !== ''): ?>
      <div class="alan"><label for="kanyon">Kanyon</label>
        <select id="kanyon" name="kanyon" onchange="this.form.submit()">
          <option value="">Kanyon seçin</option>
          <?php foreach ($kanyonlar[$ulke] as $ad => $resim): ?><option <?= $kanyon === $ad ? 'selected' : '' ?>><?= h($ad) ?></option><?php endforeach; ?>
        </select></div>
      <?php endif; ?>
    </div>
    <noscript><div class="eylemler"><button class="dugme ana" type="submit">Göster</button></div></noscript>
  </form>
</div>

<?php if ($kanyon !== ''): ?>
<div class="kart sonuc">
  <h2><?= h($kanyon) ?> <span class="cip gri"><?= h($ulke) ?></span></h2>
  <img class="foto" src="resimler/<?= h($kanyonlar[$ulke][$kanyon]) ?>" alt="<?= h($kanyon) ?>" width="480" height="270">
  <p class="aciklama" style="font-size:13px">Temsili çizim.</p>
</div>
<?php endif; ?>
<?php uygulama_alt(__DIR__);
