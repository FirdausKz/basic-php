<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku tamu</title>
</head>
<body>
    <form method="post" action="simpan.php">
        <label>Nama: </label>
        <input type="text" name="nama" ><br><br>
        <label>Pesan: </label>
        <textarea name="pesan" id=""></textarea> <br>
        <button type="submit"> Kirim data </button>
    </form>

    <?php
    include "koneksi.php";
    $sql = "select * from bukutamu order by id desc";

    $data = mysqli_query($koneksi, $sql);
    echo "<h2> Daftar Tamu</h2>";
    while( $row = mysqli_fetch_array($data)){
        echo "<p><b> " . htmlspecialchars($row['Nama']) . ":</b>" . htmlspecialchars($row['Pesan']) . "</p>";
    }



    ?>

</body>
</html>