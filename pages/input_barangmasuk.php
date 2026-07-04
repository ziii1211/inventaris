<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">Barang Masuk</h1>
    </div>
    <!-- /.col-lg-12 -->
</div>
<!-- /.row -->
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                Input Barang Masuk
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-lg-6">
                        <form action="pages/proses_barangmasuk.php?aksi=tambahbarangmasuk" method="post" enctype="multipart/form-data">
                            <div class="form-group">
                                <label>Kode Barang Masuk</label>
                                <input type="text" placeholder="kode Barang Masuk" name="id_masukbarang" class="form-control" required value="<?= $hasilkodemasuk ?>" readonly>
                            </div>
                            <div class="form-group">
                                <label>Kode Barang</label>
                                <input type="text" placeholder="Kode Barang Masuk" name="kode_barang" class="form-control" required value="<?= $hasilkode ?>" readonly id="kode_barang">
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
                                <label>Tanggal Masuk</label>
                                <input type="date" placeholder="Tanggal Masuk" name="tgl_masuk" class="form-control" required>
                            </div>

                            <!-- <div class="form-group">
                                <label>Pilih Supplier</label>
                                <select name="nama_supplier" class="form-control" required>
                                    <option value="">Pilih Supplier</option>
                                    <?php
                                    foreach ($db->supplier() as $sup) {
                                    ?>
                                        <option value="<?= $sup['nama_supplier'] ?>"><?= $sup['nama_supplier'] ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div> -->
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label>Jumlah Masuk</label>
                            <input type="text" placeholder="Masukan jumlah masuk" name="jumlah_masuk" class="form-control" required pattern="[0-9]+">
                        </div>

                        <div class="form-group">
                            <label>Kode Karyawan</label>
                            <input type="text" placeholder="kode supply" name="kode_supplier" class="form-control" required value="<?= $hasilkode1 ?>" readonly>
                        </div>

                        <div class="form-group">
                            <label>Sumber Dana</label>
                            <input type="text" placeholder="Sumber Dana" name="sumber_dana" class="form-control">
                        </div>

                        <!-- harga -->
                        <div class="form-group">
                            <label>Harga</label>
                            <input type="number" placeholder="Harga" name="harga" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Jenis Barang</label>
                            <select name="jenis_brg" class="form-control" required id="jenis_brg">
                                <option value="">Pilih Barang</option>
                                <?php
                                foreach ($db->barang() as $brg) {
                                ?>
                                    <option value="<?= $brg['jenis_brg'] ?>" data-kode="<?= $brg['kode_barang'] ?>"><?= $brg['jenis_brg'] ?></option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>satuan</label>
                            <input type="text" placeholder="satuan" name="satuan" class="form-control" required>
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