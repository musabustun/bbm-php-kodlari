<?php
	$sayi=2;
$kuvvet=4;
$sonuc=1;
	for ($i=1; $i<= $kuvvet; $i++)
	{
		$sonuc= $sonuc * $sayi;
		$dizi[$i]= $sonuc;
		echo $dizi[$i];
		echo "<br>";
		}
?>
