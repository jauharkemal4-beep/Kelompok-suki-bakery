<?php
include('koneksi.php');

$nim      = trim($_POST['nim']);
$nama     = trim($_POST['nama']);
$gender   = $_POST['gender'];
$notelp   = trim($_POST['notelp']);
$email    = trim($_POST['email']);
$kelas    = trim($_POST['kelas']);
$prodi    = trim($_POST['prodi']);
$alamat   = trim($_POST['alamat']);
$password = md5($_POST['password']); // md5 agar cocok dengan ceklogin.php

// Cek apakah NIM sudah terdaftar
$cek = $conn->prepare("SELECT id FROM anggota WHERE nim = ?");
$cek->bind_param("s", $nim);
$cek->execute();
$cek->store_result();

if ($cek->num_rows > 0) {
    echo "<script>alert('NIM sudah terdaftar!'); window.location='../registrasi.php';</script>";
    $cek->close();
    $conn->close();
    exit;
}
$cek->close();

// Simpan data anggota baru
$stmt = $conn->prepare(
    "INSERT INTO anggota (nim, nama, gender, notelp, email, kelas, prodi, alamat, password)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
);
$stmt->bind_param("sssssssss", $nim, $nama, $gender, $notelp, $email, $kelas, $prodi, $alamat, $password);

if ($stmt->execute()) {
    echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='../login.php';</script>";
} else {
    echo "<script>alert('Registrasi gagal, coba lagi.'); window.location='../registrasi.php';</script>";
}

$stmt->close();
$conn->close();
?>
