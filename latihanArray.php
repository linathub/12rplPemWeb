<?php
$id = 1;
$b = 0.1;
$c = false;
$d = "Belajar PHP";
$e = "Lina";
$f = 18490;
$g = "2008/07/11";
$h = "12.00";

$time = strtotime(datetime: '11/11/2008');
$newformat = date(format: 'Y-m-d', timestamp: $time);

$arr01 = array($id, $b, $c, $d, $e, $f, $time, $newformat,);
//  for ($j=0; $j < count($arr01); $j++){
//      echo $arr01[$j];
//     echo "<br></hr>";
//  }

foreach($arr01 as $data){
  echo $data;
  echo "<br><hr>";
}

echo "hasil perintah while";
$w=0;
$y=count ($arr01);
while ($w < $y) {
    echo $arr01[$w];
    echo "<br><hr>";
    $w++;
}

var_dump($arr01);

// echo "Today is " . date("Y/m/d") . "<br>";
// echo "Today is " . date("Y.m.d") . "<br>";
// echo "Today is " . date("Y-m-d") . "<br>";
// echo "Today is " . date("l");


// Data array siswa
$dataSiswa = array(
    array("id" => 1, "nama" => "Lina", "nis" => 18490),
    array("id" => 2, "nama" => "Budi", "nis" => 18491),
    array("id" => 3, "nama" => "Sari", "nis" => 18492),
    array("id" => 4, "nama" => "Rudi", "nis" => 18493)
);


<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
    <style>
        table {
            border-collapse: collapse;
            width: 50%;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #555;
            padding: 8px 12px;
            text-align: center;
        }
        th {
            background-color: #081F5C;
            color: white;
        }
    </style>
</head>
<body>

    <h2>Daftar Siswa</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>NIS</th>
        </tr>

        <?php foreach ($dataSiswa as $siswa): ?>
            <tr>
                <td><?php echo $siswa['id']; ?></td>
                <td><?php echo $siswa['nama']; ?></td>
                <td><?php echo $siswa['nis']; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>
?>


