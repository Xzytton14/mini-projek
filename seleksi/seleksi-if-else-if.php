<!DOCTYPE html>
<html>

<head>
    <title>Statemen IF ELSE IF</title>
</head>

<body>
<!--Memulai program dengan method post agar dapat diproses pada PHP-->
    <form method="post">
        <h1><b>Statemen IF ELSE IF</b></h1><hr>
        <p>
        <h3><b>Kamu opsi buat beli laptop sesuai budget yang kamu punya</b></h3>
        Coba kamu masukkan uang yang kamu punya:<br>
<!--Memberi input bertipe number agar user dapat memasukkan uang (string) yang dimiliki-->
        <input type="number" name="uang" placeholder="Masukkan jumlah uang" min="0" onclick="this.select()"><br>
        </p>
<!--Memberi input bertipe submit agar input dapat diproses pada PHP-->
        <input type="submit" name="proses" value="cek"><hr>
        Beberapa laptop yang bisa kurekomendasikan:
    </form>

<!--Menggunakan PHP sebagai alat untuk proses logika boolean (IF ELSE IF)-->
    <?php

    if (isset($_POST['proses'])) {//Memberi perintah untuk memasukkan input dari method post pada HTML
        $uang = $_POST['uang'];//mengambil data dari input uang (integer)

        if ($uang >= 13000) {//mendeklarasikan jika uang >= 13000 maka ada rekomendasi aksi yang diberikan
            $hasil = "maaf, aku belum tau rekomendasi laptop dengan harga sampe segitu<br>".
            "tapi kamu bisa mencarinya di internet, dan melihat dari review orang yang lebih berpengalaman";
        } elseif ($uang >= 11000) {//mendeklarasikan jika uang >= 11000 maka ada rekomendasi laptop yang diberikan
            $hasil = "kamu bisa ambil MSI Thin / GF63, ASUS TUF kalo ngga Acer Aspire 7";
        } elseif ($uang >= 9000) {//mendeklarasikan jika uang >= 9000 maka ada rekomendasi laptop yang diberikan
            $hasil = "kamu bisa ambil Dell Inspiron 15, ASUS VivoBook / VivoBook Ultra kalo ngga Huawei MateBook D15";
        } elseif ($uang >= 7000) {//mendeklarasikan jika uang >= 7000 maka ada rekomendasi laptop yang diberikan
            $hasil = "kamu bisa ambil ASUS Vivobook 14, Lenovo IdeaPad Slim 3 kalo ngga Acer Aspire 5";
        } elseif ($uang >= 5000) {//mendeklarasikan jika uang >= 5000 maka ada rekomendasi laptop yang diberikan
            $hasil = "kamu bisa ambil Acer Aspire Lite, Advan Workpro kalo ngga Lenovo Ideapad Slim5";
        } else {//memberikan opsi terakhir dengan merekomendasikan sebuah aksi
            $hasil = "kamu bisa nabung dulu, semoga bisa ambil laptop yang kamu mau";
    }
}

    echo "<b>$hasil</b>";//mengeluarkan hasil output agar dapat terlihat pada halaman

    ?>

</body>
</html>