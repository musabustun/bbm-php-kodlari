<?php
$gazi = array(
array("fakulte"=>"Gazi Eğitim Fakültesi", "dekan"=> "Prof. Dr. Mustafa Safran" , "ogrenci"=>10000, "ogretim_elemani"=>450),
array("fakulte"=>"Mesleki Eğitim Fakültesi", "dekan"=> "Prof. Dr. Fatma Alisinanoğlu" , "ogrenci"=>5600, "ogretim_elemani"=>340),
array("fakulte"=>"Tıp Fakültesi", "dekan"=> "Prof. Dr. Peyami Cinaz" , "ogrenci"=>1200, "ogretim_elemani"=>240),
array("fakulte"=>"İİBF", "dekan"=> "Prof. Dr. Kadir Arıcı" , "ogrenci"=>860, "ogretim_elemani"=>90),
);

echo "<table border=1 cellpadding=6>";
echo "<tr><th>Fakülte</th><th>Dekan Adı</th><th>Öğretim elemanı başına düşen öğrenci sayısı</th></tr>";
for( $k=0; $k<count($gazi); $k++)
{
	$oran = $gazi[$k]["ogrenci"] / $gazi[$k]["ogretim_elemani"];
	echo "<tr><td>" . $gazi[$k]["fakulte"] . "</td><td>" . $gazi[$k]["dekan"] . "</td><td align=center>" . round($oran, 2) . "</td></tr>";
}
echo "</table>";
?>
