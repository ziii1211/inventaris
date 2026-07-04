<?php
include('config/config.php');
?>

<div class="row">
  <div class="col-lg-12">
    <div class="page-header">
      <h1>Laporan Peminjaman</h1>
      <div class="text-right" style="margin-top: -4%;">
        <!-- Form untuk memilih rentang tanggal -->
        <form action="pages/cetak_peminjaman.php" method="GET" target="_blank">
          <label for="tanggal_awal">Tanggal Awal:</label>
          <input type="date" name="tanggal_awal" id="tanggal_awal" required>
          <label for="tanggal_akhir">Tanggal Akhir:</label>
          <input type="date" name="tanggal_akhir" id="tanggal_akhir" required>
          <input type="submit" value="Cetak" class="btn btn-default">
        </form>
      </div>
    </div>

  </div>
  <!-- /.col-lg-12 -->
</div>
<!-- /.row -->
<div class="row">
  <div class="col-lg-12">
    <div class="panel panel-default">

      <!-- /.panel-heading -->
      <div class="panel-body">
        <table width="100%" class="table table-striped table-bordered table-hover" cellpadding="0" cellspacing="0"
          id="dataTables-example">
          <thead>
            <tr>
              <th>No</th>
              <th>No Pinjam</th>
              <th>Tanggal Pinjam</th>
              <th>Kode Barang</th>
              <th>Nama Barang</th>
              <th>Jumlah Pinjam</th>
              <th>Nama Peminjam</th>
              <th>Tanggal Kembali</th>
              <th>Keterangan</th>
            </tr>
          </thead>
          <tbody>
            <?php

            if (isset($_GET['cari'])) {
              $cari = $_GET['cari'];
              $data = mysqli_query($conn, "select * from tbl_pinjam where kode_barang like '%" . $cari . "%' || nama_barang like '%" . $cari . "%' || nomor_pinjam like '%" . $cari . "%'");
            } else {
              $data = mysqli_query($conn, "select * from tbl_pinjam");
            }

            $no = 1;
            while ($row = mysqli_fetch_array($data)) {

            ?>
              <tr>
                <td><?php echo $no++ ?></td>
                <td><?php echo $row['nomor_pinjam'] ?></td>
                <td><?php echo $row['tgl_pinjam'] ?></td>
                <td><?php echo $row['kode_barang'] ?></td>
                <td><?php echo $row['nama_barang'] ?></td>
                <td><?php echo $row['jumlah_pinjam'] ?></td>
                <td><?php echo $row['peminjam'] ?></td>
                <td><?php echo $row['tgl_kembali'] ?></td>
                <td style="color:red; font-weight: bold;"><?= $row['keterangan'] ?></td>

              </tr>
            <?php }
            ?>
          </tbody>
        </table>
        <!-- /.table-responsive -->

      </div>
      <!-- /.panel-body -->
    </div>
    <!-- /.panel -->
  </div>
  <!-- /.col-lg-12 -->
</div>
<!-- /.row -->