<!-- Begin Page Content -->
<div class="container-fluid">
  <?php
  $kodewilayah = $_GET['kode_wilayah'];
  $sql1 = $koneksi->query("select * from wilayah where kode_wilayah='$kodewilayah'");
  $data1 = $sql1->fetch_array();
  $nama = $data1['nama'];
  $idwilayah = $data['id_wilayah'];


  $sql2 = $koneksi->query("select sum(jmlah_k) as x from barang_keluar inner join gudang on barang_keluar.id_barang=gudang.id_barang inner join wilayah on barang_keluar.id_wilayah=wilayah.id_wilayah where kode_wilayah='$kodewilayah' group by kode_barang");
  $data2 = $sql2->fetch_array();
  $jumlah = $data2['x'];

  $sql3 = $koneksi->query("select sum(jmlah_m) as x from barang_masuk inner join gudang on barang_masuk.id_barang = gudang.id_barang inner join satuan on gudang.id_satuan=satuan.id_satuan inner join jenis_barang on gudang.id_jenis=jenis_barang.id_jenis inner join tb_supplier on barang_masuk.id_supplier=tb_supplier.id_supplier inner join wilayah on barang_masuk.id_wilayah=wilayah.id_wilayah where kode_wilayah='$kodewilayah' group by kode_barang");
  $data3 = $sql3->fetch_array();
  $jumlah1 = $data3['x'];
  $total = $jumlah1 - $jumlah;

  //$sql4 = $koneksi->query("select count(jmlah) from barang_masuk where kode_barang='");

  //$total = $jumlah1 - $jumlah;
  ?>
  <!-- DataTales Example -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Data Barang di <?php echo $nama; ?> </h6>
    </div>
    <div class="card-body">
      <form method="POST" action="cetak_wilayah.php" target="_blank" enctype="multipart/form-data">
        <input type="hidden" name="id_wilayah" class="form-control" id="id_wilayah" value="<?php echo $idwilayah; ?>" />

        <input type="hidden" name="kode_wilayah" class="form-control" id="kode_wilayah" value="<?php echo $kodewilayah; ?>" />
        <div class="table-responsive">
          <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
              <tr>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Jenis</th>


                <!--<th>Pengaturan</th>-->

              </tr>
            </thead>


            <tbody>
              <?php

              $no = 1;
              $sql = $koneksi->query("SELECT gudang.kode_barang,gudang.merk, gudang.nama_barang, SUM(barang_masuk.jmlah_m)masuk, ifnull(keluar,0)keluar,satuan.satuan,jenis_barang.jenis_barang,(COALESCE(SUM(barang_masuk.jmlah_m),0)-COALESCE(keluar,0))total FROM gudang INNER JOIN barang_masuk on gudang.id_barang=barang_masuk.id_barang LEFT JOIN (SELECT gudang.kode_barang, SUM(barang_keluar.jmlah_k)keluar FROM gudang,barang_keluar WHERE gudang.id_barang=barang_keluar.id_barang GROUP BY barang_keluar.id_barang ASC)kl on gudang.kode_barang=kl.kode_barang inner JOIN wilayah on barang_masuk.id_wilayah=wilayah.id_wilayah INNER JOIN satuan on gudang.id_satuan=satuan.id_satuan inner join jenis_barang on gudang.id_jenis=jenis_barang.id_jenis WHERE wilayah.kode_wilayah='$kodewilayah' GROUP BY gudang.id_barang asc");

              //$sql = $koneksi->query("SELECT gudang.kode_barang,gudang.nama_barang,gudang.merk, SUM(barang_masuk.jmlah) AS x FROM gudang LEFT JOIN barang_masuk ON gudang.id_barang=barang_masuk.id_barang LEFT JOIN (SELECT gudang.kode_barang,SUM(barang_keluar.jmlah)AS y FROM gudang,barang_keluar where gudang.id_barang=barang_keluar.id_barang GROUP BY barang_keluar.id_barang ASC) AS Z ON gudang.id_barang=Z.id_barang GROUP BY id_barang ASC");

              //$sql = $koneksi->query("select sum(jmlah) as x from barang_masuk inner join gudang on barang_masuk.id_barang = gudang.id_barang inner join satuan on gudang.id_satuan=satuan.id_satuan inner join jenis_barang on gudang.id_jenis=jenis_barang.id_jenis inner join wilayah on barang_masuk.id_wilayah=wilayah.id_wilayah where kode_wilayah='$kodewilayah' group by kode_barang");

              while ($data = $sql->fetch_assoc()) {

              ?>

                <tr>
                  <td><?php echo $no++; ?></td>
                  <td><?php echo $data['kode_barang'] ?></td>
                  <td><?php echo $data['nama_barang']  . " " . $data['merk'] ?></td>
                  <td><?php echo $data['total'] . " " . $data['satuan'] ?></td>
                  <td><?php echo $data['jenis_barang'] ?></td>


                  <!--
                <td>
                  <a href="?page=wilayah&aksi=ubahwilayah&kode_wilayah=<?php echo $data['kode_wilayah'] ?>" class="btn btn-success">Ubah</a>
                  <a onclick="return confirm('Apakah anda yakin akan menghapus data ini?')" href="?page=wilayah&aksi=hapuswilayah&id=<?php echo $data['kode_wilayah'] ?>" class="btn btn-danger">Hapus</a>
                </td>-->
                </tr>
              <?php } ?>

            </tbody>
          </table>
          <!--<a href="?page=wilayah&aksi=tambahwilayah" class="btn btn-primary">Tambah Data Lokasi</a>-->
          <input type="submit" name="simpan" value="Cetak" class="btn btn-info  ">
          </tbody>
          </table>
        </div>
      </form>
    </div>
  </div>

</div>