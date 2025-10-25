<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Sederhana</title>
</head>
<body>
    <h2>Kalkulator Sederhana</h2>
    <form method="post" action="">
        <input type="number" name="angka1" placeholder="Angka 1" required>
        <input type="number" name="angka2" placeholder="Angka 2" required><br><br>

        <input type="submit" name="tambah" value="Tambah">
        <input type="submit" name="kurang" value="Kurang">
        <input type="submit" name="kali" value="Kali">
        <input type="submit" name="bagi" value="Bagi">
    </form>

    <hr>

    <?php
    function tambah($a, $b) {
        return $a + $b;
    }
    function kurang($a, $b) {
        return $a - $b;
    }
    function kali($a, $b) {
        return $a * $b;
    }
    function bagi($a, $b) {
        if ($b == 0) return "Tidak dapat dibagi dengan nol!";
        return $a / $b;
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $a = $_POST['angka1'];
        $b = $_POST['angka2'];

        if (isset($_POST['tambah'])) {
            $hasil = tambah($a, $b);
            $op = "Penjumlahan";
        } elseif (isset($_POST['kurang'])) {
            $hasil = kurang($a, $b);
            $op = "Pengurangan";
        } elseif (isset($_POST['kali'])) {
            $hasil = kali($a, $b);
            $op = "Perkalian";
        } elseif (isset($_POST['bagi'])) {
            $hasil = bagi($a, $b);
            $op = "Pembagian";
        }

        echo "<h3>Hasil $op = <b>$hasil</b></h3>";
    }
    ?>
</body>
</html>
