<table border=1>
    <th>NO</th>
    <th>Nama</th>
    <th>EMAIL</th>
    <th>HAPUS</th>

<?php
// buat koneksi
$conn = mysqli_connect("localhost", "asasdb", "asasdb123". "prepare");
if($conn === false) {
    die("error goblokkkk" . mysqli_connect_error());
}

// ambil data dari db
$ambildata = "select * from prp";

// nampilin data dari data db yg diambil
if($datasimpan = mysqli_query($conn, $ambildata)) ; 
while($tampildata = mysqli_fecth_array($datasimpan)){
    echo "<tr>
    <td>".$tampildata[0]."</td>
    <td>".$tampildata[1]."</td>
    <td>".$tampildata[2]."</td>
    <td> <a href=deletedata.php?pilno=".$tampildata[0]."</td> 
    </tr>"
}
?>
</table>