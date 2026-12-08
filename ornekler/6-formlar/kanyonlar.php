<?php
// Görev tablosundaki tüm ülkeler ve kanyonlar: ülke => [kanyon adı => resim dosyası]
$kanyonlar = array(
	"Türkiye"   => array("Valla Kanyonu" => "valla.jpg", "Köprülü Kanyon" => "koprulu.jpg", "Karacehennem Boğazı" => "karacehennem.jpg"),
	"ABD"       => array("Gunnison Ulusal Parkı Siyah Kanyon" => "gunnison.jpg", "Columbia River Gorge" => "columbia.jpg", "Hells Canyon" => "hells.jpg"),
	"İngiltere" => array("Avon Gorge" => "avon.jpg", "Cheddar Gorge" => "cheddar.jpg", "Ironbridge Gorge" => "ironbridge.jpg"),
	"Brezilya"  => array("Canyon Fortaleza Cambará" => "fortaleza.jpg"),
	"Avustralya"=> array("Cataract Gorge" => "cataract.jpg"),
);

// "Dünya" seçilirse tüm kanyonlar listelenir
$tumu = array();
foreach ($kanyonlar as $liste) $tumu = $tumu + $liste;
$kanyonlar = array("Dünya" => $tumu) + $kanyonlar;

$ulke   = $_GET["ulke"] ?? "";
$kanyon = $_GET["kanyon"] ?? "";
if (!isset($kanyonlar[$ulke])) $ulke = "";                         // doğrulama
if ($ulke == "" || !isset($kanyonlar[$ulke][$kanyon])) $kanyon = "";
?>
<p style="color:red">Kanyonlar</p>
<form method="get" action="kanyonlar.php">
	<select name="ulke" onchange="this.form.submit()">
		<option value="">Yer seçiniz</option>
		<?php foreach ($kanyonlar as $ad => $liste) { ?>
		<option value="<?php echo htmlspecialchars($ad); ?>" <?php if ($ad == $ulke) echo "selected"; ?>><?php echo htmlspecialchars($ad); ?></option>
		<?php } ?>
	</select>

	<?php if ($ulke != "") { ?>
	<select name="kanyon" size="<?php echo min(6, count($kanyonlar[$ulke])); ?>" onchange="this.form.submit()">
		<?php foreach ($kanyonlar[$ulke] as $ad => $dosya) { ?>
		<option value="<?php echo htmlspecialchars($ad); ?>" <?php if ($ad == $kanyon) echo "selected"; ?>><?php echo htmlspecialchars($ad); ?></option>
		<?php } ?>
	</select>
	<?php } ?>
	<noscript><input type="submit" value="Getir"></noscript>
</form>
<?php
if ($kanyon != "")
{
	echo "<h3>" . htmlspecialchars($kanyon) . "</h3>";
	echo "<img src='kanyonlar/" . $kanyonlar[$ulke][$kanyon] . "' alt='" . htmlspecialchars($kanyon) . "' />";
}
?>
