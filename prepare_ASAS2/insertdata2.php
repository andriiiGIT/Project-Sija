<?php
//buat koneksi dulu
$conn = mysqli_connect("localhost", "asasdb", "asasdb123", "prepare") ;
if($conn === false) {
    die("error tolol bego lu" . mysqli_connect_error());
}

// masukin data kedb
$nama = $_POST['nama'];
$email = $_POST['email'];

if(isset($_POST['nama']) and isset($_POST['email'])) {
    if(($_POST['nama']) and ($_POST['email'])){

        $insrt = "insert into prp (NAMA, EMAIL) values ('$nama', '$email')";

        if(mysqli_query ($conn, $insrt)) {
            echo "berhasil masukin anjg";

        } else echo "gagal tolol lu si";

    } else echo "data lu ga lengkap kontol" ; 

} else echo "data ga diisi bangsat";