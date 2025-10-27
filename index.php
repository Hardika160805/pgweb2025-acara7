<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Kecamatan di Kabupaten Sleman</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 20px;
        }

        h2 {
            text-align: left;
        }

        table {
            border-collapse: separate;   /* agar border sel terpisah */
            border-spacing: 3px;         /* jarak antar sel */
            width: 20%;
            background: white;
            border: 2px solid black;     /* border luar */
            padding: 5px;
        }

        th, td {
            border: 2px solid black;     /* garis setiap sel */
            padding: 8px;
            text-align: center;
            background-color: #fff;
        }

        th {
            background-color: #eaeaea;
        }
    </style>
</head>
<body>

<h2>Daftar Kecamatan</h2>

<?php
// Array asosiatif berisi nomor dan nama kecamatan
$kecamatan = [
    ["no" => 1, "nama" => "Gamping"],
    ["no" => 2, "nama" => "Mlati"],
    ["no" => 3, "nama" => "Depok"],
    ["no" => 4, "nama" => "Ngaglik"],
    ["no" => 5, "nama" => "Ngemplak"],
    ["no" => 6, "nama" => "Tempel"],
    ["no" => 7, "nama" => "Sleman"],
    ["no" => 8, "nama" => "Kalasan"],
    ["no" => 9, "nama" => "Berbah"],
    ["no" => 10, "nama" => "Prambanan"],
    ["no" => 11, "nama" => "Moyudan"],
    ["no" => 12, "nama" => "Minggir"],
    ["no" => 13, "nama" => "Cangkringan"]
];
?>

<table>
    <tr>
        <th>No</th>
        <th>Kecamatan</th>
    </tr>

    <?php
    // Loop array asosiatif
    foreach ($kecamatan as $data) {
        echo "<tr>";
        echo "<td>{$data['no']}</td>";
        echo "<td>{$data['nama']}</td>";
        echo "</tr>";
    }
    ?>
</table>

</body>
</html>
