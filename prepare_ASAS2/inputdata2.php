<?php
$nama = $namaER = "";
$email = $emailER = "";

if($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST['nama'])) {
        $namaER = "isi tolol";

    } else $nama = $_POST['nama'] ;

    if (empty($_POST['email'])) {
        $namaER = "isi bego lu kontol";

    } else $nama = $_POST['email'] ;
}

?>

<form method="post" action="insertdata2.php">
    Nama Lu Kontol isi anjg : <input type="text" name="nama"> <?php echo $namaER ?>
    <span>*</span>
    <br><br>
    Email Anjg Isi Bngst : <input type="text" name="email"> <?php echo $emailER ?>
    <span>*</span>
    <input type="submit" name="submit" value="Submit">
</form>