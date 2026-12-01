<?php
include "koneksi.php";

function cek_data($kode, $nis, $nama, $tahun) {
    if ($kode == "" || $nis == "" || $nama == "" || $tahun == "") {
        echo "data harus diisi semua  <a href='tambah_database.php'>Kembali</a>";
        exit;
    }
}

$kode = $_POST['kode'];
$nis = $_POST['nis'];
$nama = $_POST['nama'];
$tahun_angkatan = $_POST['tahun'];

cek_data($kode, $nis, $nama, $tahun_angkatan);

$query_kompetensi = mysqli_query($conn, "select kompetensi from kategori_kelompok where kode = '$kode'");
$row_kompetensi = mysqli_fetch_array($query_kompetensi);
$kompetensi = $row_kompetensi['kompetensi'];

$nama_file = $_FILES['file_foto']['name'];
$tmpt_file = $_FILES['file_foto']['tmp_name'];

if ($nama_file == "") {
    echo "Foto belum ditambahin <a href='tambah_database.php'>Kembali</a>";
    exit;
}

move_uploaded_file($tmpt_file, "uploads/" . $nama_file);

$insrt = "insert into nama_kelas (kode, kompetensi, nis, nama, tahun_angkatan, file_foto)
        values ('$kode', '$kompetensi', '$nis', '$nama', '$tahun_angkatan', '$nama_file')";

if (mysqli_query($conn, $insrt)) {
    echo "data berhasil menyimpan" . "<br>" ;
    echo $kode . "<br>" ;
    echo $nis . "<br>" ;
    echo $nama . "<br>" ;
    echo $tahun_angkatan . "<br>" ;
    echo $kompetensi . "<br>" ;
    echo $nama_file . "<br>" ;
    echo "<a href='main.php'>Lihat di Main</a>  ";
    echo "<a href='tambah_database.php'>isi data lagi</a>";
} else {
    echo "gagal simpan: " . mysqli_error($conn);
}
?>
<!-- Andrianto Eka Putra -->