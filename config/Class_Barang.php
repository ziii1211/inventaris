<?php

/**
 * 
 */
class Class_Barang
{

    // =====================================================================================
    // AMBIL DATA
    // ======================================================================================
    function hitung_data()
    {
        include('config.php');

        $sql = "select * from tbl_barang a inner join tbl_stok c on a.kode_barang=c.kode_barang";

        $data = mysqli_query($conn, $sql);

        $data1 = mysqli_num_rows($data);
        if ($data1 == 0) {

            // echo "<div class='alert alert-danger'>Tidak ada data</div>";
        } else {

            while ($d = mysqli_fetch_assoc($data)) {

                $hasil[] = $d;
            }
            return $hasil;
        }
    }

    function tampil_data()
    {
        include('config.php');

        $sql = "select * from tbl_barang";

        $data = mysqli_query($conn, $sql);

        $data1 = mysqli_num_rows($data);
        if ($data1 == 0) {

            echo "<div class='alert alert-danger'>Tidak ada data</div>";
        } else {

            while ($d = mysqli_fetch_assoc($data)) {

                $hasil[] = $d;
            }
            return $hasil;
        }
    }

    function tampil_barangmasuk()
    {
        include('config.php');

        $sql = "select * from tbl_barang a inner join tbl_masukbarang b inner join tbl_stok c on a.kode_barang=b.kode_barang and a.kode_barang=c.kode_barang inner join tbl_supplier d on b.kode_supplier=d.kode_supplier ORDER BY b.tgl_masuk DESC";

        // echo $sql;
        $data = mysqli_query($conn, $sql);

        $data1 = mysqli_num_rows($data);
        if ($data1 == 0) {

            echo "<div class='alert alert-danger'>Tidak ada data</div>";
        } else {

            while ($d = mysqli_fetch_assoc($data)) {

                $hasil[] = $d;
            }
            return $hasil;
        }
    }

    function tampil_peminjaman()
    {
        include('config.php');

        $sql = "select * from tbl_pinjam order by tgl_pinjam DESC";

        $data = mysqli_query($conn, $sql);

        $data1 = mysqli_num_rows($data);
        if ($data1 == 0) {

            echo "<div class='alert alert-danger'>Tidak ada data</div>";
        } else {

            while ($d = mysqli_fetch_assoc($data)) {

                $hasil[] = $d;
            }
            return $hasil;
        }
    }

    function tampil_barangkeluar()
    {
        include('config.php');

        $sql = "select * from tbl_keluarbarang";

        $data = mysqli_query($conn, $sql);

        $data1 = mysqli_num_rows($data);
        if ($data1 == 0) {

            echo "<div class='alert alert-danger'>Tidak ada data</div>";
        } else {

            while ($d = mysqli_fetch_assoc($data)) {

                $hasil[] = $d;
            }
            return $hasil;
        }
    }


    // mengambil nama dan id_supplier
    function supplier()
    {
        include('config.php');

        $sql = "select * from tbl_supplier order by kode_supplier";

        $data = mysqli_query($conn, $sql);

        while ($d = mysqli_fetch_assoc($data)) {

            $hasil[] = $d;
        }
        return $hasil;
    }

    // mengambil nama dan kode_barang
    function barang()
    {
        include('config.php');

        $sql = "select * from tbl_barang order by kode_barang";

        $data = mysqli_query($conn, $sql);

        while ($d = mysqli_fetch_assoc($data)) {

            $hasil[] = $d;
        }
        return $hasil;
    }

    function edit_permintaan($id)
    {
        include('config.php');

        // Gunakan prepared statement untuk keamanan
        $sql = "SELECT * FROM tbl_permintaan WHERE id_permintaan = ?";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $id); // "i" berarti integer
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            // Ambil semua hasil dalam bentuk array (untuk looping foreach)
            $data = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $data[] = $row;
            }

            mysqli_stmt_close($stmt);
            return $data;
        } else {
            return []; // Jika query gagal, kembalikan array kosong
        }
    }


    // ======================================================================================
    // INPUT DATA
    // ======================================================================================

    function input_barangbaru($kode_barang, $nama_barang, $spesifikasi, $lokasi_barang, $kategori, $kondisi, $jenis_barang, $keterangan)
    {

        $nama_barang = addslashes($nama_barang);
        $spesifikasi = addslashes($spesifikasi);
        $lokasi_barang = addslashes($lokasi_barang);
        $kategori = addslashes($kategori);
        $kondisi = addslashes($kondisi);
        $jenis_barang = addslashes($jenis_barang);
        $keterangan = addslashes($keterangan);

        include('config.php');

        // Tambah barang baru
        $sql1 = "INSERT INTO tbl_barang (kode_barang, nama_barang, spesifikasi, lokasi_barang, kategori, kondisi, jenis_brg, keterangan)
             VALUES ('$kode_barang', '$nama_barang', '$spesifikasi', '$lokasi_barang', '$kategori', '$kondisi', '$jenis_barang', '$keterangan')";
        $data1 = mysqli_query($conn, $sql1);

        if (!$data1) {
            die("Error saat menyimpan data barang: " . mysqli_error($conn));
        }

        // Tambah data stok barang baru
        $sql2 = "INSERT INTO tbl_stok (kode_barang, nama_barang, jml_barangmasuk, jml_barangkeluar, keterangan, spesifikasi, jenis_brg)
         VALUES ('$kode_barang', '$nama_barang', 0, 0, '$keterangan','$spesifikasi', '$jenis_barang')";

        $data2 = mysqli_query($conn, $sql2);

        if (!$data2) {
            die("Error saat menyimpan data stok: " . mysqli_error($conn));
        }
    }


    function input_barangmasuk($id_barangmasuk, $kode_barang, $nama_barang, $tgl, $jumlah, $kode_supplier, $jml_barangmasuk, $totalbarang, $totjml_barang, $sumber_dana)
    {
        $kode_barang = addslashes($kode_barang);
        $nama_barang = addslashes($nama_barang);
        $tgl = addslashes($tgl);
        $jumlah = addslashes($jumlah);
        $kode_supplier = addslashes($kode_supplier);
        $jml_barangmasuk = addslashes($jml_barangmasuk);
        $totalbarang = addslashes($totalbarang);
        $totjml_barang = addslashes($totjml_barang);
        $sumber_dana = addslashes($sumber_dana);

        include('config.php');

        // Menyimpan barang masuk
        $sql1 = "insert into tbl_masukbarang values('" . $id_barangmasuk . "','" . $kode_barang . "','" . $nama_barang . "','" . $tgl . "','" . $jumlah . "','" . $kode_supplier . "','" . $sumber_dana . "')";
        $data1 = mysqli_query($conn, $sql1);

        // update tbl_stok
        $sql2 = "update tbl_stok set jml_barangmasuk='" . $jml_barangmasuk . "', total_barang='" . $totalbarang . "' where kode_barang='" . $kode_barang . "' ";
        $data2 = mysqli_query($conn, $sql2);
    }

    function input_datapeminjaman($no_pinjam, $tgl_pinjam, $kode_barang, $nama_barang, $jumlah_pinjam, $nama_peminjam, $tgl_kembali, $keterangan, $totalbarang, $jmlbarangkeluar)
    {
        include('config.php');

        // Query untuk tbl_keluarbarang
        $sql = $conn->prepare("INSERT INTO tbl_keluarbarang (no_pinjam, kode_barang, nama_barang, tgl_keluar, penerima, jumlah_keluar) VALUES (?, ?, ?, ?, ?, ?)");
        $sql->bind_param("ssssss", $no_pinjam, $kode_barang, $nama_barang, $tgl_pinjam, $nama_peminjam, $jumlah_pinjam);
        $sql->execute();

        // Query untuk tbl_pinjam
        $sql1 = $conn->prepare("INSERT INTO tbl_pinjam (nomor_pinjam, tgl_pinjam, kode_barang, nama_barang, jumlah_pinjam, peminjam, tgl_kembali, keterangan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $sql1->bind_param("ssssssss", $no_pinjam, $tgl_pinjam, $kode_barang, $nama_barang, $jumlah_pinjam, $nama_peminjam, $tgl_kembali, $keterangan);
        $sql1->execute();

        $tanggal = date('Y-m-d');

        $sql2 = "update tbl_barang set jumlah_brg='" . $totalbarang . "' where kode_barang='" . $kode_barang . "'";
        // echo $sql2;

        $data2 = mysqli_query($conn, $sql2);

        $sql3 = "update tbl_stok set jml_barangkeluar='" . $jmlbarangkeluar . "' where kode_barang='" . $kode_barang . "'";
        // echo $sql3;
        $sql4 = "update tbl_stok set total_barang='" . $totalbarang . "' where kode_barang='" . $kode_barang . "'";
        // echo $sql4;

        $data3 = mysqli_query($conn, $sql3);
        $data4 = mysqli_query($conn, $sql4);
    }

    // ======================================================================================
    // UPDATE DATA
    // ======================================================================================

    function update_datapeminjaman($jumlah_brg, $kode_barang, $keterangan, $no_pinjam, $stok)
    {
        include('config.php');
        $sql1 = "update tbl_barang set jumlah_brg='" . $jumlah_brg . "' where kode_barang='" . $kode_barang . "'";
        // echo $sql1;

        $data1 = mysqli_query($conn, $sql1);

        $sql2 = "update tbl_pinjam set keterangan='" . $keterangan . "' where nomor_pinjam='" . $no_pinjam . "'";
        // echo $sql2;

        $data2 = mysqli_query($conn, $sql2);

        $sql3 = "update tbl_stok set jml_barangkeluar='" . $stok . "' where kode_barang='" . $kode_barang . "'";
        // echo $sql3;

        $data3 = mysqli_query($conn, $sql3);

        $sql4 = "update tbl_stok set total_barang='" . $jumlah_brg . "' where kode_barang='" . $kode_barang . "'";
        $data4 = mysqli_query($conn, $sql4);
    }

    function edit_barang($kode_barang)
    {
        include('config.php');

        $sql = "select * from tbl_barang where kode_barang='" . $kode_barang . "'";

        $data = mysqli_query($conn, $sql);

        $data1 = mysqli_num_rows($data);
        if ($data1 == 0) {

            echo "<div class='alert alert-danger'>Tidak ada data</div>";
        } else {

            while ($d = mysqli_fetch_assoc($data)) {

                $hasil[] = $d;
            }
            return $hasil;
        }
    }

    function update_barang(
        $kode_barang,
        $nama_barang,
        $spesifikasi,
        $lokasi_barang,
        $kategori,
        $kondisi,
        $jenis_barang,
        $keterangan
    ) {
        global $conn; // Koneksi database

        // Query update
        $sql = "UPDATE tbl_barang 
            SET nama_barang = ?, spesifikasi = ?, lokasi_barang = ?, kategori = ?, kondisi = ?, jenis_brg = ?, keterangan = ?
            WHERE kode_barang = ?";

        $stmt = $conn->prepare($sql); // Gunakan prepared statement
        $stmt->bind_param('ssssssss', $nama_barang, $spesifikasi, $lokasi_barang, $kategori, $kondisi, $jenis_barang, $keterangan, $kode_barang);

        // Eksekusi query
        if ($stmt->execute()) {
            return true; // Berhasil
        } else {
            return false; // Gagal
        }
    }


    // ======================================================================================
    // HAPUS DATA
    // ======================================================================================


    function hapus($id)
    {
        include("config.php");

        $sql1 = "delete from tbl_barang where kode_barang='" . $id . "' ";
        $data1 = mysqli_query($conn, $sql1);

        $sql2 = "delete from tbl_stok where kode_barang= '" . $id . "' ";
        $data2 = mysqli_query($conn, $sql2);

        $sql3 = "delete from tbl_pinjam where kode_barang= '" . $id . "' ";
        $data3 = mysqli_query($conn, $sql3);

        $sql4 = "delete from tbl_masukbarang where kode_barang= '" . $id . "' ";
        $data4 = mysqli_query($conn, $sql4);

        $sql5 = "delete from tbl_keluarbarang where kode_barang= '" . $id . "' ";
        $data5 = mysqli_query($conn, $sql5);
    }

    function hapuspermintaan($id)
    {
        include("config.php");

        $sql = "delete from tbl_permintaan where id_permintaan= '" . $id . "' ";
        $data = mysqli_query($conn, $sql);
    }
}
