<?php
/* 1 ile 1000 arasindaki sayılardan tamkare olanların listelenmesi */
	$sayi = 1;
	while ( $sayi <= 1000 )
	{
	if (floor(sqrt($sayi))==sqrt($sayi))
	{
		echo $sayi. "-" .sqrt($sayi). "<br>";
	}
	$sayi ++;
	}
?>
