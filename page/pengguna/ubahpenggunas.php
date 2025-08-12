<?php
$id = $_GET['id'];
$sql2 = $koneksi->query("select * from users where id = '$id'");
$tampil = $sql2->fetch_assoc();

//$level = $tampil['level'];




?>

<div class="container-fluid">

	<!-- DataTales Example -->
	<div class="card shadow mb-4">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-primary">Ubah User</h6>
		</div>
		<div class="card-body">
			<div class="table-responsive">


				<div class="body">

					<form method="POST" enctype="multipart/form-data">

						<label for="">NIK</label>
						<div class="form-group">
							<div class="form-line">
								<input type="text" name="nik" value="<?php echo $tampil['nik']; ?>" class="form-control" readonly />

							</div>
						</div>

						<label for="">Nama</label>
						<div class="form-group">
							<div class="form-line">
								<input type="text" name="nama" value="<?php echo $tampil['nama']; ?>" class="form-control" required />

							</div>
						</div>

						<label for="">Telepon</label>
						<div class="form-group">
							<div class="form-line">
								<input type="number" name="telepon" value="<?php echo $tampil['telepon']; ?>" class="form-control" required />

							</div>
						</div>

						<label for="">Username</label>
						<div class="form-group">
							<div class="form-line">
								<input type="text" name="username" value="<?php echo $tampil['username']; ?>" class="form-control" required />

							</div>
						</div>

						<label for="">Password</label>
						<div class="form-group">
							<div class="form-line">
								<input type="text" name="password" value="" class="form-control" placeholder="Masukkan Password Anda" required />

							</div>
						</div>

						<label for="">Jabatan</label>
						<div class="form-group">
							<div class="form-line">
								<select name="jabatan" class="form-control show-tick" required>
  									<option value="<?php echo $tampil['jabatan']; ?>"><?php echo $tampil['jabatan']; ?></option>
								</select>
							</div>
						</div>

						<label for="">Posisi</label>
  						<div class="form-group">
  							<div class="form-line">
  								<select name="posisi" class="form-control show-tick">
  									<option value="<?php echo $tampil['posisi']; ?>"><?php echo $tampil['posisi']; ?></option>
  								</select>
  							</div>
  						</div>


						<label for="">Foto</label>
						<div class="form-group">
							<div class="form-line">
								<img src="img/<?php echo $tampil['foto']; ?> " width="100" height="100" alt="">

							</div>
						</div>


						<label for="">Ganti Foto</label>
						<div class="form-group">
							<div class="form-line">
								<input type="file" name="foto" class="form-control" />

							</div>
						</div>



						<input type="submit" name="simpan" value="Simpan" class="btn btn-primary">

					</form>



					<?php

					if (isset($_POST['simpan'])) {

						$nik = $_POST['nik'];
						$nama = $_POST['nama'];
						$jabatan = $_POST['jabatan'];
						$telepon = $_POST['telepon'];
						$username = $_POST['username'];
						$password = md5($_POST['password']);
						$posisi = $_POST['posisi'];
						//$level = $_POST['level'];

						$foto = $_FILES['foto']['name'];
						$lokasi = $_FILES['foto']['tmp_name'];

						if (!empty($lokasi)) {
							$upload = move_uploaded_file($lokasi, "img/" . $foto);


							if ($jabatan == "Pimpinan") {
								$sql = $koneksi->query("update users set nik='$nik', nama='$nama', jabatan='$jabatan', telepon='$telepon', username='$username',password='$password', level='pimpinan', foto='$foto', posisi='$posisi' where id='$id'");
							} elseif ($jabatan == "Staff Pabrik") {
								$sql = $koneksi->query("update users set nik='$nik', nama='$nama', jabatan='$jabatan', telepon='$telepon', username='$username',password='$password', level='admin', foto='$foto', posisi='$posisi' where id='$id'");
							} elseif ($jabatan == "Koordinator Timbang") {
								$sql = $koneksi->query("update users set nik='$nik', nama='$nama', jabatan='$jabatan', telepon='$telepon', username='$username',password='$password', level='penimbang', foto='$foto', posisi='$posisi' where id='$id'");
							} elseif ($jabatan == "Asisten Afdeling") {
								$sql = $koneksi->query("update users set nik='$nik', nama='$nama', jabatan='$jabatan', telepon='$telepon', username='$username',password='$password', level='afdeling', foto='$foto', posisi='$posisi' where id='$id'");
							} elseif ($jabatan == "Supir") {
								$sql = $koneksi->query("update users set nik='$nik', nama='$nama', jabatan='$jabatan', telepon='$telepon', username='$username',password='$password', level='supir', foto='$foto', posisi='$posisi' where id='$id'");
							}
							if ($sql) {
					?>

								<script type="text/javascript">
									alert("Data Berhasil Diubah");
									window.location.href = "?page=pengguna";
								</script>

							<?php
							}
						} else {
							if ($jabatan == "Pimpinan") {
								$sql = $koneksi->query("update users set nik='$nik', nama='$nama', jabatan='$jabatan', telepon='$telepon', username='$username',password='$password', level='pimpinan', posisi='$posisi' where id='$id'");
							} elseif ($jabatan == "Staff Pabrik") {
								$sql = $koneksi->query("update users set nik='$nik', nama='$nama', jabatan='$jabatan', telepon='$telepon', username='$username',password='$password', level='admin', posisi='$posisi' where id='$id'");
							} elseif ($jabatan == "Koordinator Timbang") {
								$sql = $koneksi->query("update users set nik='$nik', nama='$nama', jabatan='$jabatan', telepon='$telepon', username='$username',password='$password', level='penimbang', posisi='$posisi' where id='$id'");
							} elseif ($jabatan == "Asisten Afdeling") {
								$sql = $koneksi->query("update users set nik='$nik', nama='$nama', jabatan='$jabatan', telepon='$telepon', username='$username',password='$password', level='afdeling', posisi='$posisi' where id='$id'");
							} elseif ($jabatan == "Supir") {
								$sql = $koneksi->query("update users set nik='$nik', nama='$nama', jabatan='$jabatan', telepon='$telepon', username='$username',password='$password', level='supir', posisi='$posisi' where id='$id'");
							}
							if ($sql) {
							?>

								<script type="text/javascript">
									alert("Data Berhasil Diubah");
									window.location.href = "?page=pengguna";
								</script>

					<?php
							}
						}
					}
					?>