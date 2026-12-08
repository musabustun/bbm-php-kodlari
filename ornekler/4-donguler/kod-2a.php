<?php
/* 1 ile 1000 arasindaki sayılardan tamkare olanların listelenmesi */
	$sayi = 1;
	for( $sayi=1; $sayi<=1000; $sayi++)
	{
	if (floor(sqrt($sayi))==sqrt($sayi))
	{
		echo $sayi. "-" .sqrt($sayi). "<br>";
	}
	}
?>
