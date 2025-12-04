<!DOCTYPE html>
<html>
<head>
    <title>Statemen IF ELSE</title>
</head>

<body>
<!--Memulai program dengan method post agar dapat diproses pada PHP-->
    <form method="post">
        <b><h1>Statemen IF ELSE</h1></b><hr>
        <p><h3><b>Selamat datang di pengecekan karcis</b></h3></p>
        <p>
<!--Memberi input bertipe text untuk user memasukkan nama (string)-->
        Masukkan namamu:<br>
        <input type="text" name="nama" placeholder="Masukkan nama" onclick="this.select()"><br>
<!--Memberi tombol, agar user dapat memilih 2 opsi yang diberikan-->
        Cek kondisi karcismu<br>
        <select name="cek">
            <option value="0">Utuh</option><!--Jika utuh value pilihannya adalah 0 (F)-->
            <option value="1">Berlubang</option><!--Jika berlubang value pilihannya adalah 1 (T)-->
        </select><br>
        </p>
<!--Memberi input bertipe submit agar input dapat diproses pada PHP-->
        <input type="submit" name="proses" value="cek">
    </form><hr>
    <h3>Hasil karcismu:</h3>
    </p>

<!--Menggunakan PHP sebagai alat untuk proses logika boolean (IF ELSE)-->
    <?php

//Memberi perintah untuk memasukkan input dari method post pada HTML
    if (isset($_POST['proses'])) {//memproses data dari seluruh input
        $nama = $_POST['nama'];//mengambil data dari input nama (string)
        $cek = $_POST['cek'];//mengambil data dari input tombol

        //Menggunakan logika boolean (IF ELSE)
        if ($cek < 1) {//mendeklarasikan jika value karcis <1 alias 0, maka karcis dinyatakan tidak valid
            $hasil = "Mohon maaf $nama, karcismu tidak valid";//output dari logika IF
        } else {//opsi lain jika value karcis bukan 0, maka karcis dinyatakan valid
            $hasil = "selamat $nama, karcismu valid";//output dari logika else
        }
    }

    echo "<b>$hasil</b>";//mengeluarkan hasil output agar dapat terlihat pada halaman


    ?>

</body>
</html>