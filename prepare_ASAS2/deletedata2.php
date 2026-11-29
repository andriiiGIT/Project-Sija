<?php
$conn = mysqli_connect["localhost", "asasdb", "asasdb123", "prepare"];
if($conn === false) {
    die("error loh ya" . mysqli_connect_error());
}

$hapus = "delete from prp where NO='$_GET[pilno]'";

if($simpandata = mysqli_query($conn, $hapus)){
    echo "berhasil coy";

} else echo "gagal lol";