<div class="row">
    <div class="col-lg-12">
        <div class="page-header">
            <h1>Data Stok</h1>
            <!-- <div class="text-right" style="margin-top: -4%;">
                <form action="stok/cetak_stok.php" method="GET" target="_blank">
                    <label for="tanggal_awal">Tanggal Awal:</label>
                    <input type="date" name="tanggal_awal" id="tanggal_awal" required>
                    <label for="tanggal_akhir">Tanggal Akhir:</label>
                    <input type="date" name="tanggal_akhir" id="tanggal_akhir" required>
                    <input type="submit" value="Cetak" class="btn btn-default">
                </form> 
            </div> -->
        </div>
    </div>
</div>
<!-- /.row -->
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                Stok Barang
                <div class="text-right" style="margin-top: -2%;">
                    <form action="stok.php?page=datastok" method="GET">
                        <label>Cari </label>
                        <input type="text" name="cari" placeholder="Masukkan Kode Barang">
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
                <table width="100%" class="table table-striped table-bordered table-hover" cellpadding="0" cellspacing="0" id="dataTables-example">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <!-- <th>Jumlah Barang Masuk</th>
                            <th>Jumlah Barang Keluar</th> -->
                            <th>Total Stok Barang</th>
                            <th>Keterangan</th>
                            <th>Spesifikasi</th>
                            <th>Jenis Barang</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Menambahkan filter tanggal pada query
                        if (isset($_GET['cari'])) {
                            $cari = $_GET['cari'];
                            if (isset($_GET['tanggal_awal']) && isset($_GET['tanggal_akhir'])) {
                                $tanggal_awal = $_GET['tanggal_awal'];
                                $tanggal_akhir = $_GET['tanggal_akhir'];
                                $data = mysqli_query($conn, "SELECT * from tbl_barang as a inner join tbl_stok as b on a.kode_barang=b.kode_barang 
                                                            where a.kode_barang like '%" . $cari . "%' 
                                                            and b.tanggal between '$tanggal_awal' and '$tanggal_akhir'");
                            } else {
                                $data = mysqli_query($conn, "SELECT * from tbl_barang as a inner join tbl_stok as b on a.kode_barang=b.kode_barang 
                                                            where a.kode_barang like '%" . $cari . "%'");
                            }
                        } else {
                            if (isset($_GET['tanggal_awal']) && isset($_GET['tanggal_akhir'])) {
                                $tanggal_awal = $_GET['tanggal_awal'];
                                $tanggal_akhir = $_GET['tanggal_akhir'];
                                $data = mysqli_query($conn, "SELECT * from tbl_barang as a inner join tbl_stok as b on a.kode_barang=b.kode_barang 
                                                            where b.tanggal between '$tanggal_awal' and '$tanggal_akhir'");
                            } else {
                                $data = mysqli_query($conn, "SELECT * from tbl_barang as a inner join tbl_stok as b on a.kode_barang=b.kode_barang");
                            }
                        }

                        $no = 1;
                        while ($row = mysqli_fetch_array($data)) {
                        ?>
                            <tr>
                                <td><?php echo $no++ ?></td>
                                <td><?php echo $row['kode_barang'] ?></td>
                                <td><?php echo $row['nama_barang'] ?></td>
                                <td><?php echo $row['total_barang'] ?></td>
                                <td><?php echo $row['keterangan'] ?></td>
                                <td><?php echo $row['spesifikasi'] ?></td>
                                <td><?php echo $row['jenis_brg'] ?></td>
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