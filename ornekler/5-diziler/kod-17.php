<?php
echo   "<table border=2><tr><td>Sayılar</td></tr>";
for ($a=30;$a<=80; $a++)
{
	if ($a%3==0)
	{
		if ($a % 2 ==0)
		{
			echo "<tr align=center bgcolor=white><td>$a</td></tr>";
		}
		if ($a % 2 ==1)
		{
			echo "<tr align=center bgcolor=blue><td>$a</td></tr>";
		}
	}
}
echo "</table>";
?>
