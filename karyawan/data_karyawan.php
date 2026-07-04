<?php
include('config/config.php');
?>

<div class="row">
  <div class="col-lg-12">
    <div class="page-header">
      <h1>Karyawan</h1>
      <div class="text-right" style="margin-top: -4%;">
        <!-- <a href="karyawan/cetak_karyawan.php" target="_blank" class="btn btn-default " styles=""><i
            class="fa fa-print "></i> Print </a> -->
      </div>
    </div>
  </div>
  <!-- /.col-lg-12 -->
</div>
<!-- /.row -->
<div class="row">
  <div class="col-lg-12">
    <div class="panel panel-default">
      <div class="panel-heading">

        <a href="karyawan.php?page=karyawanbaru" class="btn btn-default " styles=""><i
            class="glyphicon glyphicon-plus"></i> Tambah Data </a>
        <div class="text-right" style="margin-top: -4%;">
          <form action="karyawan.php?page=karyawan" method="GET">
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
              <th>Kode Karyawan</th>
              <th>Nama Karyawan</th>
              <th>Alamat Karyawan</th>
              <th>Telp Karyawan</th>
              <th>Ruangan</th>
              <th>Divisi</th>
              <th>Username</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php

            if (isset($_GET['cari'])) {
              $cari = $_GET['cari'];
              $data = mysqli_query($conn, "select * from tbl_karyawan where kode_karyawan like '%" . $cari . "%' || nama_karyawan like '%" . $cari . "%'");
            } else {
              $data = mysqli_query($conn, "select * from tbl_karyawan");
            }

            $no = 1;
            while ($row = mysqli_fetch_array($data)) {

            ?>

              <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $row['kode_karyawan']; ?></td>
                <td><?php echo $row['nama_karyawan']; ?></td>
                <td><?php echo $row['alamat_karyawan']; ?></td>
                <td><?php echo $row['telp_karyawan']; ?></td>
                <td><?php echo $row['ruangan']; ?></td>
                <td><?php echo $row['divisi']; ?></td>
                <td><?php echo $row['username']; ?></td>
                <td><a href="karyawan.php?id=<?= $row['kode_karyawan'] ?>&page=updatekaryawan">Edit</a> - <a
                    href="karyawan.php?hapus&id=<?= $row['kode_karyawan'] ?>"
                    onclick="return confirm('Yakin mau dihapus?');">Hapus</a></td>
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