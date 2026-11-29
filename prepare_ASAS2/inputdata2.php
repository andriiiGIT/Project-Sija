<?php
$nama = $namaER = "";
$email = $emailER = "";

if($SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST['nama'])) {
        $namaER = echo "isi tolol";

    } else $nama = $_POST['nama'] ;

    if (empty($_POST['email'])) {
        $namaER = echo "isi bego lu kontol";

    } else $nama = $_POST['email'] ;
}

?>

<form method="post" action="insertdata2.php">
    Nama Lu Kontol isi anjg : <input type="text" name="nama">
    <br><br>
    Email Anjg Isi Bngst : <input type="text" name="email">
</form>