<?php
$koneksi = mysqli_connect("localhost", "root", "", "test");

$sql = "SELECT * FROM data";
$q1 = mysqli_query($koneksi, $sql);
if ($q1->num_rows > 0) {
    while ($r1 = mysqli_fetch_array($q1)) {
        $nama = $r1['nama'];
        $sql2 = "INSERT INTO pindah VALUES('$nama')";
        $q2 = mysqli_query($koneksi, $sql2);
        echo "data berhasil di pindahkan";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="" method="post">
        <label for="nama">nama</label>
        <input type="text" name="nama">
        <button type="submit">submit</button>
    </form>
</body>

</html>