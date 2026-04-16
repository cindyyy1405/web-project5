<!DOCTYPE html>
<html>
<head>
    <title>Sistem Penilaian Kredit</title>
</head>
<body>

<h2>Form Pengajuan Kredit</h2>

<form method="POST">
    Nama: <input type="text" name="nama"><br><br>

    Usia: <input type="number" name="usia"><br><br>

    Penghasilan: <input type="number" name="penghasilan"><br><br>

    Pekerjaan:
    <select name="pekerjaan">
        <option value="">--Pilih--</option>
        <option value="tetap">Tetap</option>
        <option value="kontrak">Kontrak</option>
        <option value="freelance">Freelance</option>
    </select><br><br>

    Tanggungan: <input type="number" name="tanggungan"><br><br>

    Riwayat Kredit:
    <select name="riwayat">
        <option value="">--Pilih--</option>
        <option value="lancar">Lancar</option>
        <option value="macet">Macet</option>
    </select><br><br>

    Pinjaman: <input type="number" name="pinjaman"><br><br>

    <button type="submit" name="submit">Proses</button>
</form>

<hr>

<?php
if (isset($_POST['submit'])) {

    $nama = $_POST['nama'];
    $usia = $_POST['usia'];
    $penghasilan = $_POST['penghasilan'];
    $pekerjaan = $_POST['pekerjaan'];
    $tanggungan = $_POST['tanggungan'];
    $riwayat = $_POST['riwayat'];
    $pinjaman = $_POST['pinjaman'];

    // VALIDASI DATA
    if ($nama == "" || $usia == "" || $penghasilan == "" || $pekerjaan == "" || $tanggungan == "" || $riwayat == "" || $pinjaman == "") {
        echo "<b>Data tidak lengkap</b>";
    }
    elseif ($usia < 18 || $penghasilan <= 0) {
        echo "<b>Data tidak valid</b>";
    }
    else {

        // PENOLAKAN OTOMATIS
        if ($usia < 21 || $riwayat == "macet") {
            $status = "Ditolak";
            $alasan = "Usia kurang dari 21 atau riwayat kredit macet";
        } 
        else {

            // HITUNG RASIO
            $rasio = $pinjaman / $penghasilan;

            // KEPUTUSAN
            if ($pekerjaan == "tetap") {

                if ($rasio <= 0.3 && $tanggungan <= 3) {
                    $status = "Diterima";
                    $alasan = "Memenuhi syarat pekerjaan tetap";
                } else {
                    $status = "Ditolak";
                    $alasan = "Tidak memenuhi syarat pekerjaan tetap";
                }

            } 
            elseif ($pekerjaan == "kontrak" || $pekerjaan == "freelance") {

                if ($rasio <= 0.5 && $tanggungan <= 5) {
                    $status = "Dipertimbangkan";
                    $alasan = "Masih dalam batas toleransi";
                } else {
                    $status = "Ditolak";
                    $alasan = "Risiko terlalu tinggi";
                }

            }
        }

        // PRIORITAS
        if ($penghasilan > 15000000) {
            $prioritas = "Prioritas Tinggi";
        } else {
            $prioritas = "Normal";
        }

        // OUTPUT
        echo "<h3>Hasil:</h3>";
        echo "Nama: " . $nama . "<br>";
        echo "Status: " . $status . "<br>";
        echo "Alasan: " . $alasan . "<br>";

        if (isset($rasio)) {
            echo "Rasio: " . number_format($rasio, 2) . "<br>";
        }

        echo "Prioritas: " . $prioritas . "<br>";
    }
}
?>

</body>
</html>