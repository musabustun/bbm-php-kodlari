<?php
	// PDF: print "Programlama Dili", "BÖTE";   → Hata verir
	// print tek bir değer alır. Virgülle iki değer verilirse PHP ayrıştırma (parse) hatası verir.
	// Hatayı sayfa çökmeden göstermek için satır eval() ile denenir ve hata yakalanır.
	$kod = 'print "Programlama Dili", "BÖTE";';
	try {
		eval($kod);
	} catch (ParseError $hata) {
		echo "<b style='color:#b00020'>Hata verir:</b> " . htmlspecialchars($hata->getMessage());
	}

	echo "<hr>echo ise virgülle birden fazla değer alabilir: ";
	echo "Programlama Dili", "BÖTE";
?>
