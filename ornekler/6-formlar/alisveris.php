<html>
<body>

<form action="" method="post">
 <p>Alışveriş Tutarı: <input type="text" name="tutar" ></p>
 <p><input name="dugme" type="submit" ></p>
</form>

</body>
</html>

<?php
date_default_timezone_set("Europe/Istanbul");

if(isset($_POST["dugme"])){
	if (!is_numeric($_POST['tutar'])) {
		echo "Lütfen geçerli bir tutar giriniz.";
	} else {
		$alisverisTutari=(float)$_POST['tutar'];
		$gun=date("D");
		if ($gun=="Sat" || $gun=="Sun")
		{
			$alisverisTutari-=10*$alisverisTutari/100;
			echo "Haftasonu indirimi uygulanmıştır. Yeni tutar: $alisverisTutari<br>";
		}
		if ($alisverisTutari>=150)
		{
			$alisverisTutari-=20*$alisverisTutari/100;
			echo "150 TL üstü indirimi uygulanmıştır. Yeni tutar: $alisverisTutari";
		}
	}
}
?>
