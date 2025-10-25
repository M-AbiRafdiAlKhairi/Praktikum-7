<!DOCTYPE html>
<html>
<head>
    <title>Hitung Jumlah Karakter</title>
</head>
<body>
    <h2>Hitung Jumlah Karakter dalam Kalimat</h2>

    <form action="" method="post">
        <input type="text" name="teks" placeholder="Masukkan teks di sini" required>
        <input type="submit" value="Hitung">
    </form>

    <hr>

    <?php
    if (isset($_POST['teks'])) {
        $kalimat = $_POST['teks'];
        $jumlah = strlen($kalimat);
        echo "Teks yang dimasukkan: <b>$kalimat</b><br>";
        echo "Jumlah karakter: <b>$jumlah</b>";
    }
    ?>
</body>
</html>
