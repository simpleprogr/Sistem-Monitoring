 <?php

	$id = $_GET['id_ops'];
	$sql3 = $koneksi->query("SELECT * from operasi where id_ops='$id'");
  	$data3 = $sql3->fetch_array();
	$kdops=$data3['kd_ops'];

	$sql = $koneksi->query("delete from operasi where id_ops = '$id'");
	$sql1 = $koneksi->query("delete from proses where id_opsp = '$kdops'");

	if ($sql) {

	?>


 	<script type="text/javascript">
 		alert("Data Berhasil Dihapus");
 		window.location.href = "?page=operasi";
 	</script>

 <?php

	}

	?>