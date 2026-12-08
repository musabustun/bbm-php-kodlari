<?php
echo(htmlspecialchars($_POST["kuladi"] ?? ""). "<br>". htmlspecialchars($_POST["sifre"] ?? ""));

// $_REQUEST hem GET hem POST verisini içerir:
echo "<br>\$_REQUEST[\"kuladi\"] = " . htmlspecialchars($_REQUEST["kuladi"] ?? "");
?>
