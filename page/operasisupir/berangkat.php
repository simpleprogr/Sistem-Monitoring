 <?php
	$masuk = date("H:i:s");
	$tanggal_masuk = date('Y-m-d');
	$id = $_GET['id_ops'];
	$sql3 = $koneksi->query("SELECT * from operasi inner join wilayah on operasi.id_afd=wilayah.id_wilayah where id_ops='$id'");
  	$data3 = $sql3->fetch_array();
	$kdops=$data3['kd_ops'];
	$nama=$data3['nama_w'];
	$tglops=$data3['tgl_ops'];

	$sql = $koneksi->query("update operasi set statusops='Sedang Berjalan' where id_ops='$id'");
	$sql12 = $koneksi->query("INSERT into proses (tgl_pros,waktu,id_opsp,aksi) values(CURDATE(),'$masuk','$kdops','Sedang dalam perjalan menuju $nama')");
	
	if ($sql) {

	?>


 	<script type="text/javascript">
 		alert("Armada Telah Berangkat Menuju Tujuan");
 		window.location.href = "?page=operasisupir";
 	</script>

 <?php

	}

	?>