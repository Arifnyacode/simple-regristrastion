<?php
include 'config/db_koneksi.php';
$nisn = $_POST['nisn'];
$nama = $_POST['nama'];
$asal_sekolah = $_POST['asal_sekolah'];
$jurusan = $_POST['jurusan'];

$foto = $_FILES['foto']['name'];
$tmp = $_FILES['foto']['tmp_name'];
$foto_baru = date('YmdHis') . '_' . $foto;
$path = "uploads/" . $foto_baru;

if (move_uploaded_file($tmp, $path)) {
    $sql = "INSERT INTO pendaftar (nisn, nama_lengkap, asal_sekolah, id_jurusan, foto_path) VALUES ('$nisn', '$nama', '$asal_sekolah', '$jurusan', '$foto_baru')";
    $result = mysqli_query($koneksi, $sql);
    if ($result) {
        echo "<script>alert('Pendaftaran berhasil!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($koneksi) . "'); window.location.href='index.php';</script>";
    }
} else {
    echo "<script>alert('Gagal mengunggah foto.'); window.location.href='index.php';</script>";
}


?>