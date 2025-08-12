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