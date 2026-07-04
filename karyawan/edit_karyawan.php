<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">Karyawan</h1>
    </div>
    <!-- /.col-lg-12 -->
</div>
<!-- /.row -->
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                Input Data Karyawan
            </div>
            <div class="panel-body">
                <?php
                foreach ($cs->edit_karyawan($_GET['id']) as $row) {
                ?>
                    <div class="row">
                        <div class="col-lg-6">
                            <form action="karyawan/proses_karyawan.php?aksi=update" method="post" enctype="multipart/form-data">
                                <div class="form-group ">
                                    <label for="">Kode Karyawan</label>

                                    <input type="text" placeholder="kode Karyawan" name="kode_karyawan" class="form-control" required value="<?= $row['kode_karyawan'] ?>" readonly>
                                </div>
                                <div class="form-group ">
                                    <label for="">Nama Karyawan</label>

                                    <input type="text" placeholder="Nama Karyawan" name="nama_karyawan" class="form-control" required value="<?= $row['nama_karyawan'] ?>">
                                </div>
                                <div class="form-group ">
                                    <label for="">Alamat Karyawan</label>
                                    <textarea name="alamat_karyawan" class="form-control" required placeholder="Alamat Karyawan"><?= $row['alamat_karyawan'] ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Username</label>
                                    <input type="text" placeholder="Masukkan Username" name="username" class="form-control" value="<?= $row['username'] ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="password" placeholder="Masukkan Password" name="password" class="form-control">
                                    <small class="text-danger">Kosongkan jika tidak ingin mengubah.</small>
                                </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group ">
                                <label for="">Telp Karyawan</label>
                                <input type="text" placeholder="Telp Karyawan" name="telp_karyawan" class="form-control" required value="<?= $row['telp_karyawan'] ?>">
                            </div>
                            <label for="">ruangan</label>
                            <div class="form-group ">
                                <input type="text" placeholder="Ruangan" name="ruangan" class="form-control" required value="<?= $row['ruangan'] ?>">
                            </div>
                            <label for="">Divisi</label>
                            <div class="form-group ">
                                <input type="text" placeholder="Divisi" name="divisi" class="form-control" required value="<?= $row['divisi'] ?>">
                            </div>

                            <div class="form-group">
                                <button type="submit" name="submit" value="Simpan" class="btn btn-default" style="background-color: #333; color: #fff;">Submit</button>
                                <a href='?page=databarang' class="btn btn-default">Batal</a>
                            </div>
                        </div>
                        </form>
                    <?php } ?>
                    </div>
                    <!-- /.col-lg-6 (nested) -->
            </div>
            <!-- /.row (nested) -->
        </div>
        <!-- /.panel-body -->
    </div>
    <!-- /.panel -->
</div>
<!-- /.col-lg-12 -->
</div>
<!-- /.row -->