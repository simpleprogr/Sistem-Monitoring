<!-- Begin Page Content -->
<?php
$kodewilayah = $_GET['kode_wilayah'];
  $id_wilayah = $_GET['id_wilayah'];
  $sql1 = $koneksi->query("select * from wilayah where kode_wilayah='$kodewilayah'");
  $data1 = $sql1->fetch_array();
  $nama = $data1['nama_w'];
  $idwilayah = $data1['id_wilayah'];
  ?>
<div class="container-fluid">

  <!-- DataTales Example -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Data Lokasi Blok Perkebunan <?php echo $nama ;?> </h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th>No</th>
              <th>Blok</th>
       
              <th>Pengaturan</th>

            </tr>
          </thead>


          <tbody>
            <?php

            $no = 1;
            $sql = $koneksi->query("select * from blok inner join wilayah on blok.id_afdb=wilayah.id_wilayah where id_afdb='$idwilayah' order by nm_b asc");
            while ($data = $sql->fetch_assoc()) {

            ?>

              <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $data['nm_b'] ?></td>
                
                


                <td>
                  <!--<a href="?page=wilayah&aksi=barangwilayah&kode_wilayah=<?php echo $data['kode_wilayah'] ?>&id_wilayah=<?php echo $data['id_wilayah'] ?>" class="btn btn-primary">Lihat</a>-->
                  
                  <a onclick="return confirm('Apakah anda yakin akan menghapus data ini?')" href="?page=wilayah&aksi=hapusblok&id_blok=<?php echo $data['id_blok'] ?>&kode_wilayah=<?php echo $data['kode_wilayah'] ?>&id_wilayah=<?php echo $data['id_wilayah'] ?>" class="btn btn-danger">Hapus</a>
                </td>
              </tr>
            <?php } ?>

          </tbody>
        </table>
        <a href="?page=wilayah&aksi=tambahblok&kode_wilayah=<?php echo $data1['kode_wilayah'] ?>&id_wilayah=<?php echo $data1['id_wilayah'] ?>" class="btn btn-primary">Tambah Data Blok <?php echo $nama?></a>
        
        </tbody>
        </table>
      </div>
    </div>
  </div>

</div>