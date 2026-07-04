<!DOCTYPE html>
<html>

<head>
	<title>CETAK PRINT DATA DARI DATABASE DENGAN PHP - WWW.WRAPUPPRO.COM</title>
</head>

<body>
	<img style="position: absolute;margin-left: 40px; margin-top: 5px; width: 80px;" src="../img/banjar.png">
	<center>
		<p>
		<ol style="list-style-type: none; margin-left: 40px;">
			<li>PEMERINTAH KOTA BANJARMASIN</li>
      		<li style="font-size: larger;"><b> UPTD DINAS KEBUDAYAAN, KEPEMUDAAN, OLAHRAGA DAN PARIWISATA</b></li>
      		<li style="font-size: smaller;">Kapten Piere Tendean No.07, RT.16/RW.2, Kota Banjarmasin</li>
      		<li style="font-size: smaller;">Telp (0711) 352-282-421</li>
		</ol>
		</p>
		<ol style="list-style-type: none; ">
			<li></li>
			<hr />
			<li></li>
			<hr size="2" style="background-color: black; border-color: black;" />
		</ol>

		<h3>LAPORAN DATA BARANG</h3>
	</center>

	<?php
	include  '../config/config.php';
	session_start();
	?>

	<table border="1" style="width: 100%;">
		<tr>
			<th width="1%">No</th>
			<th>Kode Barang</th>
			<th>Nama Barang</th>
			<th>Spesifikasi</th>
			<th>Lokasi Barang</th>
			<th>Kategori</th>
			<th>Kondisi</th>
			<th>Jenis Barang</th>
			<th>Keterangan</th>
		</tr>
		<?php
		$no = 1;
		$date = date("d-m-Y");
		$sql = mysqli_query($conn, "select * from tbl_barang");
		while ($data = mysqli_fetch_array($sql)) {
		?>
			<tr>
				<td><?php echo $no++; ?></td>
				<td><?php echo $data['kode_barang']; ?></td>
				<td><?php echo $data['nama_barang']; ?></td>
				<td><?php echo $data['spesifikasi']; ?></td>
				<td><?php echo $data['lokasi_barang']; ?></td>
				<td><?php echo $data['kategori']; ?></td>
				<td><?php echo $data['kondisi']; ?></td>
				<td><?php echo $data['jenis_brg']; ?></td>
				<td><?php echo $data['keterangan']; ?></td>
			</tr>
		<?php
		}
		?>
	</table>

	<div class='footer'>
		<div style='margin-top:10px; text-align: right; '>Banjarmasin, <?= $date ?></div>
		<div style='margin-top:90px; margin-right:5px; text-align: right;'>M SYARIF, SH, MH</div>
		<div style='margin-right:5px; text-align: right;'>NIP. 198205012010011001</div>
	</div>
	<!-- <div class='page' align='center'>Hal - .$page.</div>; -->
	</div>

	<script>
		window.print();
	</script>

</body>

</html>