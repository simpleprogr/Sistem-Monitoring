 <?php

	$kode_wilayah = $_GET['id'];
	$sql = $koneksi->query("delete from wilayah where kode_wilayah = '$kode_wilayah'");

	if ($sql) {

	?>


 	<script type="text/javascript">
 		alert("Data Berhasil Dihapus");
 		window.location.href = "?page=wilayah";
 	</script>

 <?php

	}

	?>