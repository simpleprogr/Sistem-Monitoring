<?php
$id = $_GET['id'];
$sql2 = $koneksi->query("SELECT * from users where id ='$id'");
$tampil = $sql2->fetch_array();
$nama = $tampil['nama'];

?>
<!-- Begin Page Content -->
<div class="container-fluid">

  <!-- DataTales Example -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Riwayat Kinerja Supir <?php Echo $tampil['nama']; ?></h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
      <table>
        <tr>
          <td>
            CETAK LAPORAN PERHARI, PERBULAN DAN PERTAHUN
          </td>
        </tr>
        <tr>
          <td width="50%">
            <form action="cetak_laporansupir.php" target="_Laporan Muatan Supir" method="post">
              <div class="row form-group">

                <div class="col-md-2">
                  <input type="hidden" id="idsup" name="idsup" value="<?php echo $id ?>"/>
                  <select class="form-control " name="tanggal">

                    <option value="all" selected="">Pilih Tanggal</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                    <option value="6">6</option>
                    <option value="7">7</option>
                    <option value="8">8</option>
                    <option value="9">9</option>
                    <option value="10">10</option>
                    <option value="11">11</option>
                    <option value="12">12</option>
                    <option value="13">13</option>
                    <option value="14">14</option>
                    <option value="15">15</option>
                    <option value="16">16</option>
                    <option value="17">17</option>
                    <option value="18">18</option>
                    <option value="19">19</option>
                    <option value="20">20</option>
                    <option value="21">21</option>
                    <option value="22">22</option>
                    <option value="23">23</option>
                    <option value="24">24</option>
                    <option value="25">25</option>
                    <option value="26">26</option>
                    <option value="27">27</option>
                    <option value="28">28</option>
                    <option value="29">29</option>
                    <option value="30">30</option>
                    <option value="31">31</option>
                  </select>
                </div>
                <div class="col-md-2">
                  <select class="form-control " name="bln">

                    <option value="all" selected="">Pilih Bulan</option>
                    <option value="1">January</option>
                    <option value="2">February</option>
                    <option value="3">March</option>
                    <option value="4">April</option>
                    <option value="5">May</option>
                    <option value="6">June</option>
                    <option value="7">July</option>
                    <option value="8">August</option>
                    <option value="9">September</option>
                    <option value="10">October</option>
                    <option value="11">November</option>
                    <option value="12">December</option>
                  </select>
                </div>
                <div class="col-md-2">
                  <?php
                  $now = date('Y');
                  ?>
                  <select name='thn' class='form-control'>
                  <option value="all" selected="">Pilih Tahun</option>
                    <option value="2021">2021</option>
                    <option value="2022">2022</option>
                    <option value="2023">2023</option>
                    <option value="2024">2024</option>
                    <option value="2025">2025</option>
                    <option value="2026">2026</option>                    
                  </select>
                </div>
                <input type="submit" class="" name="submit" value="Cetak">
              </div>
            </form>
          </td>
      </table>

        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th>No</th>
              <th>Kode Operasi</th>
              <th>Truk</th>
              <th>Lokasi</th>
              <th>Tanggal</th>
              <th>Hilang Muatan</th>            
              <th>Status</th>
            </tr>
          </thead>


          <tbody>
            <?php

            $no = 1;
            $sql = $koneksi->query("SELECT * from operasi inner join truck on operasi.id_trukp=truck.id_truck inner join users on operasi.id_supirp=users.id inner join wilayah on operasi.id_afd=wilayah.id_wilayah where id_supirp='$id' order by kd_ops ASC");
            while ($data = $sql->fetch_assoc()) {
              
              $sql7 = $koneksi->query("SELECT * from muatan inner join users on muatan.id_userm=users.id where id_opsm='$data[kd_ops]' and jabatan like '%Koordinator Timbang%' order by id_muatan ASC");
              $data7 = $sql7->fetch_array();
              $a1=$data7['muatan'];
              $b1=$data7['tandan'];
  
              $sql8 = $koneksi->query("SELECT * from muatan inner join users on muatan.id_userm=users.id where id_opsm='$data[kd_ops]' and jabatan like '%Asisten Afdeling%' order by id_muatan ASC");
              $data8 = $sql8->fetch_array();
              $a2=$data8['muatan'];
              $b2=$data8['tandan'];
              
              $dm=$a2-$a1;
              $dt=$b2-$b1;
              
              ?>          

              <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $data['kd_ops'] ?></td>
                <td><?php echo $data['kd_truck'] ?></td>
              
                <td><?php echo $data['kode_wilayah']?></td>
                <td><?php echo $data['tgl_ops'];?></td>
                <td><?php echo $dm." ". Kg?></td>
                <td><?php echo $data['statusops']?></td>
                
                
              </tr>
            <?php } ?>

          </tbody>
        </table>
        
        </tbody>
        </table></br></br></br>

        <?php
$koneksi = new mysqli("localhost", "root", "", "apm");
$sql = "SELECT MONTH(tgl_ops) AS tahun, SUM(m_d) AS total_diterima, SUM(m_t) AS total_ditolak FROM muatan inner join operasi on muatan.id_opsm=operasi.kd_ops inner join users on operasi.id_supirp=users.id where id='$id' GROUP BY MONTH(tgl_ops)";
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
        text: 'Data Pengangkutan Hasil Panen Kelapa Sawit Oleh <?php echo $nama; ?>',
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
        text: 'Data Pengangkutan Hasil Panen Kelapa Sawit Oleh <?php echo $nama; ?>',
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

</div>