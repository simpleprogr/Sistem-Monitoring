<?php
$id = $_GET['id_muatan'];
$sql2 = $koneksi->query("SELECT * from muatan where id_muatan ='$id'");
$tampil = $sql2->fetch_assoc();
$id = $tampil['id_muatan'];

?>

<div class="container-fluid">

	<!-- DataTales Example -->
	<div class="card shadow mb-4">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-primary">Ubah Data muatan</h6>
		</div>
		<div class="card-body">
			<div class="table-responsive">


				<div class="body">

					<form method="POST" enctype="multipart/form-data">

					<label for="">ID Operasi</label>
							<div class="form-group">
								<div class="form-line">
									<input type="text" name="id_truck" class="form-control" id="id_truck" value="<?php echo $tampil['id_opsm']; ?>" readonly />
								</div>
							</div>
							

							<label for="">Muatan(Kg)</label>
                            <div class="form-group">
                               <div class="form-line">
                                <input type="number" name="muatan" class="form-control" value="<?php echo $tampil['muatan']; ?>" />	 
							</div>
                            </div>

							<label for="">Tandan(Buah)</label>
                            <div class="form-group">
                               <div class="form-line">
                                <input type="number" name="tandan" class="form-control" value="<?php echo $tampil['tandan']; ?>" />	 
							</div>
                            </div>

							<label for="">Foto Muatan Afdeling</label>
							<div class="form-group">
								<div class="form-line">
									<input type="file" name="foto" class="form-control" />
								</div>
							</div>								

							
						<input type="submit" name="simpan" value="Simpan" class="btn btn-primary">

					</form>



					<?php

					if (isset($_POST['simpan'])) {
								$ops= $_POST['ops'];
								$md= $_POST['muatan'];
								$mt= $_POST['mt'];
								$td= $_POST['tandan'];
								$tt= $_POST['tt'];

								$foto = $_FILES['foto']['name'];
								$lokasi = $_FILES['foto']['tmp_name'];

								$upload = move_uploaded_file($lokasi, "img/" . $foto);						

						$sql = $koneksi->query("update muatan set muatan='$md',tandan='$td', foto='$foto' where id_muatan='$id'");

						if ($sql) {
					?>

							<script type="text/javascript">
								alert("Data Berhasil Diubah");
								window.location.href = "?page=muatan1";
							</script>

					<?php
						}
					}


					?>