<?php
include('config/config.php');
?>

<div class="row">
  <div class="col-lg-12">
    <div class="page-header">
      <h1>Data Permohonan</h1>
      <!-- <div class="text-right" style="margin-top: -4%;">
        <form action="permintaan/cetak_permintaan.php" method="GET" target="_blank">
          <label for="tanggal_awal">Tanggal Awal:</label>
          <input type="date" name="tanggal_awal" id="tanggal_awal" required>
          <label for="tanggal_akhir">Tanggal Akhir:</label>
          <input type="date" name="tanggal_akhir" id="tanggal_akhir" required> 
          <input type="submit" value="Cetak" class="btn btn-default">
        </form>
      </div> -->
    </div>

  </div>
  <!-- /.col-lg-12 -->
</div>
<!-- /.row -->
<div class="row">
  <div class="col-lg-12">
    <div class="panel panel-default">
      <div class="panel-heading">
        <a href="index.php?page=formpermintaan" class="btn btn-default " styles=""><i
            class="glyphicon glyphicon-plus "></i> Tambah Data </a>
        <div class="text-right" style="margin-top: -4%;">
          <form action="permintaan.php?page=data_permintaan" method="GET">
            <label>Cari </label>
            <input type="text" name="cari">
            <input type="submit" value="Search">
          </form>

          <?php
          if (isset($_GET['cari'])) {
            $cari = $_GET['cari'];
            echo "<b>Hasil pencarian : " . $cari . "</b>";
          }
          ?>
        </div>
      </div>
      <!-- /.panel-heading -->
      <div class="panel-body">
        <table width="100%" class="table table-striped table-bordered table-hover" cellpadding="0" cellspacing="0"
          id="dataTables-example">
          <thead>
            <tr>
              <th>No</th>
              <th>Kode Barang</th>
              <th>Nama Barang</th>
              <th>Jumlah Permohonan</th>
              <th>Nama Karyawan</th>
              <th>Tanggal</th>
              <th>Status</th>
              <th>Keterangan</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php

            if (isset($_GET['cari'])) {
              $cari = $_GET['cari'];
              $data = mysqli_query($conn, "select * from tbl_permintaan where kode_barang like '%" . $cari . "%' || nama_barang like '%" . $cari . "%' || nomor_permintaan like '%" . $cari . "%'");
            } else {
              $data = mysqli_query($conn, "select * from tbl_permintaan");
            }

            $no = 1;
            while ($row = mysqli_fetch_array($data)) {

            ?>
              <tr>
                <td><?php echo $no++ ?></td>
                <td><?php echo $row['kode_barang'] ?></td>
                <td><?php echo $row['nama_barang'] ?></td>
                <td><?php echo $row['jumlah_permintaan'] ?></td>
                <td><?php echo $row['nama_karyawan'] ?></td>
                <td><?php echo $row['tanggal'] ?></td>
                <td><?php echo $row['keterangan'] ?></td>
                <td><?php echo $row['status'] ?></td>
                <td>
                  <?php if ($_SESSION['level'] == 'admin') { ?>
                    <a href="permintaan.php?id=<?= $row['id_permintaan'] ?>&page=updatepermintaan">Edit</a> - <a
                      href="permintaan.php?hapus&id=<?= $row['id_permintaan'] ?>"
                      onclick="return confirm('Yakin mau dihapus?');">Hapus</a>
                  <?php } ?>
                </td>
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