<!-- Begin Page Content -->
<div class="container-fluid">

  <!-- DataTales Example -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Laporan Panen Hilang</h6>
    </div>
    <div class="card-body">


      <table>
        <tr>
          <td>
            LAPORAN PERHARI, PERBULAN DAN PERTAHUN
          </td>
        </tr>
        <tr>
          <td width="50%">
            <form action="cetak_laporanpanen.php" target="_Laporan Muatan Panen" method="post">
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

                <input type="submit" class="" name="submit" value="Cetak">
              </div>
            </form>
          </td>
      </table>

      <div class="tampung1">

        <div class="table-responsive">
          <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
              <tr>
                <th rowspan="2">No</th>
                <th rowspan="2">Kode Operasi</th>
                <th rowspan="2">Tanggal</th>
                <th rowspan="2">Asal</th>
                <th rowspan="2">Truk/Supir</th>
                <th colspan="3" class="text-center">Muatan (Kg)</th>

              </tr>
              <tr>
                <th>Diterima</th>
                <th>Ditolak</th>
                <th>Hilang</th>
                

              </tr>
            </thead>


            <tbody>
              <?php

              $no = 1;
              $sql = $koneksi->query("SELECT * from muatan inner join operasi on muatan.id_opsm=operasi.kd_ops inner join truck on operasi.id_trukp=truck.id_truck inner join users on operasi.id_supirp=users.id inner join wilayah on operasi.id_afd=wilayah.id_wilayah where id_userm=56 order by id_muatan DESC LIMIT 500");
              while ($data = $sql->fetch_assoc()) {  
                $idops=$data['id_opsm'];
                $muat1=$data['muatan'];

              $sql1 = $koneksi->query("SELECT SUM(muatan) AS 'M_Akhir', SUM(m_d) AS 'Total_Terima', SUM(m_t) AS 'Total_Tolak' from muatan where id_userm=56 order by id_muatan DESC");
              $data1 = $sql1->fetch_array();
              $muatan1=$data1['M_Akhir'];

              $sql2 = $koneksi->query("SELECT SUM(muatan) AS 'M_Awal' from muatan where id_userm not in (56) order by id_muatan DESC");
              $data2 = $sql2->fetch_array();
              $muatan2=$data2['M_Awal'];

              $sql3 = $koneksi->query("SELECT muatan from muatan where id_userm not in (56) and id_opsm='$idops' order by id_muatan DESC");
              $data3 = $sql3->fetch_array();
              $muat2=$data3['muatan'];

              $hilang=$muat2-$muat1;
              $hilangtotal=$muatan2-$muatan1;
              ?>

                <tr>
                  <td><?php echo $no++; ?></td>
                  <td><?php echo $data['id_opsm'] ?></td>
                  <td><?php echo $data['tgl_ops'] ?></td>
                  <td><?php echo $data['kode_wilayah'] ?></td>
                  <td><?php echo $data['merk']."-".$data['nopol']."/".$data['nama'] ?></td>
                  <td><?php echo $data['m_d'].Kg  ?></td>
                  <td><?php echo $data['m_t'].Kg ?></td>
                  <td><?php echo $hilang.Kg  ?></td>
                </tr>
              <?php } ?>

            </tbody>
            <tfoot>
			<tr>
				<td colspan="5">Jumlah Total</td>
        
        <td><?php echo $data1['Total_Terima'].Kg ?></td>
        <td><?php echo $data1['Total_Tolak'].Kg ?></td>
        <td><?php echo $hilangtotal.Kg ?></td>

			</tr>
      
		</tfoot>
          </table>
          </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>