<?php
include "koneksi.php";

$hapus = "delete from nama_kelas where nomor='$_GET[pilno]'";

if($query = mysqli_query($conn, $hapus)) {
    echo "berhasil hapus data";
} else {
    echo "gagal hapus data" . mysqli_error($hapus);
}
?>