<?php
// jumlah hewan dari no absen
$absen = 8;
$jumlah_hewan = $absen * 10;

// nama hewan
$hewan = "jerapah";

echo "Lagu Tek Kotek versi jerapah <br>";
echo "<hr>";

// looping
for($i = $jumlah_hewan; $i >= 1; $i--) {

    echo "tek kotek kotek kotek anak $hewan turun berkotek<br>";

    if($i == 5){
        echo "anak $hewan tinggal 5<br>";
        echo "induk $hewan berkata: \"anakku kemana? kenapa tinggal 5? main kemana mereka?\"<br>";
    } else {
        echo "anak $hewan tinggal $i<br>";
    }

    echo "<br>";
}
?>