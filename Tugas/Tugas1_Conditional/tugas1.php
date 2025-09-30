<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form methpd="get">
        <input type="text" name="skor" placeholder="Masukkan skormu woy!">
        <input type="submit" value="Kirim">
        </form>
        <?php
        if (isset($_GET['skor'])) {
            $skor = intval($_GET['skor']);
            if ($skor >= 90) {
                echo "Selamat nialimu A, gak nyonto kan?";
            } elseif ($skor >= 80) {
                echo "Selamat nilaimu B, uda bagus itumah!";
            } elseif ($skor >= 70) {
                echo "Wow nilaimu C, lumayanlah itu";
            } elseif ($skor >= 60) {
                echo "waduh nilaimu D, belajar woy ingat masa depan!";
            } else {
                echo "bruh, nilaimu E, ente niat ga si?";
            }
        }
        ?>
</body>
</html>