<?php
$id = $_GET['id'];
$sql2 = $koneksi->query("SELECT * from users where id ='$id'");
$tampil = $sql2->fetch_array();
$id_merk = $tampil['id_merk'];

?>
<!-- Begin Page Content -->
<div class="container-fluid">

  <!-- DataTales Example -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Data Kinerja Supir </h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th>No</th>
              <th>NIP</th>
              <th>Nama</th>
              <!--<th>Status</th>-->
              <th>Telepon</th>
              <th>Total Pengangkutan</th>
              <th>Total Kehilangan</th>
              
              <!--<th>Level</th>-->
              <th>Foto</th>
              <th>Aksi</th>

            </tr>
          </thead>


          <tbody>
            <?php

            $no = 1;
            $sql = $koneksi->query("SELECT * from users where jabatan='Supir' order by nik asc");
            while ($data = $sql->fetch_assoc()) {

              $sql7 = $koneksi->query("SELECT id_muatan, id_opsm, SUM(muatan) AS totalm, tandan, id_userm from muatan inner join users on muatan.id_userm=users.id inner join operasi on muatan.id_opsm=operasi.kd_ops where id_supirp='$data[id]' and jabatan like '%Koordinator Timbang%' order by id_muatan ASC");
              $data7 = $sql7->fetch_array();
              $a1=$data7['totalm'];
              $b1=$data7['tandan'];
  
              $sql8 = $koneksi->query("SELECT id_muatan, id_opsm, SUM(muatan) AS totalm, tandan, id_userm from muatan inner join users on muatan.id_userm=users.id inner join operasi on muatan.id_opsm=operasi.kd_ops where id_supirp='$data[id]' and jabatan like '%Asisten Afdeling%' order by id_muatan ASC");
              $data8 = $sql8->fetch_array();
              $a2=$data8['totalm'];
              $b2=$data8['tandan'];
              
              $dm=$a2-$a1;
              $dt=$b2-$b1;

              $result = mysqli_query($koneksi, "SELECT * FROM operasi where id_supirp='$data[id]'");
              $num_rows = mysqli_num_rows($result);


            ?>

              <tr>
                
                <?php
if($dm==0){

                ?>
                <td><?php echo $no++; ?></td>
                <td><?php echo $data['nik'] ?></td>
                <td><?php echo $data['nama'] ?></td>
                <td><?php echo $data['telepon'] ?></td>
                <td><?php echo $num_rows ?></td>
                <td><?php echo $dm ?></td>
                <?php
}else{
                ?>
                <td style="color:red"><?php echo $no++; ?></td>
                <td style="color:red"><?php echo $data['nik'] ?></td>
                <td style="color:red"><?php echo $data['nama'] ?></td>
                <td style="color:red"><?php echo $data['telepon'] ?></td>
                <td style="color:red"><?php echo $num_rows ?></td>
                <td style="color:red"><?php echo $dm ?></td>
                <?php
}?>
                 <!--<td><?php echo $data['jabatan'] ?></td>-->

                

              
                <!--<td><?php echo $data['level'] ?></td>-->
                <td><img src="img/<?php echo $data['foto'] ?>" width="50" height="50" alt=""> </td>

                <td>
                  <a href="?page=pengguna&aksi=detail3&id=<?php echo $data['id'] ?>" class="btn btn-primary">Detail Kinerja</a>
                  <!--<a href="?page=pengguna&aksi=ubahpenggunas&id=<?php echo $data['id'] ?>" class="btn btn-warning">Edit</a>
                  <a onclick="return confirm('Apakah anda yakin akan menghapus data ini?')" href="?page=pengguna&aksi=hapuspengguna&id=<?php echo $data['id'] ?>" class="btn btn-danger">Hapus</a>-->
                </td>
              </tr>
            <?php } ?>

          </tbody>
        </table>
        <!--<a href="?page=pengguna&aksi=tambahpengguna" class="btn btn-primary">Tambah</a>-->
        </tbody>
        </table>
      </div>
    </div>
  </div>

</div>