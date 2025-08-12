<!-- Begin Page Content -->
<div class="container-fluid">

  <!-- DataTales Example -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Truck Angkutan</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th>No</th>
              <th>Kode Truck</th>
            
              <th>No Polisi</th>
              <th>Merk</th>
              <th>Berat</th>
             
              <th>Pengaturan</th>


            </tr>
          </thead>


          <tbody>
            <?php

            $no = 1;
            $sql = $koneksi->query("select * from truck order by kd_truck ASC");
            while ($data = $sql->fetch_assoc()) {

            ?>

              <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $data['kd_truck'] ?></td>
                <td><?php echo $data['nopol'] ?></td>
                <td><?php echo $data['merk'] ?></td>
                <td><?php echo $data['berat']." ".Kg ?></td>
                
                <td>
                  <a href="?page=truck&aksi=ubahtruck&kd_truck=<?php echo $data['kd_truck'] ?>" class="btn btn-warning">Edit</a>
                  <a onclick="return confirm('Apakah anda yakin akan menghapus data ini?')" href="?page=truck&aksi=hapustruck&id_truck=<?php echo $data['kd_truck'] ?>" class="btn btn-danger">Hapus</a>
                </td>




              </tr>
            <?php } ?>

          </tbody>
        </table>
        <a href="?page=truck&aksi=tambahtruck" class="btn btn-primary">Tambah Data Truck</a>
        </tbody>
        </table>
      </div>
    </div>
  </div>

</div>