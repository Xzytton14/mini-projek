<!DOCTYPE html>
<html>
    <head>
        <title>Statemen IF</title>
    </head>

    <body>
<!--Memulai program dengan method post agar dapat diproses pada PHP-->
        <form method="post">

<!--Mematok harga buah-->
        <h1><b>Statemen IF</b></h1><hr>
            <p><h3><b>Harga buah adalah Rp.10000</b></h3>
<!--Memberi input bertipe number untuk memasukkan uang (integer) yang dimiliki-->
            <p>Masukkan uang yang kamu punya:<br>
            <input type="number" name="uang" placeholder="Masukkan jumlah uang" min="0" max="9999" onclick="this.select()";>
            </p>
<!--Memberi input bertipe submit agar angka pada input dapat dimasukkan pada PHP-->
            <input type="submit" name="proses" value="cek"><hr>
            Hasil:
        </form>

<!--Menggunakan PHP sebagai alat untuk proses logika boolean (IF)-->
        <?php

//Memberi perintah untuk memasukkan input dari method post pada HTML
        if(isset($_POST['proses'])){//memproses data dari seluruh input
            $uang=$_POST['uang'];//mengambil data dari input uang (integer)

            //menggunakan logika boolean (IF)
            if($uang<10000){//mendeklarasikan jika uang kurang dari 10000 maka penawaran akan ditolak
            $hasil="Maaf, uangmu belum cukup untuk membeli buah ini";//output dari logika boolean
        }
    }

    echo "<b>$hasil</b>";//mengeluarkan hasil output agar dapat terlihat pada halaman

    ?>

    </body>
</html>