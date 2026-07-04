<?php
include_once("../config/Class_Karyawan.php");
$db = new Class_Karyawan();
include_once("../config/config.php");

$aksi = $_GET["aksi"];

// ===========================================================================================
// KARYAWAN BARU
// ===========================================================================================

if ($aksi == "tambah") {

    $kode_karyawan = $_POST['kode_karyawan'];
    $nama_karyawan = $_POST['nama_karyawan'];
    $alamat_karyawan = $_POST['alamat_karyawan'];
    $telp_karyawan = $_POST['telp_karyawan'];
    $ruangan = $_POST['ruangan'];
    $divisi = $_POST['divisi'];
    $username = $_POST['username'];
    $password = base64_encode(md5($_POST['password'], true)); // Enkripsi password

    $db->input_karyawan($kode_karyawan, $nama_karyawan, $alamat_karyawan, $telp_karyawan, $ruangan, $divisi, $username, $password);

    echo "<script>alert('Data Karyawan berhasil ditambahkan'); window.location.href='../karyawan.php';</script>";
}
if ($aksi == "update") {

    $kode_karyawan = $_POST['kode_karyawan'];
    $nama_karyawan = $_POST['nama_karyawan'];
    $alamat_karyawan = $_POST['alamat_karyawan'];
    $telp_karyawan = $_POST['telp_karyawan'];
    $ruangan = $_POST['ruangan'];
    $divisi = $_POST['divisi'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    $db->update($nama_karyawan, $alamat_karyawan, $telp_karyawan, $ruangan, $divisi, $username, $password, $kode_karyawan);
    echo "<script>alert('Data Karyawan berhasil diubah'); window.location.href='../karyawan.php';</script>";
}
