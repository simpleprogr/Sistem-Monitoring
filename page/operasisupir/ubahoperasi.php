<?php
$idtruck = $_GET['kd_truck'];
$sql2 = $koneksi->query("SELECT * from truck where kd_truck ='$idtruck'");
$tampil = $sql2->fetch_assoc();
$id = $tampil['id_truck'];

?>

<div class="container-fluid">

	<!-- DataTales Example -->
	<div class="card shadow mb-4">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-primary">Ubah Data Truck</h6>
		</div>
		<div class="card-body">
			<div class="table-responsive">


				<div class="body">

					<form method="POST" enctype="multipart/form-data">

					<label for="">ID Truck</label>
							<div class="form-group">
								<div class="form-line">
									<input type="text" name="id_truck" class="form-control" id="id_truck" value="<?php echo $tampil['kd_truck']; ?>" readonly />
								</div>
							</div>
							

							<label for="">No. Polisi</label>
                            <div class="form-group">
                               <div class="form-line">
                                <input type="text" name="nopol" class="form-control" value="<?php echo $tampil['nopol']; ?>" />	 
							</div>
                            </div>

							<label for="">Merk</label>
                            <div class="form-group">
                               <div class="form-line">
                                <input type="text" name="merk" class="form-control" value="<?php echo $tampil['merk']; ?>" />	 
							</div>
                            </div>

							<label for="">Berat(Kg)</label>
                            <div class="form-group">
                               <div class="form-line">
                                <input type="number" name="berat" class="form-control" value="<?php echo $tampil['berat']; ?>" />	 
							</div>
                            </div>

							
						<input type="submit" name="simpan" value="Simpan" class="btn btn-primary">

					</form>



					<?php

					if (isset($_POST['simpan'])) {
						$idtruck1= $_POST['id_truck'];
								$kapasitas= $_POST['nopol'];
								$jr= $_POST['merk'];
								$r1= $_POST['berat'];

						

						$sql = $koneksi->query("update truck set nopol='$kapasitas',merk='$jr',berat='$r1' where id_truck='$id'");

						if ($sql) {
					?>

							<script type="text/javascript">
								alert("Data Berhasil Diubah");
								window.location.href = "?page=truck";
							</script>

					<?php
						}
					}


					?>