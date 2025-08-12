<?php $sql7 = $koneksi->query("SELECT * from users where id=46");
        $data7 = $sql7->fetch_array();
        $nama=$data7['nama'];
        $jabatan=$data7['jabatan'];?>
<style>
#myImg {
  border-radius: 5px;
  cursor: pointer;
  transition: 0.3s;
}

#myImg:hover {opacity: 0.7;}

/* The Modal (background) */
.modal {
  display: none; /* Hidden by default */
  position: fixed; /* Stay in place */
  z-index: 1; /* Sit on top */
  padding-top: 100px; /* Location of the box */
  left: 0;
  top: 0;
  width: 100%; /* Full width */
  height: 100%; /* Full height */
  overflow: auto; /* Enable scroll if needed */
  background-color: rgb(0,0,0); /* Fallback color */
  background-color: rgba(0,0,0,0.9); /* Black w/ opacity */
}

/* Modal Content (image) */
.modal-content {
  margin: auto;
  display: block;
  width: 80%;
  max-width: 700px;
}

/* Caption of Modal Image */
#caption {
  margin: auto;
  display: block;
  width: 80%;
  max-width: 700px;
  text-align: center;
  color: #ccc;
  padding: 10px 0;
  height: 150px;
}

/* Add Animation */
.modal-content, #caption {  
  -webkit-animation-name: zoom;
  -webkit-animation-duration: 0.6s;
  animation-name: zoom;
  animation-duration: 0.6s;
}

@-webkit-keyframes zoom {
  from {-webkit-transform:scale(0)} 
  to {-webkit-transform:scale(1)}
}

@keyframes zoom {
  from {transform:scale(0)} 
  to {transform:scale(1)}
}

/* The Close Button */
.close {
  position: absolute;
  top: 15px;
  right: 35px;
  color: #f1f1f1;
  font-size: 40px;
  font-weight: bold;
  transition: 0.3s;
}

.close:hover,
.close:focus {
  color: #bbb;
  text-decoration: none;
  cursor: pointer;
}

/* 100% Image Width on Smaller Screens */
@media only screen and (max-width: 700px){
  .modal-content {
    width: 100%;
  }
}
</style>
<!-- Begin Page Content -->
<div class="container-fluid">

  <!-- DataTales Example -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Laporan Muatan Afdeling</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">

      <table>
        <tr>
          <td>
            CETAK LAPORAN PERHARI, PERBULAN DAN PERTAHUN
          </td>
        </tr>
        <tr>
          <td width="50%">
            <form action="cetak_laporanafdeling.php" target="_Laporan Muatan Afdeling" method="post">
              <div class="row form-group">

                <div class="col-md-2">
                  <select class="form-control " name="tanggal">

                    <option value="all" selected="">Pilih Tanggal</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                    <option value="6">6</option>
                    <option value="7">7</option>
                    <option value="8">8</option>
                    <option value="9">9</option>
                    <option value="10">10</option>
                    <option value="11">11</option>
                    <option value="12">12</option>
                    <option value="13">13</option>
                    <option value="14">14</option>
                    <option value="15">15</option>
                    <option value="16">16</option>
                    <option value="17">17</option>
                    <option value="18">18</option>
                    <option value="19">19</option>
                    <option value="20">20</option>
                    <option value="21">21</option>
                    <option value="22">22</option>
                    <option value="23">23</option>
                    <option value="24">24</option>
                    <option value="25">25</option>
                    <option value="26">26</option>
                    <option value="27">27</option>
                    <option value="28">28</option>
                    <option value="29">29</option>
                    <option value="30">30</option>
                    <option value="31">31</option>
                  </select>
                </div>
                <div class="col-md-2">
                  <select class="form-control " name="bln">

                    <option value="all" selected="">Pilih Bulan</option>
                    <option value="1">January</option>
                    <option value="2">February</option>
                    <option value="3">March</option>
                    <option value="4">April</option>
                    <option value="5">May</option>
                    <option value="6">June</option>
                    <option value="7">July</option>
                    <option value="8">August</option>
                    <option value="9">September</option>
                    <option value="10">October</option>
                    <option value="11">November</option>
                    <option value="12">December</option>
                  </select>
                </div>
                <div class="col-md-2">
                  <?php
                  $now = date('Y');
                  ?>
                  <select name='thn' class='form-control'>
                  <option value="all" selected="">Pilih Tahun</option>
                    <option value="2021">2021</option>
                    <option value="2022">2022</option>
                    <option value="2023">2023</option>
                    <option value="2024">2024</option>
                    <option value="2025">2025</option>
                    <option value="2026">2026</option>                    
                  </select>
                </div>

                <div class="col-md-2">
                  <select name='afd' class='form-control'>
                  <option value="all" selected="">Pilih AFD</option>
                    <option value="AFD-001">AFD-001</option>
  									<option value="AFD-002">AFD-002</option>
  									<option value="AFD-003">AFD-003</option>
									  <option value="AFD-004">AFD-004</option>
									  <option value="AFD-005">AFD-005</option>
									  <option value="AFD-006">AFD-006</option>                 
                  </select>
                </div>

                <input type="submit" class="" name="submit" value="Cetak">
              </div>
            </form>
          </td>
      </table>

        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <thead class="text-center">
          <tr>
                <th>No.</th>
                <th>Tangggal</th>
                <th>Kode Operasi</th>
                <th>Truck/Supir</th>
                <th>Muatan (Kg)</th>
                <th>Tandan (Buah)</th>
                <th>AFD</th>
                <th>Foto</th>        
                </tr>
          </thead>


          <tbody>
            <?php
            
              if (!isset($_SESSION['admin1'])) {
                $user = $_SESSION['admin1'];
              }

              $sql3 = $koneksi->query("select * from users where id='$user'");
              $data3 = $sql3->fetch_assoc();
              $pos=$data3['posisi'];

            $no = 1;
            $sql = $koneksi->query("SELECT * from muatan inner join operasi on muatan.id_opsm=operasi.kd_ops inner join truck on operasi.id_trukp=truck.id_truck inner join users on operasi.id_supirp=users.id where id_userm not in (56) order by id_muatan DESC LIMIT 500");
            while ($data = $sql->fetch_assoc()) {
              $idopsm = $data['id_opsm'];

              $sql1 = $koneksi->query("SELECT foto from muatan where id_opsm='$idopsm' and id_userm not in (56)");
              $data1 = $sql1->fetch_array();
            ?>

              <tr>
                  <td><?php echo $no++; ?></td>
                  <td><?php echo $data['tgl_ops']?></td>
                  <td><?php echo $data['id_opsm']?></td>
                  <td><?php echo $data['merk']."-".$data['nopol']."/".$data['nama'] ?></td>
                  <td><?php echo $data['muatan']." ".Kg?></td>
                  <td><?php echo $data['tandan']." ".Buah?></td>
                  <td><?php echo $data['posisi']?></td>
                  <td><img src="img/<?php echo $data1['foto'] ?>" width="200" height="200" alt="" id="1myImg"> </td>
              </tr>
            <?php }?>

          </tbody>
        </table>
        </tbody>
        </table></br></br></br>

        
<!-- The Modal -->
<div id="myModal" class="modal">
  <span class="close">&times;</span>
  <img class="modal-content" id="img01">
  <div id="caption"></div>
</div>

<script>
// Get the modal
var modal = document.getElementById("myModal");

// Get the image and insert it inside the modal - use its "alt" text as a caption
var img = document.getElementById("myImg");
var modalImg = document.getElementById("img01");
var captionText = document.getElementById("caption");
img.onclick = function(){
  modal.style.display = "block";
  modalImg.src = this.src;
  captionText.innerHTML = this.alt;
}

// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];

// When the user clicks on <span> (x), close the modal
span.onclick = function() { 
  modal.style.display = "none";
}
</script>
</div>