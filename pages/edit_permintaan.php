<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">Edit Permintaan Barang</h1>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                Update Permintaan Barang
            </div>
            <div class="panel-body">
                <?php
                foreach ($db->edit_permintaan($_GET['id']) as $row) {
                ?>
                    <div class="row">
                        <div class="col-lg-6">
                            <form action="pages/proses_barang.php?aksi=updatepermintaan" method="post">
                                <div class="form-group">
                                    <label>ID Permintaan</label>
                                    <input type="text" name="id_permintaan" class="form-control" required value="<?= $row['id_permintaan'] ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Kode Barang</label>
                                    <input type="text" name="kode_barang" class="form-control" id="kode_barang" required readonly value="<?= isset($row['kode_barang']) ? $row['kode_barang'] : '' ?>">
                                </div>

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

                                <script>
                                    document.getElementById("nama_barang").addEventListener("change", function() {
                                        var selectedOption = this.options[this.selectedIndex];
                                        var kodeBarang = selectedOption.getAttribute("data-kode");
                                        document.getElementById("kode_barang").value = kodeBarang;
                                    });

                                    window.addEventListener("load", function() {
                                        var selectedOption = document.getElementById("nama_barang").options[document.getElementById("nama_barang").selectedIndex];
                                        var kodeBarang = selectedOption ? selectedOption.getAttribute("data-kode") : '';
                                        document.getElementById("kode_barang").value = kodeBarang;
                                    });
                                </script>

                                <div class="form-group">
                                    <label>Jumlah Permintaan</label>
                                    <input type="text" name="jumlah_permintaan" class="form-control" required value="<?= $row['jumlah_permintaan'] ?>" pattern="[0-9]+">
                                </div>
                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="status" class="form-control" required>
                                        <option value="Disetujui" <?= $row['status'] == 'Disetujui' ? 'selected' : '' ?>>Disetujui</option>
                                        <option value="Ditolak" <?= $row['status'] == 'Ditolak' ? 'selected' : '' ?>>Ditolak</option>
                                    </select>
                                </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>Nama Karyawan</label>
                                <select name="nama_karyawan" class="form-control" required>
                                    <option value="" selected disabled>Pilih Karyawan</option>
                                    <?php
                                    foreach ($kr->karyawan() as $karyawan) {
                                    ?>
                                        <option value="<?= $karyawan['nama_karyawan'] ?>" <?= $row['nama_karyawan'] == $karyawan['nama_karyawan'] ? 'selected' : '' ?>>
                                            <?= $karyawan['nama_karyawan'] ?>
                                        </option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Tanggal Permintaan</label>
                                <input type="date" name="tanggal" class="form-control" required value="<?= $row['tanggal'] ?>">
                            </div>
                            <div class="form-group">
                                <label>Keterangan</label>
                                <input type="text" placeholder="Keterangan" name="keterangan" class="form-control" required value="<?= $row['keterangan'] ?>">
                            </div>
                        </div>
                    </div>
            </div>



            <div class="col-lg-12">
                <button type="submit" name="submit" value="Simpan" class="btn btn-default" style="background-color: #333; color: #fff;">Submit</button>
                <a href='?page=datapermintaan' class="btn btn-default">Batal</a>
            </div>
            </form>
        <?php } ?>
        </div>
    </div>
</div>
</div>