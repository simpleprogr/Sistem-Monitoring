<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
if (isset($_POST['submit'])) { ?>

	<?php



	$koneksi = new mysqli("localhost", "root", "", "apm");

	header("Content-type: application/vnd-ms-excel");
	header("Content-Disposition: attachment; filename=Laporan_Barang_Masuk (" . date('d-m-Y') . ").xls");

	$bln = $_POST['bln'];
	$thn = $_POST['thn'];

	?>

	<body>
		<center>
			<h2>Laporan Barang Masuk Bulan <?php echo $bln; ?> Tahun <?php echo $thn; ?></h2>
		</center>
		<table border="1">
		<tr>
		<tr>
                <th rowspan="2">No</th>
                <th rowspan="2">Kode Operasi</th>
                <th rowspan="2">Tanggal</th>
                <th rowspan="2">Asal</th>
                <th colspan="3" class="text-center">Muatan (Kg)</th>

              </tr>
              <tr>
                <th>Diterima</th>
                <th>Ditolak</th>
                <th>Hilang</th>
                

              </tr>


			<?php

			$no = 1;
			$sql = $koneksi->query("SELECT * from muatan inner join operasi on muatan.id_opsm=operasi.kd_ops inner join users on muatan.id_userm=users.id inner join wilayah on operasi.id_afd=wilayah.id_wilayah where MONTH(tgl_ops) = '$bln' and YEAR(tgl_ops) = '$thn' and jabatan like '%Asisten Pabrik%' order by id_muatan ASC");
              while ($data = $sql->fetch_assoc()) {

            $sql7 = $koneksi->query("SELECT * from muatan inner join users on muatan.id_userm=users.id where id_opsm='$data[kd_ops]' and jabatan like '%Penimbang%' order by id_muatan ASC");
            $data7 = $sql7->fetch_array();
            $a1=$data7['muatan'];
            $b1=$data7['tandan'];

            $sql8 = $koneksi->query("SELECT * from muatan inner join users on muatan.id_userm=users.id where id_opsm='$data[kd_ops]' and jabatan like '%Asisten Afdeling%' order by id_muatan ASC");
            $data8 = $sql8->fetch_array();
            $a2=$data8['muatan'];
            $b2=$data8['tandan'];
            
            $dm=$a2-$a1;
            $dt=$b1-$b2;

			$sql9 = $koneksi->query("SELECT SUM(m_d) AS 'Total_m_d'
			FROM  muatan inner join operasi on muatan.id_opsm=operasi.kd_ops inner join users on muatan.id_userm=users.id inner join wilayah on operasi.id_afd=wilayah.id_wilayah where jabatan like '%Asisten Pabrik%' order by id_muatan ASC");
			$data9 = $sql9->fetch_array();

			$sql10 = $koneksi->query("SELECT SUM(m_t) AS 'Total_m_t'
			FROM  muatan inner join operasi on muatan.id_opsm=operasi.kd_ops inner join users on muatan.id_userm=users.id inner join wilayah on operasi.id_afd=wilayah.id_wilayah where jabatan like '%Asisten Pabrik%' order by id_muatan ASC");
			$data10 = $sql10->fetch_array();

			$sql11 = $koneksi->query("SELECT SUM(muatan) AS 'Total_a'
			FROM  muatan inner join users on muatan.id_userm=users.id where id_opsm='$data[kd_ops]' and jabatan like '%Penimbang Pabrik%' order by id_muatan ASC");
			$data11 = $sql11->fetch_array();

			$sql12 = $koneksi->query("SELECT SUM(muatan) AS 'Total_b'
			FROM  muatan inner join users on muatan.id_userm=users.id where id_opsm='$data[kd_ops]' and jabatan like '%Asisten Afdeling%' order by id_muatan ASC");
			$data12 = $sql12->fetch_array();

		  $hilang=(($data12['Total_b'])-($data11['Total_a']));
			//////////////
			//$sql = $koneksi->query("SELECT * from muatan where MONTH(tanggal) = '$bln' and YEAR(tanggal) = '$thn'");
			//while ($data = $sql->fetch_assoc()) {

			?>

				<tr>
					<td><?php echo $no++; ?></td>
                  <td><?php echo $data['id_opsm'] ?></td>
                  <td><?php echo $data['tgl_ops'] ?></td>
                  <td><?php echo $data['kode_wilayah'] ?></td>
                  <td><?php echo $data['m_d'].Kg  ?></td>
                  <td><?php echo $data['m_t'].Kg ?></td>
                  <td><?php echo $dm.Kg  ?></td>


				</tr>
			<?php } ?>
			</tbody>
				<tfoot>
					<tr>
						<td colspan="4">Jumlah</td>
				
						<td><?php echo $data9['Total_m_d'].Kg ?></td>
						<td><?php echo $data10['Total_m_t'].Kg ?></td>
						<td><?php echo $hilang.Kg ?></td>

					</tr>
		
			</tfoot>
		</table>
	</body>

<?php
}
?>

<?php

$koneksi = new mysqli("localhost", "root", "", "apm");


$bln = $_POST['bln'];
$thn = $_POST['thn'];
?>

<?php
if ($bln == 'all') {
?>
	<div class="table-responsive">

		<table class="display table table-bordered" id="transaksi">

			<thead>
			<tr>
                <th rowspan="2">No</th>
                <th rowspan="2">Kode Operasi</th>
                <th rowspan="2">Tanggal</th>
                <th rowspan="2">Asal</th>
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
				$sql = $koneksi->query("SELECT * from muatan inner join operasi on muatan.id_opsm=operasi.kd_ops inner join users on muatan.id_userm=users.id inner join wilayah on operasi.id_afd=wilayah.id_wilayah where YEAR(tgl_ops) = '$thn' and jabatan like '%Asisten Pabrik%' order by id_muatan ASC");
				while ($data = $sql->fetch_assoc()) {
  
				$sql7 = $koneksi->query("SELECT * from muatan inner join users on muatan.id_userm=users.id where id_opsm='$data[kd_ops]' and jabatan like '%Penimbang%' order by id_muatan ASC");
				$data7 = $sql7->fetch_array();
				$a1=$data7['muatan'];
				$b1=$data7['tandan'];
	
				$sql8 = $koneksi->query("SELECT * from muatan inner join users on muatan.id_userm=users.id where id_opsm='$data[kd_ops]' and jabatan like '%Asisten Afdeling%' order by id_muatan ASC");
				$data8 = $sql8->fetch_array();
				$a2=$data8['muatan'];
				$b2=$data8['tandan'];
				
				$dm=$a2-$a1;
				$dt=$b1-$b2;

				$sql9 = $koneksi->query("SELECT SUM(m_d) AS 'Total_m_d'
				FROM  muatan inner join operasi on muatan.id_opsm=operasi.kd_ops inner join users on muatan.id_userm=users.id inner join wilayah on operasi.id_afd=wilayah.id_wilayah where jabatan like '%Asisten Pabrik%' order by id_muatan ASC");
				$data9 = $sql9->fetch_array();
  
				$sql10 = $koneksi->query("SELECT SUM(m_t) AS 'Total_m_t'
				FROM  muatan inner join operasi on muatan.id_opsm=operasi.kd_ops inner join users on muatan.id_userm=users.id inner join wilayah on operasi.id_afd=wilayah.id_wilayah where jabatan like '%Asisten Pabrik%' order by id_muatan ASC");
				$data10 = $sql10->fetch_array();
  
				$sql11 = $koneksi->query("SELECT SUM(muatan) AS 'Total_a'
				FROM  muatan inner join users on muatan.id_userm=users.id where id_opsm='$data[kd_ops]' and jabatan like '%Penimbang Pabrik%' order by id_muatan ASC");
				$data11 = $sql11->fetch_array();
  
				$sql12 = $koneksi->query("SELECT SUM(muatan) AS 'Total_b'
				FROM  muatan inner join users on muatan.id_userm=users.id where id_opsm='$data[kd_ops]' and jabatan like '%Asisten Afdeling%' order by id_muatan ASC");
				$data12 = $sql12->fetch_array();
  
			  $hilang=(($data12['Total_b'])-($data11['Total_a']));
				//$sql = $koneksi->query("SELECT * from muatan where YEAR(tanggal) = '$thn'");
				//while ($data = $sql->fetch_assoc()) {

				?>


				<tr>
					<td><?php echo $no++; ?></td>
					<td><?php echo $data['id_opsm'] ?></td>
					<td><?php echo $data['tgl_ops'] ?></td>
					<td><?php echo $data['kode_wilayah'] ?></td>
					<td><?php echo $data['m_d'].Kg ; ?></td>
					<td><?php echo $data['m_t'].Kg ?></td>
					<td><?php echo $dm.Kg  ?></td>


				</tr>
				<?php
				}
				?>

			</tbody>
				<tfoot>
					<tr>
						<td colspan="4">Jumlah</td>
				
						<td><?php echo $data9['Total_m_d'].Kg ?></td>
						<td><?php echo $data10['Total_m_t'].Kg ?></td>
						<td><?php echo $hilang.Kg ?></td>

					</tr>
		
			</tfoot>
		</table>
	</div>


<?php
}else{ ?>
	<div class="table-responsive">

		<table class="display table table-bordered" id="transaksi">

			<thead>
			<tr>
                <th rowspan="2">No</th>
                <th rowspan="2">Kode Operasi</th>
                <th rowspan="2">Tanggal</th>
                <th rowspan="2">Asal</th>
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
				$sql = $koneksi->query("SELECT * from muatan inner join operasi on muatan.id_opsm=operasi.kd_ops inner join users on muatan.id_userm=users.id inner join wilayah on operasi.id_afd=wilayah.id_wilayah where MONTH(tgl_ops) = '$bln' and YEAR(tgl_ops) = '$thn' and jabatan like '%Asisten Pabrik%' order by id_muatan ASC");
				while ($data = $sql->fetch_assoc()) {
  
				$sql7 = $koneksi->query("SELECT * from muatan inner join users on muatan.id_userm=users.id where id_opsm='$data[kd_ops]' and jabatan like '%Penimbang%' order by id_muatan ASC");
				$data7 = $sql7->fetch_array();
				$a1=$data7['muatan'];
				$b1=$data7['tandan'];
	
				$sql8 = $koneksi->query("SELECT * from muatan inner join users on muatan.id_userm=users.id where id_opsm='$data[kd_ops]' and jabatan like '%Asisten Afdeling%' order by id_muatan ASC");
				$data8 = $sql8->fetch_array();
				$a2=$data8['muatan'];
				$b2=$data8['tandan'];
				
				$dm=$a2-$a1;
				$sql9 = $koneksi->query("SELECT SUM(m_d) AS 'Total_m_d'
				FROM  muatan inner join operasi on muatan.id_opsm=operasi.kd_ops inner join users on muatan.id_userm=users.id inner join wilayah on operasi.id_afd=wilayah.id_wilayah where jabatan like '%Asisten Pabrik%' order by id_muatan ASC");
				$data9 = $sql9->fetch_array();
  
				$sql10 = $koneksi->query("SELECT SUM(m_t) AS 'Total_m_t'
				FROM  muatan inner join operasi on muatan.id_opsm=operasi.kd_ops inner join users on muatan.id_userm=users.id inner join wilayah on operasi.id_afd=wilayah.id_wilayah where jabatan like '%Asisten Pabrik%' order by id_muatan ASC");
				$data10 = $sql10->fetch_array();
  
				$sql11 = $koneksi->query("SELECT SUM(muatan) AS 'Total_a'
				FROM  muatan inner join users on muatan.id_userm=users.id where id_opsm='$data[kd_ops]' and jabatan like '%Penimbang Pabrik%' order by id_muatan ASC");
				$data11 = $sql11->fetch_array();
  
				$sql12 = $koneksi->query("SELECT SUM(muatan) AS 'Total_b'
				FROM  muatan inner join users on muatan.id_userm=users.id where id_opsm='$data[kd_ops]' and jabatan like '%Asisten Afdeling%' order by id_muatan ASC");
				$data12 = $sql12->fetch_array();
  
			  $hilang=(($data12['Total_b'])-($data11['Total_a']));

				//$sql = $koneksi->query("SELECT * from muatan where MONTH(tanggal) = '$bln' and YEAR(tanggal) = '$thn'");
				//while ($data = $sql->fetch_assoc()) {

				?>

				<tr>
					<td><?php echo $no++; ?></td>
					<td><?php echo $data['id_opsm'] ?></td>
					<td><?php echo $data['tgl_ops'] ?></td>
					<td><?php echo $data['kode_wilayah'] ?></td>
					<td><?php echo $data['m_d'].Kg  ?></td>
					<td><?php echo $data['m_t'].Kg ?></td>
					<td><?php echo $dm.Kg  ?></td>


				</tr>
				<?php
				}
				?>
			</tbody>
				<tfoot>
					<tr>
						<td colspan="4">Jumlah</td>
				
						<td><?php echo $data9['Total_m_d'].Kg ?></td>
						<td><?php echo $data10['Total_m_t'].Kg ?></td>
						<td><?php echo $hilang.Kg ?></td>

					</tr>
		
			</tfoot>
		</table>
	</div>

<?php

}

?>