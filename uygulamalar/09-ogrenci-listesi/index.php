<?php
declare(strict_types=1);
require __DIR__ . '/../ortak/ust.php';

$ogrenciler = [
    ['adi' => 'Ali',     'yasi' => 18, 'bolum' => 'BÖTE',       'ortalama' => 3.12],
    ['adi' => 'Ayşe',    'yasi' => 21, 'bolum' => 'BÖTE',       'ortalama' => 3.78],
    ['adi' => 'Zeynep',  'yasi' => 20, 'bolum' => 'Matematik',  'ortalama' => 3.45],
    ['adi' => 'Mehmet',  'yasi' => 22, 'bolum' => 'Fizik',      'ortalama' => 2.64],
    ['adi' => 'Elif',    'yasi' => 19, 'bolum' => 'Matematik',  'ortalama' => 3.91],
    ['adi' => 'Can',     'yasi' => 23, 'bolum' => 'BÖTE',       'ortalama' => 2.35],
    ['adi' => 'Fatma',   'yasi' => 20, 'bolum' => 'Fizik',      'ortalama' => 3.05],
    ['adi' => 'Burak',   'yasi' => 21, 'bolum' => 'Kimya',      'ortalama' => 2.88],
    ['adi' => 'Selin',   'yasi' => 19, 'bolum' => 'Kimya',      'ortalama' => 3.56],
    ['adi' => 'Emre',    'yasi' => 24, 'bolum' => 'Matematik',  'ortalama' => 1.98],
];

// PDF Program 16: fakülte bilgileri
$fakulteler = [
    ['fakulte' => 'Gazi Eğitim Fakültesi',    'dekan' => 'Prof. Dr. Mustafa Safran',      'ogrenci' => 10000, 'ogretim_elemani' => 450],
    ['fakulte' => 'Mesleki Eğitim Fakültesi', 'dekan' => 'Prof. Dr. Fatma Alisinanoğlu',  'ogrenci' => 5600,  'ogretim_elemani' => 340],
    ['fakulte' => 'Tıp Fakültesi',            'dekan' => 'Prof. Dr. Peyami Cinaz',        'ogrenci' => 1200,  'ogretim_elemani' => 240],
    ['fakulte' => 'İİBF',                     'dekan' => 'Prof. Dr. Kadir Arıcı',         'ogrenci' => 860,   'ogretim_elemani' => 90],
];

$bolumler = array_values(array_unique(array_column($ogrenciler, 'bolum')));
sort($bolumler);
$secilenBolum = form_metin($_GET, 'bolum');
$minOrtalama = form_sayi($_GET, 'min') ?? 0.0;
$arama = mb_strtolower(form_metin($_GET, 'ara'), 'UTF-8');
$siralamalar = ['ad' => 'Ada göre (A→Z)', 'ort_azalan' => 'Ortalama (yüksek→düşük)', 'ort_artan' => 'Ortalama (düşük→yüksek)', 'yas' => 'Yaşa göre'];
$siralama = form_metin($_GET, 'sirala', 'ort_azalan');
if (!isset($siralamalar[$siralama])) {
    $siralama = 'ort_azalan';
}

// Filtrele
$liste = [];
foreach ($ogrenciler as $o) {
    if ($secilenBolum !== '' && $o['bolum'] !== $secilenBolum) {
        continue;
    }
    if ($o['ortalama'] < $minOrtalama) {
        continue;
    }
    if ($arama !== '' && mb_strpos(mb_strtolower($o['adi'], 'UTF-8'), $arama) === false) {
        continue;
    }
    $liste[] = $o;
}

// Sırala
usort($liste, function (array $x, array $y) use ($siralama): int {
    switch ($siralama) {
        case 'ad':        return strcmp($x['adi'], $y['adi']);
        case 'ort_artan': return $x['ortalama'] <=> $y['ortalama'];
        case 'yas':       return $x['yasi'] <=> $y['yasi'];
        default:          return $y['ortalama'] <=> $x['ortalama'];
    }
});

$ortalamalar = array_column($liste, 'ortalama');
uygulama_ust(__DIR__);
?>
<form class="kart" method="get">
  <div class="form-izgara">
    <div class="alan"><label for="bolum">Bölüm</label><select id="bolum" name="bolum">
      <option value="">Tümü</option>
      <?php foreach ($bolumler as $b): ?><option <?= $secilenBolum === $b ? 'selected' : '' ?>><?= h($b) ?></option><?php endforeach; ?>
    </select></div>
    <div class="alan"><label for="min">En düşük ortalama</label><input type="number" id="min" name="min" min="0" max="4" step="0.1" value="<?= h((string) $minOrtalama) ?>"></div>
    <div class="alan"><label for="ara">İsim ara</label><input type="text" id="ara" name="ara" value="<?= h($_GET['ara'] ?? '') ?>" maxlength="30"></div>
    <div class="alan"><label for="sirala">Sıralama</label><select id="sirala" name="sirala">
      <?php foreach ($siralamalar as $kod => $ad): ?><option value="<?= $kod ?>" <?= $siralama === $kod ? 'selected' : '' ?>><?= h($ad) ?></option><?php endforeach; ?>
    </select></div>
  </div>
  <div class="eylemler"><button class="dugme ana" type="submit">Listele</button><a class="dugme" href="?">Temizle</a></div>
</form>

<div class="kart">
  <div class="ozet" style="margin-bottom:16px">
    <div><b><?= count($liste) ?></b><span>öğrenci listelendi</span></div>
    <div><b><?= $ortalamalar ? tl(array_sum($ortalamalar) / count($ortalamalar)) : '–' ?></b><span>ortalama</span></div>
    <div><b><?= $ortalamalar ? tl(max($ortalamalar)) : '–' ?></b><span>en yüksek</span></div>
  </div>
  <?php if (!$liste): ?>
    <p class="mesaj uyari">Bu ölçütlere uyan öğrenci yok.</p>
  <?php else: ?>
  <div class="tablo-kap"><table class="tablo">
    <tr><th>#</th><th>Ad</th><th>Bölüm</th><th class="sag">Yaş</th><th class="sag">Ortalama</th></tr>
    <?php foreach ($liste as $i => $o): ?>
    <tr class="<?= $o['ortalama'] >= 3.5 ? 'vurgulu' : '' ?>"><td><?= $i + 1 ?></td><td><?= h($o['adi']) ?></td><td><?= h($o['bolum']) ?></td><td class="sag"><?= $o['yasi'] ?></td><td class="sag"><?= tl($o['ortalama']) ?></td></tr>
    <?php endforeach; ?>
  </table></div>
  <p class="aciklama" style="font-size:13px;margin-top:10px">Vurgulu satırlar: 3,50 ve üstü (yüksek onur).</p>
  <?php endif; ?>
</div>

<div class="kart">
  <h2>Fakülteler: öğretim elemanı başına öğrenci</h2>
  <div class="tablo-kap"><table class="tablo">
    <tr><th>Fakülte</th><th>Dekan</th><th class="sag">Öğrenci</th><th class="sag">Öğr. elemanı</th><th class="sag">Oran</th></tr>
    <?php foreach ($fakulteler as $f): ?>
    <tr><td><?= h($f['fakulte']) ?></td><td><?= h($f['dekan']) ?></td><td class="sag"><?= tl($f['ogrenci'], 0) ?></td><td class="sag"><?= $f['ogretim_elemani'] ?></td><td class="sag"><?= tl($f['ogrenci'] / $f['ogretim_elemani'], 1) ?></td></tr>
    <?php endforeach; ?>
    <tr class="vurgulu"><td colspan="2">Toplam</td><td class="sag"><?= tl(array_sum(array_column($fakulteler, 'ogrenci')), 0) ?></td><td class="sag"><?= array_sum(array_column($fakulteler, 'ogretim_elemani')) ?></td><td class="sag"><?= tl(array_sum(array_column($fakulteler, 'ogrenci')) / array_sum(array_column($fakulteler, 'ogretim_elemani')), 1) ?></td></tr>
  </table></div>
</div>
<?php uygulama_alt(__DIR__);
