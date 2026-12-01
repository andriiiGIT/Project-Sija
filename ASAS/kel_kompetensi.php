<?php
include "koneksi.php";

$ambil = "select * from kategori_kelompok";

$query = mysqli_query($conn, $ambil) ; 
while($tampil = mysqli_fetch_array($query)) {
    echo "<a href='?kode=". $tampil[1] ."'> ". $tampil[2] ." </a> <br>";
 
}

// Andrianto Eka Putra
?>
