<?php

//konekin ke db, ama cek bisa konek apa kaga
$conn = mysqli_connect('localhost', 'asasdb', 'asasdb123', 'prepare');
if($conn === false){
    die("error gabisa connect kedatabase" . mysqli_connect_error());
}

//masukin data input tadi ke db
$nama = $_GET['nama'];
$email = $_GET['email'];
$kelas = $_GET['kelas'];
$file = $_GET['file'];
$tmp_name = $_FILES['file']['tmp_name'];
$nm = basename($_FILES['file']['name']);

if(isset($_GET['nama']) and isset($_GET['email']) and isset($_GET['kelas']) and isset($_GET['file'])){
    if(($_GET['nama']) and ($_GET['email']) and ($_GET['kelas']) and ($_GET['file'])) {
        $ins = "insert into prp (NAMA, EMAIL, KELAS, FOTO) values ('$nama', '$email', '$kelas', '$file')"; 

         move_uploaded_file($tmp_name, "uploads/". $nm);

        //validasi keberhasilan
        if(mysqli_query($conn, $ins)) {
            echo "berhasil masukin";
            echo $nama;
            echo $email;
            echo $kelas;
            echo $file;

            echo "<a href=nampilin_isi.php>Lihat isi data</a> 
                  <a href=inputdata.php>Nambahin data lagi</a>";

        } else echo "gagal masukin";

    } else echo "data blum lengkap";

} else "data lom diisi";