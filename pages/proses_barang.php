<?php
include_once("../config/Class_Barang.php");
$db = new Class_Barang();
include_once("../config/config.php");


$aksi = $_GET["aksi"];

// ===========================================================================================
// BARANG BARU
// ===========================================================================================
if ($aksi === "tambah") {
    // Validasi input
    $kode_barang = $_POST["kode_barang"];
    $nama_barang = $_POST["nama_barang"];
    $spesifikasi = $_POST["spesifikasi"];
    $lokasi_barang = $_POST["lokasi_barang"];
    $kategori = $_POST["kategori"];
    $kondisi = $_POST["kondisi"];
    $jenis_barang = $_POST["jenis_brg"];
    $keterangan = $_POST["keterangan"];


    if (empty($kode_barang) || empty($nama_barang)) {
        echo "<script>alert('Kode barang dan nama barang wajib diisi!'); history.back();</script>";
        exit;
    }

    $db->input_barangbaru($kode_barang, $nama_barang, $spesifikasi, $lokasi_barang, $kategori, $kondisi, $jenis_barang, $keterangan);
    echo "<script>alert('Data barang tersimpan'); window.location.href='../index.php?page=databarang';</script>";
}

if ($aksi == "updatebarang") {
    // Ambil data dari form
    $kode_barang = $_POST["kode_barang"];
    $nama_barang = $_POST["nama_barang"];
    $spesifikasi = $_POST["spesifikasi"];
    $lokasi_barang = $_POST["lokasi_barang"];
    $kategori = $_POST["kategori"];
    $kondisi = $_POST["kondisi"];
    $jenis_barang = $_POST["jenis_brg"];
    $keterangan = $_POST["keterangan"];

    // Validasi input untuk mencegah SQL Injection
    if (empty($kode_barang) || empty($nama_barang) || empty($spesifikasi) || empty($lokasi_barang) || empty($kategori) || empty($kondisi) || empty($jenis_barang) || empty($keterangan)) {
        echo "<script>alert('Semua field wajib diisi!'); window.history.back();</script>";
        exit;
    }

    // Proses update data
    $update_status = $db->update_barang($kode_barang, $nama_barang, $spesifikasi, $lokasi_barang, $kategori, $kondisi, $jenis_barang, $keterangan);

    // Cek apakah query berhasil
    if ($update_status) {
        echo "<script>alert('Data berhasil diubah'); window.location.href='../index.php?page=databarang';</script>";
    } else {
        echo "<script>alert('Data gagal diubah. Periksa kembali data yang dimasukkan!'); window.history.back();</script>";
    }
}

// ===========================================================================================
// BARANG MASUK
// ===========================================================================================
else if ($aksi === "tambahbarangmasuk") {
    $kode_barang = $_POST['kode_barang'] ?? '';
    $nama_barang = $_POST['nama_barang'] ?? '';
    $jumlah_masuk = (int)($_POST['jumlah_masuk'] ?? 0);

    if (empty($kode_barang) || empty($nama_barang) || $jumlah_masuk <= 0) {
        echo "<script>alert('Kode barang, nama barang, dan jumlah barang masuk wajib diisi dengan benar!'); history.back();</script>";
        exit;
    }

    // Periksa apakah kode barang sudah ada di stok
    $query_stok = $conn->prepare("SELECT * FROM tbl_stok WHERE kode_barang = ?");
    $query_stok->bind_param("s", $kode_barang);
    $query_stok->execute();
    $stok = $query_stok->get_result()->fetch_assoc();

    if ($stok) {
        // Jika barang sudah ada, perbarui data stok
        $jml_barangmasuk = $stok['jml_barangmasuk'] + $jumlah_masuk;
        $total_barang = $jml_barangmasuk - $stok['jml_barangpinjam'] - $stok['jml_barangkeluar'];

        $update_stok = $conn->prepare("UPDATE tbl_stok SET jml_barangmasuk = ?, total_barang = ? WHERE kode_barang = ?");
        $update_stok->bind_param("iis", $jml_barangmasuk, $total_barang, $kode_barang);
        if (!$update_stok->execute()) {
            die("Error saat memperbarui data stok: " . $conn->error);
        }
    } else {
        // Jika barang baru, tambahkan ke stok
        $insert_stok = $conn->prepare("INSERT INTO tbl_stok (kode_barang, nama_barang, jml_barangmasuk, jml_barangpinjam, jml_barangkeluar, total_barang) 
            VALUES (?, ?, ?, 0, 0, ?)");
        $insert_stok->bind_param("ssii", $kode_barang, $nama_barang, $jumlah_masuk, $jumlah_masuk);
        if (!$insert_stok->execute()) {
            die("Error saat menyimpan data stok: " . $conn->error);
        }
    }

    echo "<script>alert('Barang masuk berhasil ditambahkan'); window.location.href='../index.php?page=inputbarangmasuk';</script>";
}

// ===========================================================================================
// PINJAM BARANG
// ===========================================================================================
else if ($aksi === "tambahdatapinjam") {
    $no_pinjam = $_POST["no_pinjam"] ?? '';
    $tgl_pinjam = $_POST["tgl_pinjam"] ?? '';
    $nama_barang = $_POST["nama_barang"] ?? '';
    $tgl_kembali = $_POST["tgl_kembali"] ?? '';
    $jumlah_pinjam = (int)($_POST["jumlah_pinjam"] ?? 0);
    $nama_peminjam = $_POST["nama_peminjam"] ?? '';
    $keterangan = $_POST["keterangan"] ?? 'Belum Dikonfirmasi';
    $kondisi = $_POST["kondisi"] ?? '';




    if (empty($no_pinjam) || empty($tgl_pinjam) || empty($nama_barang) || $jumlah_pinjam <= 0 || empty($nama_peminjam)) {
        echo "<script>alert('Data peminjaman tidak lengkap!'); history.back();</script>";
        exit;
    }

    // Ambil data barang
    $query_barang = $conn->prepare("SELECT kode_barang FROM tbl_barang WHERE nama_barang = ?");
    $query_barang->bind_param("s", $nama_barang);
    $query_barang->execute();
    $result_barang = $query_barang->get_result();
    $kode_barang = $result_barang->fetch_assoc()['kode_barang'] ?? null;

    if (!$kode_barang) {
        echo "<script>alert('Barang tidak ditemukan!'); history.back();</script>";
        exit;
    }

    // Cek stok barang
    $query_stok = $conn->prepare("SELECT jml_barangkeluar, total_barang FROM tbl_stok WHERE kode_barang = ?");
    $query_stok->bind_param("s", $kode_barang);
    $query_stok->execute();
    $stok_data = $query_stok->get_result()->fetch_assoc();

    $total_barang = $stok_data['total_barang'];
    $barang_keluar = $stok_data['jml_barangkeluar'];

    if ($jumlah_pinjam > $total_barang) {
        echo "<script>alert('Stok tidak mencukupi! Hanya tersedia $total_barang.'); history.back();</script>";
        exit;
    }

    // Perbarui stok
    $stok_tersisa = $total_barang - $jumlah_pinjam;
    $barang_keluar += $jumlah_pinjam;

    $tanggal = date('Y-m-d');

    $update_stok = $conn->prepare("UPDATE tbl_stok SET total_barang = ?, jml_barangkeluar = ?, tanggal = ? WHERE kode_barang = ?");
    $update_stok->bind_param("iisi", $stok_tersisa, $barang_keluar, $tanggal, $kode_barang);
    $update_stok->execute();

    $db->input_datapeminjaman($no_pinjam, $tgl_pinjam, $kode_barang, $nama_barang, $jumlah_pinjam, $nama_peminjam, $tgl_kembali, $keterangan, $stok_tersisa, $barang_keluar);
    echo "<script>alert('Peminjaman berhasil'); window.location.href='../index.php?page=peminjaman';</script>";
}
// kembalibarang

elseif ($aksi === "kembalibarang") {

    $no_pinjam = $_POST['no_pinjam'];
    $status = "sudah dikembalikan";

    // Ambil data dari tbl_pinjam berdasarkan nomor pinjam
    $query = "SELECT kode_barang, jumlah_pinjam FROM tbl_pinjam WHERE nomor_pinjam = '$no_pinjam'";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);

    if ($data) {
        $kode_barang = $data['kode_barang'];
        $jumlah_pinjam = $data['jumlah_pinjam'];

        // Hapus data dari tbl_keluarbarang berdasarkan no_pinjam
        $delete_query = "DELETE FROM tbl_keluarbarang WHERE no_pinjam = '$no_pinjam'";
        mysqli_query($conn, $delete_query);

        $tanggal = date('Y-m-d');
        // Update jumlah barang keluar di tbl_stok
        $update_query = "UPDATE tbl_stok SET jml_barangkeluar = jml_barangkeluar - $jumlah_pinjam , total_barang = total_barang + $jumlah_pinjam , tanggal = '$tanggal' WHERE kode_barang = '$kode_barang'";
        mysqli_query($conn, $update_query);

        // Update status di tbl_pinjam
        $update_status_query = "UPDATE tbl_pinjam SET keterangan = '$status' WHERE nomor_pinjam = '$no_pinjam'";
        mysqli_query($conn, $update_status_query);

        echo "<script>alert('Barang berhasil dikembalikan'); window.location='../index.php?page=peminjaman';</script>";
    } else {
        echo "<script>alert('Data tidak ditemukan'); window.location='../index.php?page=peminjaman';</script>";
    }
} elseif ($aksi === "updatepeminjaman") {
    $no_pinjam = $_POST['no_pinjam'];
    $status = $_POST['status'];

    // Ambil data dari tbl_pinjam berdasarkan nomor pinjam
    $query = "SELECT kode_barang, jumlah_pinjam FROM tbl_pinjam WHERE nomor_pinjam = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $no_pinjam);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($data) {
        $kode_barang = $data['kode_barang'];
        $jumlah_pinjam = $data['jumlah_pinjam'];
        $tanggal = date('Y-m-d');

        if ($status == "Sudah dikembalikan") {
            // Hapus data dari tbl_keluarbarang berdasarkan nomor pinjam
            $delete_query = "DELETE FROM tbl_keluarbarang WHERE no_pinjam = ?";
            $stmt_delete = mysqli_prepare($conn, $delete_query);
            mysqli_stmt_bind_param($stmt_delete, "s", $no_pinjam);
            mysqli_stmt_execute($stmt_delete);
            mysqli_stmt_close($stmt_delete);

            // Update jumlah barang keluar di tbl_stok
            $update_stok_query = "UPDATE tbl_stok 
                                  SET jml_barangkeluar = jml_barangkeluar - ?, 
                                      total_barang = total_barang + ?, 
                                      tanggal = ?
                                  WHERE kode_barang = ?";
            $stmt_update_stok = mysqli_prepare($conn, $update_stok_query);
            mysqli_stmt_bind_param($stmt_update_stok, "iiss", $jumlah_pinjam, $jumlah_pinjam, $tanggal, $kode_barang);
            mysqli_stmt_execute($stmt_update_stok);
            mysqli_stmt_close($stmt_update_stok);
        } elseif ($status == "Ditolak") {
            // Jika Ditolak, stok barang dikembalikan
            $update_stok_query = "UPDATE tbl_stok 
                                  SET total_barang = total_barang + ?, 
                                      tanggal = ?
                                  WHERE kode_barang = ?";
            $stmt_update_stok = mysqli_prepare($conn, $update_stok_query);
            mysqli_stmt_bind_param($stmt_update_stok, "iss", $jumlah_pinjam, $tanggal, $kode_barang);
            mysqli_stmt_execute($stmt_update_stok);
            mysqli_stmt_close($stmt_update_stok);
        }

        // Update status di tbl_pinjam
        $update_status_query = "UPDATE tbl_pinjam SET keterangan = ? WHERE nomor_pinjam = ?";
        $stmt_update_status = mysqli_prepare($conn, $update_status_query);
        mysqli_stmt_bind_param($stmt_update_status, "ss", $status, $no_pinjam);
        mysqli_stmt_execute($stmt_update_status);
        mysqli_stmt_close($stmt_update_status);

        echo "<script>alert('Status peminjaman diperbarui menjadi $status'); window.location='../index.php?page=peminjaman';</script>";
    } else {
        echo "<script>alert('Data tidak ditemukan'); window.location='../index.php?page=peminjaman';</script>";
    }
}



// permintaan
if ($aksi === "tambahdatapermintaan") {
    // Ambil data dari form
    $kode_barang = $_POST['kode_barang'];
    $nama_barang = $_POST['nama_barang'];
    $nama_karyawan = $_POST['nama_karyawan'];
    $jumlah_permintaan = $_POST['jumlah_permintaan'];
    $tanggal = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];

    $role = $_SESSION['level'];
    $status = ($role === "admin") ? "Disetujui" : "Belum Dikonfirmasi";

    // Validasi input
    if (empty($kode_barang) || empty($nama_barang) || empty($nama_karyawan) || empty($jumlah_permintaan) || empty($tanggal)) {
        echo "<script>alert('Semua kolom harus diisi!'); window.location.href='../index.php?page=formpermintaan';</script>";
        exit;
    }

    $query = "INSERT INTO tbl_permintaan (kode_barang, nama_barang, nama_karyawan, jumlah_permintaan, tanggal, status, keterangan) 
              VALUES ('$kode_barang', '$nama_barang', '$nama_karyawan', '$jumlah_permintaan', '$tanggal', '$status', '$keterangan')";

    if ($conn->query($query) === TRUE) {
        echo "<script>alert('Permintaan berhasil ditambahkan!'); window.location.href='../index.php?page=permintaan';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan permintaan: " . $conn->error . "'); window.location.href='../index.php?page=formpermintaan';</script>";
    }
}



if ($aksi === "updatepermintaan") {
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $id_permintaan = $_POST['id_permintaan'];
        $kode_barang = $_POST['kode_barang'];
        $nama_barang = $_POST['nama_barang'];
        $jumlah_permintaan = $_POST['jumlah_permintaan'];
        $nama_karyawan = $_POST['nama_karyawan'];
        $tanggal = $_POST['tanggal'];
        $status = $_POST['status'];
        $keterangan = $_POST['keterangan'];

        // Pastikan semua data diisi
        if (empty($id_permintaan) || empty($kode_barang) || empty($nama_barang) || empty($jumlah_permintaan) || empty($nama_karyawan) || empty($tanggal)) {
            echo "<script>alert('Semua kolom harus diisi!'); window.location.href='../?page=editpermintaan&id=$id_permintaan';</script>";
            exit;
        }

        // Query update data permintaan
        $sql = "UPDATE tbl_permintaan SET kode_barang = ?, nama_barang = ?, jumlah_permintaan = ?, nama_karyawan = ?, tanggal = ?, status = ?, keterangan = ? WHERE id_permintaan = ?";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssissssi", $kode_barang, $nama_barang, $jumlah_permintaan, $nama_karyawan, $tanggal, $status, $keterangan, $id_permintaan);
            $execute = mysqli_stmt_execute($stmt);

            if ($execute) {
                echo "<script>alert('Data berhasil diperbarui!'); window.location.href='../?page=permintaan';</script>";
            } else {
                echo "<script>alert('Gagal memperbarui data!'); window.location.href='../?page=editpermintaan&id=$id_permintaan';</script>";
            }

            mysqli_stmt_close($stmt);
        } else {
            echo "<script>alert('Terjadi kesalahan pada server!'); window.location.href='../?page=editpermintaan&id=$id_permintaan';</script>";
        }
    }
}

// Tambahkan error handling untuk semua aksi lainnya
else {
    echo "<script>alert('Aksi tidak valid!'); window.location.href='../index.php';</script>";
}
