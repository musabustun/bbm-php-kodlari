<?php
$sayilar=array(7,3,56,89,0,34,120,700,5,6);

rsort($sayilar);
echo "rsort (büyükten küçüğe): " . implode(", ", $sayilar) . "<br>";

sort($sayilar);
echo "sort (küçükten büyüğe): " . implode(", ", $sayilar);
?>
