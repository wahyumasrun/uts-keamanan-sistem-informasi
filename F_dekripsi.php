<?php
function dekripsiReverse($teksAwal){
	return strrev($teksAwal);
}

$teks = "321OLAH";
$hasil = dekripsiReverse($teks);

echo "Teks enkripsi : " . $teks . "<br>";
echo "Teks dekripsi : " . $hasil;
?>