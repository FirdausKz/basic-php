<?php
include "koneksi.php";

    $nama_orang= $_POST['nama']; 
    $halaman="Depan";
    $pesan = $_POST['pesan'];



    //memasukan data
    $sql = "insert into bukutamu(nama,pesan) values ( '$nama_orang', '$pesan')";
    mysqli_query( $koneksi, $sql);
?>

    <h1>Selamat Datang <?php echo $nama_orang  ?> Di Halaman <?php  echo $halaman  ?></h1>
    <p> <?php echo $pesan  ?></p> <br>
    <h1> DATA SUDAH TERSIMPAN</h1>
    <a href="home.php"> Kembali ke form</a>