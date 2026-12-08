<?php
declare(strict_types=1);
require __DIR__ . '/../ortak/ust.php';

const SINIR = 1000000;
const COLLATZ_ADIM_SINIRI = 500;

function asal_mi(int $sayi): bool
{
    if ($sayi < 2) {
        return false;
    }
    for ($i = 2; $i * $i <= $sayi; $i++) {
        if ($sayi % $i == 0) {
            return false;
        }
    }
    return true;
}

function bolenler(int $sayi): array
{
    $liste = [];
    for ($i = 1; $i <= $sayi; $i++) {
        if ($sayi % $i == 0) {
            $liste[] = $i;
        }
    }
    return $liste;
}

/** PDF "Döngüler – While": çiftse a/2, tekse 3a+1 */
function collatz(int $a): array
{
    $dizi = [];
    while ($a != 1 && count($dizi) < COLLATZ_ADIM_SINIRI) {
        $a = ($a % 2 == 0) ? intdiv($a, 2) : 3 * $a + 1;
        $dizi[] = $a;
    }
    return $dizi;
}

function obeb(int $a, int $b): int
{
    while ($b != 0) {
        $kalan = $a % $b;
        $a = $b;
        $b = $kalan;
    }
    return $a;
}

$girdi1 = form_metin($_POST, 'sayi');
$girdi2 = form_metin($_POST, 'sayi2');
$hata = '';
$sonuc = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!ctype_digit($girdi1) || (int) $girdi1 < 1 || (int) $girdi1 > SINIR) {
        $hata = '1 ile ' . tl(SINIR, 0) . ' arasında bir tam sayı girin.';
    } elseif ($girdi2 !== '' && (!ctype_digit($girdi2) || (int) $girdi2 < 1 || (int) $girdi2 > SINIR)) {
        $hata = 'İkinci sayı da 1 ile ' . tl(SINIR, 0) . ' arasında olmalı (ya da boş bırakın).';
    } else {
        $n = (int) $girdi1;
        $basamaklar = str_split((string) $n);
        $adlar = ['birler', 'onlar', 'yüzler', 'binler', 'on binler', 'yüz binler', 'milyonlar'];
        $cozumleme = [];
        foreach (array_reverse($basamaklar) as $i => $rakam) {
            $cozumleme[] = $rakam . ' ' . $adlar[$i];
        }
        $sonuc = [
            'n' => $n,
            'cift' => $n % 2 == 0,
            'asal' => asal_mi($n),
            'tamKare' => floor(sqrt($n)) == sqrt($n),
            'karekok' => sqrt($n),
            'basamakToplami' => array_sum($basamaklar),
            'cozumleme' => array_reverse($cozumleme),
            'bolenler' => bolenler($n),
            'collatz' => collatz($n),
        ];
        if ($girdi2 !== '') {
            $m = (int) $girdi2;
            $sonuc['m'] = $m;
            $sonuc['obeb'] = obeb($n, $m);
            $sonuc['okek'] = intdiv($n * $m, $sonuc['obeb']);
        }
    }
}

uygulama_ust(__DIR__);
?>
<form class="kart" method="post">
  <div class="form-izgara">
    <div class="alan"><label for="sayi">Sayı</label><input type="number" id="sayi" name="sayi" min="1" max="<?= SINIR ?>" value="<?= h($girdi1) ?>" required></div>
    <div class="alan"><label for="sayi2">İkinci sayı (OBEB/OKEK için, isteğe bağlı)</label><input type="number" id="sayi2" name="sayi2" min="1" max="<?= SINIR ?>" value="<?= h($girdi2) ?>"></div>
  </div>
  <div class="eylemler"><button class="dugme ana" type="submit">Analiz et</button></div>
</form>

<?php if ($hata): ?>
  <p class="mesaj hata"><?= h($hata) ?></p>
<?php elseif ($sonuc): ?>
  <div class="kart sonuc">
    <h2><?= tl($sonuc['n'], 0) ?> sayısı</h2>
    <p>
      <span class="cip"><?= $sonuc['cift'] ? 'Çift' : 'Tek' ?></span>
      <span class="cip <?= $sonuc['asal'] ? '' : 'gri' ?>"><?= $sonuc['asal'] ? 'Asal' : 'Asal değil' ?></span>
      <span class="cip <?= $sonuc['tamKare'] ? '' : 'gri' ?>"><?= $sonuc['tamKare'] ? 'Tam kare (√ = ' . (int) $sonuc['karekok'] . ')' : 'Tam kare değil' ?></span>
    </p>
    <div class="ozet" style="margin-top:12px">
      <div><b><?= count($sonuc['bolenler']) ?></b><span>böleni var</span></div>
      <div><b><?= $sonuc['basamakToplami'] ?></b><span>basamakları toplamı</span></div>
      <div><b><?= tl($sonuc['karekok'], 3) ?></b><span>karekök</span></div>
      <?php if (isset($sonuc['obeb'])): ?>
      <div><b><?= tl($sonuc['obeb'], 0) ?></b><span>OBEB(<?= $sonuc['n'] ?>, <?= $sonuc['m'] ?>)</span></div>
      <div><b><?= tl($sonuc['okek'], 0) ?></b><span>OKEK(<?= $sonuc['n'] ?>, <?= $sonuc['m'] ?>)</span></div>
      <?php endif; ?>
    </div>
  </div>
  <div class="iki-sutun">
    <div class="kart"><h2>Basamak çözümlemesi</h2><p><?= h(implode(' · ', $sonuc['cozumleme'])) ?></p>
      <h2 style="margin-top:18px">Bölenler</h2><p style="word-break:break-word"><?= h(implode(', ', array_slice($sonuc['bolenler'], 0, 200))) ?><?= count($sonuc['bolenler']) > 200 ? ' …' : '' ?></p></div>
    <div class="kart"><h2>Collatz dizisi (<?= count($sonuc['collatz']) ?> adım)</h2>
      <p style="word-break:break-word; font-family:var(--kod-tipi); font-size:13px"><?= $sonuc['n'] ?> → <?= h(implode(' → ', $sonuc['collatz'])) ?: '1' ?></p>
      <p class="aciklama" style="font-size:13px">Çiftse ikiye böl, tekse 3 ile çarpıp 1 ekle; 1'e ulaşınca dur.</p></div>
  </div>
<?php endif; ?>
<?php uygulama_alt(__DIR__);
