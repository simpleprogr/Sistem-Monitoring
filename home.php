<br>
<?php

if ($_SESSION['admin']) {
  $user = $_SESSION['admin'];
}
$sql = $koneksi->query("select * from users where id='$user'");
$data = $sql->fetch_assoc();
?>


<!-- Begin Page Content -->
<div class="container-fluid">

  <!-- Page Heading -->
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>

  </div>
  <h3>SELAMAT DATANG DI SISTEM INFORMASI MONITORING</h3>
  <h4>Pengangkutan Dan Pelaporan Hasil Panen Kelapa Sawit Pada PTPN IV Unit Berangir</h4>
  <br></br>
  <!-- Content Row -->
  
  <div class="row">
  
    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-10 col-md-9 mb-9">
      <div class="card border-left-dark shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <a href="?page=operasi">
                <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">
                  <h4>Data Operasional</h4>
                </div>

            </div>
            <div class="col-auto">
              <i class="fas fa-briefcase fa-2x text-black-300" style="color:black"></i>
            </div>
          </div>
        </div>
      </div>
    </div>


     <!-- Earnings (Monthly) Card Example
     <div class="col-xl-10 col-md-9 mb-9">
      <div class="card border-left-success shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <a href="?page=wilayah">
                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                  <h4>Data AFD</h4>
                </div>

            </div>
            <div class="col-auto">
              <i class="fas fa-sitemap fa-2x text-black-300" style="color:green"></i>
            </div>
          </div>
        </div>
      </div>
    </div>-->


     <!-- Earnings (Monthly) Card Example -->
     <div class="col-xl-10 col-md-9 mb-9">
      <div class="card border-left-primary shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <a href="?page=muatan">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                  <h4>Data Muatan Pabrik</h4>
                </div>

            </div>
            <div class="col-auto">
              <i class="fas fa-balance-scale fa-2x text-black-300" style="color:blue"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!--<div class="col-xl-10 col-md-9 mb-9">
      <div class="card border-left-warning shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <a href="?page=truck&aksi=truck1">
                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                  <h4>Data Truck</h4>
                </div>

            </div>
            <div class="col-auto">
              <i class="fas fa-bus fa-2x text-black-300" style="color:orange"></i>
            </div>
          </div>
        </div>
      </div>
    </div>-->




</div>
<br>
   <br>