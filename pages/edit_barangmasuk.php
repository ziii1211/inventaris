<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">Data Barang Masuk</h1>
    </div>
    <!-- /.col-lg-12 -->
</div>
<!-- /.row -->
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                Update Barang Masuk
            </div>
            <div class="panel-body">
                <?php
                foreach ($db->edit_barangmasuk($_GET['id']) as $row) {
                ?>

                    <div class="row">
                        <div class="col-lg-6">
                            <form action="pages/proses_barangmasuk.php?aksi=updatebarangmasuk" method="post" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label>Kode Barang Masuk</label>
                                    <input type="text" name="id_masukbarang" value="<?= $row['id_masukbarang'] ?>" class="form-control" readonly>
                                </div>
                                <!-- <div class="form-group">
                                    <label>Pilih Supplier</label>
                                    <select name="nama_supplier" class="form-control" required>
                                        <option value="">Pilih Supplier</option>
                                        <?php
                                        foreach ($db->supplier() as $sup) {
                                        ?>
                                            <option value="<?= $sup['nama_supplier'] ?>" <?= $row['nama_supplier'] == $sup['nama_supplier'] ? 'selected' : '' ?>>
                                                <?= $sup['nama_supplier'] ?>
                                            </option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div> -->
                                <div class="form-group">
                                    <label>Nama Barang</label>
                                    <select name="nama_barang" class="form-control" required id="nama_barang">
                                        <option value="">Pilih Barang</option>
                                        <?php
                                        foreach ($db->barang() as $brg) {
                                        ?>
                                            <option value="<?= $brg['nama_barang'] ?>" data-kode="<?= $brg['kode_barang'] ?>" <?= $row['nama_barang'] == $brg['nama_barang'] ? 'selected' : '' ?>>
                                                <?= $brg['nama_barang'] ?>
                                            </option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Kode Barang</label>
                                    <input type="text" name="kode_barang" class="form-control" id="kode_barang" required readonly value="<?= isset($row['kode_barang']) ? $row['kode_barang'] : '' ?>">
                                </div>

                                <script>
                                    // Fungsi untuk mengupdate Kode Barang ketika Nama Barang dipilih
                                    document.getElementById("nama_barang").addEventListener("change", function() {
                                        var selectedOption = this.options[this.selectedIndex];
                                        var kodeBarang = selectedOption.getAttribute("data-kode");
                                        // Mengupdate nilai input Kode Barang
                                        document.getElementById("kode_barang").value = kodeBarang;
                                    });

                                    // Menambahkan kode barang saat halaman pertama kali dimuat
                                    window.addEventListener("load", function() {
                                        var selectedOption = document.getElementById("nama_barang").options[document.getElementById("nama_barang").selectedIndex];
                                        var kodeBarang = selectedOption ? selectedOption.getAttribute("data-kode") : '';
                                        document.getElementById("kode_barang").value = kodeBarang;
                                    });
                                </script>

                                <div class="form-group">
                                    <label>Jumlah Masuk</label>
                                    <input type="text" placeholder="Jumlah Masuk" name="jumlah_masuk" class="form-control" value="<?= $row['jumlah_masuk'] ?>">
                                </div>

                        </div>
                        <!-- /.col-lg-6 (nested) -->
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>Sumber Dana</label>
                                <input type="text" placeholder="Sumber Dana" name="sumber_dana" class="form-control" value="<?= $row['sumber_dana'] ?>" required>
                            </div>
                            <!-- harga -->
                            <div class="form-group">
                                <label>Harga</label>
                                <input type="number" placeholder="Harga" name="harga" class="form-control" value="<?= $row['harga'] ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Tanggal Masuk</label>
                                <input type="date" placeholder="Tanggal Masuk" name="tgl_masuk" class="form-control" required value="<?= $row['tgl_masuk'] ?>">
                            </div>
                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" class="form-control" required>
                                    <option value="Disetujui" <?= $row['status'] == 'Disetujui' ? 'selected' : '' ?>>Disetujui</option>
                                    <option value="Ditolak" <?= $row['status'] == 'Ditolak' ? 'selected' : '' ?>>Ditolak</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Jenis Barang</label>
                                <input type="text" placeholder="jenis barang" name="jenis_brg" class="form-control" value="<?= $row['jenis_brg'] ?>" required>
                            </div>
                            <div class="form-group">
                                <label>satuan</label>
                                <input type="text" placeholder="Satuan" name="satuan" class="form-control" value="<?= $row['satuan'] ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <button type="submit" name="submit" value="Simpan" class="btn btn-default" style="background-color: #333; color: #fff;">Submit</button>
                        <a href='?page=databarang' class="btn btn-default">Batal</a>
                    </div>
                    </form>
                <?php } ?>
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