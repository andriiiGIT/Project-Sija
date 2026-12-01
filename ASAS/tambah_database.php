<?php
include "koneksi.php";

$ambildata = "select * from kategori_kelompok";
$data = mysqli_query($conn, $ambildata);
?>

<form action="proses_simpan.php" method="post" enctype="multipart/form-data">
    Masukan kompetensi : 
    <select name="kode">
        <option value=""> Pilih </option>
            <?php 
            while ($row = mysqli_fetch_array($data)) {
                echo "<option value='" . $row['kode'] . "'> " . $row['kompetensi'] . " </option>";
            } ?>
    </select>
    <br><br>
    Masukan Nis : <input type="text" name="nis">
    <br><br>
    Masukan Nama : <input type="text" name="nama">
    <br><br>
    Masukan Tahun angkatan : <input type="text" name="tahun">
    <br><br>
    Upload File foto : <input type="file" name="file_foto">
    <br><br>
    <input type="submit" value="Submit"><input type="reset" value="Reset">
    
</form>
<!-- Andrianto Eka Putra -->