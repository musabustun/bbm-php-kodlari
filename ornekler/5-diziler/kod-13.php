<?php
$ogrenciler = array(
array("adi"=> "ali" , "yasi"=>18, "okul"=>"teknik lise"),
array("adi"=> "ayşe" , "yasi"=>25, "okul"=>"anadolu lisesi"),
array("adi"=> "zeynep" , "yasi"=>20, "okul"=>"düz lise"),
);

for( $k=0; $k<count($ogrenciler); $k++)
{
print $ogrenciler[$k]["adi"] . "-";
print $ogrenciler[$k]["yasi"] . "-";
print $ogrenciler[$k]["okul"] . "<br>";
}

?>
