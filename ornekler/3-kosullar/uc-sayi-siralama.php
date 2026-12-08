<html>
<body>
<?php
$a=20;
$b=100;
$c=88;

if ($a>$b)
{$eb=$a;
$ek=$b;
}
else
{$eb=$b;
$ek=$a;
}
if ($c<$ek)
{
$orta=$ek;
$ek=$c;
}
elseif ($c>$eb)
{
$orta=$eb;
$eb=$c;
}
else
$orta=$c;
echo "$ek ,$orta ,$eb";
?>
</body>
</html>
