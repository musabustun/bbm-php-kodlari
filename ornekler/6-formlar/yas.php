<form action="yas.php" method="post">
<p> Doğum yılınız: <input type="text" name="d"></p>
<p><input type="submit"></p>
</form>
<?php
date_default_timezone_set("Europe/Istanbul");
if (isset($_POST["d"])) {
echo htmlspecialchars($_POST["d"]);
echo "<br>";
echo date("Y")-(int)$_POST["d"];
}
?>
