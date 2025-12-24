<?php
$cars = array(
    array("Volvo", 22, 18),
    array("BMW", 15, 13),
    array("Saab", 5, 2),
    array("Land Rover", 17, 15)
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mobil</title>
    <style>
        table {
            border-collapse: collapse;
            width: 60%;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #444;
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

    <h2>Stok dan Penjualan Mobil</h2>

    <table>
        <tr>
            <th>Merk Mobil</th>
            <th>Stok</th>
            <th>Terjual</th>
        </tr>

        <?php foreach ($cars as $car): ?>
            <tr>
                <td><?php echo $car[0]; ?></td>
                <td><?php echo $car[1]; ?></td>
                <td><?php echo $car[2]; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>