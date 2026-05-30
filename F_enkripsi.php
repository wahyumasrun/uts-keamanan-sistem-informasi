<?php
function enkripsiReverse($teksAwal){
	return strrev($teksAwal);
}

$teks = "HALO123";
$hasil = enkripsiReverse($teks);

echo "Teks awal : " . $teks . "<br>";
echo "Teks enkripsi : " . $hasil;
?>