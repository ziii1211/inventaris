<?php

class Class_BarangKeluar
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

    public function karyawan()
    {
        $sql = "SELECT * FROM tbl_karyawan ORDER BY kode_karyawan";
        $data = mysqli_query($this->conn, $sql);

        $hasil = [];
        while ($d = mysqli_fetch_assoc($data)) {
            $hasil[] = $d;
        }
        return $hasil;
    }

    public function tampil_data()
    {
        $sql = "SELECT * FROM tbl_keluarbarang";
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
    public function input_barangkeluar(
        $id_barangkeluar,
        $kode_keluar,
        $kode_barang,
        $nama_barang,
        $tgl_keluar,
        $jumlah_keluar,
        $penerima,
        $status
    ) {
        // Prepare the SQL query for inserting data into the tbl_keluarbarang table
        $stmt1 = $this->conn->prepare(
            "INSERT INTO tbl_keluarbarang (idkeluarbarang, kode_keluar, kode_barang, nama_barang, tgl_keluar, jumlah_keluar, penerima, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );

        // Check if the prepared statement is valid
        if ($stmt1 === false) {
            // Log the error for debugging
            error_log("Error preparing statement: " . $this->conn->error);
            return false;
        }

        // Bind the parameters to prevent SQL injection
        if (!$stmt1->bind_param(
            "ssssssss",
            $id_barangkeluar,
            $kode_keluar,
            $kode_barang,
            $nama_barang,
            $tgl_keluar,
            $jumlah_keluar,
            $penerima,
            $status
        )) {
            // Log binding error
            error_log("Error binding parameters: " . $stmt1->error);
            return false;
        }

        // Execute the query
        if ($stmt1->execute()) {
            if ($status === "Disetujui") {
                // Jika status langsung Disetujui, update stok
                $stmt2 = $this->conn->prepare(
                    "SELECT jml_barangmasuk, jml_barangkeluar, total_barang FROM tbl_stok WHERE kode_barang = ?"
                );
                $stmt2->bind_param("s", $kode_barang);
                $stmt2->execute();
                $stmt2->store_result();
                $stmt2->bind_result($jml_barangmasuk, $jml_barangkeluar, $total_barang);
                $stmt2->fetch();

                if ($stmt2->num_rows > 0) {
                    // Update stok barang
                    $new_jml_barangkeluar = $jml_barangkeluar + $jumlah_keluar;
                    $new_total_barang = $jml_barangmasuk - $new_jml_barangkeluar;

                    $stmt3 = $this->conn->prepare(
                        "UPDATE tbl_stok SET jml_barangkeluar = ?, total_barang = ? WHERE kode_barang = ?"
                    );
                    $stmt3->bind_param("sss", $new_jml_barangkeluar, $new_total_barang, $kode_barang);
                    $stmt3->execute();
                    $stmt3->close();
                } else {
                    // Insert new record if barang does not exist
                    $tanggal = date('Y-m-d');
                    $keterangan = "Barang keluar baru";

                    $stmt3 = $this->conn->prepare(
                        "INSERT INTO tbl_stok (kode_barang, nama_barang, jml_barangmasuk, jml_barangkeluar, total_barang, keterangan, tanggal) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)"
                    );
                    $stmt3->bind_param("ssiiiss", $kode_barang, $nama_barang, 0, $jumlah_keluar, $jumlah_keluar, $keterangan, $tanggal);
                    $stmt3->execute();
                    $stmt3->close();
                }

                $stmt2->close();
            }

            // Close prepared statement
            $stmt1->close();
            return true;
        } else {
            error_log("Error in input_barangkeluar: " . $stmt1->error);
            $stmt1->close();
            return false;
        }
    }




    public function edit_barangkeluar($id_barangkeluar)
    {
        $stmt = $this->conn->prepare("SELECT * FROM tbl_keluarbarang WHERE idkeluarbarang = ?");
        $stmt->bind_param("s", $id_barangkeluar);
        $stmt->execute();
        $result = $stmt->get_result();

        $hasil = [];
        while ($d = $result->fetch_assoc()) {
            $hasil[] = $d;
        }
        return $hasil;
    }

    public function update_barangkeluar(
        $kode_barang,
        $nama_barang,
        $tgl_keluar,
        $jumlah_keluar,
        $totalbarang,
        $id_keluarbarang,
        $lama,
        $stok_lama,
        $penerima,
        $status,
        $status_lama
    ) {
        // Update data barang keluar di tbl_keluarbarang
        $stmt1 = $this->conn->prepare("UPDATE tbl_keluarbarang 
                                   SET kode_barang = ?, nama_barang = ?, tgl_keluar = ?, jumlah_keluar = ?, penerima = ?, status = ? 
                                   WHERE idkeluarbarang = ?");
        $stmt1->bind_param("sssssss", $kode_barang, $nama_barang, $tgl_keluar, $jumlah_keluar, $penerima, $status, $id_keluarbarang);

        // Ambil jumlah barang keluar yang lama di tbl_stok
        $stmt2 = $this->conn->prepare("SELECT jml_barangmasuk, jml_barangkeluar FROM tbl_stok WHERE kode_barang = ?");
        $stmt2->bind_param("s", $kode_barang);
        $stmt2->execute();
        $result = $stmt2->get_result();
        $data = $result->fetch_assoc();
        $stmt2->close();

        if (!$data) {
            error_log("Error: Data stok tidak ditemukan untuk kode_barang = " . $kode_barang);
            return false;
        }

        // Ambil jumlah barang masuk dan keluar yang lama 
        $jml_barangmasuk = $data['jml_barangmasuk'];
        $jml_barangkeluar_lama = $data['jml_barangkeluar'];

        // Jika status diubah menjadi "Ditolak", maka stok dikembalikan
        if ($status === "Ditolak") {
            $jml_barangkeluar_baru = $jml_barangkeluar_lama - $lama; // Kembalikan stok
        } else {
            // Perhitungan baru jumlah barang keluar setelah update
            if ($jumlah_keluar < $lama) {
                $jml_barangkeluar_baru = $jml_barangkeluar_lama - ($lama - $jumlah_keluar);
            } else {
                $jml_barangkeluar_baru = $jml_barangkeluar_lama + ($jumlah_keluar - $lama);
            }
        }

        // Menghitung stok total baru (jml_barangmasuk - jml_barangkeluar)
        $stok_total_baru = $jml_barangmasuk - $jml_barangkeluar_baru;
        $tanggal = date('Y-m-d');

        // Update stok di tabel tbl_stok
        $stmt3 = $this->conn->prepare("UPDATE tbl_stok SET jml_barangkeluar = ?, total_barang = ?, tanggal = ? WHERE kode_barang = ?");
        $stmt3->bind_param("iiss", $jml_barangkeluar_baru, $stok_total_baru, $tanggal, $kode_barang);

        // Eksekusi query
        $executeUpdate = $stmt1->execute() && $stmt3->execute();
        $stmt1->close();
        $stmt3->close();

        return $executeUpdate;
    }






    public function hapus_barangkeluar($id_barangkeluar)
    {
        $stmt = $this->conn->prepare("DELETE FROM tbl_keluarbarang WHERE idkeluarbarang = ?");
        $stmt->bind_param("s", $id_barangkeluar);
        return $stmt->execute();
    }
}
