<?php

session_start();
error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
$koneksi = new mysqli("localhost", "root", "", "apm");


?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Login | PTPN IV Monitoring</title>
	<link href='img/ptpn.png' rel='shortcut icon'>



	<!-- Bootstrap -->

	<link href="css/bootstrap.min.css" rel="stylesheet">
	<style>
		body {
			background: url(img/sawit.jpg) no-repeat fixed;
			-webkit-background-size: 100% 100%;
			-moz-background-size: 100% 100%;
			-o-background-size: 100% 100%;
			background-size: 100% 100%;
		}

		.row {
			margin: 100px auto;
			width: 300px;
			text-align: center;
		}

		.login {
			background-color: #FFFFFF;
			padding: 20px;
			margin-top: 20px;
		}
	</style>
	<!--[if lt IE 9]>
	<script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
	<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
	<![endif]-->
</head>

<body>

	<div class="container">
		<div class="row">
			<div class="center">
				<div class="login">



					<form role="form" action="" method="post">
						<img src="img/ptpn.png" width="130" height="120"></img><br><br>
						<h4>SIMPERANS</h4>
						<b>PTPN IV Unit Berangir</b>
						<br><br>
						<div class="form-group">


							<input type="text" name="username" class="form-control" placeholder="Username/Nomor Urut" required autofocus />
						</div>
						<div class="form-group">
							<input type="password" name="password" class="form-control" placeholder="Password" required autofocus />
						</div>
						
						
						<div class="form-group">
							<input type="submit" name="login" class="btn btn-primary btn-block" value="Masuk" />

						</div>
						<!--<p class="login-register-text">Belum Punya Akun? <a href="register.php">Silahkan Daftar</a>.</p>
						<p class="login-register-text">Lupa Password? <a href="lupa.php">Perbaiki Disini</a>.</p>
						<a href="register.php">Daftar Akun Sebagai Peserta?</a>-->
						<br>

					</form>

				</div>

			</div>
		</div>

		<script src=" https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
		<script src="js/bootstrap.min.js"></script>
</body>

</html>

<?php

$username = $_POST['username'];
$password = md5($_POST['password']);
$login = $_POST['login'];
$level = $_POST['level'];

if ($login) {
	$sql = $koneksi->query("select * from users where username='$username' and password='$password'");
	$ketemu = $sql->num_rows;
	$data = $sql->fetch_assoc();

	if ($ketemu >= 1) {
		session_start();

		if ($data['level'] == "pimpinan") {
			$_SESSION['pimpinan'] = $data['id'];

			header("location:index3.php");
		
		} else if ($data['level'] == "admin") {
			$_SESSION['admin'] = $data['id'];

			header("location:index.php");
		} else if ($data['level'] == "afdeling") {
			$_SESSION['afdeling'] = $data['id'];

			header("location:index4.php");
		}else if ($data['level'] == "penimbang") {
			$_SESSION['penimbang'] = $data['id'];

			header("location:index5.php");
		} else if ($data['level'] == "supir") {
			$_SESSION['supir'] = $data['id'];

			header("location:index2.php");
		}
	} else { ?>
		<script type="text/javascript">
			alert("Username dan Password Anda Salah !");
			window.location.href = "login.php";
		</script>
<?php
		echo '<center><div class="alert alert-danger">Upss...!!! Login gagal. Silakan Coba Kembali</div></center>';
	}
}

?>