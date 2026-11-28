<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "prepare";

//konekin ke db, ama cek bisa konek apa kaga
$conn = mysqli_connect($host, $user, $pass, $db);
if($conn === false){
    die("error cug gbs konek. " . mysqli_connect_error());
}

//masukin data input tadi ke db
$nama = $_GET['nama'];
$email = $_GET['email'];

if(isset($_GET['nama']) and isset($_GET["email"])){
    if(($_GET['nama']) and ($_GET['email'])) {
        $ins = "insert into prp (NAMA, EMAIL) values ('$nama', '$email')"; 

        //validasi keberhasilan
        if(mysqli_query($conn, $ins)) {
            echo "berhasil masukin";

        } else echo "gagal masukin";

    } else echo "data blum lengkap";

} else "data lom diisi";