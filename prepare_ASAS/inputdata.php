<!-- validasi error dalam input -->
<?php
$nm = $email = $kelas = $file = "";
$nmER = $emailER = $kelasER = $fileER= "";

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    if (empty($_GET['nama'])) {
        $nmER = "nama harus diisi" ;

    } else $nm = $_GET['nama'];

    if (empty($_GET['email'])) {
        $emailER = "email harus diisi";

    } else $email = $_GET['email'];

    if (empty($_GET['kelas'])) {
        $kelasER = "kelas wajib diisi";

    } else $kelas = $_GET['kelas']; 

    if (empty($_GET['file'])) {
        $fileER = "masukin Photo";

    }else $file = $_GET['file'];
}
?>

<!-- form input data -->
<hmtl>
    <form method="get" action="insertdata.php">
        Nama : <input type="text" name="nama"> <?php echo $nmER ?>
        <span>*</span>
        <br><br>
        Email : <input type="text" name="email"> <?php echo $emailER ?>
        <span>*</span>
        <br><br>
        Kelas : <input type="text" name="kelas"> <?php echo $kelasER ?>
        <span>*</span>
        <br><br>
        Pass Photo : <input type="file" name="file" id="file"> <?php echo $fileER ?>
        <span>*</span>
        <br><br>
        <input type=submit name="submit" value="Submit">
    </form>
</hmtl>
