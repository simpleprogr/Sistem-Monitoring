<?php
$kode_wilayah = $_GET['kode_wilayah'];
$posisi = $_GET['idposisi'];
$sql2 = $koneksi->query("SELECT * from posisi inner join wilayah on posisi.id_wilayahp=wilayah.id_wilayah where idposisi = '$posisi'");
$tampil = $sql2->fetch_assoc();





?>

<div class="container-fluid">

	<!-- DataTales Example -->
	<div class="card shadow mb-4">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-primary">Ubah Data Struktur Organisasi Afdeling</h6>
		</div>
		<div class="card-body">
			<div class="table-responsive">


				<div class="body">

					<form method="POST" enctype="multipart/form-data">

						<label for="">Kode Wilayah</label>
						<div class="form-group">
							<div class="form-line">
								<input type="text" name="kode_wilayah" value="<?php echo $tampil['kode_wilayah']; ?>" class="form-control" readonly/>

							</div>
						</div>

						<label for="">Lokasi</label>
						<div class="form-group">
							<div class="form-line">
								<input type="text" name="nama" value="<?php echo $tampil['nama']; ?>" class="form-control" readonly/>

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
											
											$sql1 = mysqli_query($koneksi, "SELECT * FROM `posisi` WHERE as_afd='$usrid'");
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
											
											$sql1 = mysqli_query($koneksi, "SELECT * FROM `posisi` WHERE penimbang_afd='$usrid'");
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

						
						<input type="submit" name="simpan" value="Simpan" class="btn btn-primary">

					</form>



					<?php

					if (isset($_POST['simpan'])) {

						$kode_wilayah = $_POST['kode_wilayah'];
						$nama_wilayah = $_POST['nama'];
						$wilayah = $_POST['wilayah'];
								$ass = $_POST['ass'];
								$ppp = $_POST['ppp'];
								$sp = $_POST['sp'];

								$pecah_wilayah = explode(".", $wilayah);
								$kode_wilayah1 = $pecah_wilayah[0];
								$nama_wilayah1 = $pecah_wilayah[1];

								$pecah_ass = explode(".", $ass);
								$kode_ass = $pecah_ass[0];
								$nama_ass = $pecah_ass[1];

								$pecah_ppp = explode(".", $ppp);
								$kode_ppp = $pecah_ppp[0];
								$nama_ppp = $pecah_ppp[1];

								$pecah_sp = explode(".", $sp);
								$kode_sp = $pecah_sp[0];
								$nama_sp = $pecah_sp[1];


						$sql = $koneksi->query("update posisi set as_afd='$kode_ass', penimbang_afd='$kode_ppp', seksi_panen='$kode_sp' where idposisi='$posisi'");

						$sql12 = $koneksi->query("UPDATE users set posisi='$kode_wilayah' where id='$kode_ass'");

						$sql13 = $koneksi->query("update users set posisi='$kode_wilayah' where id='$kode_ppp'");

						$sql14 = $koneksi->query("update users set posisi='$kode_wilayah' where id='$kode_sp'");
						if ($sql12) {
					?>

							<script type="text/javascript">
								alert("Data Berhasil Diubah");
								window.location.href = "?page=wilayah";
							</script>

					<?php
						}
					}



					?>