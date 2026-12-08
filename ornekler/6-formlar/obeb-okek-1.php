<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>
<body>
<form action="" method="get">
1.Sayıyı Giriniz..:<input name="s1" type="text" /><br />
2.Sayıyı Giriniz..:<input name="s2" type="text" /> &nbsp;&nbsp;<input name="h" type="submit" value="Hesapla" />
</form>
<?php
if (isset($_GET['h']))
{
//Ebob için
$s1=$_GET['s1'];
$s2=$_GET['s2'];

//*********


//Ekok İçin
$s11=$_GET['s1'];
$s22=$_GET['s2'];

//****

$ebob="";   // Ek: başlangıç değerleri
$ekok="";

//Ebob Çarpanları....
$e=1;
	if($s1=="" or $s2==""){echo "Lütfen Sayı Giriniz"; exit;}
	// Ek: yalnızca 1 ile 1.000.000 arası tam sayılar (PHP 8 metinle % işleminde hata verir)
	if(!ctype_digit($s1) or !ctype_digit($s2) or $s1<1 or $s2<1 or $s1>1000000 or $s2>1000000){echo "Lütfen 1 ile 1.000.000 arasında tam sayı giriniz"; exit;}
	$s1=(int)$s1; $s2=(int)$s2; $s11=(int)$s11; $s22=(int)$s22;
	if ($s1>$s2){$sayi=$s1;} else {$sayi=$s2;}
	$x=1;
	for ($i=2;$i<=$sayi;$i++)
	{
			while ($s1 % $i==0 and $s2 % $i==0)
				{
				//$sayi=$sayi/$i;
				$s1=$s1/$i;
				$s2=$s2/$i;
				$ebob=$ebob.$i."x";
				$x=$x*$i;

				}
		}

//************************


//Ekok Çarpanları....
		for ($i=2;$i<=$sayi;$i++)
	{
		while ($s11 % $i==0 or $s22 % $i==0)
		{
				if ($s11 % $i==0)
				{
				$s11=$s11/$i;
				}
				if ($s22 % $i==0)
				{
				$s22=$s22/$i;
					}

					$ekok=$ekok.$i."x";
					$e=$e*$i;

		}


		}

//******************


echo "Ebob Çarpanları....:".substr($ebob,0,strlen($ebob)-1);
echo "<br />En büyük ortak böleni...:".$x;
echo "<br>";
echo "Ekok Çarpanları....:".substr($ekok,0,strlen($ekok)-1);
echo "<br>";
echo "Ekok ....:".$e;
	}

?>
</body>
</html>
