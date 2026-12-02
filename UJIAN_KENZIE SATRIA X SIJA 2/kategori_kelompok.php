
<?php

$kode = $kompetensi = "";
$kodeErr = $kompetensiErr = "";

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

    if ($kode && $kompetensi) {
        isrt($kode, $kompetensi);
    }
}

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function isrt($kode, $kompetensi) {
    include "Insert_kategori.php";
}

?>

<form method="POST" action="">

    Kode:
    <input type="text" name="kode" value="<?php echo $kode; ?>">
    <span><?php echo $kodeErr; ?></span>

    <br><br>

    Kompetensi:
    <input type="text" name="kompetensi" value="<?php echo $kompetensi; ?>">
    <span><?php echo $kompetensiErr; ?></span>

    <br><br>

    <input type="submit" name="submit" value="submit">

</form>
