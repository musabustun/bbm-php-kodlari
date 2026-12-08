<form method="get">
	İsim: <input type="text" name="isim" value="<?php echo htmlspecialchars($_GET["isim"] ?? "Ayşe"); ?>">
	<input type="submit" value="Kontrol et">
</form>
<?php
$kalin_sesler = array("A","I","O","U");
$ince_sesler = array("E", "İ","Ö","Ü");
$isim = $_GET["isim"] ?? "Ayşe";
// Türkçe büyük harf: önce i → İ, ı → I, sonra mb_strtoupper
$isim = mb_strtoupper(str_replace(array("i","ı"), array("İ","I"), $isim));
$kalin=0;
$ince=0;

for($k=0; $k<mb_strlen($isim); $k++)
{
	$harf=mb_substr($isim,$k,1);
	for( $i=0; $i<count($kalin_sesler); $i++)
	{if ($harf==$kalin_sesler[$i])
	$kalin=$kalin+1;
	}

	for( $i=0; $i<count($ince_sesler); $i++)
	{if ($harf==$ince_sesler[$i])
	$ince=$ince+1;
	}
}

echo htmlspecialchars($isim) . ": ";
if (($kalin<>0) and ($ince<>0))
echo "Bu isim büyük ünlü uyumuna uymaz";
else
echo "Bu isim büyük ünlü uyumuna uyar";

?>
