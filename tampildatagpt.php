<?php
// Data array asosiatif statis
$arrassoc = [
    ["nama"=> "Perdana", "jurusan"=> "Teknik Informatika"],
    ["nama"=> "Secondary", "jurusan"=> "Teknik Arsitektur"], 
    ["nama"=> "Ternary", "jurusan"=> "Teknik Farmasi"],
];

// Koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "xiirpl1");

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Query ambil data dari tabel siswa
$query = "SELECT nis, nama FROM siswa";
$result = mysqli_query($conn, $query);

// Cek hasil query
if (!$result) {
    die("Query error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tampilan Data</title>
</head>
<body>
    <h1>Daftar Mahasiswa (Array Manual)</h1>
    <a href="tambah.php">Tambah Data</a>
    <table border="1" >
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Jurusan</th>
        </tr>
        <?php for ($x = 0; $x < count($arrassoc); $x++) { ?>                
        <tr>
            <td><?= $x + 1; ?></td>
            <td><?= $arrassoc[$x]["nama"]; ?></td>
            <td><?= $arrassoc[$x]["jurusan"]; ?></td>
        </tr>
        <?php } ?>
    </table>

    <br><hr>

    <h1>Daftar Siswa (Database)</h1>
    <a href="tambah.php">Tambah Data</a>
    <table border="1">
        <tr>
            <th>No</th>
            <th>NIS</th>
            <th>Nama</th>
        </tr>
        <?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row["nis"]; ?></td>
            <td><?= $row["nama"]; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
