<!-- Buat table element dulu buat nampilin isi db -->
<table border="1">
    <tr>
    <th>NO</th>
    <th>NAMA</th>
    <th>EMAIL</th>
    <th>KELAS</th>
    <th>FOTO</th>
    <th>HAPUS</th>
</tr>

<?php
$host = "localhost";
$user = "asasdb";
$pass = "asasdb123";
$db = "prepare";

$conn = mysqli_connect($host,$user,$pass,$db);
if ($conn === false) {
    die("error gbs konek" . mysqli_connect_error());
}

// data diambil make ini
$ambildata = "select * from prp";

($datasimpan = mysqli_query($conn, $ambildata));
while($tampilandata = mysqli_fetch_array($datasimpan)){

    $Gambar = basename($tampilindata['file']);

    $lokasi = _DIR_ . "/UploadG/" . $Gambar;

    echo "<tr>
    <td>". $tampilandata[0] ."</td>
    <td>". $tampilandata[1] ."</td>
    <td>". $tampilandata[2] ."</td>
    <td>". $tampilandata[3] ."</td>
    <td>".
        if (!empty($Gambar) && file_exists($lokasi)) {

            echo "<img src='UploadG/".
            rawurlencode($Gambar) .
            "' width='100' height='100' style='object-fit:cover;'>";

        
        }else{
             echo "Tidak ada gambar";
        }
        
        ." </td>;
    <td> <a href=deletedata.php?pilno=". $tampilandata[0] .">hapus</td>
    </tr>";
}
?>

</table>

<a href=inputdata.php>nambahini data lagi</a>