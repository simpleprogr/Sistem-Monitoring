<?php
//include("../../koneksibarang.php");

$tamp = $_POST['tamp'];


//$id_transaksi = $_POST['id_transaksi'];

$pecah_bar = explode(".", $tamp);
$kode_bar = $pecah_bar[0];


//$result = mysqli_query($koneksi, $sql);
//if (mysqli_num_rows($result) > 0) {
// output data of each row
//while ($row = mysqli_fetch_assoc($result)) {

//$residu = $_POST["residu"];
//$umur = $row["umur"];
//$id = $row["id_m"];
//$harga = $row["harga"];
//$total = $row["total"];
//$tanggal = $row["tanggal"];
//$tahun = "select year(tanggal) from barang_masuk where id_transaksi='$id_transaksi'";
//}
//}


if ($tamp == "admin") {



?>

<div class="form-group">


  <input type="text" name="username" class="form-control" placeholder="Masukan Username" required autofocus />
</div>
<div class="form-group">
  <input type="password" name="password" class="form-control" placeholder="Masukan Password" required autofocus />
</div>
<?php

} elseif ($tamp == "pimpinan") {
?>

<div class="form-group">


<input type="text" name="username" class="form-control" placeholder="Masukan Nomor Urut" required autofocus />
</div>
<div class="form-group">
<input type="password" name="password" class="form-control" placeholder="Masukan Password" required autofocus />
</div>
<?php
}elseif ($tamp == "supir") {
  ?>
  
  <div class="form-group">
  
  
  <input type="text" name="username" class="form-control" placeholder="Masukan Username" required autofocus />
  </div>
  <div class="form-group">
  <input type="password" name="password" class="form-control" placeholder="Masukan Password" required autofocus />
  </div>
  <?php
  }else {


  echo "<font color='#ff0000'> *Pilih Jenis Perhitungan Untuk Melihat Hasil";
}


?>
