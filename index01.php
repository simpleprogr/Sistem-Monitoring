<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
session_start();
//$timeout = 1;
//$logout = "login.php";

//$timeout = $timeout * 60;
//if (isset($_SESSION['start_session'])) {
//  $elapsed_time = time() - $_SESSION['start_session'];
//  if ($elapsed_time >= $timeout) {
//    session_destroy();
//    echo "<script type ='text/javascript'>alert('Sesi Telah Berakhir, Silahkan Login Kembali');window.location='$logout'</script>";
//  }
//}
//$_SESSION['start_session'] = time();



$koneksi = new mysqli("localhost", "root", "", "secondary");

if (empty($_SESSION['superadmin'])) {

  header("location:login.php");
}

?>



<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <link href='secon.png' rel='shortcut icon'>

  <title>Sistem Informasi Manajemen | Secondary Shoe</title>
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
  <script type="text/javascript" src="js/jquery.js"></script>
  <script type="text/javascript" src="js/bootstrap.js"></script>
  <!-- Custom fonts for this template-->
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">


  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>

  <!-- Custom styles for this template-->
  <link href="css/sb-admin-2.min.css" rel="stylesheet">


  <!-- Custom styles for this page -->
  <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">


</head>

<body id="page-top">

  <!-- Page Wrapper -->
  <div id="wrapper">

    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-dark sidebar sidebar-dark accordion" id="accordionSidebar">

      <!-- Sidebar - Brand -->
      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index3.php">
        <div class="sidebar-brand-icon">
          <img class="img-profile rounded-circle" src="img/secon.png" width="55" height="45"></img>
        </div>
        <div class="sidebar-brand-text mx-2">SecondaryShoe</div>
      </a>

      <!-- Divider -->
      <hr class="sidebar-divider my-0">


      <?php
      if ($_SESSION['superadmin']) {
        $user = $_SESSION['superadmin'];
      }
      $sql = $koneksi->query("select * from users where id='$user'");
      $data = $sql->fetch_assoc();
      ?>



      <!--sidebar start-->

      <li class="d-flex align-items-center justify-content-center">
        <a class="nav-link">
          <img src="img/<?php echo $data['foto'] ?>" class="img-circle" width="100" height="90" alt="User" /></a>
      <li class="d-flex align-items-center justify-content-left">
      </li>
      </li>
      <li class="nav-item ">
        <a class="nav-link">
          <div class="d-flex align-items-center justify-content-center" class="name"> <?php echo  $data['nama']; ?></div>
          </font>
          <div class="d-flex align-items-center justify-content-center" class="email"><strong> <?php echo $data['jabatan']; ?></strong></div>
        </a>
      </li>




      <!-- Nav Item - Dashboard -->
      <li class="nav-item active">
        <a class="nav-link" href="?page=home3">
          <i class="fas fa-fw fa-home"></i>
          <span>Dashboard</span></a>
      </li>

      <!-- Divider -->
      <hr class="sidebar-divider">

      <!-- Heading -->
      <div class="sidebar-heading">
        Pilih Menu
      </div>

      <!-- Nav Item - Pages Collapse Menu -->



      <li class="nav-item active">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsepgw" aria-expanded="true" aria-controls="collapsepgw">
          <i class="fas fa-fw fa-folder"></i>
          <span>Pegawai</span>
        </a>
        <div id="collapsepgw" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Menu:</h6>
            <a class="collapse-item" href="?page=pengguna">Data Pegawai</a>
            <a class="collapse-item" href="?page=absensi">Absensi Pegawai</a>
            <a class="collapse-item" href="?page=gaji">Gaji Pegawai</a>
            <a class="collapse-item" href="?page=shift">Shift Pegawai</a>


          </div>
        </div>
      </li>

      <li class="nav-item active">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseData" aria-expanded="true" aria-controls="collapseData">
          <i class="fas fa-fw fa-folder"></i>
          <span>Data Inventory</span>
        </a>
        <div id="collapseData" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Menu:</h6>
            <a class="collapse-item" href="?page=gudang">Data Barang</a>
            <a class="collapse-item" href="?page=jenisbarang">Jenis Barang</a>
            <a class="collapse-item" href="?page=merkbarang">Merk Barang</a>
            <a class="collapse-item" href="?page=limitbarang">Limit Barang</a>
            <a class="collapse-item" href="?page=satuanbarang">Satuan Barang</a>
            <a class="collapse-item" href="?page=supplier">Data Supplier</a>
            <!--<a class="collapse-item" href="?page=wilayah">Data Wilayah</a>-->

          </div>
        </div>
      </li>



      <li class="nav-item active">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages" aria-expanded="true" aria-controls="collapsePages">
          <i class="fas fa-fw fa-dollar-sign"></i>
          <span>Transaksi</span>
        </a>
        <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Menu:</h6>
            <a class="collapse-item" href="?page=barangmasuk">Barang Masuk</a>
            <a class="collapse-item" href="?page=barangkeluar">Barang Keluar</a>
            <a class="collapse-item" href="?page=kasir">Penjualan</a>


          </div>
        </div>
      </li>


      <li class="nav-item active">
        <a class="nav-link" href="?page=keuangan">
          <i class="fas fa-fw fa-dollar-sign"></i>
          <span>Keuangan</span></a>
      </li>



      <!-- Heading -->
      <div class="sidebar-heading">
        Laporan
      </div>



      <li class="nav-item active">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseLaporan" aria-expanded="true" aria-controls="collapseLaporan">
          <i class="fas fa-fw fa-folder"></i>
          <span>Laporan</span>
        </a>
        <div id="collapseLaporan" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Menu Laporan:</h6>
            <a class="collapse-item" href="?page=laporan_supplier">Laporan Supplier</a>
            <a class="collapse-item" href="?page=laporan_barangmasuk">Laporan Barang Masuk</a>
            <a class="collapse-item" href="?page=laporan_barangkeluar">Laporan Barang Keluar</a>
            <a class="collapse-item" href="?page=laporan_gudang">Laporan Stok Gudang</a>
            <a class="collapse-item" href="?page=laporan_penjualan">Laporan Penjualan</a>


          </div>
        </div>
      </li>



      <!-- Divider -->
      <hr class="sidebar-divider d-none d-md-block">

      <!-- Sidebar Toggler (Sidebar) -->
      <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
      </div>

    </ul>
    <!-- End of Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

      <!-- Main Content -->
      <div id="content">

        <!-- Topbar -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

          <!-- Sidebar Toggle (Topbar) -->
          <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
            <i class="fa fa-bars"></i>
          </button>



          <!-- Topbar Navbar -->
          <ul class="navbar-nav ml-auto">

            <div class="topbar-divider d-none d-sm-block"></div>

            <!-- Nav Item - User Information -->
            <li class="nav-item dropdown no-arrow">
              <div class="top-menu">

                <ul class="nav pull-right top-menu">
                  <li><a> <?php date_default_timezone_set('Asia/Jakarta');
                          echo date('l,d-m-Y|') ?></a></li>
                  <li><a><b><span id="jam" style="font-size:24"></span></b></a></li>
                  <li><a onclick="return confirm('Apakah anda yakin akan logout?')" class="btn btn-danger" class="logout" href="logout.php">Keluar</a></li>

                  <script type="text/javascript">
                    window.onload = function() {
                      jam();
                    }

                    function jam() {
                      var e = document.getElementById('jam'),
                        d = new Date(),
                        h, m, s;
                      h = d.getHours();
                      m = set(d.getMinutes());
                      s = set(d.getSeconds());

                      e.innerHTML = h + ':' + m + ':' + s;

                      setTimeout('jam()', 1000);
                    }

                    function set(e) {
                      e = e < 10 ? '0' + e : e;
                      return e;
                    }
                  </script>
                </ul>
              </div>

            </li>

          </ul>

        </nav>
        <!-- End of Topbar -->

        <!-- Begin Page Content -->
        <div class="container-fluid">

          <section class="content">


            <?php
            $page = $_GET['page'];
            $aksi = $_GET['aksi'];


            if ($page == "pengguna") {
              if ($aksi == "") {
                include "page/pengguna/pengguna.php";
              }
              if ($aksi == "tambahpengguna") {
                include "page/pengguna/tambahpengguna.php";
              }
              if ($aksi == "ubahpengguna") {
                include "page/pengguna/ubahpengguna.php";
              }

              if ($aksi == "hapuspengguna") {
                include "page/pengguna/hapuspengguna.php";
              }
            }


            if ($page == "supplier") {
              if ($aksi == "") {
                include "page/supplier/supplier.php";
              }
              if ($aksi == "tambahsupplier") {
                include "page//supplier/tambahsupplier.php";
              }
              if ($aksi == "ubahsupplier") {
                include "page/supplier/ubahsupplier.php";
              }

              if ($aksi == "hapussupplier") {
                include "page/supplier/hapussupplier.php";
              }
            }

            if ($page == "wilayah") {
              if ($aksi == "") {
                include "page/wilayah/wilayah.php";
              }
              if ($aksi == "barangwilayah") {
                include "page//wilayah/barangwilayah.php";
              }
              if ($aksi == "tambahwilayah") {
                include "page//wilayah/tambahwilayah.php";
              }
              if ($aksi == "ubahwilayah") {
                include "page/wilayah/ubahwilayah.php";
              }

              if ($aksi == "hapuswilayah") {
                include "page/wilayah/hapuswilayah.php";
              }
            }

            if ($page == "jenisbarang") {
              if ($aksi == "") {
                include "page/jenisbarang/jenisbarang.php";
              }
              if ($aksi == "tambahjenis") {
                include "page//jenisbarang/tambahjenis.php";
              }
              if ($aksi == "ubahjenis") {
                include "page/jenisbarang/ubahjenis.php";
              }

              if ($aksi == "hapusjenis") {
                include "page/jenisbarang/hapusjenis.php";
              }
            }

            if ($page == "limitbarang") {
              if ($aksi == "") {
                include "page/limitbarang/batas.php";
              }
              if ($aksi == "tambahbatas") {
                include "page/limitbarang/tambahbatas.php";
              }
              if ($aksi == "ubahbatas") {
                include "page/limitbarang/ubahbatas.php";
              }

              if ($aksi == "hapusbatas") {
                include "page/limitbarang/hapusbatas.php";
              }
            }

            if ($page == "merkbarang") {
              if ($aksi == "") {
                include "page/merkbarang/merkbarang.php";
              }
              if ($aksi == "tambahmerk") {
                include "page/merkbarang/tambahmerk.php";
              }
              if ($aksi == "ubahmerk") {
                include "page/merkbarang/ubahmerk.php";
              }
              if ($aksi == "hapusmerk") {
                include "page/merkbarang/hapusmerk.php";
              }
            }

            if ($page == "satuanbarang") {
              if ($aksi == "") {
                include "page/satuanbarang/satuan.php";
              }
              if ($aksi == "tambahsatuan") {
                include "page//satuanbarang/tambahsatuan.php";
              }
              if ($aksi == "ubahsatuan") {
                include "page/satuanbarang/ubahsatuan.php";
              }

              if ($aksi == "hapussatuan") {
                include "page/satuanbarang/hapussatuan.php";
              }
            }


            if ($page == "absensi") {
              if ($aksi == "") {
                include "page/absensi/absen.php";
              }
              if ($aksi == "tambahabsen") {
                include "page/absensi/tambahabsen.php";
              }
              if ($aksi == "ubahabsen") {
                include "page/absensi/ubahabsen.php";
              }

              if ($aksi == "hapusabsen") {
                include "page/absensi/hapusabsen.php";
              }
              if ($aksi == "lemburabsen") {
                include "page/absensi/lemburabsen.php";
              }
              if ($aksi == "rekapabsen") {
                include "page/absensi/rekapabsen.php";
              }
              if ($aksi == "detailabsen") {
                include "page/absensi/detailabsen.php";
              }
            }

            if ($page == "gaji") {
              if ($aksi == "") {
                include "page/gaji/gaji.php";
              }
              if ($aksi == "tambahgaji") {
                include "page/gaji/tambahgaji.php";
              }
              if ($aksi == "ubahgaji") {
                include "page/gaji/ubahgaji.php";
              }

              if ($aksi == "hapusgaji") {
                include "page/gaji/hapusgaji.php";
              }
            }

            if ($page == "shift") {
              if ($aksi == "") {
                include "page/shift/shift.php";
              }
              if ($aksi == "tambahshift") {
                include "page/shift/tambahshift.php";
              }
              if ($aksi == "ubahshift") {
                include "page/shift/ubahshift.php";
              }

              if ($aksi == "hapusshift") {
                include "page/shift/hapusshift.php";
              }
            }



            if ($page == "barangmasuk") {
              if ($aksi == "") {
                include "page/barangmasuk/barangmasuk.php";
              }
              if ($aksi == "tambahbarangmasuk") {
                include "page/barangmasuk/tambahbarangmasuk.php";
              }
              if ($aksi == "ubahbarangmasuk") {
                include "page/barangmasuk/ubahbarangmasuk.php";
              }

              if ($aksi == "hapusbarangmasuk") {
                include "page/barangmasuk/hapusbarangmasuk.php";
              }
            }


            if ($page == "gudang") {
              if ($aksi == "") {
                include "page/gudang/gudang.php";
              }
              if ($aksi == "tambahgudang") {
                include "page/gudang/tambahgudang.php";
              }
              if ($aksi == "ubahgudang") {
                include "page/gudang/ubahgudang.php";
              }

              if ($aksi == "hapusgudang") {
                include "page/gudang/hapusgudang.php";
              }
            }


            if ($page == "barangkeluar") {
              if ($aksi == "") {
                include "page/barangkeluar/barangkeluar.php";
              }
              if ($aksi == "tambahbarangkeluar") {
                include "page/barangkeluar/tambahbarangkeluar.php";
              }
              if ($aksi == "ubahbarangkeluar") {
                include "page/barangkeluar/ubahbarangkeluar.php";
              }

              if ($aksi == "hapusbarangkeluar") {
                include "page/barangkeluar/hapusbarangkeluar.php";
              }
            }

            if ($page == "kasir") {
              if ($aksi == "") {
                include "page/kasir/kasir.php";
              }
              if ($aksi == "tambahkasir") {
                include "page/kasir/tambahkasir.php";
              }
              if ($aksi == "ubahkasir") {
                include "page/kasir/ubahkasir.php";
              }

              if ($aksi == "hapuskasir") {
                include "page/kasir/hapuskasir.php";
              }
              if ($aksi == "detailkasir") {
                include "page/kasir/detailkasir.php";
              }
              if ($aksi == "tambahkeranjang") {
                include "page/kasir/tambahkeranjang.php";
              }
              if ($aksi == "hapuskeranjang") {
                include "page/kasir/hapuskeranjang.php";
              }
              if ($aksi == "cetakkasir") {
                include "page/kasir/cetak_kasir.php";
              }
            }

            if ($page == "keuangan") {
              if ($aksi == "") {
                include "page/keuangan/keuangan.php";
              }
              if ($aksi == "detailkeuangan") {
                include "page/keuangan/keuangan.php";
              }
              if ($aksi == "tambahkeuangan") {
                include "page/keuangan/tambahkeuangan.php";
              }
              if ($aksi == "ubahkeuangan") {
                include "page/keuangan/ubahkeuangan.php";
              }

              if ($aksi == "hapuskeuangan") {
                include "page/keuangan/hapuskeuangan.php";
              }
              if ($aksi == "cetakkeuangan") {
                include "page/keuangan/cetakkeuangan.php";
              }
            }

            if ($page == "laporan_supplier") {
              if ($aksi == "") {
                include "page/laporan/laporan_supplier.php";
              }
            }
            if ($page == "laporan_barangmasuk") {
              if ($aksi == "") {
                include "page/laporan/laporan_barangmasuk.php";
              }
            }

            if ($page == "laporan_gudang") {
              if ($aksi == "") {
                include "page/laporan/laporan_gudang.php";
              }
            }
            if ($page == "laporan_barangkeluar") {
              if ($aksi == "") {
                include "page/laporan/laporan_barangkeluar.php";
              }
            }
            if ($page == "laporan_keuangan") {
              if ($aksi == "") {
                include "page/laporan/laporan_keuangan.php";
              }
            }

            if ($page == "laporan_penjualan") {
              if ($aksi == "") {
                include "page/laporan/laporan_penjualan.php";
              }
            }
            if ($page == "laporan_wilayah") {
              if ($aksi == "") {
                include "page/laporan/laporan_wilayah.php";
              }
            }



            if ($page == "") {
              include "home3.php";
            }
            if ($page == "home3") {
              include "home3.php";
            }
            ?>


          </section>


        </div>
        <!-- End of Main Content -->

        <!-- Footer -->
        <footer class="sticky-footer bg-white">
          <div class="container my-auto">
            <div class="copyright text-center my-auto">
              <span>Copyright&copy;<?php echo  date("Y"); ?>. Aplikasi Manajemen Secondaryshoe</span>
            </div>
          </div>
        </footer>
        <!-- End of Footer -->

      </div>
      <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->
  </div>

  <!-- Scroll to Top Button-->
  <a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
  </a>

  <!-- Logout Modal-->

  <!-- Bootstrap core JavaScript-->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="js/sb-admin-2.min.js"></script>

  <!-- Page level plugins -->
  <script src="vendor/datatables/jquery.dataTables.min.js"></script>
  <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

  <!-- Page level custom scripts -->
  <script src="js/demo/datatables-demo.js"></script>

  <!--script for this page-->
  <script>
    jQuery(document).ready(function($) {
      $('#cmb_barang1').change(function() { // Jika Select Box id provinsi dipilih
        var tamp = $(this).val(); // Ciptakan variabel provinsi
        $.ajax({
          type: 'POST', // Metode pengiriman data menggunakan POST
          url: 'page/barangmasuk/get_barang.php', // File yang akan memproses data
          data: 'tamp=' + tamp, // Data yang akan dikirim ke file pemroses
          success: function(data) { // Jika berhasil
            $('.tampung').html(data); // Berikan hasil ke id kota
          }


        });
      });
    });
  </script>
  <!--script for this page-->
  <script>
    jQuery(document).ready(function($) {
      $('#cmb_barang1').change(function() { // Jika Select Box id provinsi dipilih
        var tamp2 = $(this).val(); // Ciptakan variabel provinsi
        $.ajax({
          type: 'POST', // Metode pengiriman data menggunakan POST
          url: 'page/barangmasuk/get_kode.php', // File yang akan memproses data
          data: 'tamp2=' + tamp2, // Data yang akan dikirim ke file pemroses
          success: function(data) { // Jika berhasil
            $('.tampung2').html(data); // Berikan hasil ke id kota
          }


        });
      });
    });
  </script>

  <!--script for this page gaji1-->
  <script>
    jQuery(document).ready(function($) {
      $('#cmb_staff1').change(function() { // Jika Select Box id provinsi dipilih
        var tamp = $(this).val(); // Ciptakan variabel provinsi
        $.ajax({
          type: 'POST', // Metode pengiriman data menggunakan POST
          url: 'page/gaji/get_absen.php', // File yang akan memproses data
          data: 'tamp=' + tamp, // Data yang akan dikirim ke file pemroses
          success: function(data) { // Jika berhasil
            $('.tampung').html(data); // Berikan hasil ke id kota
          }


        });
      });
    });
  </script>

  <script>
    jQuery(document).ready(function($) {
      $('#cmb_merk').change(function() { // Jika Select Box id provinsi dipilih
        var tamp = $(this).val(); // Ciptakan variabel provinsi
        $.ajax({
          type: 'POST', // Metode pengiriman data menggunakan POST
          url: 'page/gudang/get_gudang.php', // File yang akan memproses data
          data: 'tamp=' + tamp, // Data yang akan dikirim ke file pemroses
          success: function(data) { // Jika berhasil
            $('.tampung').html(data); // Berikan hasil ke id kota
          }


        });
      });
    });
  </script>

  <script>
    jQuery(document).ready(function($) {
      $('#cmb_barang').change(function() { // Jika Select Box id provinsi dipilih
        var tamp = $(this).val(); // Ciptakan variabel provinsi
        $.ajax({
          type: 'POST', // Metode pengiriman data menggunakan POST
          url: 'page/barangmasuk/get_satuan.php', // File yang akan memproses data
          data: 'tamp=' + tamp, // Data yang akan dikirim ke file pemroses
          success: function(data) { // Jika berhasil
            $('.tampung1').html(data); // Berikan hasil ke id kota
          }


        });
      });
    });
  </script>

  <script>
    jQuery(document).ready(function($) {
      $('#cmb_barang').change(function() { // Jika Select Box id provinsi dipilih
        var tamp3 = $(this).val(); // Ciptakan variabel provinsi
        $.ajax({
          type: 'POST', // Metode pengiriman data menggunakan POST
          url: 'page/barangkeluar/get_satuan.php', // File yang akan memproses data
          data: 'tamp3=' + tamp3, // Data yang akan dikirim ke file pemroses
          success: function(data) { // Jika berhasil
            $('.tampung3').html(data); // Berikan hasil ke id kota
          }


        });
      });
    });
  </script>

  <script>
    jQuery(document).ready(function($) {
      $('#cmb_barang').change(function() { // Jika Select Box id provinsi dipilih
        var tamp2 = $(this).val(); // Ciptakan variabel provinsi
        $.ajax({
          type: 'POST', // Metode pengiriman data menggunakan POST
          url: 'page/barangkeluar/get_barang.php', // File yang akan memproses data
          data: 'tamp2=' + tamp2, // Data yang akan dikirim ke file pemroses
          success: function(data) { // Jika berhasil
            $('.tampung2').html(data); // Berikan hasil ke id kota
          }


        });
      });
    });
  </script>


  <script>
    jQuery(document).ready(function($) {
      $('#cmb_depresiasi').change(function() { // Jika Select Box id provinsi dipilih
        var tamp5 = $(this).val(); // Ciptakan variabel provinsi
        $.ajax({
          type: 'POST', // Metode pengiriman data menggunakan POST
          url: 'page/depresiasi/get_depresiasi.php', // File yang akan memproses data
          data: 'tamp5=' + tamp5, // Data yang akan dikirim ke file pemroses
          success: function(data) { // Jika berhasil
            $('.tampung4').html(data); // Berikan hasil ke id kota
          }


        });
      });



    });
  </script>



  <script>
    jQuery(document).ready(function($) {
      $('#cmb_transaksi').change(function() { // Jika Select Box id provinsi dipilih
        var tamp6 = $(this).val(); // Ciptakan variabel provinsi
        $.ajax({
          type: 'POST', // Metode pengiriman data menggunakan POST
          url: 'page/depresiasi/get_transaksi.php', // File yang akan memproses data
          data: 'tamp6=' + tamp6, // Data yang akan dikirim ke file pemroses
          success: function(data) { // Jika berhasil
            $('.tampung').html(data); // Berikan hasil ke id kota
          }


        });
      });



    });
  </script>

  <script>
    jQuery(document).ready(function($) {
      $('#btn_lihat').change(function() { // Jika Select Box id provinsi dipilih
        var tamp6 = $(this).val(); // Ciptakan variabel provinsi
        $.ajax({
          type: 'POST', // Metode pengiriman data menggunakan POST
          url: 'page/depresiasi/get_transaksi.php', // File yang akan memproses data
          data: 'tamp6=' + tamp6, // Data yang akan dikirim ke file pemroses
          success: function(data) { // Jika berhasil
            $('.tampung').html(data); // Berikan hasil ke id kota
          }


        });
      });



    });
  </script>




  <script type="text/javascript">
    jQuery(document).ready(function($) {
      $(function() {
        $('#Myform1').submit(function() {
          $.ajax({
            type: 'POST',
            url: 'page/laporan/export_laporan_barangmasuk_excel.php',
            data: $(this).serialize(),
            success: function(data) {
              $(".tampung1").html(data);
              $('.table').DataTable();

            }
          });

          return false;
          e.preventDefault();
        });
      });
    });
  </script>


  <script type="text/javascript">
    jQuery(document).ready(function($) {
      $(function() {
        $('#Myform2').submit(function() {
          $.ajax({
            type: 'POST',
            url: 'page/laporan/export_laporan_barangkeluar_excel.php',
            data: $(this).serialize(),
            success: function(data) {
              $(".tampung2").html(data);
              $('.table').DataTable();

            }
          });

          return false;
          e.preventDefault();
        });
      });
    });
  </script>

  <script type="text/javascript">
    jQuery(document).ready(function($) {
      $(function() {
        $('#Myform3').submit(function() {
          $.ajax({
            type: 'POST',
            url: 'page/laporan/export_laporan_penjualan_excel.php',
            data: $(this).serialize(),
            success: function(data) {
              $(".tampung3").html(data);
              $('.table').DataTable();

            }
          });

          return false;
          e.preventDefault();
        });
      });
    });
  </script>

  <script type="text/javascript">
    jQuery(document).ready(function($) {
      $(function() {
        $('#Myform4').submit(function() {
          $.ajax({
            type: 'POST',
            url: 'page/laporan/export_laporan_absensi_excel.php',
            data: $(this).serialize(),
            success: function(data) {
              $(".tampung4").html(data);
              $('.table').DataTable();

            }
          });

          return false;
          e.preventDefault();
        });
      });
    });
  </script>






</body>

</html>