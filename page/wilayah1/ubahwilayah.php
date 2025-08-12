<?php
$kode_wilayah = $_GET['kode_wilayah'];
$sql2 = $koneksi->query("select * from wilayah where kode_wilayah = '$kode_wilayah'");
$tampil = $sql2->fetch_assoc();





?>

<div class="container-fluid">

	<!-- DataTales Example -->
	<div class="card shadow mb-4">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-primary">Ubah Data Lokasi</h6>
		</div>
		<div class="card-body">
			<div class="table-responsive">


				<div class="body">

					<form method="POST" enctype="multipart/form-data">

						<label for="">Kode Afdeling</label>
						<div class="form-group">
							<div class="form-line">
								<input type="text" name="kode_wilayah" value="<?php echo $tampil['kode_wilayah']; ?>" class="form-control" readonly/>

							</div>
						</div>

						<label for="">Nama Tempat</label>
						<div class="form-group">
							<div class="form-line">
								<input type="text" name="nama" value="<?php echo $tampil['nama_w']; ?>" class="form-control" />

							</div>
						</div>

						<label for="">Alamat</label>
						<div class="form-group">
							<div class="form-line">
								<input type="text" name="alamat" value="<?php echo $tampil['alamat']; ?>" class="form-control" />

							</div>
						</div>

						
						<input type="submit" name="simpan" value="Simpan" class="btn btn-primary">

					</form>



					<?php

					if (isset($_POST['simpan'])) {

						$kode_wilayah = $_POST['kode_wilayah'];
						$nama_wilayah = $_POST['nama'];
						$alamat = $_POST['alamat'];
						


						$sql = $koneksi->query("update wilayah set kode_wilayah='$kode_wilayah', nama_w='$nama_wilayah', alamat='$alamat' where kode_wilayah='$kode_wilayah'");

						if ($sql) {
					?>

							<script type="text/javascript">
								alert("Data Berhasil Diubah");
								window.location.href = "?page=wilayah";
							</script>

					<?php
						}
					}



					?>