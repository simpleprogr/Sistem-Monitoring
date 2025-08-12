<?php
include 'koneksi.php';
$cc = new mysqli("localhost", "root", "", "apm");
$no = mysqli_query($cc, "SELECT max(nik) as kodeTerbesar from users");
$idtran = mysqli_fetch_array($no);
$format = $idtran['kodeTerbesar'];
$bulan = date("m");
$tahun = date("Y");
$urutan = (int) substr($format, 5, 4);
$urutan++;

$huruf = "PTPN";
$format = $huruf ."-".  sprintf("%04s", $urutan) ;

 
?>
  
  <div class="container-fluid">

  	<!-- DataTales Example -->
  	<div class="card shadow mb-4">
  		<div class="card-header py-3">
  			<h6 class="m-0 font-weight-bold text-primary">Tambah Data Staff</h6>
  		</div>
  		<div class="card-body">
  			<div class="table-responsive">


  				<div class="body">

  					<form method="POST" enctype="multipart/form-data">

  						<label for="">Kode Pengguna</label>
  						<div class="form-group">
  							<div class="form-line">
  								<input type="text" name="nik" class="form-control" value="<?php echo $format; ?>" readonly />
  							</div>
  						</div>



  						<label for="">Nama</label>
  						<div class="form-group">
  							<div class="form-line">
  								<input type="text" name="nama" class="form-control" required />
  							</div>
  						</div>

  						<label for="">Telepon</label>
  						<div class="form-group">
  							<div class="form-line">
  								<input type="text" name="telepon" class="form-control" required />
  							</div>
  						</div>

  						<label for="">Username</label>
  						<div class="form-group">
  							<div class="form-line">
  								<input type="text" name="username" class="form-control" required />
  							</div>
  						</div>

  						<label for="">Password</label>
  						<div class="form-group">
  							<div class="form-line">
  								<input type="password" name="password" class="form-control" required />
  							</div>
  						</div>

						<label for="">Jabatan</label>
  						<div class="form-group">
  							<div class="form-line">
  								<select name="jabatan" class="form-control show-tick" required>
  									<option value="" disabled selected>-- Pilih Jabatan --</option>
  									<option value="Pimpinan">Pimpinan</option>
  									<option value="Staff Pabrik">Staff Pabrik</option>
									<option value="Koordinator Timbang">Koordinator Timbang</option>
  									<option value="Asisten Afdeling">Asisten Afdeling</option>
									<option value="Supir">Supir</option>
  								</select>
  							</div>
  						</div>

						<label for="">Posisi</label>
  						<div class="form-group">
  							<div class="form-line">
  								<select name="posisi" class="form-control show-tick">
  									<option value="" disabled selected>-- Pilih Posisi --</option>
  									<option value="AFD-001">AFD-001</option>
  									<option value="AFD-002">AFD-002</option>
  									<option value="AFD-003">AFD-003</option>
									<option value="AFD-004">AFD-004</option>
									<option value="AFD-005">AFD-005</option>
									<option value="AFD-006">AFD-006</option>									
  								</select>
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

							if ($jabatan == "Pimpinan") {
								$sql = $koneksi->query("insert into users (nik, nama, jabatan, telepon, username, password, level, foto, posisi) values('$format','$nama','$jabatan','$telepon','$username','$password','superadmin','ptpn.png','$posisi')");
							} elseif ($jabatan == "Staff Pabrik") {
								$sql = $koneksi->query("insert into users (nik, nama, jabatan, telepon, username, password, level, foto, posisi) values('$format','$nama','$jabatan','$telepon','$username','$password','admin','teacher4.png','$posisi')");
							} elseif ($jabatan == "Koordinator Timbang") {
								$sql = $koneksi->query("insert into users (nik, nama, jabatan, telepon, username, password, level, foto, posisi) values('$format','$nama','$jabatan','$telepon','$username','$password','admin2','teacher4.png','$posisi')");
							} elseif ($jabatan == "Asisten Afdeling") {
								$sql = $koneksi->query("insert into users (nik, nama, jabatan, telepon, username, password, level, foto, posisi) values('$format','$nama','$jabatan','$telepon','$username','$password','admin1','teacher4.png','$posisi')");
							} elseif ($jabatan == "Supir") {
								$sql = $koneksi->query("insert into users (nik, nama, jabatan, telepon, username, password, level, foto, posisi) values('$format','$nama','$jabatan','$telepon','$username','$password','petugas','teacher4.png','$posisi')");
							}

							if ($sql) {
						?>

  							<script type="text/javascript">
  								alert("Data Berhasil Disimpan");
  								window.location.href = "?page=pengguna";
  							</script>

  					<?php
							}
						}

						?>