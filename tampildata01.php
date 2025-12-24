<?php
$arrassoc = [
    ["nama"=> "Perdana",
    "jurusan"=> "Teknik Informatika"
    ],
    ["nama"=> "Secondary",
    "jurusan"=> "Teknik Arsitektur"
    ], 
    ["nama"=> "Ternary",
    "jurusan"=> "Teknik Farmasi"
    ],
];

//mysqli_connect
$conn = mysqli_connect("localhost", "root", "", "xiirpl1")
//mysqli_query
$query = "SELECT nis, nama FROM siswa";
$result = mysqli_query($conn, $query);
//mysqli_fetch_assoc
//mysqli_fetch_assoc
//$row = 
var_dump($row);
//mysqli_fetch_assoc
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tampilan Data</title>
</head>
<body>
    <h1>Daftar Mahasiswa</h1>
    <a href="tambah.php">Tambah Data</a>
    <table border= 1>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Jurusan</th>
        </tr>
        <?php for($x=0; $x < count($arrassoc);$x++){?>                
        <tr>
            <td><?= $x + 1; ?></td>
            <td><?=$arrassoc[$x]["nama"];?></td>
            <td><?=$arrassoc[$x]["jurusan"];?></td>
        </tr>
        <?php } ?>
    </table>

    <br><hr>

    <h1>Daftar Mahasiswa</h1>
    <a href="tambah.php">Tambah Data</a>
    <table border= 1>
        <tr>
            <th>No</th>
            <th>NIS</th>
            <th>Nama</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc(result: $result)){?>                
        <tr>
            <td><?= $x + 1; ?></td>
            <td><?=$arrassoc[$x]["nis"];?></td>
            <td><?=$arrassoc[$x]["nama"];?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>