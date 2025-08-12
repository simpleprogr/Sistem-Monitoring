<!-- Begin Page Content -->
<div class="container-fluid">

  <!-- DataTales Example -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Laporan Muatan Pabrik</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
      <table>
        <tr>
          <td>
            CETAK LAPORAN PERHARI, PERBULAN DAN PERTAHUN
          </td>
        </tr>
        <tr>
          <td width="50%">
            <form action="cetak_laporanpabrik.php" target="_Laporan Muatan Pabrik" method="post">
              <div class="row form-group">

                <div class="col-md-2">
                  <select class="form-control " name="tanggal">

                    <option value="all" selected="">Pilih Tanggal</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                    <option value="6">6</option>
                    <option value="7">7</option>
                    <option value="8">8</option>
                    <option value="9">9</option>
                    <option value="10">10</option>
                    <option value="11">11</option>
                    <option value="12">12</option>
                    <option value="13">13</option>
                    <option value="14">14</option>
                    <option value="15">15</option>
                    <option value="16">16</option>
                    <option value="17">17</option>
                    <option value="18">18</option>
                    <option value="19">19</option>
                    <option value="20">20</option>
                    <option value="21">21</option>
                    <option value="22">22</option>
                    <option value="23">23</option>
                    <option value="24">24</option>
                    <option value="25">25</option>
                    <option value="26">26</option>
                    <option value="27">27</option>
                    <option value="28">28</option>
                    <option value="29">29</option>
                    <option value="30">30</option>
                    <option value="31">31</option>
                  </select>
                </div>
                <div class="col-md-2">
                  <select class="form-control " name="bln">

                    <option value="all" selected="">Pilih Bulan</option>
                    <option value="1">January</option>
                    <option value="2">February</option>
                    <option value="3">March</option>
                    <option value="4">April</option>
                    <option value="5">May</option>
                    <option value="6">June</option>
                    <option value="7">July</option>
                    <option value="8">August</option>
                    <option value="9">September</option>
                    <option value="10">October</option>
                    <option value="11">November</option>
                    <option value="12">December</option>
                  </select>
                </div>
                <div class="col-md-2">
                  <?php
                  $now = date('Y');
                  ?>
                  <select name='thn' class='form-control'>
                  <option value="all" selected="">Pilih Tahun</option>
                    <option value="2021">2021</option>
                    <option value="2022">2022</option>
                    <option value="2023">2023</option>
                    <option value="2024">2024</option>
                    <option value="2025">2025</option>
                    <option value="2026">2026</option>                    
                  </select>
                </div>

                <div class="col-md-2">
                  <select name='afd' class='form-control'>
                  <option value="all" selected="">Pilih AFD</option>
                    <option value="AFD-001">AFD-001</option>
  									<option value="AFD-002">AFD-002</option>
  									<option value="AFD-003">AFD-003</option>
									  <option value="AFD-004">AFD-004</option>
									  <option value="AFD-005">AFD-005</option>
									  <option value="AFD-006">AFD-006</option>                 
                  </select>
                </div>

                <input type="submit" class="" name="submit" value="Cetak">
              </div>
            </form>
          </td>
      </table>

        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <thead class="text-center">
              <tr>
                <th rowspan="2">No</th>
                <th rowspan="2">Tangggal</th>
                <th rowspan="2">Kode Operasi</th>
                <th rowspan="2">Truck/Supir</th>
                <th colspan="3">Jumlah Muatan/Tandan</th>
                <th colspan="2">Filter Muatan/Tandan</th>
                <th rowspan="2">AFD</th>
                <th rowspan="2">Foto</th>
                
              </tr>
                <tr>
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
            $sql = $koneksi->query("SELECT * from muatan inner join operasi on muatan.id_opsm=operasi.kd_ops inner join truck on operasi.id_trukp=truck.id_truck inner join users on operasi.id_supirp=users.id where id_userm not in (56) order by id_muatan DESC LIMIT 500");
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
                  <td><?php echo $data['muatan']."Kg"." "."/"." ".$data['tandan']."Buah" ?></td>
                  <td><?php echo $data4['muatan']."Kg"." "."/"." ".$data4['tandan']."Buah" ?></td>
                  <td><?php echo $hmuatan."Kg"." "."/"." ".$htandan."Buah" ?></td>
                  <td><?php echo $data4['m_d']."Kg"." "."/"." ".$data4['t_d']."Buah" ?></td>
                  <td><?php echo $data4['m_t']."Kg"." "."/"." ".$data4['t_t']."Buah" ?></td>
                  <td><?php echo $data['posisi']?></td>
                  <td><img src="img/<?php echo $data4['foto'] ?>" width="200" height="200" alt=""> </td>
              </tr>
            <?php } ?>

          </tbody>
        </table>
        </tbody>
        </table></br></br></br>

<!-- The Modal -->
<div id="myModal" class="modal">
  <span class="close">&times;</span>
  <img class="modal-content" id="img01">
  <div id="caption"></div>
</div>
      </div>
    </div>
  </div>
</div>