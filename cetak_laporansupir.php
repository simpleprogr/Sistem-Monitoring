<?php
error_reporting(0);
include 'koneksi.php';
$kd_opsm = $_POST['id_opsm'];
$id = $_POST['id_muatan'];

$tanggal_masuk = date("Y-m-d");

$tanggal = $_POST['tanggal'];
$bln = $_POST['bln'];
$thn = $_POST['thn'];
$idsup = $_POST['idsup'];

$sql2 = $koneksi->query("SELECT * from users where id ='$idsup'");
$tampil = $sql2->fetch_array();
$nama = $tampil['nama'];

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
        <h2 class="tengah"><b>Laporan Data Pengangkutan <?php echo $nama ?></b></h2>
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
            <b>Data Pengangkutan</b>
            <div class="table-responsive">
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
$hilang = 0;
$sql = $koneksi->query("SELECT * from operasi inner join truck on operasi.id_trukp=truck.id_truck inner join users on operasi.id_supirp=users.id inner join wilayah on operasi.id_afd=wilayah.id_wilayah where YEAR(tgl_ops) = '$thn' and id_supirp='$idsup' order by kd_ops ASC");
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

  $hilang += $dm;
  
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
				<?php
				}
				?>
			</tbody>
            <tfoot>
			<tr>
				<td colspan="5">Jumlah Total</td>
        <td><?php echo $hilang.Kg ?></td>

			</tr>
      
		</tfoot>

        </table>

            </div>
</body>
<?php

        } if ($tanggal == 'all' && $bln != 'all' && $thn != 'all') {

?>
    <h3 class="tengah">Pada Bulan <?php echo $bln; ?> Tahun <?php echo $thn; ?></h3>
    <b>Data Pengangkutan</b>
    <div class="table-responsive">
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
                $hilang = 0;
				$sql = $koneksi->query("SELECT * from operasi inner join truck on operasi.id_trukp=truck.id_truck inner join users on operasi.id_supirp=users.id inner join wilayah on operasi.id_afd=wilayah.id_wilayah where MONTH(tgl_ops) = '$bln' and YEAR(tgl_ops) = '$thn' and id_supirp='$idsup' order by kd_ops ASC");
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

  $hilang += $dm;
  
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
				<?php
				}
				?>
			</tbody>
            <tfoot>
			<tr>
				<td colspan="5">Jumlah Total</td>
        
                <td><?php echo $hilang.Kg ?></td>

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
                <b>Data Pengangkutan</b>
                <div class="table-responsive">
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
                            $hilang = 0;
                            $sql = $koneksi->query("SELECT * from operasi inner join truck on operasi.id_trukp=truck.id_truck inner join users on operasi.id_supirp=users.id inner join wilayah on operasi.id_afd=wilayah.id_wilayah where DAY(tgl_ops) = '$tanggal' and MONTH(tgl_ops) = '$bln' and YEAR(tgl_ops) = '$thn' and id_supirp='$idsup' order by kd_ops ASC");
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

  $hilang += $dm;
  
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
                            <?php
                            }
                            ?>
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="5">Jumlah Total</td>
                    
                            <td><?php echo $hilang.Kg ?></td>
            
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