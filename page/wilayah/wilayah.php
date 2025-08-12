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
             
              
              <th>Pengaturan</th>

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
                <!--<td><?php echo $data['alamat'] ?></td>-->
                


                <td>
                  <!--<a href="?page=wilayah&aksi=barangwilayah&kode_wilayah=<?php echo $data['kode_wilayah'] ?>&id_wilayah=<?php echo $data['id_wilayah'] ?>" class="btn btn-primary">Lihat</a>-->

                  <a href="?page=wilayah&aksi=blok&kode_wilayah=<?php echo $data['kode_wilayah'] ?>&id_wilayah=<?php echo $data['id_wilayah'] ?>" class="btn btn-primary">Data Blok AFD</a>

                  <a href="?page=wilayah&aksi=ubahwilayah&kode_wilayah=<?php echo $data['kode_wilayah'] ?>" class="btn btn-warning">Edit</a>
                  <a onclick="return confirm('Apakah anda yakin akan menghapus data ini?')" href="?page=wilayah&aksi=hapuswilayah&id=<?php echo $data['kode_wilayah'] ?>" class="btn btn-danger">Hapus</a>
                </td>
              </tr>
            <?php } ?>

          </tbody>
        </table>
        <a href="?page=wilayah&aksi=tambahwilayah" class="btn btn-primary">Tambah Data Lokasi</a>
        <!--<a href="?page=wilayah&aksi=tambahsowilayah" class="btn btn-primary">Tambah Struktur Organisasi</a>-->
        </tbody>
        </table>
      </div>
    </div>
  </div>

</div>