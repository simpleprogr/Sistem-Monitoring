<!-- Begin Page Content -->
<div class="container-fluid">
  <?php
  $kodewilayah = $_GET['kode_wilayah'];
  $id_wilayah = $_GET['id_wilayah'];
  $sql1 = $koneksi->query("select * from wilayah where kode_wilayah='$kodewilayah'");
  $data1 = $sql1->fetch_array();
  $nama = $data1['nama_w'];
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

  //$sql4 = $koneksi->query("select count(jmlah) from barang_masuk where kode_barang='");

  //$total = $jumlah1 - $jumlah;
  ?>
  <!-- DataTales Example -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Struktur Organisasi <?php echo $nama; ?> </h6>
    </div>
    <div class="card-body">
      <form method="POST" action="cetak_wilayah.php" target="_blank" enctype="multipart/form-data">
        <input type="hidden" name="id_wilayah" class="form-control" id="id_wilayah" value="<?php echo $idwilayah; ?>" />

        <input type="hidden" name="kode_wilayah" class="form-control" id="kode_wilayah" value="<?php echo $kodewilayah; ?>" />
        <div class="table-responsive">
          <!--<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">-->
          <table class="table table-striped id="dataTable" width="100%" cellspacing="0"">
              <tr>

                <td>Assisten Afdeling</td>
                <td> : </td>
                <td><?php echo $data3['nama'] ?></td>
              </tr>
              <tr>
                
            </table>
            <?php
            $sql5 = $koneksi->query("select * from posisi where id_wilayahp='$idwilayah'");
	          $ketemu = $sql5->num_rows;
	          $data5 = $sql5->fetch_assoc();
            if ($ketemu == 0) {
            ?>
            <a href="?page=wilayah&aksi=tambahsowilayah" class="btn btn-primary">Tambah Struktur Organisasi</a>
            <?php
              }else{
                
                ?>
                <a href="?page=wilayah&aksi=hapussowilayah&idposisi=<?php echo $data2['idposisi']; ?>" class="btn btn-warning">Edit</a>
                <?php
              }
    ?>    
          <!--<a href="?page=wilayah&aksi=tambahwilayah" class="btn btn-primary">Tambah Data Lokasi</a>-->
          <input type="submit" name="simpan" value="Cetak" class="btn btn-info  ">
          </tbody>
          </table>
        </div>

        
      </form>
    </div>
  </div>

</div>