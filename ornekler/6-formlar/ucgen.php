<html>
<body>
<form action="ucgen.php" method="post">
a: <input type="text" name="a"> <br>
b: <input type="text" name="b"> <br>
c: <input type="text" name="c"> <br>
<input type="submit" name="kontrol" value="Kontrol et">
</form>
<?php
if (isset($_POST["kontrol"]))
{
	$a = $_POST["a"]; $b = $_POST["b"]; $c = $_POST["c"];
	if (!is_numeric($a) || !is_numeric($b) || !is_numeric($c)) {
		echo "Lütfen üç sayı giriniz.";
	} else {
		// Sayıları küçükten büyüğe sıralayıp 3-4-5 ile karşılaştır
		$kenarlar = array((float)$a, (float)$b, (float)$c);
		sort($kenarlar);
		if ($kenarlar[0] == 3 && $kenarlar[1] == 4 && $kenarlar[2] == 5)
			echo "$a, $b, $c bir 3-4-5 üçgenidir.";
		else
			echo "$a, $b, $c bir 3-4-5 üçgeni değildir.";
	}
}
?>
</body>
</html>
