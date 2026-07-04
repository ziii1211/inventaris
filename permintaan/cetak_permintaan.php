<!DOCTYPE html>
<html>

<head>
  <title>LAPORAN PERMOHONAN BARANG</title>
</head>

<body>
  <img style="position: absolute;margin-left: 40px; margin-top: 5px; width: 80px;" src="../img/banjar.png">
  <center>
    <p>
    <ol style="list-style-type: none; margin-left: 40px;">
      <li>PEMERINTAH KOTA BANJARMASIN</li>
      <li style="font-size: larger;"><b> UPTD DINAS KEBUDAYAAN, KEPEMUDAAN, OLAHRAGA DAN PARIWISATA</b></li>
      <li style="font-size: smaller;">Kapten Piere Tendean No.07, RT.16/RW.2, Kota Banjarmasin</li>
      <li style="font-size: smaller;">Telp (0711) 352-282-421</li>
    </ol>
    </p>
    <ol style="list-style-type: none; ">
      <li></li>
      <hr />
      <li></li>
      <hr size="2" style="background-color: black; border-color: black;" />
    </ol>

    <h3>LAPORAN PERMOHONAN BARANG</h3>
  </center>

  <?php
  include '../config/config.php';
  session_start();

  // Mendapatkan parameter tanggal awal dan tanggal akhir
  $tanggal_awal = isset($_GET['tanggal_awal']) ? $_GET['tanggal_awal'] : '';
  $tanggal_akhir = isset($_GET['tanggal_akhir']) ? $_GET['tanggal_akhir'] : '';

  // Mengonversi format tanggal menjadi format yang sesuai di database jika perlu (format Y-m-d)
  if ($tanggal_awal && $tanggal_akhir) {
    $tanggal_awal = date('Y-m-d', strtotime($tanggal_awal));
    $tanggal_akhir = date('Y-m-d', strtotime($tanggal_akhir));
  }
  ?>

  <table border="1" style="width: 100%">
    <tr>
      <th width='5%'>No</th>
      <th>Kode Barang</th>
      <th>Nama Barang</th>
      <th>Jumlah Permohonan</th>
      <th>Nama Karyawan</th>
      <th>Tanggal</th>
      <th>keterangan</th>
      <th>Status</th>
    </tr>
    <?php
    $no = 1;
    $date = date("d-m-Y");

    // Query untuk memfilter berdasarkan tanggal permintaan
    $sql = "SELECT tbl_permintaan.kode_barang, tbl_permintaan.nama_barang, tbl_permintaan.jumlah_permintaan, tbl_permintaan.nama_karyawan, tbl_permintaan.tanggal, tbl_permintaan.keterangan, tbl_permintaan.status
            FROM tbl_permintaan";

    // Menambahkan kondisi tanggal pada query jika parameter tanggal tersedia 
    if ($tanggal_awal && $tanggal_akhir) {
      $sql .= " WHERE tbl_permintaan.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'";
    }

    $result = mysqli_query($conn, $sql);

    while ($data = mysqli_fetch_array($result)) {
    ?>
      <tr>
        <td align='center'><?= $no++ ?></td>
        <td align='center'><?= $data['kode_barang'] ?></td>
        <td align='center'><?= $data['nama_barang'] ?></td>
        <td align='center'><?= $data['jumlah_permintaan'] ?></td>
        <td align='center'><?= $data['nama_karyawan'] ?></td>
        <td align='center'><?= $data['tanggal'] ?></td>
        <td align='center'><?= $data['keterangan'] ?></td>
        <td align='center'><?= $data['status'] ?></td>
      </tr>
    <?php
    }
    ?>
  </table>

  <div class='footer'>
    <div style='margin-top:10px; text-align: right;'>Banjarmasin, <?= $date ?></div>
    <div style='margin-top:90px; margin-right:5px; text-align: right;'>M SYARIF, SH, MH</div>
    <div style='margin-right:5px; text-align: right;'>NIP. 198205012010011001</div>
  </div>

  <script>
    window.print();
  </script>

</body>

</html>