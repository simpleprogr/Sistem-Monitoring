<!-- Begin Page Content -->
<div class="container-fluid">

  <!-- DataTales Example -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Data Staf Gudang/Kantor</h6>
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
              <th>Posisi</th>
              
              <!--<th>Level</th>-->
              <th>Foto</th>

            </tr>
          </thead>


          <tbody>
            <?php

            $no = 1;
            $sql = $koneksi->query("SELECT * from users order by nik asc");
            while ($data = $sql->fetch_assoc()) {

            ?>

              <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $data['nik'] ?></td>
                <td><?php echo $data['nama'] ?></td>
                 <!--<td><?php echo $data['jabatan'] ?></td>-->

                <td><?php echo $data['telepon'] ?></td>
                <td><?php echo $data['jabatan'] ?></td>

                
                <!--<td><?php echo $data['level'] ?></td>-->
                <td><img src="img/<?php echo $data['foto'] ?>" width="50" height="50" alt=""> </td>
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