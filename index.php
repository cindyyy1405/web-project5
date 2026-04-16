<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logika Pemrograman</title>
</head>
<body> 
<?php
echo "<b>1. Satu kondisi positif</b><br>";
$kejadian = "jatuh";
if ($kejadian == "jatuh") {
    echo 
    "Jika gelas kaca terjatuh, maka gelas kaca harus diperiksa kondisinya.";

    }
echo "<br><br>";
echo "<b>2. Satu kondisi negatif</b><br>";
$keutuhan = "gelas";
if ($keutuhan == "gelas") {
    echo "Jika gelas kaca tidak utuh, maka gelas kaca tidak boleh digunakan lagi.";
}

echo "<br><br>";
echo "<b>3. Dua kondisi</b><br>";
$keadaan_jatuh = "tidak pecah";
if ($keadaan_jatuh == "pecah") {
    echo "Jika gelas kaca pecah setelah terjatuh, maka pecahan gelas akan dibersihkan dan dibuang.";
} else {
    echo "Selain itu, gelas kaca akan dicuci dan digunakan kembali.";
}

echo "<br><br>";
echo "<b>4. Lebih dari 2 kondisi</b><br>";
$kerusakan = "retak";
if ($kerusakan == "pecah banyak") {
    echo "Pecahan harus dibersihkan dengan sapu dan pengki";
}
elseif ($kerusakan == "pecah besar") {
    echo "Pecahan dapat diambil satu per satu dengan hati-hati";
}
elseif ($kerusakan == "retak") {
    echo "Gelas tidak boleh digunakan lagi";
}
elseif ($kerusakan == "tergores") {
    echo "Gelas masih dapat digunakan dengan hati-hati";
}
elseif ($kerusakan == "utuh") {
    echo "Gelas dapat dicuci lalu digunakan kembali";
}
else {
    echo "Kondisi gelas kaca tidak diketahui, perlu diperiksa terlebih dahulu"; 
}

echo "<br><br>";
echo "<b>5. Pengkondisian bersarang</b><br>";
$jenis_gelas = "tipis";
$tingkat_kerusakan = "retak ringan";
if ($jenis_gelas == "tipis") {
    if ($tingkat_kerusakan == "pecah parah") {
        echo "Pecahan harus dibersihkan dengan alat pelindung";
    }
    elseif ($tingkat_kerusakan == "retak sedang") {
        echo "Gelas harus dibuang agar tidak membahayakan";
    }
    elseif ($tingkat_kerusakan == "retak ringan") {
        echo "Gelas sebaiknya tidak digunakan untuk minuman panas";
    }
    else {
        echo "Tingkat kerusakan gelas kaca tipis tidak dikenali";
    }
}
elseif ($jenis_gelas == "tebal") {
    if ($tingkat_kerusakan ==  "pecah parah") {
        echo "Pecahan harus segera dibersihkan dengan sapu dan pengki";
    }
    elseif ($tingkat_kerusakan == "retak sedang") {
        echo "Gelas tidak disarankan untuk digunakan";
    }
    elseif ($tingkat_kerusakan =="retak ringan") {
        echo "Gelas masih bisa digunakan dengan hati-hati";
    }
    else {
        echo "Tingkat kerusakan gelas kaca tebal tidak dikenali";
    }
}
else  {
    echo "Jenis gelas kaca tidak dikenali";
}

echo "<br><br>";
echo "<b>6. Pengkondisian dengan syarat DAN</b><br>";
$kondisi_gelas = "pecah";
$lokasi = "dapur";
if ($kondisi_gelas == "pecah" AND $lokasi == "dapur") {
    echo "Pecahan harus segera dibersihkan agar tidak melukai orang";
}
elseif ($kondisi_gelas == "pecah" AND $lokasi == "ruang tamu") {
    echo "Pecahan harus disapu dan dibuang ke tempat sampah kaca";
}
elseif ($kondisi_gelas == "tidak pecah" AND $lokasi == "dapur") {
    echo "Gelas dapat dicuci sebelum digunakan kembali";
}
elseif ($kondisi_gelas == "tidak pecah" AND $lokasi == "ruang tamu") {
    echo "Gelas dapat disimpan kembali ke rak";
}
else {
    echo "Tindakan dilakukan sesuai kondisi yang ada";
}

echo "<br><br>";
echo "<b>7. Pengkondisian dengan syarat ATAU</b><br>";
$lokasi = "dapur";
$kondisi_gelas = "pecah";
if ($lokasi == "dapur" OR $lokasi == "ruang tamu" OR $lokasi == "kamar") {
    echo "Gelas harus diperiksa apakah pecah atau tidak";
}
echo "<br";
if ($kondisi_gelas == "pecah" AND ($lokasi == "dapur" OR $lokasi == "ruang tamu" OR $lokasi == "kamar")) {
    echo "Pecahan gelas harus segera dibersihkan agar tidak melukai orang";
}

?>
</body>
</html>