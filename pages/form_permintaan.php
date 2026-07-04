<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">Form Permohonan Barang</h1>
    </div>
</div>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                Input Data Permohonan Barang
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-lg-6">
                        <form action="pages/proses_barang.php?aksi=tambahdatapermintaan" method="post">
                            <div class="form-group">
                                <label>Kode Barang</label>
                                <select name="kode_barang" id="kode_barang" class="form-control" required>
                                    <option value="">Pilih Kode Barang</option>
                                    <?php
                                    $barangData = [];
                                    foreach ($db->barang() as $brg) {
                                        echo '<option value="' . $brg['kode_barang'] . '">' . $brg['kode_barang'] . ' - ' . $brg['nama_barang'] . '</option>';
                                        $barangData[$brg['kode_barang']] = $brg['nama_barang'];
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Nama Barang</label>
                                <input type="text" name="nama_barang" id="nama_barang" class="form-control" required readonly>
                            </div>
                            <div class="form-group">
                                <label>Nama Karyawan</label>
                                <select name="nama_karyawan" class="form-control" required>
                                    <option value="" selected disabled>Pilih Karyawan</option>
                                    <?php
                                    foreach ($kr->karyawan() as $karyawan) {
                                        echo '<option value="' . $karyawan['nama_karyawan'] . '">' . $karyawan['nama_karyawan'] . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label>Jumlah Permohonan</label>
                            <input type="number" name="jumlah_permintaan" id="jumlah_permintaan" class="form-control" required min="1">
                        </div>
                        <div class="form-group">
                            <label>Tanggal Permintaan</label>
                            <input type="date" name="tanggal" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Keterangan</label>
                            <textarea name="keterangan" class="form-control" required placeholder="keterangan"></textarea>
                        </div>
                        <button type="submit" name="submit" value="Simpan" class="btn btn-default" style="background-color: #333; color: #fff;">Submit</button>
                        <a href='?page=datapermintaan' class="btn btn-default">Batal</a>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const kodeBarangSelect = document.getElementById("kode_barang");
        const namaBarangInput = document.getElementById("nama_barang");

        // Data barang dalam format JavaScript
        const barangData = <?= json_encode($barangData) ?>;

        kodeBarangSelect.addEventListener("change", function() {
            const selectedKode = this.value;
            namaBarangInput.value = barangData[selectedKode] || "";
        });
    });
</script>