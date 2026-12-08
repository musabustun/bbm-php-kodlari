<?php
$dizi=array("Gazi","BÖTE",2,2009);
echo $dizi["ulkeler"] ?? "Dizide \"ulkeler\" anahtarı yok (PHP 8: Undefined array key)";
echo "<br>";
echo $dizi[1];   // Ek: indis ile erişim → BÖTE
?>
