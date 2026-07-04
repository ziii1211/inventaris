<div class="navbar-default sidebar" role="navigation">
  <div class="sidebar-nav navbar-collapse">
    <ul class="nav" id="side-menu">

      <li>
        <a href="index.php"><i class="fa fa-dashboard fa-fw" style="margin-right: 6px;"></i> Dashboard</a>
      </li>
      <?php if ($_SESSION['level'] == 'admin') { ?>
        <li>
          <a href="#" style="display: flex; align-items: center;">
            <i style="margin-right: 10px;" class="fa fa-qrcode fa-fw"></i>
            Barang
            <span class="fa arrow" style="margin-left: auto;"></span>
          </a>
          <ul class="nav nav-second-level">
            <li>
              <a style="display: flex; align-items: center;" href="index.php?page=databarang">
                <i style="margin-right: 10px;" class="fa fa-angle-right fa-fw"></i>
                Data Barang
              </a>
            </li>
            <!-- <li>
              <a style="display: flex; align-items: center;" href="index.php?page=barangbaru">
                <i style="margin-right: 10px;" class="fa fa-angle-right fa-fw"></i>
                Tambah Barang
              </a>
            </li> -->
          </ul>
        </li>
      <?php } ?>

      <li>
        <a href="#" style="display: flex; align-items: center;"><i style="margin-right: 10px;"
            class="fa fa-sign-in fa-fw"></i> Barang Masuk<span class="fa arrow" style="margin-left: auto;"></span></a>
        <ul class="nav nav-second-level">
          <li>
            <a style="display: flex; align-items: center;" href="index.php?page=barangmasuk"><i
                style="margin-right: 10px;" class="fa fa-angle-right fa-fw" style="margin-right: 10px;"></i>Data
              Barang Masuk</a>
          </li>
          <!-- <li>
            <a style="display: flex; align-items: center;" href="index.php?page=inputbarangmasuk"><i
                style="margin-right: 10px;" class="fa fa-angle-right fa-fw" style="margin-right: 10px;"></i>Tambah
              Barang Masuk</a>
          </li> -->
        </ul>
        <!-- /.nav-second-level -->
      </li>

      <li>
        <a href="#" style="display: flex; align-items: center;">
          <i style="margin-right: 10px;" class="fa fa-sign-out fa-fw"></i>
          Barang Keluar
          <span class="fa arrow" style="margin-left: auto;"></span></a>
        </a>
        <ul class="nav nav-second-level">
          <li>
            <a style="display: flex; align-items: center;" href="index.php?page=barangkeluar"><i
                style="margin-right: 10px;" class="fa fa-angle-right fa-fw" style="margin-right: 10px;"></i>Data Barang
              Keluar</a>
          </li>
          <!-- <li>
            <a style="display: flex; align-items: center;" href="index.php?page=inputbarangkeluar"><i style="margin-right: 10px;"
                class="fa fa-angle-right fa-fw" style="margin-right: 10px;"></i>Tambah Barang Keluar</a>
          </li> -->
        </ul>
        <!-- /.nav-second-level -->
      </li>

      <li>
        <a href="#" style="display: flex; align-items: center;"><i style="margin-right: 10px;"
            class="fa fa-th-list fa-fw"></i> Peminjaman<span class="fa arrow" style="margin-left: auto;"></span></a>
        <ul class="nav nav-second-level">
          <li>
            <a style="display: flex; align-items: center;" href="index.php?page=peminjaman"><i
                style="margin-right: 10px;" class="fa fa-angle-right fa-fw" style="margin-right: 10px;"></i>Data
              Peminjaman</a>
          </li>
          <!-- <li>
            <a style="display: flex; align-items: center;" href="index.php?page=formpeminjaman"><i
                style="margin-right: 10px;" class="fa fa-angle-right fa-fw" style="margin-right: 10px;"></i>Tambah
              Peminjaman</a>
          </li> -->
        </ul>
      </li>

      <li>
        <a href="#" style="display: flex; align-items: center;"><i style="margin-right: 10px;"
            class="fa fa-th-list fa-fw"></i>permohonan<span class="fa arrow" style="margin-left: auto;"></span></a>
        <ul class="nav nav-second-level">
          <li>
            <a style="display: flex; align-items: center;" href="index.php?page=permintaan"><i
                style="margin-right: 10px;" class="fa fa-angle-right fa-fw" style="margin-right: 10px;"></i>Data
              Permohonan</a>
          </li>
          <!-- <li>
            <a style="display: flex; align-items: center;" href="index.php?page=formpermintaan"><i
                style="margin-right: 10px;" class="fa fa-angle-right fa-fw" style="margin-right: 10px;"></i>Tambah
              Permintaan</a>
          </li> -->
        </ul>
      </li>


      <?php if ($_SESSION['level'] == 'admin') { ?>
        <li>
          <a style="display: flex; align-items: center;" href="index.php?page=datastok">
            <i style="margin-right: 10px;" class="fa fa-truck fa-fw"></i>
            Stok
          </a>
        </li>
        <li>
          <a style="display: flex; align-items: center;" href="#">
            <i style="margin-right: 10px;" class="fa fa-th-list fa-users"></i>
            karyawan
            <span class="fa arrow" style="margin-left: auto;"></span>
          </a>
          <ul class="nav nav-second-level">
            <li>
              <a style="display: flex; align-items: center;" href="karyawan.php">
                <i style="margin-right: 10px;" class="fa fa-angle-right fa-fw"></i>
                Data Karyawan
              </a>
            </li>
            <!-- <li>
              <a style="display: flex; align-items: center;" href="karyawan.php?page=karyawanbaru">
                <i class="fa fa-angle-right fa-fw" style="margin-right: 10px;"></i>
                Tambah Karyawan
              </a>
            </li> -->
          </ul>
        </li>

        <li>
          <a style="display: flex; align-items: center;" href="#">
            <i style="margin-right: 10px;" class="fa fa-th-list fa-users"></i>
            Laporan
            <span class="fa arrow" style="margin-left: auto;"></span>
          </a>
          <ul class="nav nav-second-level">
            <li>
              <a style="display: flex; align-items: center;" href="laporanbarangmasuk.php">
                <i style="margin-right: 10px;" class="fa fa-angle-right fa-fw"></i>
                Barang Masuk
              </a>
            </li>
            <li>
              <a style="display: flex; align-items: center;" href="laporanbarangkeluar.php">
                <i class="fa fa-angle-right fa-fw" style="margin-right: 10px;"></i>
                Barang Keluar
              </a>
            </li>
            <li>
              <a style="display: flex; align-items: center;" href="laporanpeminjaman.php">
                <i class="fa fa-angle-right fa-fw" style="margin-right: 10px;"></i>
                Peminjaman
              </a>
            </li>
            <li>
              <a style="display: flex; align-items: center;" href="laporanpermintaan.php">
                <i class="fa fa-angle-right fa-fw" style="margin-right: 10px;"></i>
                Permohonan
              </a>
            </li>
            <li>
              <a style="display: flex; align-items: center;" href="laporanstok.php">
                <i class="fa fa-angle-right fa-fw" style="margin-right: 10px;"></i>
                Stok
              </a>
            </li>
          </ul>
        </li>
      <?php } ?>
      <li>
        <a style="display: flex; align-items: center;" href="index.php?page=pengaturan">
          <i style="margin-right: 10px;" class="fa fa-wrench fa-fw"></i>
          Pengaturan
        </a>
      </li>
    </ul>
  </div>
</div>