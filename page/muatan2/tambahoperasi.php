<?php
	$masuk = date("H:i:s");
	$koneksi = new mysqli("localhost", "root", "", "apm");
	$no = mysqli_query($koneksi, "SELECT max(kd_ops) as kodeTerbesar from operasi");
	$idtran = mysqli_fetch_array($no);
	$format = $idtran['kodeTerbesar'];


	//$urut = substr($kode, 8, 3);
	$tambah = (int) $urut + 1;
	$bulan = date("m");
	$tahun = date("Y");
	$urutan = (int) substr($format, 10, 4);
	$urutan++;
	$huruf = "OPS";
	$format = $huruf . $bulan . $tahun . "-" . sprintf("%04s", $urutan);

$tanggal_masuk = date("Y-m-d");


if (!isset($_SESSION['admin2'])) {
	$user = $_SESSION['admin2'];
}

$sql3 = $koneksi->query("select * from users where id='$user'");
$data3 = $sql3->fetch_assoc();


?>
 <div class="container-fluid">

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Tambah Data Muatan</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
							
							
							<div class="body">
							
							<form method="POST" enctype="multipart/form-data">

							<label for="">Kode Operasi</label>
							<div class="form-group">
								<div class="form-line">
									<select name="ops" id="cmb_ops" class="form-control" required>
										<option value="" disabled selected>-- Pilih Operasi --</option>
										<?php

											$sql = $koneksi->query("SELECT * from operasi inner join wilayah on operasi.id_afd=wilayah.id_wilayah inner join users on operasi.id_supirp=users.id inner join truck on operasi.id_trukp=truck.id_truck inner join proses on operasi.kd_ops=proses.id_opsp where aksi like '%Muatan menuju Penimbang Pabrik%' order by id_ops");
											while ($x = mysqli_fetch_array($sql)) {
												$opsid = $x['kd_ops'];
												
												$sql1 = mysqli_query($koneksi, "SELECT * FROM `muatan` inner join users on muatan.id_userm=users.id WHERE id_opsm='$opsid' and jabatan like '%Penimbang%'");
												$jum = mysqli_num_rows($sql1);
												if ($jum == 0) { ?>
												<option value="<?php echo $x['kd_ops']; ?>"><?php echo $x['kd_ops']." | ".$x['nopol']." | ".$x['nama']; ?></option>
										<?php }
											}  ?>
									</select>
								</div>
							</div>

							<label for="">Muatan Hasil Panen</label>
							<div class="form-group">
								<div class="form-line">
									<input type="number" name="md" class="form-control" id="md" value="0" />
								</div>
							</div>

							

							<label for="">Tandan Hasil Panen</label>
							<div class="form-group">
								<div class="form-line">
									<input type="number" name="td" class="form-control" id="td" value="0" />
								</div>
							</div>

							

							
							<input type="hidden" name="user" id="user" type="text" value="<?php echo $data3["id"]; ?>" class="form-control">
							
								<input type="submit" name="simpan" value="Simpan" class="btn btn-primary">
							
							</form>
						
							<?php
							
							if (isset($_POST['simpan'])) {
								$ops= $_POST['ops'];
								$md= $_POST['md'];
								$mt= $_POST['mt'];
								$td= $_POST['td'];
								$tt= $_POST['tt'];
								$users = $_POST['user'];

								$pecah_ops = explode(".", $ops);
								$kode_ops = $pecah_ops[0];
								$nama_ops= $pecah_ops[1];

								$sql7 = $koneksi->query("SELECT * from muatan inner join users on muatan.id_userm=users.id where id_opsm='$ops' and jabatan like '%Asisten Afdeling%' order by id_muatan ASC");
								$data7 = $sql7->fetch_array();
								$a1=$data7['muatan'];
								$b1=$data7['tandan'];

								$mt=$a1-$md;
								$dt=$b1-$td;
								
								if($md<=$a1 and $td<=$b1){
								$sql = $koneksi->query("INSERT into muatan (id_opsm,muatan,tandan,id_userm) values('$kode_ops','$md','$td','$users')");

								$sql11 = $koneksi->query("update operasi set statusops='Sedang Berjalan' where kd_ops='$kode_ops'");

								$sql12 = $koneksi->query("INSERT into proses (tgl_pros,waktu,id_opsp,aksi) values(CURDATE(),'$masuk','$kode_ops','Muatan dalam proses filterisasi hasil panen')");
								
								if ($sql) {
									?>
									
										<script type="text/javascript">
										alert("Data Berhasil Disimpan");
										window.location.href="?page=muatan2";
										</script>
										
										<?php
								}
								}else { ?>
									<script type="text/javascript">
										alert("Data melebihi muatan tersedia! Mohon periksa kembali!");
										window.location.href = "?page=muatan2&aksi=tambahoperasi";
									</script>
				<?php }

							}
							
							
							?>
										
										
										
								
								
								
								
								
