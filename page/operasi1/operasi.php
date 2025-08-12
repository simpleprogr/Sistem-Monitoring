<!-- Begin Page Content -->
<?php
if ($_SESSION['afdeling']) {
  $user = $_SESSION['afdeling'];
}
$sql11 = $koneksi->query("select * from users where id='$user'");
$data11 = $sql11->fetch_assoc();

?>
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
             
              <!--<th>Pengaturan</th>-->


            </tr>
          </thead>


          <tbody>
            <?php

            $no = 1;
            $sql = $koneksi->query("select * from operasi inner join truck on operasi.id_trukp=truck.id_truck inner join users on operasi.id_supirp=users.id inner join wilayah on operasi.id_afd=wilayah.id_wilayah where kode_wilayah='$data11[posisi]' order by id_ops DESC LIMIT 500");
            while ($data = $sql->fetch_assoc()) {

            ?>

              <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $data['kd_ops'] ?></td>
                <td><?php echo $data['merk']."-".$data['nopol']."/".$data['nama'] ?></td>
              
                <td><?php echo $data['kode_wilayah']."-".$data['id_bloko']?></td>
                <td><?php echo $data['tgl_ops'];?></td>
                <td><?php echo $data['statusops']?></td>
                
                
              </tr>
            <?php } ?>

          </tbody>
        </table>
        <!--<a href="?page=operasi&aksi=tambahoperasi" class="btn btn-primary">Tambah Data Operasi</a>-->
        </tbody>
        </table>
      </div>
    </div>
  </div>

</div>