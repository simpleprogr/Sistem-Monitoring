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
      <h6 class="m-0 font-weight-bold text-primary">Data Muatan Afdeling</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <thead class="text-center">
          <tr>
                <th>No.</th>
                <th>Tangggal</th>
                <th>Kode Operasional</th>
                <th>Truck/Supir</th>
                <th>Muatan (Kg)</th>
                <th>Tandan (Buah)</th>
                <!--<th>Foto</th>-->
                <th>Aksi</th>              
                </tr>
          </thead>


          <tbody>
            <?php
            
              if (!isset($_SESSION['afdeling'])) {
                $user = $_SESSION['afdeling'];
              }

              $sql3 = $koneksi->query("select * from users where id='$user'");
              $data3 = $sql3->fetch_assoc();
              $idu=$data3['id'];

            $no = 1;
            $sql = $koneksi->query("SELECT * from muatan inner join operasi on muatan.id_opsm=operasi.kd_ops inner join truck on operasi.id_trukp=truck.id_truck inner join users on operasi.id_supirp=users.id where id_userm='$idu' order by id_muatan DESC LIMIT 500");
            while ($data = $sql->fetch_assoc()) {
              $idopsm = $data['id_opsm'];

              //$sql1 = $koneksi->query("SELECT foto from muatan where id_opsm='$idopsm' and id_userm=46");
              //$data1 = $sql1->fetch_array();
            ?>

              <tr>
                  <td><?php echo $no++; ?></td>
                  <td><?php echo $data['tgl_ops'];?></td>
                  <td><?php echo $data['id_opsm']?></td>
                  <td><?php echo $data['merk']."-".$data['nopol']."/".$data['nama'] ?></td>
                  <td><?php echo $data['muatan']." ".Kg?></td>
                  <td><?php echo $data['tandan']." ".Buah?></td>
                  <!--<td><img src="img/<?php echo $data1['foto'] ?>" width="100" height="100" alt="" id="1myImg"> </td>-->
                <td>
                  <!---->
                  <?php
                  $sql7 = $koneksi->query("SELECT * from muatan where id_opsm='$idopsm' and id_userm=56");
                  $data7 = $sql7->fetch_array();
                  $jum = mysqli_num_rows($sql7);
                  
                  if ($jum == 0 ) {
                    ?>                      

                  <!--<a href="?page=operasi&aksi=detailoperasi&id_ops=<?php echo $data['id_ops'] ?>&kd_ops=<?php echo $data['kd_ops'] ?>" class="btn btn-primary">Detail</a>
                  <a href="?page=operasi&aksi=berangkat&id_ops=<?php echo $data['id_ops'] ?>&kd_ops=<?php echo $data['kd_ops'] ?>" class="btn btn-success">Mulai</a>-->
                  <a href="?page=muatan1&aksi=ubahoperasi&id_muatan=<?php echo $data['id_muatan'] ?>" class="btn btn-warning">Edit</a>
                  <!--<a onclick="return confirm('Apakah anda yakin akan menghapus data ini?')" href="?page=muatan1&aksi=hapusoperasi&id_muatan=<?php echo $data['id_muatan'] ?>" class="btn btn-danger">Hapus</a>-->
                  <?php                    

                  }else{
                  
                  ?>
                  <a>Sudah Diterima Pihak Gudang</a>
                     <!--<a href="?page=operasi&aksi=detailoperasi&id_ops=<?php echo $data['id_ops'] ?>&kd_ops=<?php echo $data['kd_ops'] ?>" class="btn btn-primary">Detail</a>-->
                  <?php } ?>
                </td>
              </tr>
            <?php }?>

          </tbody>
        </table>
        <a href="?page=muatan1&aksi=tambahoperasi" class="btn btn-primary">Tambah Data</a>
        </tbody>
        </table>
      </div>
    </div>
  </div>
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