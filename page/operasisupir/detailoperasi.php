<!-- Begin Page Content -->
<div class="container-fluid">
  <?php
  $idops = $_GET['id_ops'];
  $kd_ops = $_GET['kd_ops'];
  $sql1 = $koneksi->query("select * from operasi inner join wilayah on operasi.id_afd=wilayah.id_wilayah where id_ops='$idops'");
  $data1 = $sql1->fetch_array();
  $nama = $data1['kd_ops'];
  $idwilayah = $data1['id_wilayah'];

  $sql2 = $koneksi->query("SELECT * from posisi inner join wilayah on posisi.id_wilayahp=wilayah.id_wilayah where id_wilayahp='$idwilayah'");
  $data2 = $sql2->fetch_array();
  $as=$data2['as_afd'];
  $pp=$data2['penimbang_afd'];
  $sp=$data2['seksi_panen'];

  $sql3 = $koneksi->query("SELECT * from users where id='$as'");
  $data3 = $sql3->fetch_array();

  $sql4 = $koneksi->query("SELECT * from users where id='$pp'");
  $data4 = $sql4->fetch_array();
  

  $sql5 = $koneksi->query("SELECT * from users where id='$sp'");
  $data5 = $sql5->fetch_array();

  $sql6 = $koneksi->query("SELECT * from operasi inner join truck on operasi.id_trukp=truck.id_truck inner join users on operasi.id_supirp=users.id inner join wilayah on operasi.id_afd=wilayah.id_wilayah where id_ops='$idops' order by id_ops DESC");
  $data6 = $sql6->fetch_array();

  //$sql4 = $koneksi->query("select count(jmlah) from barang_masuk where kode_barang='");

  //$total = $jumlah1 - $jumlah;
  ?>
  <!-- DataTales Example -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Track Operasi "<?php echo $nama; ?>" </h6>
    </div>
    <div class="card-body">
    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th>No.</th> 
              <th>Truk/Supir</th>
              <th>Lokasi</th>
              <th>Waktu</th> 
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php

            $no = 1;
            $sql = $koneksi->query("SELECT * from proses where id_opsp='$nama' order by id_pros ASC");
            while ($data = $sql->fetch_assoc()) {
            ?>
              <tr> 
                <td><?php echo $no++; ?></td>
                <td><?php echo $data6['merk']."-".$data6['nopol']."/".$data6['nama'] ?></td>              
                <td><?php echo $data1['kode_wilayah']."-".$data1['id_bloko']?></td>
                <td><?php echo $data['tgl_pros']."|".$data['waktu'];?></td>
                <td><?php echo $data['aksi']?></td>
              </tr>
            <?php } ?>

          </tbody>
        </table>
        
        </div>
        <!--/////////////////////////////////////////////////////////////////////-->
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Muatan Afdeling "<?php echo $data1['kode_wilayah']."-".$data1['id_bloko']; ?>" </h6>
        </div>
        <div class="card-body">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
              <thead>
                <tr>
                  <th>Total Muatan</th> 
                  <th>Jumlah Tandan</th>
                </tr>
              </thead>
              <tbody>
              <?php
              $sql = $koneksi->query("SELECT * from muatan inner join users on muatan.id_userm=users.id where id_opsm='$nama' and jabatan like '%Asisten Afdeling%' order by id_muatan ASC");
              while ($data = $sql->fetch_assoc()) {
              ?>
                <tr>
                  <td><?php echo $data['muatan']." ".Kg?></td>
                  <td><?php echo $data['tandan']." ".Buah?></td>
                </tr>
            <?php } ?>

              </tbody>
            </table>
          </div>

          <!--/////////////////////////////////////////////////////////////////////-->
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Muatan Dari "<?php echo $data1['kode_wilayah']."-".$data1['id_bloko']; ?>" Oleh Koordinator Timbang</h6>
        </div>
        <div class="card-body">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
              <thead>
                <tr>
                <th>Total Muatan</th> 
                <th>Jumlah Tandan</th>
                </tr>
              </thead>
              <tbody>
              <?php
              $sql = $koneksi->query("SELECT * from muatan inner join users on muatan.id_userm=users.id where id_opsm='$nama' and jabatan like '%Koordinator Timbang%' order by id_muatan ASC");
              while ($data = $sql->fetch_assoc()) {
              ?>
                <tr>
                <td><?php echo $data['muatan']." ".Kg?></td>
                  <td><?php echo $data['tandan']." ".Buah?></td>
                </tr>
            <?php } ?>

              </tbody>
            </table>
            <?php
            $sql7 = $koneksi->query("SELECT * from muatan inner join users on muatan.id_userm=users.id where id_opsm='$nama' and jabatan like '%Koordinator Timbang%' order by id_muatan ASC");
            $data7 = $sql7->fetch_array();
            $a1=$data7['muatan'];
            $b1=$data7['tandan'];

            $sql8 = $koneksi->query("SELECT * from muatan inner join users on muatan.id_userm=users.id where id_opsm='$nama' and jabatan like '%Asisten Afdeling%' order by id_muatan ASC");
            $data8 = $sql8->fetch_array();
            $a2=$data8['muatan'];
            $b2=$data8['tandan'];
            
            $dm=$a1-$a2;
            $dt=$b1-$b2;
            if($dm==0){
              ?>
              <h6 class="m-0 font-weight-bold text-success">Jumlah Selisih Muatan = <?php echo $dm; ?> Kg</h6>
              <?php
            }else{
              ?>
              <h6 class="m-0 font-weight-bold text-danger">Jumlah Selisih Muatan = <?php echo $dm; ?> Kg</h6>
              <?php
            }

            if($dt==0){
              ?>
              <h6 class="m-0 font-weight-bold text-success">Jumlah Selisih Tandan = <?php echo $dt; ?> Buah</h6>
              <?php
            }else{
              ?>
              <h6 class="m-0 font-weight-bold text-danger">Jumlah Selisih Tandan = <?php echo $dt; ?> Buah</h6>
              <?php
            }
            ?>
          </div>


          <!--/////////////////////////////////////////////////////////////////////-->
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Muatan Filterisasi Dari "<?php echo $data1['kode_wilayah']."-".$data1['id_bloko']; ?>" Oleh Koordinator Timbang</h6>
        </div>
        <div class="card-body">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
              <thead class="text-center">
              <tr>
                <th colspan="2">Muatan (Kg)</th>
                <th colspan="2">Tandan (Buah)</th>
              </tr>
                <tr>
                  <th>Diterima</th> 
                  <th>Ditolak</th>
                  <th>Diterima</th> 
                  <th>Ditolak</th>
                </tr>
              </thead>
              <tbody>
              <?php
              $sql = $koneksi->query("SELECT * from muatan inner join users on muatan.id_userm=users.id where id_opsm='$nama' and jabatan like '%Koordinator Timbang%' order by id_muatan ASC");
              
              while ($data = $sql->fetch_assoc()) {
              ?>
                <tr>
                  <td><?php echo $data['m_d']." ".Kg?></td>
                  <td><?php echo $data['m_t']." ".Kg?></td>
                  <td><?php echo $data['t_d']." ".Buah?></td>
                  <td><?php echo $data['t_t']." ".Buah?></td>
                </tr>
            <?php } ?>

              </tbody>
            </table>
          </div>


    </div>

    
  </div>


  

</div>
