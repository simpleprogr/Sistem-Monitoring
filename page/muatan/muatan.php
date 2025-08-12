<!-- Begin Page Content -->
<div class="container-fluid">

  <!-- DataTales Example -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Data Timbangan dan Filterisasi Muatan</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">     

        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <thead class="text-center">
          <tr>
                <th rowspan="2">No</th>
                <th rowspan="2">Tangggal</th>
                <th rowspan="2">Kode Operasi</th>
                <th rowspan="2">Truck/Supir</th>
                <th colspan="3">Muatan</th>
                <th colspan="3">Jumlah Muatan/Tandan</th>
                <th colspan="2">Filter Muatan/Tandan</th>
                <!--<th rowspan="2">Foto</th>-->
                
              </tr>
                <tr>
                <th>Kotor</th>
                <th>Tarra</th>
                <th>Netto</th>
                  <th>Afdeling</th>
                  <th>Pabrik</th> 
                  <th>Hilang</th>
                  <th>Diterima</th> 
                  <th>Ditolak</th>
                </tr>
          </thead>


          <tbody>
            <?php
            
            $sql1 = $koneksi->query("select * from operasi inner join wilayah on operasi.id_afd=wilayah.id_wilayah where id_ops='$idops'");
            $data1 = $sql1->fetch_array();
            $nama = $data1['kd_ops'];
            $idwilayah = $data1['id_wilayah'];

            $no = 1;
            $sql = $koneksi->query("SELECT * from muatan inner join operasi on muatan.id_opsm=operasi.kd_ops inner join truck on operasi.id_trukp=truck.id_truck inner join users on operasi.id_supirp=users.id where id_userm not in (56) order by id_muatan DESC limit 500");
            while ($data = $sql->fetch_assoc()) {
              $idopsm = $data['id_opsm'];
              $muatan = $data['muatan'];
              $tandan = $data['tandan'];

              $sql4 = $koneksi->query("SELECT * from muatan where id_opsm='$idopsm' and id_userm=56");
              $data4 = $sql4->fetch_array();  
              $muatan1 = $data4['muatan'];
              $tandan1 = $data4['tandan'];

              $hmuatan = $muatan-$muatan1;
              $htandan = $tandan-$tandan1;            

            ?>

              <tr>
                  <td><?php echo $no++; ?></td>
                  <td><?php echo $data['tgl_ops']?></td>
                  <td><?php echo $data['id_opsm']?></td>
                  <td><?php echo $data['merk']."-".$data['nopol']."/".$data['nama'] ?></td>
                  <td><?php echo ($data['muatan']+$data['berat'])."".Kg?></td>
                  <td><?php echo $data['berat']." ".Kg?></td>
                  <td><?php echo $data['muatan']." ".Kg?></td>
                  <td><?php echo $data['muatan']."Kg"." "."/"." ".$data['tandan']."Buah" ?></td>
                  <td><?php echo $data4['muatan']."Kg"." "."/"." ".$data4['tandan']."Buah" ?></td>
                  <td><?php echo $hmuatan."Kg"." "."/"." ".$htandan."Buah" ?></td>
                  <td><?php echo $data4['m_d']."Kg"." "."/"." ".$data4['t_d']."Buah" ?></td>
                  <td><?php echo $data4['m_t']."Kg"." "."/"." ".$data4['t_t']."Buah" ?></td>
                  <!--<td><img src="img/<?php echo $data4['foto'] ?>" width="100" height="100" alt=""> </td>-->
              </tr>
            <?php } ?>

          </tbody>
        </table>
        <a href="?page=muatan&aksi=tambahoperasi" class="btn btn-primary">Tambah Data</a>
        </tbody>
        </table>
      </div>
    </div>
  </div>
</div>