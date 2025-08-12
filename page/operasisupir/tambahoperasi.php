<?php
	$masuk = date("H:i:s");
	$koneksi = new mysqli("localhost", "root", "", "apm");
	$no = mysqli_query($koneksi, "SELECT kd_ops as kodeTerbesar from operasi ORDER BY id_ops DESC LIMIT 1");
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


?>
 <div class="container-fluid">

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Tambah Data Operasi</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
							
							
							<div class="body">
							
							<form method="POST" enctype="multipart/form-data">

							<label for="">ID Operasi</label>
							<div class="form-group">
								<div class="form-line">
									<input type="text" name="id_ops" class="form-control" id="id_ops" value="<?php echo $format; ?>" readonly />
								</div>
							</div>

							<label for="">Truck</label>
							<div class="form-group">
								<div class="form-line">
									<select name="truk" id="cmb_truk" class="form-control" required>
										<option value="" disabled selected>-- Pilih Truck --</option>
										<?php

											$sql = $koneksi->query("SELECT * from truck order by id_truck");
											while ($x = mysqli_fetch_array($sql)) {
												$trid = $x['id_truck'];
												
												$sql1 = mysqli_query($koneksi, "SELECT * FROM `operasi` WHERE id_trukp='$trid' and statusops='Sedang Berjalan' or statusops='Persiapan'  ");
												$jum = mysqli_num_rows($sql1);
												if ($jum == 0) { ?>
												<option value="<?php echo $x['id_truck']; ?>"><?php echo $x['kd_truck'] . ' | ' . $x['nopol'] . ' | ' . $x['merk']; ?></option>
										<?php }
											}  ?>
									</select>
								</div>
							</div>

							<label for="">Supir</label>
							<div class="form-group">
								<div class="form-line">
									<select name="supir" id="cmb_staff" class="form-control" required>
										<option value="" disabled selected>-- Pilih Staff --</option>
										<?php

											$sql = $koneksi->query("SELECT * from users where jabatan='Supir' order by id");
											while ($x = mysqli_fetch_array($sql)) {
												$usrid = $x['id'];
												
												$sql1 = mysqli_query($koneksi, "SELECT * FROM `operasi` WHERE id_supirp='$usrid' and statusops='Sedang Berjalan' or statusops='Persiapan' ");
												$jum = mysqli_num_rows($sql1);
												if ($jum == 0) { ?>
												<option value="<?php echo $x['id']; ?>"><?php echo $x['nik'] . ' | ' . $x['nama'] . ' | ' . $x['jabatan']; ?></option>
										<?php }
											}  ?>
									</select>
								</div>
							</div>

							<label for="">Tujuan</label>
							<div class="form-group">
								<div class="form-line">
									<select name="afd" id="cmb_afd" class="form-control" required>
										<option value="" disabled selected>-- Pilih Tujuan --</option>
										<?php

											$sql = $koneksi->query("SELECT * from wilayah order by nama_w");
											while ($x = mysqli_fetch_array($sql)) {
												$wilid = $x['id_wilayah'];
											?>
												<option value="<?php echo $x['id_wilayah']; ?>"><?php echo $x['kode_wilayah'] . ' | ' . $x['nama_w']; ?></option>
										<?php }
											 ?>
									</select>
								</div>
							</div>

							<label for="">Blok</label>
							<div class="form-group">
								<div class="form-line">
									<select name="blok" id="cmb_blok" class="form-control" required>
										<option value="" disabled selected>-- Pilih Tujuan --</option>
										<?php

											$sql = $koneksi->query("SELECT * from blok group by nm_b");
											while ($x = mysqli_fetch_array($sql)) {
												$wilid = $x['id_blok'];
											?>
												<option value="<?php echo $x['nm_b']; ?>"><?php echo $x['nm_b'] ; ?></option>
										<?php }
											 ?>
									</select>
								</div>
							</div>

							<label for="">Tanggal</label>
							<div class="form-group">
								<div class="form-line">
									<input type="date" name="tanggal" class="form-control" id="tanggal" value="<?php echo $tanggal_masuk; ?>" />
								</div>
							</div>

							
								<input type="submit" name="simpan" value="Simpan" class="btn btn-primary">
							
							</form>
						
							<?php
							
							if (isset($_POST['simpan'])) {
								$id= $_POST['id_ops'];
								//$truk= $_POST['truk'];
								$supir= $_POST['supir'];
								if($supir==48){
									$truk=1;
								} elseif ($supir==53){
									$truk=2;
								} elseif ($supir==54){
									$truk=3;
								} else {
									$truk=4;
								}
								$afd= $_POST['afd'];
								$blok= $_POST['blok'];
								$tglops= $_POST['tanggal'];

								$pecah_wilayah = explode(".", $wilayah);
								$kode_wilayah = $pecah_wilayah[0];
								$nama_wilayah = $pecah_wilayah[1];

								$pecah_truk = explode(".", $truk);
								$kode_truk = $pecah_truk[0];
								$nama_truk = $pecah_truk[1];

								$pecah_supir = explode(".", $supir);
								$kode_supir = $pecah_supir[0];
								$nama_supir = $pecah_supir[1];

								$pecah_afd = explode(".", $afd);
								$kode_afd = $pecah_afd[0];
								$nama_afd = $pecah_afd[1];

								$pecah_blok = explode(".", $blok);
								$kode_blok = $pecah_blok[0];
								$nama_blok = $pecah_blok[1];
								
								$sql = $koneksi->query("INSERT into operasi (kd_ops,id_trukp,id_supirp,id_afd,id_bloko,tgl_ops,statusops) values('$id','$truk','$supir','$afd','$blok','$tglops','Persiapan')");

								$sql12 = $koneksi->query("INSERT into proses (tgl_pros,waktu,id_opsp,aksi) values('$tglops','$masuk','$id','Persiapan petugas')");
								
								if ($sql) {
									?>
									
										<script type="text/javascript">
										alert("Data Berhasil Disimpan");
										window.location.href="?page=operasi";
										</script>
										
										<?php
								}
								}
							
							
							?>
										
										
										
								
								
								
								
								
