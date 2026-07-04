<!DOCTYPE html>
<html>

<head>
  <title>LAPORAN PEMINJAMAN BARANG</title>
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

    <h3>LAPORAN PEMINJAMAN BARANG</h3>
  </center>

  <?php
  include  '../config/config.php';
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
      <th>No</th>
      <th>Nomor Pinjam</th>
      <th>Tanggal Pinjam</th>
      <th>Kode Barang</th>
      <th>Nama Barang</th>
      <th>Jumlah Pinjam</th>
      <th>Nama Peminjam</th>
      <th>Tanggal Kembali</th>
      <th>Keterangan</th>
    </tr>
    <?php
    $no = 1;
    $date = date("d-m-Y");

    // Query untuk memfilter berdasarkan tanggal pinjam
    $sql = "SELECT * FROM tbl_pinjam";

    // Menambahkan kondisi tanggal pada query jika parameter tanggal tersedia
    if ($tanggal_awal && $tanggal_akhir) {
      $sql .= " WHERE tgl_pinjam BETWEEN '$tanggal_awal' AND '$tanggal_akhir'";
    }

    $result = mysqli_query($conn, $sql);

    while ($data = mysqli_fetch_array($result)) {
    ?>
      <tr>
        <td><?php echo $no++; ?></td>
        <td><?= $data['nomor_pinjam'] ?></td>
        <td><?= $data['tgl_pinjam'] ?></td>
        <td><?= $data['kode_barang'] ?></td>
        <td><?= $data['nama_barang'] ?></td>
        <td><?= $data['jumlah_pinjam'] ?></td>
        <td><?= $data['peminjam'] ?></td>
        <td><?= $data['tgl_kembali'] ?></td>
        <td><?= $data['keterangan'] ?></td>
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