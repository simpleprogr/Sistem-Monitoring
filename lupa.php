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
					<img src="img/ptpn.png" width="130" height="120"></img>
						<h4>Sistem Informasi Monitoring Hasil Panen Kelapa Sawit</h4>
						<p><b>PTPN IV Unit Beragir</b></p>

						<br>
						<p>Masukkan Nomor Telepon Terdaftar</p>
						
						<div class="form-group">


							<input type="text" name="telepon" id="telepon" class="form-control" placeholder="Nomor Telepon Terdaftar" autocomplate="off" required  />
						</div>
						<!--
						<div class="form-group">
							<button type ="button" class="btn btn-primary btn-block">Refresh <a href="login.php"></a></button>
							<input type="submit" name="login" class="btn btn-primary btn-block" value="Cek Data Pengguna" />

						</div>-->

						<div id="hasil"></div>

						<script src=" https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
						<script src="js/bootstrap.min.js"></script>
						<script type="text/javascript">

							//function cekdata(){
    						jQuery(document).ready(function($) {

     						 $('#telepon').keyup(function(data) {
								var input = $(this).val();
								//alert(input);

								if(input !=""){

									$.ajax({
									url: 'konfirmasi.php',
									method: 'POST',
          							data: {input:input},

									success: function(data) { 
           							 $('#hasil').html(data); 
									}
								});
						
							}else{
								$('#hasil').css("display","block")
							}

						});
								});
							//}
  </script>
						<p class="login-register-text">Sudah Punya Akun? <a href="login.php">Silahkan Login</a>.</p>
						<!--<a href="register.php">Daftar Akun Sebagai Peserta?</a>-->
						
						
					</form>

				</div>

			</div>
		</div>

		
</body>

</html>


  
  <!-- Bootstrap core JavaScript-->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="js/sb-admin-2.min.js"></script>

  <!-- Page level plugins -->
  <script src="vendor/datatables/jquery.dataTables.min.js"></script>
  <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

  <!-- Page level custom scripts -->
  <script src="js/demo/datatables-demo.js"></script>

  <!--script for this page-->
  



<?php
	if (isset($_POST['login'])) {
		$id = $_POST['id'];
		$password = md5($_POST['password']);
	
	
		$sql = $koneksi->query("update users set password='$password' where id='$id'");
			


		if ($sql) {
	?>

		  <script type="text/javascript">
			  alert("Data Berhasil Disimpan! Silahkan Login!");
			  window.location.href = "login.php";
		  </script>

  <?php
		}
	}

?>