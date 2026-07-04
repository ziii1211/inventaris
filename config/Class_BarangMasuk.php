<?php

class Class_BarangMasuk
{
    private $conn;

    // Konstruktor untuk inisialisasi koneksi database
    public function __construct()
    {
        include("config.php");
        $this->conn = $conn;
    }

    public function barang()
    {
        $sql = "SELECT * FROM tbl_barang ORDER BY kode_barang";
        $data = mysqli_query($this->conn, $sql);

        $hasil = [];
        while ($d = mysqli_fetch_assoc($data)) {
            $hasil[] = $d;
        }
        return $hasil;
    }

    public function supplier()
    {
        $sql = "SELECT * FROM tbl_supplier ORDER BY kode_supplier";
        $data = mysqli_query($this->conn, $sql);

        $hasil = [];
        while ($d = mysqli_fetch_assoc($data)) {
            $hasil[] = $d;
        }
        return $hasil;
    }

    public function tampil_data()
    {
        $sql = "SELECT * FROM tbl_masukbarang";
        $data = mysqli_query($this->conn, $sql);

        if (mysqli_num_rows($data) == 0) {
            echo "<div class='alert alert-danger'>Tidak ada data</div>";
            return [];
        }

        $hasil = [];
        while ($d = mysqli_fetch_assoc($data)) {
            $hasil[] = $d;
        }
        return $hasil;
    }

    function input_barangmasuk(
        $id_barangmasuk,
        $kode_barang,
        $nama_barang,
        $tgl_masuk,
        $jumlah_masuk,
        $sumber_dana,
        $harga,
        $status,
        $jenis_brg,
        $satuan
    ) {

        // Hitung total harga
        $totalharga = $jumlah_masuk * $harga;

        // Prepare SQL untuk memasukkan data ke tbl_masukbarang
        $stmt1 = $this->conn->prepare(
            "INSERT INTO tbl_masukbarang (id_masukbarang, kode_barang, nama_barang, tgl_masuk, jumlah_masuk, sumber_dana, harga, status, jenis_brg, satuan) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        // Cek jika query gagal
        if ($stmt1 === false) {
            error_log("Error preparing statement: " . $this->conn->error);
            return false;
        }

        // Bind parameter untuk mencegah SQL Injection
        if (!$stmt1->bind_param(
            "ssssssssss",
            $id_barangmasuk,
            $kode_barang,
            $nama_barang,
            $tgl_masuk,
            $jumlah_masuk,
            $sumber_dana,
            $harga,
            $status,
            $jenis_brg,
            $satuan
        )) {
            error_log("Error binding parameters: " . $stmt1->error);
            return false;
        }

        // Jalankan query
        if ($stmt1->execute()) {
            // Jika berhasil, update tbl_stok
            $stmt2 = $this->conn->prepare(
                "SELECT jml_barangmasuk, jml_barangkeluar, total_barang FROM tbl_stok WHERE kode_barang = ?"
            );
            $stmt2->bind_param("s", $kode_barang);
            $stmt2->execute();
            $stmt2->store_result();
            $stmt2->bind_result($jml_barangmasuk, $jml_barangkeluar, $total_barang);
            $stmt2->fetch();

            if ($stmt2->num_rows > 0) {
                // Update data stok yang sudah ada
                $new_jml_barangmasuk = $jml_barangmasuk + $jumlah_masuk;
                $new_total_barang = $new_jml_barangmasuk - $jml_barangkeluar;

                $stmt3 = $this->conn->prepare(
                    "UPDATE tbl_stok SET jml_barangmasuk = ?, total_barang = ? WHERE kode_barang = ?"
                );
                $stmt3->bind_param("sss", $new_jml_barangmasuk, $new_total_barang, $kode_barang);
                $stmt3->execute();
                $stmt3->close();
            } else {
                // Jika barang belum ada di stok, buat data baru
                $tanggal = date('Y-m-d');
                $stmt3 = $this->conn->prepare(
                    "INSERT INTO tbl_stok (kode_barang, nama_barang, jml_barangmasuk, jml_barangkeluar, total_barang, keterangan, tanggal) 
                VALUES (?, ?, ?, ?, ?, ?, ?)"
                );
                $keterangan = "Barang masuk baru";
                $stmt3->bind_param("ssiiiss", $kode_barang, $nama_barang, $jumlah_masuk, 0, $jumlah_masuk, $keterangan, $tanggal);
                $stmt3->execute();
                $stmt3->close();
            }

            // Tutup semua statement
            $stmt1->close();
            $stmt2->close();

            return true;
        } else {
            // Log error jika gagal
            error_log("Error in input_barangmasuk: " . $stmt1->error);
            $stmt1->close();
            return false;
        }
    }




    public function edit_barangmasuk($id_masukbarang)
    {
        $stmt = $this->conn->prepare("SELECT * FROM tbl_masukbarang WHERE id_masukbarang = ?");
        $stmt->bind_param("s", $id_masukbarang);
        $stmt->execute();
        $result = $stmt->get_result();

        $hasil = [];
        while ($d = $result->fetch_assoc()) {
            $hasil[] = $d;
        }
        return $hasil;
    }

    public function update_barangmasuk($kode_barang, $nama_barang, $tgl_masuk, $jumlah_masuk, $totalbarang, $id_masukbarang, $lama, $stok_lama, $sumber_dana, $harga, $status, $jenis_brg, $satuan)
    {
        // Update data barang masuk di tbl_masukbarang
        $stmt1 = $this->conn->prepare("UPDATE tbl_masukbarang 
                                   SET kode_barang = ?, nama_barang = ?, tgl_masuk = ?, jumlah_masuk = ?, sumber_dana = ?, harga = ?, status = ?, jenis_brg = ?, satuan = ? 
                                   WHERE id_masukbarang = ?");
        $stmt1->bind_param("ssssssssss", $kode_barang, $nama_barang, $tgl_masuk, $jumlah_masuk, $sumber_dana, $harga, $status, $jenis_brg, $satuan, $id_masukbarang);

        // Ambil jumlah barang masuk dan keluar yang lama di tbl_stok
        $stmt2 = $this->conn->prepare("SELECT jml_barangmasuk, jml_barangkeluar FROM tbl_stok WHERE kode_barang = ?");
        $stmt2->bind_param("s", $kode_barang);
        $stmt2->execute();
        $result = $stmt2->get_result();
        $data = $result->fetch_assoc();

        // Ambil jumlah barang masuk dan keluar yang lama
        $jml_barangmasuk_lama = $data['jml_barangmasuk'];
        $jml_barangkeluar = $data['jml_barangkeluar'];

        // Jika barang ditolak, kembalikan stok
        if ($status == "Ditolak") {
            $jml_barangmasuk_baru = $jml_barangmasuk_lama - $lama;
        } else {
            // Perhitungan baru jumlah barang masuk setelah update
            if ($jumlah_masuk < $lama) {
                $jml_barangmasuk_baru = $jml_barangmasuk_lama - ($lama - $jumlah_masuk);
            } else {
                $jml_barangmasuk_baru = $jml_barangmasuk_lama + ($jumlah_masuk - $lama);
            }
        }

        // Menghitung stok total baru (jml_barangmasuk - jml_barangkeluar)
        $stok_total_baru = $jml_barangmasuk_baru - $jml_barangkeluar;

        // Set tanggal update
        $tanggal = date('Y-m-d');

        // Update stok di tabel tbl_stok
        $stmt3 = $this->conn->prepare("UPDATE tbl_stok SET jml_barangmasuk = ?, total_barang = ?, tanggal = ? WHERE kode_barang = ?");
        $stmt3->bind_param("iiss", $jml_barangmasuk_baru, $stok_total_baru, $tanggal, $kode_barang);

        // Eksekusi query
        $executeUpdate = $stmt1->execute() && $stmt3->execute();

        return $executeUpdate;
    }


    public function hapus_barangmasuk($id_masukbarang)
    {
        $stmt = $this->conn->prepare("DELETE FROM tbl_masukbarang WHERE id_masukbarang = ?");
        $stmt->bind_param("s", $id_masukbarang);
        return $stmt->execute();
    }
}
