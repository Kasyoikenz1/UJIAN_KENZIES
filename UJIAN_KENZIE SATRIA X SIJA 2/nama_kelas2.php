
<?php

    $conn = mysqli_connect("localhost", "root", "", "ujian_kenzies");

    if (!$conn) {
        die("Koneksi gagal: " . mysqli_connect_error());
    }

    $sql = "INSERT INTO nama_kelas (kode, kompetensi, nis, nama, tahun_angkatan, file_foto)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("Query gagal: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "ssssss", $kode, $kompetensi, $nis, $nama, $tahun_angkatan, $file_foto);

    if (mysqli_stmt_execute($stmt)) {
        echo "<p>Data berhasil dimasukkan ke database!</p>";
    } else {
        echo "<p>Data gagal dimasukkan: " . mysqli_stmt_error($stmt) . "</p>";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

?>
