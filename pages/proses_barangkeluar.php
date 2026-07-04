<?php
include_once("../config/config.php"); // Pastikan koneksi database sudah aktif
include("../fungsi/nomatsupplier.php");
include_once("../config/Class_BarangKeluar.php");
include_once("../config/Class_Karyawan.php");

$db = new Class_BarangKeluar();
$kr = new Class_Karyawan();

$aksi = isset($_GET["aksi"]) ? $_GET["aksi"] : "";

// ===========================================================================================
// BARANG KELUAR BARU
// ===========================================================================================
if ($aksi === "tambahbarangkeluar") {
    if (
        isset(
            $_POST['id_keluarbarang'],
            $_POST['kode_keluar'],
            $_POST['kode_barang'],
            $_POST['nama_barang'],
            $_POST['tgl_keluar'],
            $_POST['jumlah_keluar'],
            $_POST['penerima']
        )
    ) {
        $id_keluarbarang = $_POST['id_keluarbarang'];
        $kode_keluar = $_POST['kode_keluar'];
        $kode_barang = $_POST['kode_barang'];
        $nama_barang = $_POST['nama_barang'];
        $tgl_keluar = $_POST['tgl_keluar'];
        $jumlah_keluar = $_POST['jumlah_keluar'];
        $penerima = $_POST['penerima'];

        session_start();
        $role = isset($_SESSION['level']) ? $_SESSION['level'] : "user"; // Default ke "user" jika tidak ada sesi

        // Tentukan status berdasarkan peran
        $status = ($role === "admin") ? "Disetujui" : "Belum Dikonfirmasi";

        $result = $db->input_barangkeluar(
            $id_keluarbarang,
            $kode_keluar,
            $kode_barang,
            $nama_barang,
            $tgl_keluar,
            $jumlah_keluar,
            $penerima,
            $status
        );

        if ($result) {
            echo "<script>alert('Data Barang Keluar berhasil ditambahkan'); window.location.href='../index.php?page=barangkeluar';</script>";
        } else {
            echo "<script>alert('Gagal menambahkan data!'); window.location.href='../index.php?page=barangkeluar';</script>";
        }
    } else {
        echo "<script>alert('Semua field harus diisi!'); window.location.href='../index.php?page=barangkeluar';</script>";
    }
}

// ===========================================================================================
// UPDATE BARANG KELUAR
// ===========================================================================================
if ($aksi === "updatebarangkeluar") {
    if (
        isset(
            $_POST['idkeluarbarang'],
            $_POST['nama_barang'],
            $_POST['tgl_keluar'],
            $_POST['jumlah_keluar'],
            $_POST['penerima'],
            $_POST['status']
        )
    ) {
        $id_keluarbarang = $_POST['idkeluarbarang'];
        $nama_barang = $_POST['nama_barang'];
        $tgl_keluar = $_POST['tgl_keluar'];
        $jumlah_keluar = $_POST['jumlah_keluar'];
        $penerima = $_POST['penerima'];
        $status = $_POST['status'];

        // Pastikan koneksi database tersedia
        if (!$conn) {
            die("Koneksi database gagal!");
        }

        // Ambil kode_barang berdasarkan nama_barang
        $kdbarang = mysqli_query($conn, "SELECT kode_barang FROM tbl_barang WHERE nama_barang='" . mysqli_real_escape_string($conn, $nama_barang) . "'");
        $skodebrg = mysqli_fetch_array($kdbarang);
        if (!$skodebrg) {
            echo "<script>alert('Barang tidak ditemukan!'); window.location.href='../barangkeluar.php';</script>";
            exit;
        }
        $kode_barang = $skodebrg["kode_barang"];

        // Ambil data lama dari tbl_keluarbarang
        $keluar = mysqli_query($conn, "SELECT jumlah_keluar, status FROM tbl_keluarbarang WHERE idkeluarbarang='" . mysqli_real_escape_string($conn, $id_keluarbarang) . "'");
        $skeluar = mysqli_fetch_array($keluar);
        if (!$skeluar) {
            echo "<script>alert('Data jumlah keluar tidak ditemukan!'); window.location.href='../barangkeluar.php';</script>";
            exit;
        }
        $jmlh_keluar_lama = $skeluar["jumlah_keluar"];
        $status_lama = $skeluar["status"];

        // Ambil data stok
        $stok = mysqli_query($conn, "SELECT * FROM tbl_stok WHERE kode_barang ='" . mysqli_real_escape_string($conn, $kode_barang) . "'");
        $tmpstok = mysqli_fetch_array($stok);
        if (!$tmpstok) {
            echo "<script>alert('Data stok tidak ditemukan!'); window.location.href='../barangkeluar.php';</script>";
            exit;
        }

        $jml_barang = $tmpstok["jml_barangmasuk"];
        $jml_barangkeluar = $tmpstok["jml_barangkeluar"];
        $total = $tmpstok["total_barang"];

        // Panggil method update_barangkeluar
        $update_result = $db->update_barangkeluar(
            $kode_barang,
            $nama_barang,
            $tgl_keluar,
            $jumlah_keluar,
            $total,
            $id_keluarbarang,
            $jmlh_keluar_lama,
            $total,
            $penerima,
            $status,
            $status_lama
        );

        if ($update_result) {
            echo "<script>alert('Data Barang Keluar berhasil diubah'); window.location.href='../barangkeluar.php';</script>";
        } else {
            echo "<script>alert('Gagal memperbarui data!'); window.location.href='../barangkeluar.php';</script>";
        }
    } else {
        echo "<script>alert('Semua field harus diisi!'); window.location.href='../barangkeluar.php';</script>";
    }
}
