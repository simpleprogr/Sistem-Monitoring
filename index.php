<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
session_start();
/*$timeout = 15;
$logout = "login.php";

$timeout = $timeout * 60;
if (isset($_SESSION['start_session'])) {
  $elapsed_time = time() - $_SESSION['start_session'];
  if ($elapsed_time >= $timeout) {
    session_destroy();
    echo "<script type ='text/javascript'>alert('Sesi Telah Berakhir, Silahkan Login Kembali');window.location='$logout'</script>";
  }
}
$_SESSION['start_session'] = time();

*/

$koneksi = new mysqli("localhost", "root", "", "apm");

if (empty($_SESSION['admin'])) {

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
  <link href='img/ptpn.png' rel='shortcut icon'>

  <title>PTPN IV Berangir | Monitoring</title>

  <!-- Custom fonts for this template-->
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

  <!-- Custom styles for this template-->
  <link href="css/sb-admin-2.min.css" rel="stylesheet">


  <!-- Custom styles for this page -->
  <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">


</head>

<body id="page-top">

  <!-- Page Wrapper -->
  <div id="wrapper">

    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-success sidebar sidebar-dark accordion" id="accordionSidebar">

      <!-- Sidebar - Brand -->
      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index3.php">
        <div class="sidebar-brand-icon">
        <img class="img-profile rounded-circle" src="img/ptpn.png" width="55" height="55"></img>
        </div>
        <div class="sidebar-brand-text mx-2">PTPN IV</div>
      </a>

      <!-- Divider -->
      <hr class="sidebar-divider my-0">


      <?php
      if ($_SESSION['admin']) {
        $user = $_SESSION['admin'];
      }
      $sql = $koneksi->query("select * from users where id='$user'");
      $data = $sql->fetch_assoc();
      ?>



      <!--sidebar start-->

      <li class="d-flex align-items-center justify-content-center">
        <a class="nav-link">
        <img src="img/<?php echo $data['foto'] ?>" class="img-circle rounded-circle" width="120" alt="User" /></a>
      <li class="d-flex align-items-center justify-content-center">
      </li>
      </li>
      <li class="nav-item ">
        <a class="nav-link">
          <div class="d-flex align-items-center justify-content-center" class="name"> <?php echo  $data['nama']; ?></div>
          </font>
          <div class="d-flex align-items-center justify-content-center" class="email"><strong> <?php echo $data['jabatan']; ?></strong></div>
        </a>
      </li>

      <li class="nav-item active">
        <a class="nav-link" href="?page=penggunaj&aksi=ubahpengguna&id=<?php echo $user ?>">
          <i class="fas fa-fw fa-cogs"></i>
          <span>Setting Akun</span></a>
      </li>

    <!-- Divider -->
    <hr class="sidebar-divider">


      <!-- Heading -->
      <div class="sidebar-heading">
        Pilih Menu
      </div>
 <!-- Nav Item - Dashboard -->
 <li class="nav-item active">
        <a class="nav-link" href="?page=home">
          <i class="fas fa-fw fa-home"></i>
          <span>Dashboard</span></a>
      </li>
      <!-- Nav Item - Pages Collapse Menu -->

      <li class="nav-item active">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsepgw" aria-expanded="true" aria-controls="collapsepgw">
          <i class="fas fa-fw fa-users"></i>
          <span>Data PTPN IV</span>
        </a>
        <div id="collapsepgw" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Menu:</h6>
            <a class="collapse-item" href="?page=pengguna&aksi=pengguna1">Data Staff</a>
            <a class="collapse-item" href="?page=wilayah">Data Afdeling</a>
            <a class="collapse-item" href="?page=truck">Data Truck</a>
          </div>
        </div>
      </li>
     
      <li class="nav-item active">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseData" aria-expanded="true" aria-controls="collapseData">
          <i class="fas fa-fw fa-sitemap"></i>
          <span>Data Operasional</span>
        </a>
        <div id="collapseData" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Menu:</h6>
            <a class="collapse-item" href="?page=operasi">Data Operasional</a>
            <!--<a class="collapse-item" href="?page=wilayah">Data Afdeling</a>-->
            <a class="collapse-item" href="?page=muatan">Data Muatan Pabrik</a>
            <!--<a class="collapse-item" href="?page=truck&aksi=truck1">Data Truck</a>-->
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
              if ($aksi == "pengguna1") {
                include "page/pengguna/pengguna1.php";
              }
              if ($aksi == "tambahpengguna") {
                include "page/pengguna/tambahpengguna.php";
              }
              if ($aksi == "ubahpengguna") {
                include "page/pengguna/ubahpengguna.php";
              }
              if ($aksi == "ubahpenggunas") {
                include "page/pengguna/ubahpenggunas.php";
              }
              if ($aksi == "hapuspengguna") {
                include "page/pengguna/hapuspengguna.php";
              }
            }
            if ($page == "penggunaj") {
              if ($aksi == "") {
                include "page/pengguna/penggunajuri.php";
              }
              if ($aksi == "tambahpengguna") {
                include "page/pengguna/tambahpenggunajuri.php";
              }
              if ($aksi == "ubahpengguna") {
                include "page/pengguna/ubahpenggunajuri1.php";
              }

              if ($aksi == "hapuspengguna") {
                include "page/pengguna/hapuspenggunajuri.php";
              }
            }



            if ($page == "operasi") {
              if ($aksi == "") {
                include "page/operasi/operasi.php";
              }
              if ($aksi == "operasi2") {
                include "page/operasi/operasi2.php";
              }
              if ($aksi == "tambahoperasi") {
                include "page/operasi/tambahoperasi.php";
              }
              if ($aksi == "ubahoperasi") {
                include "page/operasi/ubahoperasi.php";
              }
              if ($aksi == "detailoperasi") {
                include "page/operasi/detailoperasi.php";
              }
              if ($aksi == "hapusoperasi") {
                include "page/operasi/hapusoperasi.php";
              }
              if ($aksi == "berangkat") {
                include "page/operasi/berangkat.php";
              }
            }

            if ($page == "muatan") {
              if ($aksi == "") {
                include "page/muatan/muatan1.php";
              }
              if ($aksi == "tambahoperasi") {
                include "page/muatan/tambahoperasi.php";
              }
              if ($aksi == "ubahoperasi") {
                include "page/muatan/ubahoperasi.php";
              }
              if ($aksi == "detailoperasi") {
                include "page/muatan/detailoperasi.php";
              }
              if ($aksi == "hapusoperasi") {
                include "page/muatan/hapusoperasi.php";
              }
              if ($aksi == "berangkat") {
                include "page/muatan/berangkat.php";
              }
            }

            if ($page == "muatan2") {
              if ($aksi == "") {
                include "page/muatan2/muatan.php";
              }
              if ($aksi == "tambahoperasi") {
                include "page/muatan2/tambahoperasi.php";
              }
              if ($aksi == "ubahoperasi") {
                include "page/muatan2/ubahoperasi.php";
              }
              if ($aksi == "detailoperasi") {
                include "page/muatan2/detailoperasi.php";
              }
              if ($aksi == "hapusoperasi") {
                include "page/muatan2/hapusoperasi.php";
              }
              if ($aksi == "berangkat") {
                include "page/muatan2/berangkat.php";
              }
            }

            if ($page == "truck") {
              if ($aksi == "") {
                include "page/truck/truck.php";
              }
              if ($aksi == "truck1") {
                include "page/truck/truck1.php";
              }
              if ($aksi == "tambahtruck") {
                include "page/truck/tambahtruck.php";
              }
              if ($aksi == "ubahtruck") {
                include "page/truck/ubahtruck.php";
              }
              if ($aksi == "hapustruck") {
                include "page/truck/hapustruck.php";
              }
            }


            if ($page == "wilayah") {
              if ($aksi == "") {
                include "page/wilayah/wilayah.php";
              }
              if ($aksi == "blok") {
                include "page/wilayah/blok.php";  
              }
              if ($aksi == "tambahblok") {
                include "page/wilayah/tambahblok.php";  
              }
              if ($aksi == "barangwilayah") {
                include "page//wilayah/barangwilayah.php";
              }
              if ($aksi == "tambahwilayah") {
                include "page//wilayah/tambahwilayah.php";
              }
              if ($aksi == "tambahsowilayah") {
                include "page//wilayah/tambahsowilayah.php";
              }
              if ($aksi == "ubahwilayah") {
                include "page/wilayah/ubahwilayah.php";
              }
              if ($aksi == "ubahsowilayah") {
                include "page/wilayah/ubahsowilayah.php";
              }

              if ($aksi == "hapussowilayah") {
                include "page/wilayah/hapussowilayah.php";
              }

              if ($aksi == "hapuswilayah") {
                include "page/wilayah/hapuswilayah.php";
              }
            }
          



            if ($page == "") {
              include "home.php";
            }
            if ($page == "home") {
              include "home.php";
            }
            ?>


          </section>


        </div>
        <!-- End of Main Content -->

        <!-- Footer -->
        <footer class="sticky-footer bg-white">
          <div class="container my-auto">
            <div class="copyright text-center my-auto">
            <a href="?page=home">
              <span>Copyright&copy;<?php echo  date("Y"); ?>. PTPN IV UNIT BERAGIR</span>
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
          url: 'page/barangkeluar1/get_satuan.php', // File yang akan memproses data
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
          url: 'page/barangkeluar1/get_barang.php', // File yang akan memproses data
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
            url: 'page/laporan/export_laporan_depresiasi_excel.php',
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