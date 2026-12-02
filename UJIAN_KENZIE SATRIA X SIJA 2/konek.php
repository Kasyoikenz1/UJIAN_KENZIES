<?php

$host = "localhost";
$user = "root";
$pass = "";
$database = "ujian_kenzies";

$connect = mysqli_connect ($host,$user,$pass,$database);

if(!$connect) {
    die("Belum bisa terkoneksi" . mysqli_connect_error());
}

echo "Data base berhasil terkoneksi";

?>
