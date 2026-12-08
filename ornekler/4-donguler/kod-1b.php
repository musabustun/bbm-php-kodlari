<?php
echo "<table>
	<tr>
	<td>TEKLER</td>
	<td>ÇİFTLER</td>
	</tr>";
for($k=1;$k<=50;$k++)
if ($k%2==1)
echo "<tr><td>". $k. "</td>";
else
echo "<td>" .$k. "</td></tr>";
echo"</table>";
?>
