<?php
$siswa = array(
    array(1, 18470, '0092227979', "Adelia Safitri", "Perempuan"),
    array(2, 18471, '0092227979', "Ahdza May Nur F", "Laki-Laki"),
    array(3, 18472, '0092227979', "Aidha Rahmawati", "Perempuan"),
    array(4, 18473, '0092227979', "Aisyah Altho Funisa", "Perempuan"),
    array(5, 18474, '0092227979', "Al Zaki Ibra R", "Laki-Laki"),
    array(6, 18475, '0092227979', "ALexander Fortuna N.Z", "Perempuan"),
    array(7, 18476, '0092227979', "Annazaidatul Nur F", "Perempuan"),
    array(8, 18477, '0092227979', "Asad Tevy R", "Laki-Laki"),
    array(9, 18478, '0092227979', "Azrril Diki S.", "Laki-Laki"),
    array(10, 18479, '0092227979', "Dinda Sania M.", "Perempuan"),
    array(11, 18480, '0092227979', "Elza Rahmawati", "Perempuan"),
    array(12, 18481, '0092227979', "Eva Nur Aisyah", "Perempuan"),
    array(13, 18482, '0092227979', "Fadwa Pamulasih", "Perempuan"),
    array(14, 18483, '0092227979', "Fahmi Dwi Santoso", "Laki-Laki"),
    array(15, 18484, '0092227979', "Faqih Rizqi N.", "Laki-Laki"),
    array(16, 18484, '0092227979', "Fauzan Ristian", "Laki-Laki"),
    array(17, 18484, '0092227979', "Fikri Val Nabil", "Laki-Laki")
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
    <style>
        table {
            border-collapse: collapse;
            width: 50%;
            margin-top: 20px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);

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
    <table border = 1>
        <tr>
            <th>NO</th>
            <th>NIS</th>
            <th>NISN</th>
            <th>Nama</th>
            <th>Jenis Kelamin</th>
            <th>Status</th>
        </tr>

        <?php foreach ($siswa as $siswa): ?>
            <tr>
                <td><?php echo $siswa[0]; ?></td>
                <td><?php echo $siswa[1]; ?></td>
                <td><?php echo $siswa[2]; ?></td>
                <td><?php echo $siswa[3]; ?></td>
                <td><?php echo $siswa[4]; ?></td>
            <td>
          <a href="">Edit</a> |
          <a href="">Hapus</a> 
          </td>
          </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>


