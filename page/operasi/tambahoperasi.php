<?php
	$masuk = date("H:i:s");
	$koneksi = new mysqli("localhost", "root", "", "apm");
	$no = mysqli_query($koneksi, "SELECT kd_ops as kodeTerbesar from operasi ORDER BY id_ops DESC LIMIT 1");
	$idtran = mysqli_fetch_array($no);
	$format = $idtran['kodeTerbesar'];


	//$urut = substr($kode, 8, 3);
	$tambah = (int) $urut + 1;
	$bulan = date("m");
	$tahun = date("Y");
	$urutan = (int) substr($format, 10, 4);
	$urutan++;
	$huruf = "OPS";
	$format = $huruf . $bulan . $tahun . "-" . sprintf("%04s", $urutan);

$tanggal_masuk = date("Y-m-d");


?>
 <div class="container-fluid">

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Tambah Data Operasional</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
							
							
							<div class="body">
							
							<form method="POST" enctype="multipart/form-data">

							<label for="">ID Operasi</label>
							<div class="form-group">
								<div class="form-line">
									<input type="text" name="id_ops" class="form-control" id="id_ops" value="<?php echo $format; ?>" readonly />
								</div>
							</div>							

							<label for="">Tujuan</label>
							<div class="form-group">
								<div class="form-line">
									<select name="afd" id="cmb_afd" class="form-control" onchange="myFunction(event)" required>
										<option value="" disabled selected>-- Pilih Tujuan --</option>
										<?php		
											$idw ='';
											$sql = $koneksi->query("SELECT * from wilayah order by nama_w");
											while ($x = mysqli_fetch_array($sql)) {
												$wilid = $x['id_wilayah'];
											?>
												<option value="<?php echo $x['id_wilayah']; ?>"><?php echo $x['kode_wilayah'] . ' | ' . $x['nama_w']; ?></option>
										<?php } $idw = $wilid;
											 ?>
									</select>
								</div>
							</div>								

							<label for="">Blok</label>
							<div class="form-group">
								<div class="form-line">
									<select name="blok" id="cmb_blok" class="form-control" required>
										<option value="" disabled selected>-- Pilih Tujuan --</option>
										<?php

											$sql = $koneksi->query("SELECT * from blok group by nm_b");
											while ($x = mysqli_fetch_array($sql)) {
												$wilid = $x['id_blok'];
											?>
												<option value="<?php echo $x['nm_b']; ?>"><?php echo $x['nm_b'] ; ?></option>
										<?php }
											 ?>
									</select>
								</div>
							</div>

							<label for="">Supir</label>
							<div class="form-group">
								<div class="form-line">
									<select name="supir" id="cmb_staff" class="form-control" required>
										<option value="" disabled selected>-- Pilih Staff --</option>
									</select>
								</div>
							</div>

							<div class="countries_container"></div>

							<label for="">Tanggal</label>
							<div class="form-group">
								<div class="form-line">
									<input type="date" name="tanggal" class="form-control" id="tanggal" value="<?php echo $tanggal_masuk; ?>" />
								</div>
							</div>

							
								<input type="submit" name="simpan" value="Simpan" class="btn btn-primary">
							
							</form>
						
							<?php
							
							if (isset($_POST['simpan'])) {
								$id= $_POST['id_ops'];
								//$truk= $_POST['truk'];
								$supir= $_POST['supir'];
								if($supir==48){
									$truk=1;
								} elseif ($supir==53){
									$truk=2;
								} elseif ($supir==54){
									$truk=3;
								} elseif ($supir==55){
									$truk=4;
								} elseif ($supir==62){
									$truk=5;
								} elseif ($supir==63){
									$truk=6;
								} elseif ($supir==64){
									$truk=7;
								} elseif ($supir==65){
									$truk=8;
								} elseif ($supir==66){
									$truk=9;
								} elseif ($supir==67){
									$truk=10;
								} elseif ($supir==68){
									$truk=11;
								} elseif ($supir==69){
									$truk=12;
								} elseif ($supir==70){
									$truk=13;
								} elseif ($supir==71){
									$truk=14;
								} elseif ($supir==72){
									$truk=15;
								} elseif ($supir==73){
									$truk=16;
								} elseif ($supir==74){
									$truk=17;
								} elseif ($supir==75){
									$truk=18;
								} elseif ($supir==76){
									$truk=19;
								} elseif ($supir==77){
									$truk=20;
								} elseif ($supir==78){
									$truk=21;
								} elseif ($supir==79){
									$truk=22;
								} elseif ($supir==80){
									$truk=23;
								} else {
									$truk=24;
								}
								$afd= $_POST['afd'];
								$blok= $_POST['blok'];
								$tglops= $_POST['tanggal'];

								$pecah_wilayah = explode(".", $wilayah);
								$kode_wilayah = $pecah_wilayah[0];
								$nama_wilayah = $pecah_wilayah[1];

								$pecah_truk = explode(".", $truk);
								$kode_truk = $pecah_truk[0];
								$nama_truk = $pecah_truk[1];

								$pecah_supir = explode(".", $supir);
								$kode_supir = $pecah_supir[0];
								$nama_supir = $pecah_supir[1];

								$pecah_afd = explode(".", $afd);
								$kode_afd = $pecah_afd[0];
								$nama_afd = $pecah_afd[1];

								$pecah_blok = explode(".", $blok);
								$kode_blok = $pecah_blok[0];
								$nama_blok = $pecah_blok[1];
								
								$sql = $koneksi->query("INSERT into operasi (kd_ops,id_trukp,id_supirp,id_afd,id_bloko,tgl_ops,statusops) values('$id','$truk','$supir','$afd','$blok','$tglops','Persiapan')");

								$sql12 = $koneksi->query("INSERT into proses (tgl_pros,waktu,id_opsp,aksi) values('$tglops','$masuk','$id','Persiapan petugas')");
								
								if ($sql) {
									?>
									
										<script type="text/javascript">
										alert("Data Berhasil Disimpan");
										window.location.href="?page=operasi";
										</script>
										
										<?php
								}
								}
							
							
							?>

	<script type="text/javascript">
	document.getElementById('cmb_afd').addEventListener('change', function() {
    var firstSelectValue = this.value;
    var secondSelect = document.getElementById('cmb_staff');

    // Clear current options
    secondSelect.innerHTML = '';

    if (firstSelectValue === '17') {
        secondSelect.innerHTML = '<option value="48">PTPN-0007 | Sisu | Supir</option><option value="53">PTPN-0012 | Udin | Supir</option><option value="54">PTPN-0013 | Dolok | Supir</option><option value="55">PTPN-0014 | Ompong | Supir</option>';
    } else if (firstSelectValue === '33') {
        secondSelect.innerHTML = '<option value="62">PTPN-0021 | Gugun | Supir</option><option value="63">PTPN-0022 | Padil | Supir</option><option value="64">PTPN-0023 | Chandra | Supir</option><option value="65">PTPN-0024 | Demun | Supir</option>';
    } else if (firstSelectValue === '19') {
        secondSelect.innerHTML = '<option value="66">PTPN-0025 | Iyan | Supir</option><option value="67">PTPN-0026 | Anwar | Supir</option><option value="68">PTPN-0027 | Ondik | Supir</option><option value="69">PTPN-0028 | Ewin | Supir</option>';
    } else if (firstSelectValue === '20') {
        secondSelect.innerHTML = '<option value="70">PTPN-0029 | Bari | Supir</option><option value="71">PTPN-0030 | Juan | Supir</option><option value="72">PTPN-0031 | Dedy | Supir</option><option value="73">PTPN-0032 | Budi | Supir</option>';
    } else if (firstSelectValue === '21') {
        secondSelect.innerHTML = '<option value="74">PTPN-0033 | Yusuf | Supir</option><option value="75">PTPN-0034 | Sapri | Supir</option><option value="76">PTPN-0035 | Yono | Supir</option><option value="77">PTPN-0036 | Jali | Supir</option>';
    } else if (firstSelectValue === '22') {
        secondSelect.innerHTML = '<option value="78">PTPN-0037 | Galang | Supir</option><option value="79">PTPN-0038 | Wahyu | Supir</option><option value="80">PTPN-0039 | Jaiman | Supir</option><option value="81">PTPN-0040 | Pairin | Supir</option>';
    } else {
        secondSelect.innerHTML = '<option value="">Pilih lokasi Afdeling</option>';
    }
	});
	</script>