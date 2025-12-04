<!DOCTYPE html>
<html>
    <head>
        <title>Switch</title>
    </head>

    <body>
<!--Memulai program dengan method post agar dapat diproses pada PHP-->
        <form method="post">
        <h1><b>Statemen Switch</b></h1><hr>
        <p>
<!--Memberi List Paket yang dijual-->
            <b><h3>List Paket:</h3></b>
                1. Paket Combo Jago 1<br>
                2. Paket Combo Jago 2<br>
                3. Paket Combo Sakti 1<br>
                4. Paket Combo Sakti 2<br>
                5. Paket Hemat<br>
                6. Paket Big Deal<hr>
<!--Memberi input pilihan, agar user dapat memilih paket-->
            <label>Pilih paket:</label>
            <select name="pilih">
                <option value="1">Paket 1</option>
                <option value="2">Paket 2</option>
                <option value="3">Paket 3</option>
                <option value="4">Paket 4</option>
                <option value="5">Paket 5</option>
                <option value="6">Paket 6</option>
            </select>
<!--Memberi input bertipe submit agar angka pada input dapat dimasukkan pada PHP-->
            <input type="submit" name="proses" value="cek"></p><hr>
            <b><h3>Detail:</h3></b>
        </form>

<!--Menggunakan PHP sebagai alat untuk proses logika boolean (IF)-->
        <?php

//Memberi perintah untuk memasukkan input dari method post pada HTML
            if(isset($_POST['proses'])) {//memproses data dari seluruh input
                $pilih=$_POST['pilih'];//mengambil data dari input pilih dengan menggunakan value angka

                switch($pilih) {//memberi detail dari setiap paket
                    case 1://memberi detail pada paket 1
                        $detail = "<b>Paket Combo Jago 1 (Rp.36.000)</b><br> 1. 2 Ayam Madu<br> 2. 2 Nasi Hangat<br> 3. 2 Es Teh Lemon<br> 4. 3 Saus Keju";
                        break;//membatasi antar pilihan agar output menampilkan paket yang dipilih, bukan paket selanjutnya
                    case 2://memberi detail pada paket 2
                        $detail = "<b>Paket Combo Jago 2 (Rp.30.000)</b><br> 1. 2 Ayam Goreng<br> 2. 1 Nasi Hangat<br> 3. 1 Es Teh Lemon";
                        break;//membatasi antar pilihan agar output menampilkan paket yang dipilih, bukan paket selanjutnya
                    case 3://memberi detail pada paket 3
                        $detail = "<b>Paket Combo Sakti 1 (Rp.26.000)</b><br> 1. 1 Ayam Madu<br> 2. 1 Nasi Hangat<br> 3. 1 Es Teh Lemon<br> 4. 1 Saus Pedas";
                        break;//membatasi antar pilihan agar output menampilkan paket yang dipilih, bukan paket selanjutnya
                    case 4://memberi detail pada paket 4
                        $detail = "<b>Paket Combo Sakti 2 (Rp.26.000)</b><br> 1. 2 Ayam Bakar<br> 2. 1 Nasi Hangat<br> 3. 1 Es Teh";
                        break;//membatasi antar pilihan agar output menampilkan paket yang dipilih, bukan paket selanjutnya
                    case 5://memberi detail pada paket 5
                        $detail = "<b>Paket Hemat (Rp.15.000)</b><br> 1. 1 Ayam Goreng<br> 2. 1 Nasi Hangat<br> 4. 1 Saus Keju";
                        break;//membatasi antar pilihan agar output menampilkan paket yang dipilih, bukan paket selanjutnya
                    default://opsi terakhir pilihan dan memberi detail pada paket 6
                        $detail = "<b>Paket Big Deal (Rp.20.000)</b><br> 1. 2 Ayam Bakar<br> 2. 1 Nasi Hangat<br> 3. 1 Es Teh Lemon<br> 4. 1 Saus Keju";
                }
            }

            echo "$detail";//mengeluarkan hasil detail agar detail paket dapat terlihat pada halaman
        ?>

    </body>
</html>