<!DOCTYPE html>
<html>
<head>
    <title>Latihan php</title>
</head>
<body>
<h2>Latihan 1</h2>
<h2>Angka Kelipatan 3 dan 5 dari 1-100</h2>

<ul>
    <?php
    for ($i = 1; $i <= 100; $i++) {
        if ($i % 3 == 0 && $i % 5 == 0) {
            echo "<li>$i</li>";
        }
    }
    ?>
</ul>

<h2>Latihan 2</h2>
<h2>Daftar Nilai Mahasiswa</h2>

<?php
$mahasiswa = [
    ["001", "Andeas", 100],
    ["002", "Aditya", 75],
    ["003", "Fadhil", 40],
    ["004", "Alwan", 45],
    ["005", "Jonathan", 92]
];

function cekNilai($nilai) {
    if ($nilai <= 50) {
        return "Tidak Lulus";
    } else {
        return "Lulus";
    }
}
?>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>NO</th>
        <th>NPM</th>
        <th>NAMA MAHASISWA</th>
        <th>NILAI</th>
        <th>KETERANGAN</th>
    </tr>

    <?php
    $no = 1;
    foreach ($mahasiswa as $data) {
        echo "<tr>";
        echo "<td>$no</td>";
        echo "<td>$data[0]</td>";
        echo "<td>$data[1]</td>";
        echo "<td>$data[2]</td>";
        echo "<td>" . cekNilai($data[2]) . "</td>";
        echo "</tr>";
        $no++;
    }
    ?>
</table>

</body>
</html>