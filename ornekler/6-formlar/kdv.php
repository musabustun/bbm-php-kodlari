<form id="form1" name="form1" method="post" action="">
  <select name="urun" id="select">
    <option value="25">Bilgisayar</option>
    <option value="15">Sarf malzemesi</option>
    <option value="8">Kırtasiye</option>
  </select>
<p> Ürün fiyatını giriniz: <input type="text" name="fiyat"></p>
<p><input type="submit" value="Hesapla"></p>
</form>
<?php
if (isset($_POST["urun"], $_POST["fiyat"])) {
	if (!is_numeric($_POST["fiyat"])) {
		echo "Lütfen geçerli bir fiyat giriniz.";
	} else {
		$kdv= (int)$_POST["urun"];
		$fiyat= (float)$_POST["fiyat"];
		$son_fiyat= $fiyat*$kdv/100;
		echo "KDV (%$kdv): " . $son_fiyat;
		echo "<br>KDV dahil fiyat: " . ($fiyat + $son_fiyat);
	}
}
?>
