<?php 
$conn = mysqli_connect("localhost", "root", "", "ujian_andri");
if($conn === false) {
    die("error gabisa konek kedb" . mysqli_connect_error());
}
?>