
<table border=1>
    <th>NOMOR</th>
    <th>KODE</th>
    <th>KOMPETISI</th>
    <th>NIS</th>
    <th>NAMA</th>
    <th>TAHUN ANGKATAN</th>
    <th>FOTO</th>
    <th>HAPUS</th>

<?php
include "koneksi.php";

if (isset($_GET['kode'])) {
    $kode = $_GET['kode'];
    $ambil = "select * from nama_kelas where kode='$kode'";
} else {
    $ambil = "select * from nama_kelas";
}
$query = mysqli_query($conn, $ambil) ; 
while($tampil = mysqli_fetch_array($query)) {
    echo "<tr>
    <td> ". $tampil[0] ."</td>
    <td> ". $tampil[1] ."</td>
    <td> ". $tampil[2] ."</td>
    <td> ". $tampil[3] ."</td>
    <td> ". $tampil[4] ."</td>
    <td> ". $tampil[5] ."</td>
    <td><img src='uploads/". $tampil[6] ."' width=100></td>
    <td><a href=hapusdata.php?pilno=". $tampil[0] .">Hapus data</a></td>
    </tr>";
}

// Andrianto Eka Putra
?>

</table>