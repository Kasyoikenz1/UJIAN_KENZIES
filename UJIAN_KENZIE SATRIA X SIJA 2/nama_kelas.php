<?php

    $kode = $kompetensi = $nis = $nama = $tahun_angkatan = $file_foto = "";
    $kodeErr = $kompetensiErr = $nisErr = $namaErr = $tahun_angkatanErr = $file_fotoErr = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        if (empty($_POST['kode'])) {
            $kodeErr = "kode belum di isi";
        } else {
            $kode = test_input($_POST['kode']);
        }

        if (empty($_POST['kompetensi'])) {
            $kompetensiErr = "kompetensi belum di isi";
        } else {
            $kompetensi = test_input($_POST['kompetensi']);
        }

        if (empty($_POST['nis'])) {
            $nisErr = "nis belum di isi";
        } else {
            $nis = test_input($_POST['nis']);
        }

        if (empty($_POST['nama'])) {
            $namaErr = "nama belum di isi";
        } else {
            $nama = test_input($_POST['nama']);
        }

        if (empty($_POST['tahun_angkatan'])) {
            $tahun_angkatanErr = "tahun angkatan belum di isi";
        } else {
            $tahun_angkatan = test_input($_POST['tahun_angkatan']);
        }

        if (empty($_FILES['file_foto']['name'])) {
            $file_fotoErr = "file foto belum di isi";
        } else {

            if (!is_dir("uploads")) {
                mkdir("uploads", 0777, true);
            }

            $file_foto = basename($_FILES['file_foto']['name']);

            if (move_uploaded_file($_FILES['file_foto']['tmp_name'], "uploads/" . $file_foto)) {
                $file_fotoErr = "";
            } else {
                $file_fotoErr = "foto gagal di upload";
                $file_foto = "";
            }
        }

        if ($kode && $kompetensi && $nis && $nama && $tahun_angkatan && $file_foto) {
            isrt($kode, $kompetensi, $nis, $nama, $tahun_angkatan, $file_foto);
        }
    }

    function test_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    function isrt($kode, $kompetensi, $nis, $nama, $tahun_angkatan, $file_foto) {
        include "nama_kelas2.php";
    }

?>

<form method="POST" action="" enctype="multipart/form-data">

    Kode: <input type="text" name="kode">
    <?php echo $kodeErr; ?>
    <br><br>

    Kompetensi: <input type="text" name="kompetensi">
    <?php echo $kompetensiErr; ?>
    <br><br>

    NIS: <input type="text" name="nis">
    <?php echo $nisErr; ?>
    <br><br>

    Nama: <input type="text" name="nama">
    <?php echo $namaErr; ?>
    <br><br>

    Tahun Angkatan: <input type="text" name="tahun_angkatan">
    <?php echo $tahun_angkatanErr; ?>
    <br><br>

    File Foto: <input type="file" name="file_foto">
    <?php echo $file_fotoErr; ?>
    <br><br>

    <input type="submit" name="submit" value="submit">

</form>

<?php

    echo "<h2>Your Input:</h2>";
    echo $kode;
    echo "<br>";
    echo $kompetensi;
    echo "<br>";
    echo $nis;
    echo "<br>";
    echo $nama;
    echo "<br>";
    echo $tahun_angkatan;
    echo "<br>";
    echo $file_foto;
    echo "<br>";

?>