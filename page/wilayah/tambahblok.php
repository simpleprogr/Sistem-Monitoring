<?php



$koneksi = new mysqli("localhost", "root", "", "apm");
$no = mysqli_query($koneksi, "select kode_wilayah from wilayah order by kode_wilayah desc");
$kdsupplier = mysqli_fetch_array($no);
$format = $kdsupplier['kode_wilayah'];


$kodewilayah = $_GET['kode_wilayah'];
  $id_wilayah = $_GET['id_wilayah'];
  $sql1 = $koneksi->query("select * from wilayah where kode_wilayah='$kodewilayah'");
  $data1 = $sql1->fetch_array();
  $nama = $data1['nama_w'];
  $idwilayah = $data1['id_wilayah'];


?>




<div class="container-fluid">

	<!-- DataTales Example -->
	<div class="card shadow mb-4">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-primary">Tambah Data Blok Adeling <?php echo $nama; ?> </h6>
		</div>
		<div class="card-body">
			<div class="table-responsive">


				<div class="body">

					<form method="POST" enctype="multipart/form-data">

						<label for="">Kode Afdeling</label>
						<div class="form-group">
							<div class="form-line">
								<input type="text" name="kode_wilayah" class="form-control" id="kode_wilayah" value="<?php echo $kodewilayah; ?>" readonly />
							</div>
						</div>

						<div class="form-group">
							<div class="form-line">
								<input type="text" name="id_wilayah" class="form-control" id="kode_wilayah" value="<?php echo $idwilayah; ?>" hidden />
							</div>
						</div>

						<label for="">Nama Blok</label>
						<div class="form-group">
							<div class="form-line">
								<input type="text" name="nama" maxlength="2" class="form-control" />
							</div>
						</div>

						<input type="submit" name="simpan" value="Simpan" class="btn btn-primary">

					</form>




					<?php

					if (isset($_POST['simpan'])) {
						$kode_wilayah = $_POST['id_wilayah'];
						$nama_blok = $_POST['nama'];

						$sql = $koneksi->query("insert into blok (nm_b, id_afdb) values('$nama_blok','$kode_wilayah')");

						

						if ($sql) {
					?>

							<script type="text/javascript">
								alert("Data Berhasil Disimpan");
								window.location.href = "?page=wilayah&aksi=blok&kode_wilayah=<?php echo $data1['kode_wilayah'] ?>&id_wilayah=<?php echo $data1['id_wilayah'] ?>";
							</script>

					<?php
						}
					}


					?>