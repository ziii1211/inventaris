<!DOCTYPE html>
<html>

<head>
  <title>LAPORAN STOK BARANG</title>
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
    <hr size="2" style="background-color: black; border-color: black;" />
    <h3>LAPORAN STOK BARANG</h3>
  </center>

  <?php
  include '../config/config.php';
  session_start();

  $tanggal_awal = isset($_GET['tanggal_awal']) ? $_GET['tanggal_awal'] : '';
  $tanggal_akhir = isset($_GET['tanggal_akhir']) ? $_GET['tanggal_akhir'] : '';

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
      <th>Total Stok Barang</th>
      <th>Keterangan</th>
      <th>Spesifikasi</th>
      <th>Jenis Barang</th>
    </tr>
    <?php
    $no = 1;
    $date = date("d-m-Y");

    $sql = "SELECT tbl_barang.kode_barang, tbl_barang.nama_barang, tbl_barang.keterangan, 
                   tbl_stok.jml_barangmasuk, tbl_stok.jml_barangkeluar, tbl_stok.total_barang, 
                   tbl_barang.spesifikasi, tbl_barang.jenis_brg
            FROM tbl_barang
            INNER JOIN tbl_stok ON tbl_barang.kode_barang = tbl_stok.kode_barang";

    if ($tanggal_awal && $tanggal_akhir) {
      $sql .= " WHERE tbl_stok.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'";
    }

    $result = mysqli_query($conn, $sql);
    if ($result) {
      while ($data = mysqli_fetch_array($result)) {
    ?>
        <tr>
          <td align='center'><?= $no++ ?></td>
          <td><?php echo $data['kode_barang'] ?></td>
          <td><?php echo $data['nama_barang'] ?></td>
          <td><?php echo $data['total_barang'] ?></td>
          <td><?php echo $data['keterangan'] ?></td>
          <td><?php echo $data['spesifikasi'] ?></td>
          <td><?php echo $data['jenis_brg'] ?></td>
        </tr>
    <?php
      }
    } else {
      echo "<tr><td colspan='7' align='center'>Data tidak ditemukan</td></tr>";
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