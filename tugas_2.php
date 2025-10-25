<!DOCTYPE html>
<html>
<head>
    <title>Informasi Kontak</title>
</head>
<body>
    <h2>Daftar Kontak</h2>
    <?php
    $kontak = [
        "Nama" => "Abi Nakashima",
        "Email" => "abinakashima@gmai.com",
        "Telepon" => "0812-3456-7890"
    ];

    echo "<table border='1' cellpadding='6' cellspacing='0'>";
    foreach ($kontak as $kunci => $nilai) {
        echo "<tr><td><b>$kunci</b></td><td>$nilai</td></tr>";
    }
    echo "</table>";
    ?>
</body>
</html>
