<?php
$dolu = "PHP";
$bos = "";

var_dump(isset($dolu));      // true : değişken var
echo "<br>";
var_dump(isset($olmayan));   // false: böyle bir değişken yok
echo "<br>";
var_dump(empty($bos));       // true : değişken var ama içi boş
echo "<br>";
var_dump(empty($dolu));      // false: içi dolu
?>
