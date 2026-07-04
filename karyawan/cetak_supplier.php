<!DOCTYPE html>
<html>

<head>
  <title>LAPORAN DATA SUPPLIER</title>
</head>

<body>
  <img style="position: absolute;margin-left: 40px; margin-top: 5px; width: 100px;" src="../img/banjar.png">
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

    <h3>LAPORAN DATA SUPPLIER</h3>
  </center>

  <?php
  include  '../config/config.php';
  session_start();
  ?>

  <table border="1" style="width: 100%">
    <tr>
      <th width="1%">No</th>
      <th>Kode Supplier</th>
      <th>Nama Supplier</th>
      <th>Alamat Supplier</th>
      <th>Telp Supplier</th>
      <th>Kota Supplier</th>
    </tr>
    <?php
    $no = 1;
    $date = date("d-m-Y");
    $sql = mysqli_query($conn, "select * from tbl_supplier");
    while ($data = mysqli_fetch_array($sql)) {
    ?>
      <tr>
        <td align='center'><?= $no++ ?></td>
        <td align='center'><?= $data['kode_supplier'] ?></td>
        <td align='left'><?= $data['nama_supplier'] ?></td>
        <td align='left'><?= $data['alamat_supplier'] ?></td>
        <td align='left'><?= $data['telp_supplier'] ?></td>
        <td align='left'><?= $data['kota_supplier'] ?></td>
      </tr>
    <?php
    }
    ?>
  </table>

  <div class='footer'>
    <div style='margin-top:10px; text-align: right; '>Banjarmasin, <?= $date ?></div>
    <div style='margin-top:90px; margin-right:5px; text-align: right;'><?= $_SESSION['username'] ?></div>
  </div>
  <!-- <div class='page' align='center'>Hal - .$page.</div>; -->
  </div>

  <script>
    window.print();
  </script>

</body>

</html>