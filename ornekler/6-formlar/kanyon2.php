<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<?php $konum = $_GET['konum'] ?? ''; // Ek: ilk açılışta tanımsız uyarısını önler ?>

<form action="kanyon2.php" method="get">

<select name="konum">Seçiniz
<option <?php if ($konum=="0") { ?> selected="selected"  <?php } ?> value="0">Türkiye</option>
<option  <?php if ($konum=="1") { ?> selected="selected"  <?php } ?> value="1">ABD</option>
</select>

<input name="ulke" type="submit" value="Getir" />
<?php
if (isset($_GET['ulke']) or isset($_GET['resimgetir']))
{
	if ($konum=="0")
	{

echo "<select name='secilenkanyon'>Seçiniz";
echo "<option value=0>Valla Kanyonu</option>";
echo "<option value=1>Köprülü Kanyon</option>";
echo "<option value=2>Karacehennem Boğazı</option></select>";
echo "<input name=resimgetir type=submit value=Getir2 />";
	}

		if ($konum=="1")
	{

echo "<select name='secilenkanyon'>Seçiniz";
echo "<option value=0>Siyah Kanyonu</option>";
echo "<option value=1>Hels Kanyon</option></select>";

echo "<input name=resimgetir type=submit value=Getir2 />";
	}

}
?>

</form>
<?php
		if (isset($_GET['resimgetir']))
	{
if ($konum=="0")
{
$resim=$_GET['secilenkanyon'] ?? '';

if ($resim=="0")
{
	echo "<img src=turkey/Dock.jpg />";
	}

	if ($resim=="1")
{
	echo "<img src=turkey/forest.jpg />";
	}
		if ($resim=="2")
{
	echo "<img src=turkey/Creek.jpg />";
	}

}


if ($konum=="1")
{
$resim=$_GET['secilenkanyon'] ?? '';

if ($resim=="0")
{
	echo "<img src=abd/Tree.jpg />";
	}

	if ($resim=="1")
{
	echo "<img src=abd/Garden.jpg />";
	}

}


	}

?>
</body>
</html>
