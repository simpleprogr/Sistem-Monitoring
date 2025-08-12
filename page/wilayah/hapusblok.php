 <?php

$kode_wilayah = $_GET['id_blok'];
$kodewilayah = $_GET['kode_wilayah'];
  $id_wilayah = $_GET['id_wilayah'];
  $sql1 = $koneksi->query("select * from wilayah where kode_wilayah='$kodewilayah'");
  $data1 = $sql1->fetch_array();
  $nama = $data1['nama_w'];
  $idwilayah = $data1['id_wilayah'];


  $nama = $data1['nama_w'];
  $idwilayah = $data1['id_wilayah'];

	
	$sql = $koneksi->query("delete from blok where id_blok = '$kode_wilayah'");

	if ($sql) {

	?>


 	<script type="text/javascript">
 		alert("Data Berhasil Dihapus");
 		window.location.href = "?page=wilayah&aksi=blok&kode_wilayah=<?php echo $data1['kode_wilayah'] ?>&id_wilayah=<?php echo $data1['id_wilayah'] ?>"
 	</script>

 <?php

	}

	?>