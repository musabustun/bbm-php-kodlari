<?php
// 500'den 1'e kadar asal sayıları bir diziye aktar
$asallar = array();
for ($sayi = 500; $sayi >= 1; $sayi--)
{
	if ($sayi < 2) continue;          // 1 asal değildir
	$asalmi = true;
	for ($i = 2; $i * $i <= $sayi; $i++)
	{
		if ($sayi % $i == 0)
		{
			$asalmi = false;
			break;
		}
	}
	if ($asalmi) $asallar[] = $sayi;
}

// Ardından dizinin elemanlarını listele
echo "Toplam " . count($asallar) . " asal sayı bulundu:<br><br>";
for ($k = 0; $k < count($asallar); $k++)
{
	echo $asallar[$k] . " ";
}
?>
