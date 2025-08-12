<?php
include("koneksi.php");

if(isset($_POST['input'])){

	$input = $_POST['input'];
	$sql = "SELECT * from users where telepon='$input'";
	
$result = mysqli_query($koneksi, $sql);
if (mysqli_num_rows($result) > 0) {
  // output data of each row
  while ($row = mysqli_fetch_assoc($result)) {
	?>
	<label for="">Data Anda</label>
    <div class="form-group">
      <div class="form-line">
        <input type="text" name="nama" class="form-control" value="<?php echo $row["nama"] . " | " . $row["jabatan"]; ?>" readonly>
		
      </div>
    </div>
	<label for="">Username</label>
	<div class="form-group">
      <div class="form-line">
			<input type="text" name="nama" class="form-control" value="<?php echo $row["username"] ; ?>" readonly>
			<input type="text" name="id" class="form-control" value="<?php echo $row["id"]; ?>" hidden>
		</div>
    </div>

	<label for="">Masukkan Password Baru Anda</label>
    <div class="form-group">
      <div class="form-line">
        <input type="text" name="password" class="form-control" Placeholder="Masukkan Password Baru" >
      </div>
    </div>

	<div class="form-group">
							
		<input type="submit" name="login" class="btn btn-primary btn-block" value="Simpan" />

	</div>

	
	<?php
	if (isset($_POST['login'])) {
		$id = $_POST['id'];
		$password = md5($_POST['password']);
	
	
		$sql = $koneksi->query("update users set password='$password' where id='$id'");
			


		if ($sql) {
	?>

		  <script type="text/javascript">
			  alert("Data Berhasil Disimpan");
			  window.location.href = "login.php";
		  </script>

  <?php
		}
	}


  }
} else {
  echo "<h6 class='text-danger'> Nomor Telepon Anda Tidak Terdaftar</h6>";
}

mysqli_close($koneksi);
}
?>