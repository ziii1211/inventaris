<?php

include_once("config/Class_BarangKeluar.php");
$cs = new Class_BarangKeluar();

include_once("config/config.php");
include_once("fungsi/nomatbrgkeluar.php");
include_once("fungsi/nomatsupplier.php");

include_once("config/Class_Karyawan.php");
$kr = new Class_Karyawan();


if (isset($_GET['hapus'])) {

    $cs->hapus_barangkeluar($_GET['id']);
    echo "<script>alert('data barang berhasil dihapus'); window.location.href='barangkeluar.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<?php
include_once("config/Class_BarangKeluar.php");
$db = new Class_BarangKeluar();


?>

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>DISBUDPORAPAR</title>

    <?php
    include_once("includes/header.php"); ?>

</head>

<body>

    <div id="wrapper">

        <!-- Navigation -->
        <?php include_once("includes/navbar.php"); ?>
        <!-- /.navbar-top-links -->
        <?php include_once("includes/sidebar.php"); ?>

        <!-- /.navbar-static-side -->
        <div id="page-wrapper">

            <?php

            if (isset($_GET['page']) && $_GET['page'] == "barangkeluarbaru") {

                include_once("pages/form_peminjaman.php");
            } else if (isset($_GET['page']) && $_GET['page'] == "updatebarangkeluar") {

                include_once("pages/edit_barangkeluar.php");
            } else {
                include_once("pages/laporan_barangkeluar.php");
            }

            ?>

        </div>
        <!-- /#pag-wrapper -->

    </div>
    <!-- /#wrapper -->

    <?php include_once("includes/footer.php"); ?>

    <!-- <script>
$(document).ready(function() {
$('#dataTables-example').DataTable({
responsive: true
});
});
</script>
 -->
</body>

</html>