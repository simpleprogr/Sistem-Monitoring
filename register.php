<?php
include 'koneksi.php';
$cc = new mysqli("localhost", "root", "", "banksampah");
$no = mysqli_query($cc, "SELECT max(nik) as kodeTerbesar from users");
$idtran = mysqli_fetch_array($no);
$format = $idtran['kodeTerbesar'];


//$urut = substr($kode, 8, 3);

$bulan = date("m");
$tahun = date("Y");
$urutan = (int) substr($format, 4, 2);
$urutan++;

$huruf = "PST";
$format = $huruf ."-".  sprintf("%02s", $urutan). $tahun ;

session_start();

if (isset($_SESSION['islogin'])) {
	header("Location: login.php");
}

if (isset($_POST['submit'])) {

	$nik=$_POST['kode_peserta'];
	$nama = $_POST['nama'];
	$username = $_POST['username'];
	$telepon = $_POST['telepon'];
	//$email = $_POST['email'];
	$password = md5($_POST['password']);
	$cpassword = md5($_POST['cpassword']);

	if ($password == $cpassword) {
		$sql = "SELECT * FROM users WHERE nama='$nama'";
		$result = mysqli_query($koneksi, $sql);

		if (!$result->num_rows > 0) {
			$sql = "INSERT INTO `users` (nik ,nama, jabatan, telepon, username, password, level, foto) VALUES ('$nik','$nama','Peserta','$telepon','$username','$password','petugas','teacher4.png') ";
			$result = mysqli_query($koneksi, $sql);
			
				echo "<script>alert('Wow! User Registration Completed.')</script>";
			} else {
				echo "<script>alert('Woops! Something Wrong Went.')</script>";
			}
		} else {
			echo "<script>alert('Woops! Email Already Exists.')</script>";
		}
	} 


?>

<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<link rel="stylesheet" type="text/css" href="assets1/css/style.css">
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link href='assets1/image/banksampah.png' rel='shortcut icon'>

	<title>Register Form </title>
</head>

<body>
	<div class="container">
		<form action="" method="POST" class="login-email">
		
		<input type="hidden" name="kode_peserta" class="form-control" id="kode_peserta" value="<?php echo $format; ?>" readonly />
						
			<p class="login-text" style="font-size: 2rem; font-weight: 800;">Register</p>
			<div class="input-group">
				<input type="text" placeholder="Nama" name="nama"  required>
			</div>
			<div class="input-group">
				<input type="text" placeholder="No. Telepon" name="telepon"  required>
			</div>
			<div class="input-group">
				<input type="text" placeholder="Username" name="username"  required>
			</div>
			<!--<div class="input-group">
				<input type="email" placeholder="Email" name="email"  required>
			</div>-->
			<div class="input-group">
				<input type="password" placeholder="Password" name="password"  required>
			</div>
			<div class="input-group">
				<input type="password" placeholder="Confirm Password" name="cpassword"  required>
			</div>

			<div class="input-group">
				<button name="submit" class="btn">Daftar</button>
			</div>
			<p class="login-register-text">Sudah Punya Akun? <a href="login.php">Silahkan Login</a>.</p>
			<!--<p class="login-register-text">Back To <a href="index.php">Home</a>.</p>-->
			
		
		
		</form>
	</div>
</body>

</html>