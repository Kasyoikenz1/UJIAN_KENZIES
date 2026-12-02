<?php
$host = "localhost";
$user = "root";
$pass = "";
$database = "ujian_kenzies";

$connect = mysqli_connect($host,$user,$pass,$database);

if (!$connect) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
$User = $User ?? ($_POST['User'] ?? '');
$Password = $Password ?? ($_POST['Password'] ?? '');
$Status = $Status ?? ($_POST['Status'] ?? '');


$stmt = mysqli_prepare (
    $connect, "INSERT INTO Login_user (User, Password, Status) VALUES (?, ?, ?)"

);


if(!$stmt) {
    die("Query belum berhasil di siapkan". mysqli_error($connect));
}

  
mysqli_stmt_bind_param($stmt, "sss", $User, $Password, $Status);


if (mysqli_stmt_execute($stmt)) {
    echo "<br> Data sudah berhasil di simpan!!";
} else {
    echo "Data gagal disimpan". mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
mysqli_close($connect);

?>