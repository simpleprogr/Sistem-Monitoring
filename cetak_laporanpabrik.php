<?php
error_reporting(0);
include 'koneksi.php';
$kd_opsm = $_POST['id_opsm'];
$id = $_POST['id_muatan'];

$tanggal_masuk = date("Y-m-d");

$tanggal = $_POST['tanggal'];
$bln = $_POST['bln'];
$thn = $_POST['thn'];
$afd = $_POST['afd'];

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
        <h2 class="tengah"><b>LAPORAN MUATAN PABRIK</b></h2>
        <hr>
        <?php $tgl = date('d-M-Y'); ?>
        <b>
            Tanggal : <?php echo $tgl; ?>
        </b>
        <br>
        <?php
        if ($tanggal == 'all' && $bln == 'all' && $thn != 'all' && $afd != 'all') {

        ?>
            <!--<h6 class="m-0 font-weight-bold text-primary">Kode Posko <?php echo $kodewilayah; ?> </h6>-->


            <h3 class="tengah">Pada Tahun <?php echo $thn; ?> di Afdeling <?php echo $afd; ?></h3>
            <b>Data Panen</b>
            <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
        <thead>
              <tr>
                <th rowspan="2">No</th>
                <th rowspan="2">Tangggal</th>
                <th rowspan="2">Kode Operasi</th>
                <th rowspan="2">Truck/Supir</th>
                <th colspan="3">Jumlah Muatan/Tandan</th>
                <th colspan="2">Filter Muatan/Tandan</th>
                
              </tr>
                <tr>
                  <th>Afdeling</th>
                  <th>Pabrik</th> 
                  <th>Hilang</th>
                  <th>Diterima</th> 
                  <th>Ditolak</th>
                </tr>
			</thead>
			<tbody>


				<?php
                if ($afd == 'AFD-001'){
                    $idafd = 46;
                }
                if ($afd == 'AFD-002'){
                    $idafd = 57;
                }
                if ($afd == 'AFD-003'){
                    $idafd = 58;
                }
                if ($afd == 'AFD-004'){
                    $idafd = 59;
                }
                if ($afd == 'AFD-005'){
                    $idafd = 60;
                }
                if ($afd == 'AFD-006'){
                    $idafd = 61;
                }

				$no = 1;
                $totalmuatanafd = 0;
                $totaltandanafd = 0;
                $totalmuatanpab = 0;
                $totaltandanpab = 0;
                $totalmuatanhil = 0;
                $totaltandanhil = 0;
                $totalmuatandite = 0;
                $totaltandandite = 0;
                $totalmuatandito = 0;
                $totaltandandito = 0;
				$sql = $koneksi->query("SELECT * from muatan inner join operasi on muatan.id_opsm=operasi.kd_ops inner join truck on operasi.id_trukp=truck.id_truck inner join users on operasi.id_supirp=users.id where YEAR(tgl_ops) = '$thn' and id_userm=$idafd order by id_muatan ASC");
				while ($data = $sql->fetch_assoc()) { 
                    $idopsm = $data['id_opsm'];
                    $muatan = $data['muatan'];
                    $tandan = $data['tandan'];
                    $totalmuatanafd += $muatan;
                    $totaltandanafd += $tandan;

              $sql4 = $koneksi->query("SELECT * from muatan where id_opsm='$idopsm' and id_userm=56");
              $data4 = $sql4->fetch_array();
              $muatan1 = $data4['muatan'];
              $tandan1 = $data4['tandan'];
              $muatan2 = $data4['m_d'];
              $tandan2 = $data4['t_d'];
              $muatan3 = $data4['m_t'];
              $tandan3 = $data4['t_t'];
              $totalmuatanpab += $muatan1;
              $totaltandanpab += $tandan1;
              $totalmuatandite += $muatan2;
              $totaltandandite += $tandan2;
              $totalmuatandito += $muatan3;
              $totaltandandito += $tandan3;

              $totalmuatanhil = $totalmuatanafd-$totalmuatanpab;
              $totaltandanhil = $totaltandanafd-$totaltandanpab;

              $hmuatan = $muatan-$muatan1;
              $htandan = $tandan-$tandan1;
				?>

				<tr>
                <td><?php echo $no++; ?></td>
                  <td><?php echo $data['tgl_ops']?></td>
                  <td><?php echo $data['id_opsm']?></td>
                  <td><?php echo $data['merk']."-".$data['nopol']."/".$data['nama'] ?></td>
                  <td><?php echo $data['muatan']."Kg"." "."/"." ".$data['tandan']."Buah" ?></td>
                  <td><?php echo $data4['muatan']."Kg"." "."/"." ".$data4['tandan']."Buah" ?></td>
                  <td><?php echo $hmuatan."Kg"." "."/"." ".$htandan."Buah" ?></td>
                  <td><?php echo $data4['m_d']."Kg"." "."/"." ".$data4['t_d']."Buah" ?></td>
                  <td><?php echo $data4['m_t']."Kg"." "."/"." ".$data4['t_t']."Buah" ?></td>
				</tr>
				<?php
				}
				?>
			</tbody>
            <tfoot>
			<tr>
				<td colspan="4">Jumlah Total</td>
        
                <td><?php echo $totalmuatanafd."Kg"." "."/"." ".$totaltandanafd."Buah" ?></td>
                <td><?php echo $totalmuatanpab."Kg"." "."/"." ".$totaltandanpab."Buah" ?></td>
                <td><?php echo $totalmuatanhil."Kg"." "."/"." ".$totaltandanhil."Buah" ?></td>
                <td><?php echo $totalmuatandite."Kg"." "."/"." ".$totaltandandite."Buah" ?></td>
                <td><?php echo $totalmuatandito."Kg"." "."/"." ".$totaltandandito."Buah" ?></td>
			</tr>      
		</tfoot>

        </table>

            </div>
</body>
<?php

        } if ($tanggal == 'all' && $bln != 'all' && $thn != 'all' && $afd != 'all') {

?>
    <h3 class="tengah">Pada Bulan <?php echo $bln; ?> Tahun <?php echo $thn; ?> di Afdeling <?php echo $afd; ?></h3>
    <b>Data Panen</b>
    <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
        <thead>
              <tr>
                <th rowspan="2">No</th>
                <th rowspan="2">Tangggal</th>
                <th rowspan="2">Kode Operasi</th>
                <th rowspan="2">Truck/Supir</th>
                <th colspan="3">Jumlah Muatan/Tandan</th>
                <th colspan="2">Filter Muatan/Tandan</th>
                
              </tr>
                <tr>
                  <th>Afdeling</th>
                  <th>Pabrik</th> 
                  <th>Hilang</th>
                  <th>Diterima</th> 
                  <th>Ditolak</th>
                </tr>
			</thead>
			<tbody>


				<?php
                if ($afd == 'AFD-001'){
                    $idafd = 46;
                }
                if ($afd == 'AFD-002'){
                    $idafd = 57;
                }
                if ($afd == 'AFD-003'){
                    $idafd = 58;
                }
                if ($afd == 'AFD-004'){
                    $idafd = 59;
                }
                if ($afd == 'AFD-005'){
                    $idafd = 60;
                }
                if ($afd == 'AFD-006'){
                    $idafd = 61;
                }

				$no = 1;
                $totalmuatanafd = 0;
                $totaltandanafd = 0;
                $totalmuatanpab = 0;
                $totaltandanpab = 0;
                $totalmuatanhil = 0;
                $totaltandanhil = 0;
                $totalmuatandite = 0;
                $totaltandandite = 0;
                $totalmuatandito = 0;
                $totaltandandito = 0;
				$sql = $koneksi->query("SELECT * from muatan inner join operasi on muatan.id_opsm=operasi.kd_ops inner join truck on operasi.id_trukp=truck.id_truck inner join users on operasi.id_supirp=users.id where MONTH(tgl_ops) = '$bln' and YEAR(tgl_ops) = '$thn' and id_userm=$idafd order by id_muatan ASC");
				while ($data = $sql->fetch_assoc()) { 
                    $idopsm = $data['id_opsm'];
                    $muatan = $data['muatan'];
                    $tandan = $data['tandan'];
                    $totalmuatanafd += $muatan;
                    $totaltandanafd += $tandan;

              $sql4 = $koneksi->query("SELECT * from muatan where id_opsm='$idopsm' and id_userm=56");
              $data4 = $sql4->fetch_array();
              $muatan1 = $data4['muatan'];
              $tandan1 = $data4['tandan'];
              $muatan2 = $data4['m_d'];
              $tandan2 = $data4['t_d'];
              $muatan3 = $data4['m_t'];
              $tandan3 = $data4['t_t'];
              $totalmuatanpab += $muatan1;
              $totaltandanpab += $tandan1;
              $totalmuatandite += $muatan2;
              $totaltandandite += $tandan2;
              $totalmuatandito += $muatan3;
              $totaltandandito += $tandan3;

              $totalmuatanhil = $totalmuatanafd-$totalmuatanpab;
              $totaltandanhil = $totaltandanafd-$totaltandanpab;

              $hmuatan = $muatan-$muatan1;
              $htandan = $tandan-$tandan1;
				?>

				<tr>
                  <td><?php echo $no++; ?></td>
                  <td><?php echo $data['tgl_ops']?></td>
                  <td><?php echo $data['id_opsm']?></td>
                  <td><?php echo $data['merk']."-".$data['nopol']."/".$data['nama'] ?></td>
                  <td><?php echo $data['muatan']."Kg"." "."/"." ".$data['tandan']."Buah" ?></td>
                  <td><?php echo $data4['muatan']."Kg"." "."/"." ".$data4['tandan']."Buah" ?></td>
                  <td><?php echo $hmuatan."Kg"." "."/"." ".$htandan."Buah" ?></td>
                  <td><?php echo $data4['m_d']."Kg"." "."/"." ".$data4['t_d']."Buah" ?></td>
                  <td><?php echo $data4['m_t']."Kg"." "."/"." ".$data4['t_t']."Buah" ?></td>
				</tr>
				<?php
				}
				?>
			</tbody>
            <tfoot>
			<tr>
            <td colspan="4">Jumlah Total</td>
        
            <td><?php echo $totalmuatanafd."Kg"." "."/"." ".$totaltandanafd."Buah" ?></td>
                <td><?php echo $totalmuatanpab."Kg"." "."/"." ".$totaltandanpab."Buah" ?></td>
                <td><?php echo $totalmuatanhil."Kg"." "."/"." ".$totaltandanhil."Buah" ?></td>
                <td><?php echo $totalmuatandite."Kg"." "."/"." ".$totaltandandite."Buah" ?></td>
                <td><?php echo $totalmuatandito."Kg"." "."/"." ".$totaltandandito."Buah" ?></td>

			</tr>
      
		</tfoot>

        </table>

    </div>
    </body>
<?php
        }

        if($tanggal != 'all' && $bln != 'all' && $thn != 'all' && $afd != 'all') {

            ?>
                <h3 class="tengah">Pada Tanggal <?php echo $tanggal; ?> Bulan <?php echo $bln; ?> Tahun <?php echo $thn; ?> di Afdeling <?php echo $afd; ?></h3>
                <b>Data Barang</b>
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                    <tr>
                <th rowspan="2">No</th>
                <th rowspan="2">Tangggal</th>
                <th rowspan="2">Kode Operasi</th>
                <th rowspan="2">Truck/Supir</th>
                <th colspan="3">Jumlah Muatan/Tandan</th>
                <th colspan="2">Filter Muatan/Tandan</th>
                
              </tr>
                <tr>
                  <th>Afdeling</th>
                  <th>Pabrik</th> 
                  <th>Hilang</th>
                  <th>Diterima</th> 
                  <th>Ditolak</th>
                </tr>
                        </thead>
                        <tbody>
            
            
                            <?php
                            if ($afd == 'AFD-001'){
                                $idafd = 46;
                            }
                            if ($afd == 'AFD-002'){
                                $idafd = 57;
                            }
                            if ($afd == 'AFD-003'){
                                $idafd = 58;
                            }
                            if ($afd == 'AFD-004'){
                                $idafd = 59;
                            }
                            if ($afd == 'AFD-005'){
                                $idafd = 60;
                            }
                            if ($afd == 'AFD-006'){
                                $idafd = 61;
                            }

                            $no = 1;
                            $totalmuatanafd = 0;
                $totaltandanafd = 0;
                $totalmuatanpab = 0;
                $totaltandanpab = 0;
                $totalmuatanhil = 0;
                $totaltandanhil = 0;
                $totalmuatandite = 0;
                $totaltandandite = 0;
                $totalmuatandito = 0;
                $totaltandandito = 0;
                            $sql = $koneksi->query("SELECT * from muatan inner join operasi on muatan.id_opsm=operasi.kd_ops inner join truck on operasi.id_trukp=truck.id_truck inner join users on operasi.id_supirp=users.id where DAY(tgl_ops) = '$tanggal' and MONTH(tgl_ops) = '$bln' and YEAR(tgl_ops) = '$thn' and id_userm=$idafd order by id_muatan ASC");
                            while ($data = $sql->fetch_assoc()) { 
                                $idopsm = $data['id_opsm'];
                    $muatan = $data['muatan'];
                    $tandan = $data['tandan'];
                    $totalmuatanafd += $muatan;
                    $totaltandanafd += $tandan;

              $sql4 = $koneksi->query("SELECT * from muatan where id_opsm='$idopsm' and id_userm=56");
              $data4 = $sql4->fetch_array();
              $muatan1 = $data4['muatan'];
              $tandan1 = $data4['tandan'];
              $muatan2 = $data4['m_d'];
              $tandan2 = $data4['t_d'];
              $muatan3 = $data4['m_t'];
              $tandan3 = $data4['t_t'];
              $totalmuatanpab += $muatan1;
              $totaltandanpab += $tandan1;
              $totalmuatandite += $muatan2;
              $totaltandandite += $tandan2;
              $totalmuatandito += $muatan3;
              $totaltandandito += $tandan3;

              $totalmuatanhil = $totalmuatanafd-$totalmuatanpab;
              $totaltandanhil = $totaltandanafd-$totaltandanpab;

              $hmuatan = $muatan-$muatan1;
              $htandan = $tandan-$tandan1;
                            ?>
            
                            <tr>
                            <td><?php echo $no++; ?></td>
                  <td><?php echo $data['tgl_ops']?></td>
                  <td><?php echo $data['id_opsm']?></td>
                  <td><?php echo $data['merk']."-".$data['nopol']."/".$data['nama'] ?></td>
                  <td><?php echo $data['muatan']."Kg"." "."/"." ".$data['tandan']."Buah" ?></td>
                  <td><?php echo $data4['muatan']."Kg"." "."/"." ".$data4['tandan']."Buah" ?></td>
                  <td><?php echo $hmuatan."Kg"." "."/"." ".$htandan."Buah" ?></td>
                  <td><?php echo $data4['m_d']."Kg"." "."/"." ".$data4['t_d']."Buah" ?></td>
                  <td><?php echo $data4['m_t']."Kg"." "."/"." ".$data4['t_t']."Buah" ?></td>
                            </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                        <tfoot>
                        <tr>
                        <td colspan="4">Jumlah Total</td>
        
                        <td><?php echo $totalmuatanafd."Kg"." "."/"." ".$totaltandanafd."Buah" ?></td>
                <td><?php echo $totalmuatanpab."Kg"." "."/"." ".$totaltandanpab."Buah" ?></td>
                <td><?php echo $totalmuatanhil."Kg"." "."/"." ".$totaltandanhil."Buah" ?></td>
                <td><?php echo $totalmuatandite."Kg"." "."/"." ".$totaltandandite."Buah" ?></td>
                <td><?php echo $totalmuatandito."Kg"." "."/"." ".$totaltandandito."Buah" ?></td>
            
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