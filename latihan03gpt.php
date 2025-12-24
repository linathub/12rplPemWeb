<?php
$arrayMulti01 = [
    ["Pemrograman OOP", "Elex media komputindo", 1000, "10%"],
    ["Pemrograman Web", "Andy Offset", 1100, "15%"]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Latihan Array</title>
</head>
<body>
    <h1>Data Array</h1>
    <a href="">Tambah Data</a>
    <table border="1">
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Penerbit</th>
            <th>Harga</th>
            <th>Diskon</th>
            <th>Status</th> 
        </tr>

        <?php for($i = 0; $i < count($arrayMulti01); $i++): ?>
        <tr>
            <td><?= $i + 1; ?>.</td>
            <?php for($j = 0; $j < count($arrayMulti01[$i]); $j++): ?>
                <td><?= $arrayMulti01[$i][$j]; ?></td>
            <?php endfor; ?>
            <td>
                <a href="#">Edit</a> | 
                <a href="#">Hapus</a>
            </td>
        </tr>
        <?php endfor; ?>
    </table>
</body>
</html>