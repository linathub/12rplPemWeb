<?php
$arrBuku = array("Pemrograman OOP", "Elex Media Komputindo", 1000, "10%");
$c = count($arrBuku);
echo $c; 
$arrBuku01 = ["Pemrograman Web","Andy Offset"];
$arrMulti01 = [
    ["Pemrograman OOP", "Elex Media Komputindo",1000, "10%"],
    ["Pemrograman PHP", "Andy Offset", 1100, "15%"],
    ["Pemrograman Java", "Andy Offset", 1200, "15%"],
    ["Pemrograman Python", "Andy Offset", 1300, "15%"],
    ["Pemrograman C#", "Andy Offset", 1400, "15%"]
];

//   $b = count(value: $arrMulti01);
//   echo $b;
//   $b[0][0]
//   $b[0][1]
//   $b[0][2]
//   $b[0][3]
 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Data Array</h1>
    <a href="">Tambah Data</a>
    <table border=1>
        <tr>
            <td>No</td>
            <td>Judul Buku</td>
            <td>Penerbit</td>
            <td>Harga</td>
            <td>Diskon</td>
            <td colspan="2">Status</td>
        </tr>
        <?php
          for($b=0; $b < count(value: $arrMulti01);$b++):?>
            <tr>
          <td><?= $b + 1 ?></td>
            <?php for($d=0; $d<4 ; $d++):?>
                <td> <?= $arrMulti01[$b][$d];?>
      <?php endfor; ?>
          </td>
    
          <td><a href="">Edit</a></td>
          <td><a href="">Hapus</a></td>
        </tr>
        <?php endfor; ?>
    </table>
    <hr>
    <a href="">Tambah Data</a>
    <table border=1>
        <tr>
            <td>No</td>
            <td>Judul Buku</td>
            <td>Penerbit</td>
            <td>Harga</td>
            <td>Diskon</td>
            <td>Bayar</td>
            <td colspan="2">Status</td>
        </tr>
        <?php
        $e =1;
          foreach($arrMulti01 as $arr1):?>
            <tr>
          <td>1</td>
            <?php foreach($arr1 as $data):?>
                <td>
                <?= $data?>
            </td>
            <?php endforeach; ?>
    
          <td><a href="">Edit</a></td>
          <td><a href="">Hapus</a></td>
        </tr>
        <?php endforeach; ?>
</body>
</html>