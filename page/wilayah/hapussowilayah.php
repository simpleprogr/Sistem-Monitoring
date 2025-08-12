 <?php

	$posisi = $_GET['idposisi'];
	$sql2 = $koneksi->query("SELECT * from posisi where idposisi = '$posisi'");
	$data2=$sql2->fetch_assoc();

	$sql = $koneksi->query("update posisi set as_afd='', penimbang_afd='', seksi_panen='' where idposisi='$posisi'");

						
	if ($sql) {

	?>


 	<script type="text/javascript">
 		//alert("Data Berhasil Dihapus");
 		window.location.href = "?page=wilayah&aksi=ubahsowilayah&idposisi=<?php echo $posisi ?>";
 	</script>

 <?php

	}

	?>