 <?php
 include 'koneksi.php';
 $cc = new mysqli("localhost", "root", "", "banksampah");
 $no = mysqli_query($cc, "SELECT max(nik) as kodeTerbesar from users");
 $idtran = mysqli_fetch_array($no);
 $format = $idtran['kodeTerbesar'];
 $bulan = date("m");
 $tahun = date("Y");
 $urutan = (int) substr($format, 4, 4);
 $urutan++;
 
 $huruf = "DJR";
 $format = $huruf."-".sprintf("%04s", $urutan).$tahun ;
 
 ?>
 
 
 <div class="container-fluid">

  	<!-- DataTales Example -->
  	<div class="card shadow mb-4">
  		<div class="card-header py-3">
  			<h6 class="m-0 font-weight-bold text-primary">Tambah Data Dewan Juri</h6>
  		</div>
  		<div class="card-body">
  			<div class="table-responsive">


  				<div class="body">

  					<form method="POST" enctype="multipart/form-data">

  						<label for="">Kode Pengguna</label>
  						<div class="form-group">
  							<div class="form-line">
  								<input type="text" name="kode_juri" class="form-control" id="kode_juri" value="<?php echo $format; ?>" readonly />
  							</div>
  						</div>



  						<label for="">Nama/Asal</label>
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
							$level = $_POST['level'];

							
									$sql = $koneksi->query("insert into users (nik, nama, jabatan, telepon, username, password, level, foto) values('$format','$nama','Dewan Juri','$telepon','$username','$password','admin','teacher4.png')");
							


							if ($sql) {
						?>

  							<script type="text/javascript">
  								alert("Data Berhasil Disimpan");
  								window.location.href = "?page=penggunaj";
  							</script>

  					<?php
							}
						}

						?>