<!-- Begin Page Content -->
<div class="container-fluid">

  <!-- DataTales Example -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Data Lokasi Perkebunan</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th>No</th>
              <th>Kode Wilayah</th>
              <th>Nama Tempat</th>
              <th>Alamat</th>

            </tr>
          </thead>


          <tbody>
            <?php

            $no = 1;
            $sql = $koneksi->query("select * from wilayah order by nama_w asc");
            while ($data = $sql->fetch_assoc()) {

            ?>

              <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $data['kode_wilayah'] ?></td>
                <td><?php echo $data['nama_w'] ?></td>
                <td><?php echo $data['alamat'] ?></td>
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