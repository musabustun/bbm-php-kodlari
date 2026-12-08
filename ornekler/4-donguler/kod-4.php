<?php
$a=15.3;
  for ($k=1; $k<=5; $k++)
  {
  if ($a<18)
  echo $a . "-". ceil($a). "<br>";
  elseif ($a<30)
  echo $a . "-". round($a). "<br>";
  else
  echo $a . "-". floor($a). "<br>";
  $a=$a+1;
  }

?>
