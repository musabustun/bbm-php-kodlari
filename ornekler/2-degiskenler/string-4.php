<?php
$metin="php öğreniyorum";
echo $metin;
echo "<br>";
echo strtoupper($metin);
echo "<br>";
echo ucfirst($metin);
echo "<br>";
echo ucwords($metin);
echo "<br>";
echo mb_strtoupper($metin);   // Ek: Türkçe harfleri de büyütür
?>
