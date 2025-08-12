<?php
error_reporting(0);
include 'koneksi.php';
$kd_opsm = $_POST['id_opsm'];
$id = $_POST['id_muatan'];

$tanggal_masuk = date("Y-m-d");

$tanggal = $_POST['tanggal'];
$bln = $_POST['bln'];
$thn = $_POST['thn'];

//$t = echo operasi($jumlah1,$jumlah);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <style type="text/css">
        .rangkasurat {
            width: 980px;
            margin: 0 auto;
            height: 500px;
            padding: 20px;
        }

        table {
            border-bottom: 5px solid #000;
            padding: 5px;
        }



        .tengah {
            text-align: center;
            line-height: 5px;
        }
    </style>


</head>

<body>



    <div class="body">
        <table class="table" widht="100%">
            <tr>
                <td><img src="img/ptpn.png" width="170px"></td>
                <td class="tengah">
                    <h1><b>PTPN IV Unit Berangir</b></h1>
                    
                    <h3>Kel. Beringin, Kec. Medan Selayang, Kota Medan</h3>
                    <h3>Provinsi Sumatera Utara 20156</h3>
                    <!--<b>Phone: +62813 7502 5090 Email: yafsiindonesia@gmail.com Website: www.yafsi.org</b>-->
                </td>
            </tr>
        </table>




        <hr>
        <h2 class="tengah"><b>LAPORAN DATA HASIL PANEN</b></h2>
        <hr>
        <?php $tgl = date('d-M-Y'); ?>
        <b>
            Tanggal : <?php echo $tgl; ?>
        </b>
        <br>
        <?php
        if ($tanggal == 'all' && $bln == 'all' && $thn != 'all') {

        ?>
            <!--<h6 class="m-0 font-weight-bold text-primary">Kode Posko <?php echo $kodewilayah; ?> </h6>-->


            <h3 class="tengah">Pada Tahun <?php echo $thn; ?></h3>
            <b>Data Panen</b>
            <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
        <thead>
              <tr>
                <th rowspan="2">No</th>
                <th rowspan="2">Kode Operasi</th>
                <th rowspan="2">Tanggal</th>
                <th rowspan="2">Asal</th>
                <th rowspan="2">Truk/Supir</th>
                <th colspan="3" class="text-center">Muatan (Kg)</th>

              </tr>
              <tr>
                <th>Diterima</th>
                <th>Ditolak</th>
                <th>Hilang</th>
                

              </tr>
			</thead>
			<tbody>


				<?php
				$no = 1;
                $totalterima = 0;
                $totaltolak = 0;
                $totalafdeling = 0;
                $totalpabrik = 0;
				$sql = $koneksi->query("SELECT * from muatan inner join operasi on muatan.id_opsm=operasi.kd_ops inner join truck on operasi.id_trukp=truck.id_truck inner join users on operasi.id_supirp=users.id inner join wilayah on operasi.id_afd=wilayah.id_wilayah where YEAR(tgl_ops) = '$thn' and id_userm=56 order by id_muatan ASC");
				while ($data = $sql->fetch_assoc()) { 
                    $idops=$data['id_opsm'];
                    $muat1=$data['muatan'];
                    $terima=$data['m_d'];
                    $tolak=$data['m_t'];
                    $pabrik=$data['muatan'];
                    $totalterima += $terima;
                    $totaltolak += $tolak;
                    $totalpabrik += $pabrik;

              $sql1 = $koneksi->query("SELECT SUM(muatan) AS 'M_Akhir', SUM(m_d) AS 'Total_Terima', SUM(m_t) AS 'Total_Tolak' from muatan where id_userm=56 order by id_muatan DESC");
              $data1 = $sql1->fetch_array();
              $muatan1=$data1['M_Akhir'];

              $sql2 = $koneksi->query("SELECT SUM(muatan) AS 'M_Awal' from muatan where id_userm not in (56) order by id_muatan DESC");
              $data2 = $sql2->fetch_array();
              $muatan2=$data2['M_Awal'];

              $sql3 = $koneksi->query("SELECT muatan from muatan where id_userm not in (56) and id_opsm='$idops' order by id_muatan DESC");
              $data3 = $sql3->fetch_array();
              $muat2=$data3['muatan'];
              $afdeling=$data3['muatan'];
              $totalafdeling += $afdeling;

              $hilang=$muat2-$muat1;
              $hilangtotal=$totalafdeling-$totalpabrik;
				

				//$sql = $koneksi->query("SELECT * from muatan where MONTH(tanggal) = '$bln' and YEAR(tanggal) = '$thn'");
				//while ($data = $sql->fetch_assoc()) {

				?>

				<tr>
                  <td><?php echo $no++; ?></td>
                  <td><?php echo $data['id_opsm'] ?></td>
                  <td><?php echo $data['tgl_ops'] ?></td>
                  <td><?php echo $data['kode_wilayah'] ?></td>
                  <td><?php echo $data['merk']."-".$data['nopol']."/".$data['nama'] ?></td>
                  <td><?php echo $data['m_d'].Kg  ?></td>
                  <td><?php echo $data['m_t'].Kg ?></td>
                  <td><?php echo $hilang.Kg  ?></td>


				</tr>
				<?php
				}
				?>
			</tbody>
            <tfoot>
			<tr>
				<td colspan="5">Jumlah Total</td>
        
        <td><?php echo $totalterima.Kg ?></td>
        <td><?php echo $totaltolak.Kg ?></td>
        <td><?php echo $hilangtotal.Kg ?></td>

			</tr>
      
		</tfoot>

        </table>

            </div>
</body>
<?php

        } if ($tanggal == 'all' && $bln != 'all' && $thn != 'all') {

?>
    <h3 class="tengah">Pada Bulan <?php echo $bln; ?> Tahun <?php echo $thn; ?></h3>
    <b>Data Panen</b>
    <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
        <thead>
              <tr>
                <th rowspan="2">No</th>
                <th rowspan="2">Kode Operasi</th>
                <th rowspan="2">Tanggal</th>
                <th rowspan="2">Asal</th>
                <th rowspan="2">Truk/Supir</th>
                <th colspan="3" class="text-center">Muatan (Kg)</th>

              </tr>
              <tr>
                <th>Diterima</th>
                <th>Ditolak</th>
                <th>Hilang</th>
                

              </tr>
			</thead>
			<tbody>


				<?php
				$no = 1;
                $totalterima = 0;
                $totaltolak = 0;
                $totalafdeling = 0;
                $totalpabrik = 0;
				$sql = $koneksi->query("SELECT * from muatan inner join operasi on muatan.id_opsm=operasi.kd_ops inner join truck on operasi.id_trukp=truck.id_truck inner join users on operasi.id_supirp=users.id inner join wilayah on operasi.id_afd=wilayah.id_wilayah where MONTH(tgl_ops) = '$bln' and YEAR(tgl_ops) = '$thn' and id_userm=56 order by id_muatan ASC");
				while ($data = $sql->fetch_assoc()) { 
                    $idops=$data['id_opsm'];
                    $muat1=$data['muatan'];
                    $terima=$data['m_d'];
                    $tolak=$data['m_t'];
                    $pabrik=$data['muatan'];
                    $totalterima += $terima;
                    $totaltolak += $tolak;
                    $totalpabrik += $pabrik;

              $sql1 = $koneksi->query("SELECT SUM(muatan) AS 'M_Akhir', SUM(m_d) AS 'Total_Terima', SUM(m_t) AS 'Total_Tolak' from muatan where id_userm=56 order by id_muatan DESC");
              $data1 = $sql1->fetch_array();
              $muatan1=$data1['M_Akhir'];

              $sql2 = $koneksi->query("SELECT SUM(muatan) AS 'M_Awal' from muatan where id_userm not in (56) order by id_muatan DESC");
              $data2 = $sql2->fetch_array();
              $muatan2=$data2['M_Awal'];

              $sql3 = $koneksi->query("SELECT muatan from muatan where id_userm not in (56) and id_opsm='$idops' order by id_muatan DESC");
              $data3 = $sql3->fetch_array();
              $muat2=$data3['muatan'];
              $afdeling=$data3['muatan'];
              $totalafdeling += $afdeling;

              $hilang=$muat2-$muat1;
              $hilangtotal=$totalafdeling-$totalpabrik;
				

				//$sql = $koneksi->query("SELECT * from muatan where MONTH(tanggal) = '$bln' and YEAR(tanggal) = '$thn'");
				//while ($data = $sql->fetch_assoc()) {

				?>

				<tr>
                  <td><?php echo $no++; ?></td>
                  <td><?php echo $data['id_opsm'] ?></td>
                  <td><?php echo $data['tgl_ops'] ?></td>
                  <td><?php echo $data['kode_wilayah'] ?></td>
                  <td><?php echo $data['merk']."-".$data['nopol']."/".$data['nama'] ?></td>
                  <td><?php echo $data['m_d'].Kg  ?></td>
                  <td><?php echo $data['m_t'].Kg ?></td>
                  <td><?php echo $hilang.Kg  ?></td>


				</tr>
				<?php
				}
				?>
			</tbody>
            <tfoot>
			<tr>
				<td colspan="5">Jumlah Total</td>
        
        <td><?php echo $totalterima.Kg ?></td>
        <td><?php echo $totaltolak.Kg ?></td>
        <td><?php echo $hilangtotal.Kg ?></td>

			</tr>
      
		</tfoot>

        </table>

    </div>
    </body>
<?php
        }

        if($tanggal != 'all' && $bln != 'all' && $thn != 'all') {

            ?>
                <h3 class="tengah">Pada Tanggal <?php echo $tanggal; ?> Bulan <?php echo $bln; ?> Tahun <?php echo $thn; ?></h3>
                <b>Data Barang</b>
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                          <tr>
                            <th rowspan="2">No</th>
                            <th rowspan="2">Kode Operasi</th>
                            <th rowspan="2">Tanggal</th>
                            <th rowspan="2">Asal</th>
                            <th rowspan="2">Truk/Supir</th>
                            <th colspan="3" class="text-center">Muatan (Kg)</th>
            
                          </tr>
                          <tr>
                            <th>Diterima</th>
                            <th>Ditolak</th>
                            <th>Hilang</th>
                            
            
                          </tr>
                        </thead>
                        <tbody>
            
            
                            <?php
                            $no = 1;
                            $totalterima = 0;
                            $totaltolak = 0;
                            $totalafdeling = 0;
                            $totalpabrik = 0;
                            $sql = $koneksi->query("SELECT * from muatan inner join operasi on muatan.id_opsm=operasi.kd_ops inner join truck on operasi.id_trukp=truck.id_truck inner join users on operasi.id_supirp=users.id inner join wilayah on operasi.id_afd=wilayah.id_wilayah where DAY(tgl_ops) = '$tanggal' and MONTH(tgl_ops) = '$bln' and YEAR(tgl_ops) = '$thn' and id_userm=56 order by id_muatan ASC");
                            while ($data = $sql->fetch_assoc()) { 
                                $idops=$data['id_opsm'];
                                $muat1=$data['muatan'];
                                $terima=$data['m_d'];
                                $tolak=$data['m_t'];
                                $pabrik=$data['muatan'];
                                $totalterima += $terima;
                                $totaltolak += $tolak;
                                $totalpabrik += $pabrik;
            
                          $sql1 = $koneksi->query("SELECT SUM(muatan) AS 'M_Akhir', SUM(m_d) AS 'Total_Terima', SUM(m_t) AS 'Total_Tolak' from muatan where id_userm=56 order by id_muatan DESC");
                          $data1 = $sql1->fetch_array();
                          $muatan1=$data1['M_Akhir'];
            
                          $sql2 = $koneksi->query("SELECT SUM(muatan) AS 'M_Awal' from muatan where id_userm not in (56) order by id_muatan DESC");
                          $data2 = $sql2->fetch_array();
                          $muatan2=$data2['M_Awal'];
            
                          $sql3 = $koneksi->query("SELECT muatan from muatan where id_userm not in (56) and id_opsm='$idops' order by id_muatan DESC");
                          $data3 = $sql3->fetch_array();
                          $muat2=$data3['muatan'];
                          $afdeling=$data3['muatan'];
                          $totalafdeling += $afdeling;
            
                          $hilang=$muat2-$muat1;
                          $hilangtotal=$totalafdeling-$totalpabrik;
                            
            
                            //$sql = $koneksi->query("SELECT * from muatan where MONTH(tanggal) = '$bln' and YEAR(tanggal) = '$thn'");
                            //while ($data = $sql->fetch_assoc()) {
            
                            ?>
            
                            <tr>
                              <td><?php echo $no++; ?></td>
                              <td><?php echo $data['id_opsm'] ?></td>
                              <td><?php echo $data['tgl_ops'] ?></td>
                              <td><?php echo $data['kode_wilayah'] ?></td>
                              <td><?php echo $data['merk']."-".$data['nopol']."/".$data['nama'] ?></td>
                              <td><?php echo $data['m_d'].Kg  ?></td>
                              <td><?php echo $data['m_t'].Kg ?></td>
                              <td><?php echo $hilang.Kg  ?></td>
            
            
                            </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="5">Jumlah Total</td>
                    
                    <td><?php echo $totalterima.Kg ?></td>
                    <td><?php echo $totaltolak.Kg ?></td>
                    <td><?php echo $hilangtotal.Kg ?></td>
            
                        </tr>
                  
                    </tfoot>
            
                    </table>
            
                </div>
                </body>
            <?php
                    }
?>
<script>
    window.print();
</script>
<?php

include 'footer.php'; ?>

</html>