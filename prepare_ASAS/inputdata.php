<!-- validasi error dalam input -->
<?php
$nm = $email = "";
$nmER = $emailER = "";

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    if (empty($_GET['nama'])) {
        $nmER = "nama harus diisi" ;

    } else $nm = $_GET['nama'];

    if (empty($_GET['email'])) {
        $emailER = "email harus diisi";

    } else $email = $_GET['email'];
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
        <input type=submit name="submit" value="Submit">
    </form>
</hmtl>
