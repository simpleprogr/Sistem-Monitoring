<?php
	
	$koneksi = new mysqli("localhost", "root", "", "apm");
	$no = mysqli_query($koneksi, "SELECT max(kd_truck) as kodeTerbesar from truck");
	$idtran = mysqli_fetch_array($no);
	$format = $idtran['kodeTerbesar'];


	//$urut = substr($kode, 8, 3);
	$tambah = (int) $urut + 1;
	$bulan = date("m");
	$tahun = date("Y");
	$urutan = (int) substr($format, 10, 4);
	$urutan++;
	$huruf = "TCK";
	$format = $huruf . $bulan . $tahun . "-" . sprintf("%04s", $urutan);

$tanggal_masuk = date("Y-m-d");


?>
 <div class="container-fluid">

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Tambah Data Truck</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
							
							
							<div class="body">
							
							<form method="POST" enctype="multipart/form-data">

							<label for="">ID Truck</label>
							<div class="form-group">
								<div class="form-line">
									<input type="text" name="id_truck" class="form-control" id="id_truck" value="<?php echo $format; ?>" readonly />
								</div>
							</div>
							

							<label for="">No Polisi</label>
                            <div class="form-group">
                               <div class="form-line">
                                <input type="text" name="nopol" class="form-control" />	 
								</div>
                            </div>

							<label for="">Merk</label>
                            <div class="form-group">
                               <div class="form-line">
                                <input type="text" name="merk" class="form-control" />	 
								</div>
                            </div>

							<label for="">Berat(Kg)</label>
                            <div class="form-group">
                               <div class="form-line">
                                <input type="number" name="berat" class="form-control" />	 
								</div>
                            </div>

							

							
						
								<input type="submit" name="simpan" value="Simpan" class="btn btn-primary">
							
							</form>
						
							
							
							
							<?php
							
							if (isset($_POST['simpan'])) {
								$idtruck= $_POST['id_truck'];
								$kapasitas= $_POST['nopol'];
								$jr= $_POST['merk'];
								$r1= $_POST['berat'];
								
								$sql = $koneksi->query("insert into truck (kd_truck,nopol,merk,berat) values('$idtruck','$kapasitas','$jr','$r1')");
								
								if ($sql) {
									?>
									
										<script type="text/javascript">
										alert("Data Berhasil Disimpan");
										window.location.href="?page=truck";
										</script>
										
										<?php
								}
								}
							
							
							?>
										
										
										
								
								
								
								
								
