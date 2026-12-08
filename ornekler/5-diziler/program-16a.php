<?php
$gazi = array(
array("fakulte"=>"Gazi Eğitim Fakültesi", "dekan"=> "Prof. Dr. Mustafa Safran" , "ogrenci"=>10000, "ogretim_elemani"=>450),
array("fakulte"=>"Mesleki Eğitim Fakültesi", "dekan"=> "Prof. Dr. Fatma Alisinanoğlu" , "ogrenci"=>5600, "ogretim_elemani"=>340),
array("fakulte"=>"Tıp Fakültesi", "dekan"=> "Prof. Dr. Peyami Cinaz" , "ogrenci"=>1200, "ogretim_elemani"=>240),
array("fakulte"=>"İİBF", "dekan"=> "Prof. Dr. Kadir Arıcı" , "ogrenci"=>860, "ogretim_elemani"=>90),
);
$sayac=0;
$sayac2=0;   // Ek: toplam öğretim elemanı
for( $k=0; $k<count($gazi); $k++)
{
$sayac=$sayac+$gazi[$k]["ogrenci"];
$sayac2=$sayac2+$gazi[$k]["ogretim_elemani"];
}
print "Toplam öğrenci sayısı: " . $sayac;
print "<br>Toplam öğretim elemanı sayısı: " . $sayac2;
?>
