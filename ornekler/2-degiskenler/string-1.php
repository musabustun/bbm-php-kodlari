<?php
$metin="PHP Öğreniyorum";
echo $metin;
echo "<br>";
echo strlen($metin);
echo "<br>";
echo mb_strlen($metin);   // Ek: harf sayısı (Türkçe karakterler 1 harf sayılır)
?>
