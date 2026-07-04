<?php
include_once("../config/config.php"); // Pastikan koneksi database sudah aktif
include("../fungsi/nomatsupplier.php");
include_once("../config/Class_BarangMasuk.php");
include_once("../config/Class_Supplier.php");
$db = new Class_BarangMasuk();

$aksi = $_GET["aksi"];

// ===========================================================================================
// BARANG MASUK BARU
// ===========================================================================================

if ($aksi === "tambahbarangmasuk") {

    // Tangkap data dari form
    $id_masukbarang = $_POST['id_masukbarang'];
    $kode_barang = $_POST['kode_barang'];
    $nama_barang = $_POST['nama_barang'];
    $tgl_masuk = $_POST['tgl_masuk'];
    $jumlah_masuk = $_POST['jumlah_masuk'];
    $sumber_dana = $_POST['sumber_dana'];
    $harga = $_POST['harga'];
    $jenis_brg = $_POST['jenis_brg'];
    $satuan = $_POST['satuan'];

    $role = $_SESSION['level']; // Ambil peran pengguna dari sesi login
    // Tentukan status berdasarkan peran
    $status = ($role === "admin") ? "Disetujui" : "Belum Dikonfirmasi";
    // Panggil fungsi input




    $result = $db->input_barangmasuk(
        $id_masukbarang,
        $kode_barang,
        $nama_barang,
        $tgl_masuk,
        $jumlah_masuk,
        $sumber_dana,
        $harga,
        $status, // Tambahkan status
        $jenis_brg,
        $satuan
    );

    echo "<script>alert('Data Barang Masuk berhasil ditambahkan'); window.location.href='../index.php?page=barangmasuk';</script>";
}


// ===========================================================================================
// UPDATE BARANG MASUK
// ===========================================================================================
if ($aksi == "updatebarangmasuk") {
    $id_masukbarang = $_POST['id_masukbarang'];
    $nama_barang = $_POST['nama_barang'];
    $tgl_masuk = $_POST['tgl_masuk'];
    $jumlah_masuk = $_POST['jumlah_masuk'];
    $sumber_dana = $_POST['sumber_dana'];
    $harga = $_POST['harga'];
    $status = $_POST['status'];
    $jenis_brg = $_POST['jenis_brg'];
    $satuan = $_POST['satuan'];

    $kdbarang = mysqli_query($conn, "SELECT kode_barang FROM tbl_barang WHERE nama_barang='$nama_barang'");
    $skodebrg = mysqli_fetch_array($kdbarang);
    if (!$skodebrg) {
        echo "<script>alert('Barang tidak ditemukan!'); window.location.href='../barangmasuk.php';</script>";
        exit;
    }
    $kode_barang = $skodebrg["kode_barang"];

    $masuk = mysqli_query($conn, "SELECT jumlah_masuk FROM tbl_masukbarang WHERE id_masukbarang='$id_masukbarang'");
    $smasuk = mysqli_fetch_array($masuk);
    if (!$smasuk) {
        echo "<script>alert('Data jumlah masuk tidak ditemukan!'); window.location.href='../barangmasuk.php';</script>";
        exit;
    }
    $jmlh_masuk_lama = $smasuk["jumlah_masuk"];

    $stok = mysqli_query($conn, "SELECT jml_barangmasuk, jml_barangkeluar, total_barang FROM tbl_stok WHERE kode_barang='$kode_barang'");
    $tmpstok = mysqli_fetch_array($stok);
    if (!$tmpstok) {
        echo "<script>alert('Data stok tidak ditemukan!'); window.location.href='../barangmasuk.php';</script>";
        exit;
    }

    $jml_barang = $tmpstok["jml_barangmasuk"];
    $jml_barangkeluar = $tmpstok["jml_barangkeluar"];
    $total = $tmpstok["total_barang"];

    if ($status == "Disetujui") {
        $jml_barangmasuk = $jumlah_masuk + $jml_barang;
        $totalbarang = $jumlah_masuk + $total - $jmlh_masuk_lama;
    } else {
        // Jika Ditolak, kembalikan stok ke nilai sebelumnya
        $jml_barangmasuk = $jml_barang - $jmlh_masuk_lama;
        $totalbarang = $total - $jmlh_masuk_lama;
    }

    $totjumlah_barang = $totalbarang - $jml_barangkeluar;

    // Update Data Barang Masuk dan Stok
    $db->update_barangmasuk($kode_barang, $nama_barang, $tgl_masuk, $jumlah_masuk, $totalbarang, $id_masukbarang, $jmlh_masuk_lama, $total, $sumber_dana, $harga, $status, $jenis_brg, $satuan);

    echo "<script>alert('Data Barang Masuk berhasil diubah'); window.location.href='../barangmasuk.php';</script>";
}
