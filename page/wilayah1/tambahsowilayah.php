  <?php
	$masuk = date("H:i:s");
	$tgl1 = date("Y-m-d");

	$koneksi = new mysqli("localhost", "root", "", "apm");
	$no = mysqli_query($koneksi, "SELECT max(id_a) as kodeTerbesar from absensi");
	$idtran = mysqli_fetch_array($no);
	$format = $idtran['kodeTerbesar'];


	//$urut = substr($kode, 8, 3);
	$tambah = (int) $urut + 1;
	$bulan = date("m");
	$tahun = date("Y");
	$urutan = (int) substr($format, 10, 4);
	$urutan++;
	$huruf = "Abs";
	$format = $huruf . $bulan . $tahun . "-" . sprintf("%04s", $urutan);
	//
	//$sql2 = mysqli_query($conn, " SELECT max(id_trx) as kodeTerbesar FROM akuntansi");
	//$data = mysqli_fetch_array($sql2);
	//$kodeTrx = $data['kodeTerbesar'];
	//$urutan = (int) substr($kodeTrx, 4, 4);
	//$urutan++;
	//$huruf = "TRX-";
	//$kodeTrx = $huruf . sprintf("%04s", $urutan);
	//
	//$urut = substr($kode, 8, 3);
	//$tambah = (int) $urut + 1;
	//$bulan = date("m");
	//$tahun = date("y");

	//if (strlen($tambah) == 1) {
	//	$format = "TRM-" . $bulan . $tahun . "00" . $tambah;
	//} else if (strlen($tambah) == 2) {
	//	$format = "TRM-" . $bulan . $tahun . "0" . $tambah;
	//} else {
	//	$format = "TRM-" . $bulan . $tahun . $tambah;
	//}



	$tanggal_masuk = date("Y-m-d");


	?>

  <div class="container-fluid">

  	<!-- DataTales Example -->
  	<div class="card shadow mb-4">
  		<div class="card-header py-3">
  			<h6 class="m-0 font-weight-bold text-primary">Tambah Struktur Organisasi</h6>
  		</div>
  		<div class="card-body">
  			<div class="table-responsive">


  				<div class="body">

  					<form method="POST" enctype="multipart/form-data">

  						


  						<label for="">Wilayah</label>
  						<div class="form-group">
  							<div class="form-line">
  								<select name="wilayah" id="cmb_wilayah" class="form-control" required>
  									<option value="" disabled selected>-- Pilih Wilayah --</option>
  									<?php

										$sql = $koneksi->query("select * from wilayah order by id_wilayah");
										while ($x = mysqli_fetch_array($sql)) {
											$wilid = $x['id_wilayah'];
											$tanggal = $_POST['tanggal_masuk'];
											$sql1 = mysqli_query($koneksi, "SELECT * FROM `posisi` WHERE id_wilayahp='$wilid' ");
											$jum = mysqli_num_rows($sql1);
											if ($jum == 0) { ?>
  											<option value="<?php echo $x['id_wilayah'].$x['nama']; ?>"><?php echo $x['kode_wilayah'] . ' | ' . $x['nama_w'] . ' | ' . $x['alamat']; ?></option>
  									<?php }
										}  ?>



  								</select>


  							</div>
  						</div>

						<label for="">Assisten Afdeling</label>
  						<div class="form-group">
  							<div class="form-line">
  								<select name="ass" id="cmb_staff" class="form-control" required>
  									<option value="" disabled selected>-- Pilih Staff --</option>
  									<?php

										$sql = $koneksi->query("SELECT * from users where jabatan='Asisten Afdeling' order by id");
										while ($x = mysqli_fetch_array($sql)) {
											$usrid = $x['id'];
											
											$sql1 = mysqli_query($koneksi, "SELECT * FROM `posisi` WHERE as_afd='$usrid'  ");
											$jum = mysqli_num_rows($sql1);
											if ($jum == 0) { ?>
  											<option value="<?php echo $x['id']; ?>"><?php echo $x['nik'] . ' | ' . $x['nama'] . ' | ' . $x['jabatan']; ?></option>
  									<?php }
										}  ?>
  								</select>
  							</div>
  						</div>

						<label for="">Penimbang Afdeling</label>
  						<div class="form-group">
  							<div class="form-line">
  								<select name="ppp" id="cmb_staff" class="form-control" required>
  									<option value="" disabled selected>-- Pilih Staff --</option>
  									<?php

										$sql = $koneksi->query("SELECT * from users where jabatan='Penimbang Afdeling' order by id");
										while ($x = mysqli_fetch_array($sql)) {
											$usrid = $x['id'];
											
											$sql1 = mysqli_query($koneksi, "SELECT * FROM `posisi` WHERE penimbang_afd='$usrid' ");
											$jum = mysqli_num_rows($sql1);
											if ($jum == 0) { ?>
  											<option value="<?php echo $x['id']; ?>"><?php echo $x['nik'] . ' | ' . $x['nama'] . ' | ' . $x['jabatan']; ?></option>
  									<?php }
										}  ?>
  								</select>
  							</div>
  						</div>

						<label for="">Seksi Panen Afdeling</label>
  						<div class="form-group">
  							<div class="form-line">
  								<select name="sp" id="cmb_staff" class="form-control" required>
  									<option value="" disabled selected>-- Pilih Staff --</option>
  									<?php

										$sql = $koneksi->query("SELECT * from users where jabatan='Seksi Panen' order by id");
										while ($x = mysqli_fetch_array($sql)) {
											$usrid = $x['id'];
										
											$sql1 = mysqli_query($koneksi, "SELECT * FROM `posisi` WHERE seksi_panen= '$usrid' ");
											$jum = mysqli_num_rows($sql1);
											if ($jum == 0) { ?>
  											<option value="<?php echo $x['id']; ?>"><?php echo $x['nik'] . ' | ' . $x['nama'] . ' | ' . $x['jabatan']; ?></option>
  									<?php }
										}  ?>
  								</select>
  							</div>
  						</div>


  						



  						<!--<div class="tampung"></div>-->



  						<input type="submit" name="simpan" value="Simpan" class="btn btn-primary">

  					</form>



  					<?php
						

							if (isset($_POST['simpan'])) {
								
								$wilayah = $_POST['wilayah'];
								$ass = $_POST['ass'];
								$ppp = $_POST['ppp'];
								$sp = $_POST['sp'];

								$pecah_wilayah = explode(".", $wilayah);
								$kode_wilayah = $pecah_wilayah[0];
								$nama_wilayah = $pecah_wilayah[1];

								$pecah_ass = explode(".", $ass);
								$kode_ass = $pecah_ass[0];
								$nama_ass = $pecah_ass[1];

								$pecah_ppp = explode(".", $ppp);
								$kode_ppp = $pecah_ppp[0];
								$nama_ppp = $pecah_ppp[1];

								$pecah_sp = explode(".", $sp);
								$kode_sp = $pecah_sp[0];
								$nama_sp = $pecah_sp[1];
								
								$sql5 = $koneksi->query("SELECT * from wilayah where id_wilayah='$kode_wilayah'");
								$data5 = $sql5->fetch_array();
								$nmwilayah=$data5['kode_wilayah'];

									$sql = $koneksi->query("insert into posisi (id_wilayahp, as_afd, penimbang_afd, seksi_panen) values('$kode_wilayah','$kode_ass','$kode_ppp','$kode_sp')");
								
									$sql2 = $koneksi->query("update users set posisi='$nmwilayah'where id='$kode_ass'");

									$sql3 = $koneksi->query("update users set posisi='$nmwilayah'where id='$kode_ppp'");

									$sql4 = $koneksi->query("update users set posisi='$nmwilayah'where id='$kode_sp'");

								if ($sql) {
						?>
  								<script type="text/javascript">
  									alert("Simpan Data Berhasil");
  									window.location.href = "?page=wilayah";
  								</script>
  							<?php
								}
							}
						


						?>