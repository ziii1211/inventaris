<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">Barang Keluar</h1>
    </div>
    <!-- /.col-lg-12 -->
</div>
<!-- /.row -->
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                Input Barang Keluar
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-lg-6">
                        <form action="pages/proses_barangkeluar.php?aksi=tambahbarangkeluar" method="post" enctype="multipart/form-data">
                            <div class="form-group">
                                <label>ID Barang Keluar</label>
                                <input type="text" placeholder="ID Barang Keluar" name="id_keluarbarang" class="form-control" required value="<?= $hasilkodekeluar ?>" readonly>
                                <input type="hidden" placeholder="ID Barang Keluar" name="kode_keluar" class="form-control" required value="<?= $hasilkodekeluar ?>" readonly>
                            </div>
                            <div class="form-group">
                                <label>Kode Barang</label>
                                <input type="text" placeholder="Kode Barang" name="kode_barang" class="form-control" required value="<?= $hasilkode ?>" readonly id="kode_barang">
                            </div>
                            <div class="form-group">
                                <label>Nama Barang</label>
                                <select name="nama_barang" class="form-control" required id="nama_barang">
                                    <option value="">Pilih Barang</option>
                                    <?php
                                    foreach ($db->barang() as $brg) {
                                    ?>
                                        <option value="<?= $brg['nama_barang'] ?>" data-kode="<?= $brg['kode_barang'] ?>"><?= $brg['nama_barang'] ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>

                            <script>
                                // Fungsi untuk mengupdate Kode Barang ketika Nama Barang dipilih
                                document.getElementById("nama_barang").addEventListener("change", function() {
                                    var selectedOption = this.options[this.selectedIndex];
                                    var kodeBarang = selectedOption.getAttribute("data-kode");
                                    // Mengupdate nilai input Kode Barang
                                    document.getElementById("kode_barang").value = kodeBarang;
                                });
                            </script>

                            <div class="form-group">
                                <label>Tanggal Keluar</label>
                                <input type="date" placeholder="Tanggal Keluar" name="tgl_keluar" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Penerima</label>
                                <select name="penerima" class="form-control" required>
                                    <option value="" selected disabled>Pilih Penerima</option>
                                    <?php
                                    // Ambil data karyawan dari tabel tbl_karyawan
                                    foreach ($kr->karyawan() as $karyawan) {
                                    ?>
                                        <option value="<?= $karyawan['nama_karyawan'] ?>"><?= $karyawan['nama_karyawan'] ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label>Jumlah Keluar</label>
                            <input type="text" placeholder="Jumlah Keluar" name="jumlah_keluar" class="form-control" required pattern="[0-9]+">
                        </div>

                        <div class="form-group">
                            <button type="submit" name="submit" value="Simpan" class="btn btn-default" style="background-color: #333; color: #fff;">Submit</button>
                            <a href='?page=databarang' class="btn btn-default">Batal</a>
                        </div>
                    </div>
                    </form>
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