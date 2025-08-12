<?php



$koneksi = new mysqli("localhost", "root", "", "apm");
$no = mysqli_query($koneksi, "select kode_wilayah from wilayah order by kode_wilayah desc");
$kdsupplier = mysqli_fetch_array($no);
$format = $kdsupplier['kode_wilayah'];

/*
$urut = substr($kode, 8, 3);
$tambah = (int) $urut + 1;
$bulan = date("m");
$tahun = date("y");

if (strlen($tambah) == 1) {
	$format = "TKP-" . $bulan . $tahun . "00" . $tambah;
} else if (strlen($tambah) == 2) {
	$format = "TKP-" . $bulan . $tahun . "0" . $tambah;
} else {
	$format = "TKP-" . $bulan . $tahun . $tambah;
}
*/
$tambah = (int) $urut + 1;
$bulan = date("m");
$tahun = date("Y");
$urutan = (int) substr($format, 4, 3);
$urutan++;

$huruf = "AFD";
$format = $huruf . "-" . sprintf("%03s", $urutan);



$jumlah = 0;



?>




<div class="container-fluid">

	<!-- DataTales Example -->
	<div class="card shadow mb-4">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-primary">Tambah Data Posko</h6>
		</div>
		<div class="card-body">
			<div class="table-responsive">


				<div class="body">

					<form method="POST" enctype="multipart/form-data">

						<label for="">Kode Posko</label>
						<div class="form-group">
							<div class="form-line">
								<input type="text" name="kode_wilayah" class="form-control" id="kode_wilayah" value="<?php echo $format; ?>" readonly />
							</div>
						</div>



						<label for="">Lokasi</label>
						<div class="form-group">
							<div class="form-line">
								<input type="text" name="nama" class="form-control" />
							</div>
						</div>


						<label for="">Alamat</label>
						<div class="form-group">
							<div class="form-line">
								<input type="text" name="alamat" class="form-control" />

							</div>
						</div>


						



						<input type="submit" name="simpan" value="Simpan" class="btn btn-primary">

					</form>




					<?php

					if (isset($_POST['simpan'])) {
						$kode_wilayah = $_POST['kode_wilayah'];
						$nama_wilayah = $_POST['nama'];
						$alamat = $_POST['alamat'];

						$telepon = $_POST['telepon'];


						$sql = $koneksi->query("insert into wilayah (kode_wilayah, nama_w, alamat) values('$kode_wilayah','$nama_wilayah','$alamat')");

						

						if ($sql) {
					?>

							<script type="text/javascript">
								alert("Data Berhasil Disimpan");
								window.location.href = "?page=wilayah";
							</script>

					<?php
						}
					}


					?>