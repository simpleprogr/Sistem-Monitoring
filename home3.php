<br> <script src="assets1/js/highcharts.js"></script>
  <script src="assets1/js/exporting.js"></script>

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
    <div class="col-xl-3 col-md-6 mb-4">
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
              <i class="fas fa-user-circle fa-2x text-black-300 " style="color:black"></i>
            </div>
          </div>
        </div>
      </div>
    </div>


    <!--<div class="col-xl-3 col-md-6 mb-4">-->



    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-info shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <a href="?page=muatan2">
                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                  <h4>Laporan Muatan Afdeling</h4>
                </div>
                <div class="row no-gutters align-items-center">
                  <div class="col-auto">

                  </div>
                  <div class="col">

                  </div>
                </div>
            </div>
            <div class="col-auto">
              <i class="fas fa-balance-scale fa-2x text-black-300" style="color:blue"></i>
            </div>
          </div>
        </div>
      </div>
    </div>


    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-success shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <a href="?page=muatan">
                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                  <h4>Laporan Muatan Pabrik</h4>
                </div>

            </div>
            <div class="col-auto">
              <i class="fas fa-sitemap fa-2x text-black-300" style="color:green"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Pending Requests Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-warning shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <a href="?page=laporan_panen">
                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                  <h4>Laporan Panen</h4>
                </div>

            </div>
            <div class="col-auto">
              <i class="fas fa-briefcase fa-2x text-black-300" style="color:orange"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php
$koneksi = new mysqli("localhost", "root", "", "apm");
$sql = "SELECT MONTH(tgl_ops) AS tahun, SUM(m_d) AS total_diterima, SUM(m_t) AS total_ditolak FROM muatan inner join operasi on muatan.id_opsm=operasi.kd_ops where id_userm=56 GROUP BY MONTH(tgl_ops)";
$result = $koneksi->query($sql);

$data = array();
    while ($row = $result->fetch_assoc()) {
        $data[] = array(
            'tahun' => $row['tahun'],
            'total_diterima' => $row['total_diterima'],
            'total_ditolak' => $row['total_ditolak']
        );
    }

    // Tutup koneksi
    $koneksi->close();

    // Langkah 3: Bentuk data menjadi format yang dapat digunakan oleh Highcharts di JavaScript
    $tahun = array();
    $total_diterima = array();
    $total_ditolak = array();
    foreach ($data as $item) {
        $tahun[] = $item['tahun'];
        $total_diterima[] = (int)$item['total_diterima'];
        $total_ditolak[] = (int)$item['total_ditolak'];
    }
?>

<!-- DataTales Example -->
<div class="card shadow mb-4">
  
    
  <div class="card-body">
    <div class="table-responsive">


      <div class="body">
      <a href="?page=home3"></a>

  <script type="text/javascript">
    
    $(function() {
      var
       chart3,chart2;


      
    chart3 = new Highcharts.Chart({
    chart: {
      renderTo: 'grafikPen1',
        type: 'column'
    },
    title: {        
        text: 'Data Hasil Panen Kelapa Sawit',
        align: 'center'
    },
    
    xAxis: {
      
        categories:  <?php echo json_encode($tahun); ?>,
     
    },
    yAxis: {
      min: 0,
        title: {
            text: 'Kg'
        }
    },
    
    tooltip: {
        valueSuffix: ' (Kg)'
    },
    plotOptions: {
                column: {
                    pointPadding: 0.2,
                    borderWidth: 0
                }
            },
            series: [{
                name: 'Diterima',
                data: <?php echo json_encode($total_diterima); ?>
            }, {
                name: 'Ditolak',
                data: <?php echo json_encode($total_ditolak); ?>
            }]
});

chart2 = new Highcharts.Chart({
    chart: {
      renderTo: 'grafikPen',
        type: 'column'
    },
    title: {
        text: 'Data Pengangkutan Hasil Panen Kelapa Sawit Oleh ',
        align: 'center'
    },
    
    xAxis: {
        categories: ['2019', '2020', '2021', '2022', '2023', '2024'],
        crosshair: true,
        accessibility: {
            description: 'Countries'
        }
    },
    yAxis: {
        min: 0,
        title: {
            text: '1000 metric tons (MT)'
        }
    },
    tooltip: {
        valueSuffix: ' (1000 MT)'
    },
    plotOptions: {
        column: {
            pointPadding: 0.2,
            borderWidth: 0
        }
    },
    series: [
        {
            name: 'Diterima',
            data: [406292, 260000, 107000, 68300, 27500, 14500]
        },
        {
            name: 'Ditolak',
            data: [51086, 136000, 5500, 141000, 107180, 77000]
        },
        {
            name: 'Hilang',
            data: [31086, 6000, 500, 1000, 7180, 7000]
        }
    ]
});
});
</script>
<div class="panel panel-info">
                        <div class="panel-heading" style="align:center;">
                          </div>
                          <div class="panel-body">
                            <div id="grafikPen1"></div>
                            <div></div>

                          </div>
                      </div>
      </div>
    </div>
  </div>
<!-- The Modal -->
<div id="myModal" class="modal">
  <span class="close">&times;</span>
  <img class="modal-content" id="img01">
  <div id="caption"></div>
</div>
      </div>
    </div>
  </div>
</div>

                    </div>
                  </div>
                </div>
              </div>
            </div>
</div>
