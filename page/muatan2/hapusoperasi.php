 <?php

	$id = $_GET['id_muatan'];
	$sql3 = $koneksi->query("SELECT * from muatan where id_muatan='$id'");
  	$data3 = $sql3->fetch_array();
	$kdops=$data3['id_opsm'];

	$sql = $koneksi->query("delete from muatan where id_muatan = '$id'");
	$sql1 = $koneksi->query("delete from proses where id_opsp = '$kdops' and aksi like '%Muatan Sudah di Gudang%'");
	$sql11 = $koneksi->query("update operasi set statusops='Sedang Berjalan' where kd_ops='$kdops'");

	if ($sql) {

	?>


 	<script type="text/javascript">
 		alert("Data Berhasil Dihapus");
 		window.location.href = "?page=muatan2";
 	</script>

 <?php

	}

	?>