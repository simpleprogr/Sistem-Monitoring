<?php
$id = $_POST['id'];
if(isset($id)){

  // 1. your query to get countries from a given continent
  // and for each result you can build the HTML itself

  // 2. OR, a better solution is to return an Object and then in the
  // success:function(data){ } iterate through it
}
//$id = $_POST['wilayah_id'];
$result = $koneksi->query("SELECT * from users inner join wilayah on users.posisi=wilayah.kode_wilayah where id_wilayah='$id' and jabatan='Supir' order by id asc");
//$result = $conn->query("select * from rooms where floorid = '" . GETSELECTEDFLOORID . "'");
while ($row = $result->fetch_assoc()) {
    $results[] = $row;
}
header('Content-Type: application/json');
echo json_encode($results);