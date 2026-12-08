<HTML>
<HEAD>
</HEAD>
<BODY>
<FORM ACTION="gonder_get.php" METHOD="GET">
Ad Soyad: <INPUT TYPE="TEXT" NAME="ad">
<br>
E-posta: <INPUT TYPE=TEXT NAME="eposta">
<br>
<INPUT TYPE="SUBMIT" VALUE="Gönder"> <INPUT TYPE="RESET" VALUE="Bilgileri Sil">
</FORM>
<?php
if (isset($_GET["ad"]))
echo(htmlspecialchars($_GET["ad"]). "<br>". htmlspecialchars($_GET["eposta"] ?? ""));
?>
</BODY>
</HTML>
