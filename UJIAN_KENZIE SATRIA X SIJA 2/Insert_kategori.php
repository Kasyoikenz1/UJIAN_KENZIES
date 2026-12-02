<?php
$host = "localhost";
$user = "root";
$pass = "";
$database = "ujian_kenzies";

$connect = mysqli_connect($host,$user,$pass,$database);

if (!$connect) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
$Kode = $Kode ?? ($_POST['kode'] ?? '');
$Kom = $Kom ?? ($_POST['kompetensi'] ?? '');


$stmt = mysqli_prepare (
    $connect, "INSERT INTO kategori_kelompok (kode, kompetensi) VALUES (?, ?)"

);


if(!$stmt) {
    die("Query belum berhasil di siapkan". mysqli_error($connect));
}

  
mysqli_stmt_bind_param($stmt, "ss", $Kode, $Kom);


if (mysqli_stmt_execute($stmt)) {
    echo "<br> Data sudah berhasil di simpan!!";
} else {
    echo "Data gagal disimpan". mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
mysqli_close($connect);

?>