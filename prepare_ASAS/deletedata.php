<?php
$conn = mysqli_connect("localhost", "root", "" , "prepare");
if ($conn === false) {
    die("error wok gbs konek" . mysqli_connect_error());
}

$hapus = "delete from prp where NO='$_GET[pilno]'";

if($simpandata = mysqli_query($conn, $hapus)) {
    echo "data berhasil diapus lol";
} else {
    echo "data blum diapus cek lagi";
}