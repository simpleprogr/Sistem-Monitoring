<?php
setlocale (LC_TIME, 'IND');
?>

<?php
      if ($_SESSION['supir']) {
        $user = $_SESSION['supir'];
      }
      $sql = $koneksi->query("select * from users where id='$user'");
      $data = $sql->fetch_assoc();
      $idsp = $data['id'];
      ?>
<!-- Begin Page Content -->
<div class="container-fluid">

  <!-- DataTales Example -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Data Operasional</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th>No</th>
              <th>Kode Operasi</th>
            
              <th>Truk/Supir</th>
              
              <th>Lokasi</th>
              <th>Tanggal</th>
              <th>Status</th>
             
              <th>Pengaturan</th>


            </tr>
          </thead>


          <tbody>
            <?php

            $no = 1;
            $sql = $koneksi->query("SELECT * from operasi inner join truck on operasi.id_trukp=truck.id_truck inner join users on operasi.id_supirp=users.id inner join wilayah on operasi.id_afd=wilayah.id_wilayah where id_supirp = '$idsp' order by id_ops DESC LIMIT 500");
            while ($data = $sql->fetch_assoc()) {

            ?>

              <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $data['kd_ops'] ?></td>
                <td><?php echo $data['merk']."-".$data['nopol']."/".$data['nama'] ?></td>
              
                <td><?php echo $data['kode_wilayah']."-".$data['id_bloko']?></td>
                <td><?php echo $data['tgl_ops'];?></td>
                <td><?php echo $data['statusops']?></td>
                
                <td>
                  <!--<a href="?page=operasi&aksi=ubahoperasi&id_ops=<?php echo $data['id_ops'] ?>" class="btn btn-success">Ubah</a>-->
                  <?php
                  if ($data['statusops'] == "Selesai" or $data['statusops'] == "Sedang Berjalan" ) {
                    ?>
                      <!--<a href="?page=home3">Detail</a>-->
                     <a href="?page=operasisupir&aksi=detailoperasi&id_ops=<?php echo $data['id_ops'] ?>&kd_ops=<?php echo $data['kd_ops'] ?>" class="btn btn-primary">Detail</a>
                    <?php
                     

                  }else{

                  
                  ?>
                  <a href="?page=operasisupir&aksi=berangkat&id_ops=<?php echo $data['id_ops'] ?>&kd_ops=<?php echo $data['kd_ops'] ?>" class="btn btn-success">Mulai Operasional</a>
                  <!--<a href="?page=operasi&aksi=detailoperasi&id_ops=<?php echo $data['id_ops'] ?>&kd_ops=<?php echo $data['kd_ops'] ?>" class="btn btn-primary">Detail</a>
                  <a href="?page=operasi&aksi=berangkat&id_ops=<?php echo $data['id_ops'] ?>&kd_ops=<?php echo $data['kd_ops'] ?>" class="btn btn-success">Mulai</a>
                  <a onclick="return confirm('Apakah anda yakin akan menghapus data ini?')" href="?page=operasi&aksi=hapusoperasi&id_ops=<?php echo $data['id_ops'] ?>" class="btn btn-danger">Hapus</a>-->
                  <?php } ?>
                </td>
              </tr>
            <?php } ?>

          </tbody>
        </table>
        </tbody>
        </table>
      </div>
    </div>
  </div>

</div>