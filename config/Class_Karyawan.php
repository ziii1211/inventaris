<?php

/**
 * 
 */
class Class_Karyawan
{

    function tampil_data()
    {
        include("config.php");

        $sql = "select * from tbl_karyawan";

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


    function karyawan()
    {
        include('config.php');

        $sql = "select * from tbl_karyawan order by kode_karyawan";

        $data = mysqli_query($conn, $sql);

        while ($d = mysqli_fetch_assoc($data)) {

            $hasil[] = $d;
        }
        return $hasil;
    }

    function input_karyawan($kode_karyawan, $nama_karyawan, $alamat_karyawan, $telp_karyawan, $ruangan, $divisi, $username, $password)
    {
        include("config.php");

        $sql = "INSERT INTO tbl_karyawan (kode_karyawan, nama_karyawan, alamat_karyawan, telp_karyawan, ruangan, divisi, username, password) 
            VALUES ('$kode_karyawan', '$nama_karyawan', '$alamat_karyawan', '$telp_karyawan', '$ruangan', '$divisi', '$username', '$password')";

        return mysqli_query($conn, $sql);
    }


    function edit_karyawan($kode_karyawan)
    {
        include("config.php");

        $sql = "select * from tbl_karyawan where kode_karyawan='" . $kode_karyawan . "'";
        $data = mysqli_query($conn, $sql);
        include("config.php");

        while ($d = mysqli_fetch_assoc($data)) {

            $hasil[] = $d;
        }
        return $hasil;
    }

    function update($nama_karyawan, $alamat_karyawan, $telp_karyawan, $ruangan, $divisi, $username, $password, $kode_karyawan)
    {
        include("config.php");

        // Mulai query update
        $sql = "UPDATE tbl_karyawan SET 
                nama_karyawan = '$nama_karyawan', 
                alamat_karyawan = '$alamat_karyawan', 
                telp_karyawan = '$telp_karyawan', 
                ruangan = '$ruangan', 
                divisi = '$divisi', 
                username = '$username'";

        // Jika password diisi, tambahkan ke query
        if (!empty($password)) {
            $hashed_password = base64_encode(md5($password, true));
            $sql .= ", password = '$hashed_password'";
        }

        $sql .= " WHERE kode_karyawan = '$kode_karyawan'";

        $data = mysqli_query($conn, $sql);

        if ($data) {
            return true;
        } else {
            return false;
        }
    }


    function hapus($kode_karyawan)
    {
        include("config.php");

        $sql = "delete from tbl_karyawan where kode_karyawan = '" . $kode_karyawan . "'";

        $data = mysqli_query($conn, $sql);
    }
}
