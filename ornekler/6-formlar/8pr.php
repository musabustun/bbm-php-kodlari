<html>
<body>
<form action="8pr.php" method="post">
sayıa:
<input type="text" name="sayıa"> <br>
sayıb:
<input type="text" name="sayıb"> <br>
<input type="submit" value="gönder">
<input type="reset" value="sil">
</form>
<?php
if (isset($_REQUEST["sayıa"], $_REQUEST["sayıb"])) {
	if (is_numeric($_REQUEST["sayıa"]) && is_numeric($_REQUEST["sayıb"])) {
		$a=($_REQUEST["sayıa"])*($_REQUEST["sayıa"])+($_REQUEST["sayıb"])*($_REQUEST["sayıb"]);
		echo sqrt($a);
	} else {
		echo "Lütfen sayı giriniz.";
	}
}
?>
</body>
</html>
